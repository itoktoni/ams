<?php

namespace App\Http\Controllers;

use App\Charts\DashboardChart;
use App\Enums\Bbm\StatusPengajuanBbmEnum;
use App\Models\Aset;
use App\Models\BbmPengajuan;
use App\Models\DokumenAset;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /** TTL cache dashboard (detik) — DB remote, jadi hasil di-cache per user. */
    private const CACHE_TTL = 120;

    public function __invoke(DashboardChart $chart)
    {
        $user = auth()->user();
        $role = $user->role ?? 'guest';

        $cacheKey = "dash.{$role}.{$user->id}";

        [$amsStats, $extra] = Cache::remember($cacheKey, self::CACHE_TTL, function () use ($role, $user) {
            return [$this->buildAmsStats($role, $user), $this->buildExtra($role, $user)];
        });

        $amsChartAset = in_array($role, ['developer', 'admin', 'supervisor'], true)
            ? $this->safeChart(fn () => $chart->asetStatusDistribution())
            : null;
        // Grafik kedua: pengajuan BBM 6 bulan terakhir (liter disetujui per bulan).
        $amsChartBbm = in_array($role, ['developer', 'admin', 'supervisor'], true)
            ? $this->safeChart(fn () => $chart->bbmLiterPerBulan())
            : null;

        return view('dashboard', array_merge(compact('amsStats', 'amsChartAset', 'amsChartBbm'), $extra, ['role' => $role]));
    }

    private function buildAmsStats(string $role, $user): array
    {
        $myAsetIds = null;
        if (in_array($role, ['pengguna_aset', 'user'], true)) {
            $myAsetIds = $this->safeQuery(fn () => Aset::where('aset_id_penanggung_jawab', $user->id)->pluck('aset_id')->all(), []);
        }

        $isPengguna = in_array($role, ['pengguna_aset', 'user'], true);
        $isCustomer = $role === 'customer';
        $periode = now()->format('Y-m');

        if ($isCustomer) {
            return [
                'total_aset' => 0, 'aset_aktif' => 0, 'aset_maintenance' => 0, 'aset_rusak' => 0,
                'total_nilai' => 0, 'dokumen_expired_soon' => 0,
                'bbm_bulan_count' => 0, 'bbm_menunggu' => 0, 'bbm_liter_bulan' => 0,
            ];
        }

        $asetScope = fn ($q) => $isPengguna ? $q->whereIn('aset_id', $myAsetIds ?? []) : $q;
        $bbmScope = fn ($q) => $isPengguna ? $q->where('bbm_pengajuan_id_user', $user->id) : $q;

        return [
            'total_aset' => $this->safeCount(fn () => $asetScope(Aset::query())->count()),
            'aset_aktif' => $this->safeCount(fn () => $asetScope(Aset::query())->where('aset_status', 'aktif')->count()),
            'aset_maintenance' => $this->safeCount(fn () => $asetScope(Aset::query())->where('aset_status', 'maintenance')->count()),
            'aset_rusak' => $this->safeCount(fn () => $asetScope(Aset::query())->where(function ($q) { $q->where('aset_status', 'rusak')->orWhere('aset_kondisi', 'rusak'); })->count()),
            'total_nilai' => $this->safeCount(fn () => (int) $asetScope(Aset::query())->sum('aset_harga_perolehan'), 0),
            'dokumen_expired_soon' => $this->safeCount(fn () => $isPengguna ? 0 : DokumenAset::whereNotNull('aset_dokumen_tanggal_expired')->whereBetween('aset_dokumen_tanggal_expired', [Carbon::today(), Carbon::today()->addDays(30)])->count()),
            'bbm_bulan_count' => $this->safeCount(fn () => $bbmScope(BbmPengajuan::query())->where('bbm_pengajuan_periode', $periode)->count()),
            'bbm_menunggu' => $this->safeCount(fn () => $bbmScope(BbmPengajuan::query())->where('bbm_pengajuan_status', StatusPengajuanBbmEnum::MENUNGGU)->count()),
            'bbm_liter_bulan' => $this->safeCount(fn () => (int) $bbmScope(BbmPengajuan::query())->where('bbm_pengajuan_periode', $periode)->where('bbm_pengajuan_status', StatusPengajuanBbmEnum::DISETUJUI)->sum('bbm_pengajuan_liter'), 0),
        ];
    }

    private function buildExtra(string $role, $user): array
    {
        $myAsetIds = null;
        if (in_array($role, ['pengguna_aset', 'user'], true)) {
            $myAsetIds = $this->safeQuery(fn () => Aset::where('aset_id_penanggung_jawab', $user->id)->pluck('aset_id')->all(), []);
        }

        $isPengguna = in_array($role, ['pengguna_aset', 'user'], true);

        $recentAset = $this->safeQuery(function () use ($isPengguna, $myAsetIds) {
            $q = Aset::with(['hasKategori', 'hasLokasi']);
            if ($isPengguna) $q->whereIn('aset_id', $myAsetIds ?? []);
            return $q->latest('aset_id')->limit(5)->get()->map(fn ($a) => [
                'id' => $a->aset_id,
                'nama' => $a->aset_nama,
                'kode' => $a->aset_kode,
                'foto' => $a->aset_foto,
                'status' => $a->aset_status,
                'kategori' => $a->has_kategori->aset_kategori_nama ?? '-',
            ])->all();
        }, []);

        $kategoriDist = $this->safeQuery(function () use ($isPengguna, $myAsetIds) {
            $q = Aset::select('aset_kategori_nama', DB::raw('count(*) as total'))->leftJoin('aset_kategori', 'aset_kategori.aset_kategori_id', '=', 'aset.aset_id_kategori');
            if ($isPengguna) $q->whereIn('aset.aset_id', $myAsetIds ?? []);
            return $q->groupBy('aset_kategori_id', 'aset_kategori_nama')->orderByDesc('total')->limit(5)->get()
                ->map(fn ($k) => ['nama' => $k->aset_kategori_nama, 'total' => $k->total])->all();
        }, []);

        $recentBbm = $this->safeQuery(function () use ($isPengguna, $user) {
            $q = BbmPengajuan::with(['hasUser'])->latest('bbm_pengajuan_id')->limit(5);
            if ($isPengguna) $q->where('bbm_pengajuan_id_user', $user->id);
            return $q->get()->map(fn ($b) => [
                'id' => $b->bbm_pengajuan_id,
                'nomor' => $b->bbm_pengajuan_nomor,
                'liter' => $b->bbm_pengajuan_liter,
                'status' => $b->bbm_pengajuan_status,
                'periode' => $b->bbm_pengajuan_periode,
                'user' => $b->has_user->name ?? '—',
            ])->all();
        }, []);

        return compact('recentAset', 'kategoriDist', 'recentBbm');
    }

    private function safeCount(callable $callback, int $default = 0): int
    {
        try { return (int) $callback(); } catch (\Throwable $e) { return $default; }
    }

    private function safeChart(callable $callback): ?object
    {
        try { return $callback(); } catch (\Throwable $e) { return null; }
    }

    private function safeQuery(callable $callback, mixed $default = null): mixed
    {
        try { return $callback(); } catch (\Throwable $e) { return $default; }
    }
}
