<?php

namespace App\Http\Controllers\Laporan;

use App\Enums\Bbm\JenisKendaraanBbmEnum;
use App\Enums\Bbm\StatusPengajuanBbmEnum;
use App\Http\Controllers\Controller;
use App\Models\BbmKuota;
use App\Models\BbmPengajuan;
use App\Models\User;
use App\Services\ReportKopService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Report BBM — pengajuan pembelian BBM + pemakaian kuota per periode.
 * - getTable: form filter, hasil dibuka di tab baru (getPrint).
 * - getPrint: halaman print standalone (Cetak / Salin TSV / Export Excel / PDF).
 * - getExportPdf: download PDF server-side (DomPDF) — tanpa dialog print browser.
 * - getExportExcel: streaming Excel (.xls via HTML table), chunk 1000.
 */
class BbmReportController extends Controller
{
    public function getTable(Request $request)
    {
        // Opsi filter di-cache (DB remote, jarang berubah) agar form cepat dibuka.
        return view('pages.laporan.bbm.table', Cache::remember('lap.bbm.opts', 600, fn () => [
            'statusOptions' => StatusPengajuanBbmEnum::getOptions(),
            'userOptions' => User::getOptions(),
            'jenisKendaraanOptions' => JenisKendaraanBbmEnum::getOptions(),
        ]));
    }

    public function getPrint(Request $request)
    {
        set_time_limit(0);

        $query = $this->baseQuery($request);

        $threshold = (int) env('REPORT_CHUNK', 10000);
        if ($threshold > 0 && (clone $query)->count() > $threshold) {
            return redirect()->route('laporan-bbm.getExportExcel', $request->query());
        }

        $data = (clone $query)->get();

        return view('pages.laporan.bbm.print', array_merge([
            'data' => $data,
            'ringkasan' => $this->ringkasanPerOrang($data),
            'statusOptions' => StatusPengajuanBbmEnum::getOptions(),
            'jenisKendaraanOptions' => JenisKendaraanBbmEnum::getOptions(),
        ], ReportKopService::make('REPORT BBM', $request->only([
            'dari', 'sampai', 'periode', 'status',
        ]))));
    }

    public function getExportPdf(Request $request)
    {
        set_time_limit(0);

        $query = $this->baseQuery($request);
        $data = (clone $query)->get();

        $kop = ReportKopService::make('REPORT BBM', $request->only([
            'dari', 'sampai', 'periode', 'status',
        ]));

        $pdf = Pdf::loadView(
            'pages.laporan.bbm.pdf',
            array_merge([
                'data' => $data,
                'ringkasan' => $this->ringkasanPerOrang($data),
                'statusOptions' => StatusPengajuanBbmEnum::getOptions(),
                'jenisKendaraanOptions' => JenisKendaraanBbmEnum::getOptions(),
            ], $kop, ReportKopService::pdfImages())
        )->setPaper('A4', 'landscape');

        return $pdf->stream('report-bbm-'.now()->format('Ymd-His').'.pdf');
    }

