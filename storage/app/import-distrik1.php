<?php

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\LokasiAset;

$data = json_decode(file_get_contents(storage_path('app/distrik1.json')), true);
$distrik1 = LokasiAset::where('aset_lokasi_nama', 'like', '%Distrik 1%')->first();
echo 'parent:' . $distrik1->aset_lokasi_id . PHP_EOL;
$katMap = [];
$lokMap = [];
$created = 0;
$updated = 0;
$skipped = 0;
foreach ($data as $row) {
    $kn = trim($row['kategori'] ?? 'Lainnya') ?: 'Lainnya';
    if (! isset($katMap[$kn])) {
        $code = strtoupper(substr(preg_replace('/[^A-Z0-9]/i', '', $kn), 0, 6)) ?: 'KAT';
        $k = KategoriAset::firstOrCreate(['aset_kategori_nama' => $kn], ['aset_kategori_kode' => $code]);
        $katMap[$kn] = $k->aset_kategori_id;
    }
    $ln = trim($row['lokasi'] ?? 'Kantor Distrik') ?: 'Kantor Distrik';
    if (! isset($lokMap[$ln])) {
        $code = strtoupper(substr(preg_replace('/[^A-Z0-9]/i', '', $ln), 0, 10)) ?: 'LOK';
        $l = LokasiAset::firstOrCreate(['aset_lokasi_nama' => $ln], ['aset_lokasi_kode' => $code, 'aset_lokasi_parent_id' => $distrik1->aset_lokasi_id]);
        $lokMap[$ln] = $l->aset_lokasi_id;
    }
    $qty = (int) ($row['qty'] ?: 1);
    $kode = $row['kode'];
    if ($kode) {
        $payload = [
            'aset_nama' => $row['nama'],
            'aset_id_kategori' => $katMap[$kn],
            'aset_id_lokasi' => $lokMap[$ln],
            'aset_merek' => $row['merek'] ? substr($row['merek'], 0, 80) : null,
            'aset_harga_perolehan' => 0, // diisi ulang di bawah
            'aset_kondisi' => $row['kondisi'] ? substr($row['kondisi'], 0, 30) : 'baik',
            'aset_status' => $row['status'] ? substr($row['status'], 0, 30) : 'aktif',
            'aset_nomor_label' => $kode,
            'aset_label_lama' => $row['label_lama'],
            'aset_catatan' => trim(implode(' | ', array_filter([$row['unit'] ? 'Unit: '.$row['unit'] : null, $row['ket']]))) ?: null,
            'aset_tanggal_perolehan' => $row['tahun'] ? ($row['tahun'].'-01-01') : null,
        ];
        if ($row['harga'] !== null) {
            $payload['aset_harga_perolehan'] = $row['harga'];
        } else {
            unset($payload['aset_harga_perolehan']);
        }
        $a = Aset::where('aset_kode', $kode)->first();
        if ($a) {
            $a->update($payload);
            $updated++;
        } else {
            Aset::create(array_merge(['aset_kode' => $kode, 'aset_kode_qr' => $kode], $payload));
            $created++;
        }
    } else {
        $existing = Aset::where('aset_nama', $row['nama'])->where('aset_id_lokasi', $lokMap[$ln])->whereNull('aset_nomor_label')->count();
        $need = $qty - $existing;
        if ($need <= 0) {
            $skipped += $qty;
            continue;
        }
        for ($i = 0; $i < $need; $i++) {
            $a = new Aset([
                'aset_nama' => $row['nama'],
                'aset_id_kategori' => $katMap[$kn],
                'aset_id_lokasi' => $lokMap[$ln],
                'aset_merek' => $row['merek'] ? substr($row['merek'], 0, 80) : null,
                'aset_harga_perolehan' => $row['harga'] ?? 0,
                'aset_kondisi' => 'baik',
                'aset_status' => 'aktif',
                'aset_catatan' => trim(implode(' | ', array_filter([$row['unit'] ? 'Unit: '.$row['unit'] : null, $row['ket'] ?: 'Tanpa kode inventaris (Distrik 1)']))),
            ]);
            $a->save();
            $created++;
        }
    }
}
echo "created=$created updated=$updated skipped=$skipped".PHP_EOL;