    public function getExportExcel(Request $request)
    {
        set_time_limit(0);

        $query = $this->baseQuery($request);
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');

        return response()->streamDownload(function () use ($query, $dari, $sampai) {
            $kop = ReportKopService::make('REPORT BBM', request()->only([
                'dari', 'sampai', 'periode', 'status',
            ]));
            echo view('pages.laporan.bbm.excel-header', array_merge(compact('dari', 'sampai'), $kop))->render();

            $no = 0;
            $query->chunk(1000, function ($records) use (&$no) {
                $rows = [];
                foreach ($records as $r) {
                    $rows[] = ['no' => ++$no, 'r' => $r];
                }
                echo view('pages.laporan.bbm.excel-rows', ['data' => $rows])->render();
                flush();
            });

            echo view('pages.laporan.bbm.excel-footer', [
                'ringkasan' => $this->ringkasanPerOrang((clone $query)->get()),
            ])->render();
        }, 'report-bbm-'.now()->format('Ymd-His').'.xls', [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    /**
     * Ringkasan kuota per orang per periode dari data hasil filter.
     * Kuota/terpakai/menunggu/tersedia dihitung penuh satu periode
     * (tidak ikut tersaring tanggal) agar sisa kuota akurat.
     * Bulk query (3 query total) agar tahan latency DB remote.
     */
    private function ringkasanPerOrang($data): array
    {
        $groups = $data->groupBy(fn ($r) => $r->bbm_pengajuan_id_user.'|'.$r->bbm_pengajuan_periode);
        if ($groups->isEmpty()) {
            return ['rows' => [], 'totalKuota' => 0, 'totalTerpakai' => 0, 'totalPending' => 0, 'totalTersedia' => 0];
        }

        $userIds = $groups->map(fn ($items) => $items->first()->bbm_pengajuan_id_user)->unique()->values()->all();
        $periodes = $groups->map(fn ($items) => $items->first()->bbm_pengajuan_periode)->unique()->values()->all();

        $sumBulk = function (array $statuses) use ($userIds, $periodes) {
            return BbmPengajuan::query()
                ->select('bbm_pengajuan_id_user', 'bbm_pengajuan_periode', DB::raw('SUM(bbm_pengajuan_liter) as total'))
                ->whereIn('bbm_pengajuan_id_user', $userIds)
                ->whereIn('bbm_pengajuan_periode', $periodes)
                ->whereIn('bbm_pengajuan_status', $statuses)
                ->groupBy('bbm_pengajuan_id_user', 'bbm_pengajuan_periode')
                ->get()
                ->mapWithKeys(fn ($r) => [$r->bbm_pengajuan_id_user.'|'.$r->bbm_pengajuan_periode => (float) $r->total]);
        };

        $terpakaiMap = $sumBulk(BbmPengajuan::STATUS_PEMAKAIAN);
        $pendingMap = $sumBulk(BbmPengajuan::STATUS_RESERVE);
        $kuotaMap = BbmKuota::query()
            ->whereIn('bbm_kuota_id_user', $userIds)
            ->whereIn('bbm_kuota_periode', $periodes)
            ->get(['bbm_kuota_id_user', 'bbm_kuota_periode', 'bbm_kuota_liter'])
            ->mapWithKeys(fn ($k) => [$k->bbm_kuota_id_user.'|'.$k->bbm_kuota_periode => (float) $k->bbm_kuota_liter]);

        $rows = [];
        $groups->each(function ($items, $key) use (&$rows, $terpakaiMap, $pendingMap, $kuotaMap) {
            $first = $items->first();
            $kuota = $kuotaMap[$key] ?? 0.0;
            $terpakai = $terpakaiMap[$key] ?? 0.0;
            $pending = $pendingMap[$key] ?? 0.0;
            $rows[] = [
                'user' => $first->hasUser,
                'periode' => $first->bbm_pengajuan_periode,
                'kuota' => $kuota,
                'terpakai' => $terpakai,
                'pending' => $pending,
                'tersedia' => $kuota - $terpakai - $pending,
            ];
        });

        usort($rows, fn ($a, $b) => strcmp(($a['user']?->name ?? '').$a['periode'], ($b['user']?->name ?? '').$b['periode']));

        return [
            'rows' => $rows,
            'totalKuota' => array_sum(array_column($rows, 'kuota')),
            'totalTerpakai' => array_sum(array_column($rows, 'terpakai')),
            'totalPending' => array_sum(array_column($rows, 'pending')),
            'totalTersedia' => array_sum(array_column($rows, 'tersedia')),
        ];
    }

    private function baseQuery(Request $request)
    {
        $query = BbmPengajuan::with(['hasUser', 'hasApprover'])
            ->orderBy('bbm_pengajuan_periode')
            ->orderBy('bbm_pengajuan_tanggal');

        if ($request->filled('dari')) {
            $query->whereDate('bbm_pengajuan_tanggal', '>=', $request->input('dari'));
        }
        if ($request->filled('sampai')) {
            $query->whereDate('bbm_pengajuan_tanggal', '<=', $request->input('sampai'));
        }
        if ($request->filled('periode')) {
            $query->where('bbm_pengajuan_periode', $request->input('periode'));
        }
        if ($request->filled('status')) {
            $query->where('bbm_pengajuan_status', $request->input('status'));
        }
        if ($request->filled('peminta')) {
            $query->where('bbm_pengajuan_id_user', $request->input('peminta'));
        }
        if ($request->filled('jenis_kendaraan')) {
            $query->where('bbm_pengajuan_jenis_kendaraan', $request->input('jenis_kendaraan'));
        }

        return $query;
    }
}
