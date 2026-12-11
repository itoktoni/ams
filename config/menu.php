<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Menu Configuration
    |--------------------------------------------------------------------------
    |
    | Define menu items for desktop sidebar, mobile drawer, and bottom nav.
    | Each item: route (string), icon (string), label (string)
    | Sections: label (string), items (array)
    | Bottom nav: only 5 items max, uses short label
    |
    */

    'sidebar' => [
        [
            'label' => null,
            'items' => [
                ['route' => 'dashboard', 'icon' => 'home', 'label' => 'Dashboard'],
            ],
        ],
        [
            'label' => 'Master Data Aset',
            'items' => [
                ['route' => 'kategori-aset.getTable', 'icon' => 'category', 'label' => 'Kategori Aset', 'match' => ['kategori-aset.*']],
                ['route' => 'lokasi-aset.getTable', 'icon' => 'pin_drop', 'label' => 'Lokasi Aset', 'match' => ['lokasi-aset.*']],
                ['route' => 'aset.getTable', 'icon' => 'precision_manufacturing', 'label' => 'Aset', 'match' => ['aset.*']],
                ['route' => 'cetak-label.getIndex', 'icon' => 'print', 'label' => 'Cetak Label Aset', 'match' => ['cetak-label.*']],
                ['route' => 'dokumen-aset.getTable', 'icon' => 'folder', 'label' => 'Dokumen Aset', 'match' => ['dokumen-aset.*']],
                ['route' => 'kelompok-penyusutan.getTable', 'icon' => 'percent', 'label' => 'Kelompok Penyusutan', 'match' => ['kelompok-penyusutan.*']],
                ['route' => 'buku-penyusutan.getTable', 'icon' => 'book', 'label' => 'Buku Penyusutan', 'match' => ['buku-penyusutan.*']],
            ],
        ],
        // HIDDEN: Pemeliharaan (Teknisi, Master Group, Tiket, Report Bulanan) — uncomment untuk tampilkan lagi
        // [
        //     'label' => 'Pemeliharaan',
        //     'items' => [
        //         ['route' => 'teknisi.getTable', 'icon' => 'engineering', 'label' => 'Teknisi', 'match' => ['teknisi.*']],
        //         ['route' => 'master-group.getTable', 'icon' => 'groups', 'label' => 'Master Group', 'match' => ['master-group.*']],
        //         ['route' => 'tiket.getTable', 'icon' => 'confirmation_number', 'label' => 'Tiket', 'match' => ['tiket.*']],
        //         ['route' => 'tiket.getReportBulanan', 'icon' => 'assessment', 'label' => 'Report Bulanan', 'match' => ['tiket.getReportBulanan']],
        //     ],
        // ],
        // HIDDEN: Alert & Notifikasi — uncomment untuk tampilkan lagi
        // [
        //     'label' => 'Alert & Notifikasi',
        //     'items' => [
        //         ['route' => 'alert.getTable', 'icon' => 'warning', 'label' => 'Alert', 'match' => ['alert.*']],
        //     ],
        // ],
        // HIDDEN: Peminjaman — uncomment untuk tampilkan lagi
        // [
        //     'label' => 'Peminjaman',
        //     'items' => [
        //         ['route' => 'peminjaman.getTable', 'icon' => 'swap_horiz', 'label' => 'Peminjaman', 'match' => ['peminjaman.*']],
        //         ['route' => 'daftar-tunggu.getTable', 'icon' => 'hourglass_top', 'label' => 'Daftar Tunggu', 'match' => ['daftar-tunggu.*']],
        //     ],
        // ],
        // HIDDEN: Pergerakan & Penghapusan — uncomment untuk tampilkan lagi
        // [
        //     'label' => 'Pergerakan & Penghapusan',
        //     'items' => [
        //         ['route' => 'perpindahan.getTable', 'icon' => 'local_shipping', 'label' => 'Perpindahan', 'match' => ['perpindahan.*']],
        //         ['route' => 'opname.getTable', 'icon' => 'qr_code_scanner', 'label' => 'Opname', 'match' => ['opname.*']],
        //         ['route' => 'penghapusan.getTable', 'icon' => 'delete_forever', 'label' => 'Penghapusan', 'match' => ['penghapusan.*']],
        //         ['route' => 'persetujuan.getTable', 'icon' => 'how_to_reg', 'label' => 'Persetujuan', 'match' => ['persetujuan.*']],
        //         ['route' => 'otorisasi-keluar.getTable', 'icon' => 'outbox', 'label' => 'Otorisasi Keluar', 'match' => ['otorisasi-keluar.*']],
        //     ],
        // ],
        // HIDDEN: Pengadaan — uncomment untuk tampilkan lagi
        // [
        //     'label' => 'Pengadaan',
        //     'items' => [
        //         ['route' => 'vendor.getTable', 'icon' => 'store', 'label' => 'Vendor', 'match' => ['vendor.*']],
        //         ['route' => 'pesanan-pembelian.getTable', 'icon' => 'receipt_long', 'label' => 'Purchase Order', 'match' => ['pesanan-pembelian.*']],
        //     ],
        // ],
        // HIDDEN: Suku Cadang — uncomment untuk tampilkan lagi
        // [
        //     'label' => 'Suku Cadang',
        //     'items' => [
        //         ['route' => 'department.getTable', 'icon' => 'apartment', 'label' => 'Department', 'match' => ['department.*']],
        //         ['route' => 'gudang.getTable', 'icon' => 'warehouse', 'label' => 'Gudang', 'match' => ['gudang.*']],
        //         ['route' => 'suku-cadang.getTable', 'icon' => 'build', 'label' => 'Suku Cadang', 'match' => ['suku-cadang.*']],
        //         ['route' => 'stok-suku-cadang.getTable', 'icon' => 'layers', 'label' => 'Stok Suku Cadang', 'match' => ['stok-suku-cadang.*']],
        //         ['route' => 'pergerakan-stok.getTable', 'icon' => 'sync', 'label' => 'Pergerakan Stok', 'match' => ['pergerakan-stok.*']],
        //         ['route' => 'permintaan-suku-cadang.getTable', 'icon' => 'inventory_2', 'label' => 'Permintaan Suku Cadang', 'match' => ['permintaan-suku-cadang.*']],
        //     ],
        // ],
        // HIDDEN: Service — uncomment untuk tampilkan lagi
        // [
        //     'label' => 'Service',
        //     'items' => [
        //         ['route' => 'template-service.getTable', 'icon' => 'playlist_add', 'label' => 'Template Service', 'match' => ['template-service.*']],
        //         ['route' => 'jadwal-service.getTable', 'icon' => 'event_repeat', 'label' => 'Jadwal Service', 'match' => ['jadwal-service.*']],
        //         ['route' => 'riwayat-service.getTable', 'icon' => 'history', 'label' => 'Riwayat Service', 'match' => ['riwayat-service.*']],
        //     ],
        // ],
        // HIDDEN: Penjualan — uncomment untuk tampilkan lagi
        // [
        //     'label' => 'Penjualan',
        //     'items' => [
        //         ['route' => 'penjualan-aset.getTable', 'icon' => 'sell', 'label' => 'Penjualan Aset', 'match' => ['penjualan-aset.*']],
        //     ],
        // ],
        // HIDDEN: Keuangan — uncomment untuk tampilkan lagi
        // [
        //     'label' => 'Keuangan',
        //     'items' => [
        //         ['route' => 'pembayaran.getTable', 'icon' => 'payments', 'label' => 'Pembayaran', 'match' => ['pembayaran.*']],
        //     ],
        // ],
        [
            'label' => 'BBM',
            'items' => [
                ['route' => 'bbm-pengajuan.getTable', 'icon' => 'local_gas_station', 'label' => 'Pengajuan BBM', 'match' => ['bbm-pengajuan.*']],
                ['route' => 'bbm-kuota.getTable', 'icon' => 'gas_meter', 'label' => 'Kuota BBM', 'match' => ['bbm-kuota.*']],
            ],
        ],
        [
            'label' => 'Laporan',
            'items' => [
                ['route' => 'laporan-aset.getTable', 'icon' => 'precision_manufacturing', 'label' => 'Lap. Aset'],
                ['route' => 'laporan-penyusutan.getTable', 'icon' => 'trending_down', 'label' => 'Lap. Penyusutan'],
                ['route' => 'laporan-bbm.getTable', 'icon' => 'local_gas_station', 'label' => 'Lap. BBM'],
            ],
        ],
        // HIDDEN: Laporan lain — uncomment untuk tampilkan lagi
        // [
        //     'label' => 'Laporan',
        //     'items' => [
        //         ['route' => 'laporan-peminjaman.getTable', 'icon' => 'swap_horiz', 'label' => 'Lap. Peminjaman'],
        //         ['route' => 'laporan-perpindahan.getTable', 'icon' => 'local_shipping', 'label' => 'Lap. Perpindahan'],
        //         ['route' => 'laporan-opname.getTable', 'icon' => 'qr_code_scanner', 'label' => 'Lap. Opname'],
        //         ['route' => 'laporan-penghapusan.getTable', 'icon' => 'delete_forever', 'label' => 'Lap. Penghapusan'],
        //         ['route' => 'laporan-persetujuan.getTable', 'icon' => 'how_to_reg', 'label' => 'Lap. Persetujuan'],
        //         ['route' => 'laporan-purchase.getTable', 'icon' => 'receipt_long', 'label' => 'Lap. Purchase'],
        //         ['route' => 'laporan-sukucadang.getTable', 'icon' => 'build', 'label' => 'Lap. Suku Cadang'],
        //         ['route' => 'laporan-pergerakan.getTable', 'icon' => 'sync', 'label' => 'Lap. Pergerakan Stok'],
        //         ['route' => 'laporan-permintaan.getTable', 'icon' => 'inventory_2', 'label' => 'Lap. Permintaan SC'],
        //         ['route' => 'laporan-service.getTable', 'icon' => 'history', 'label' => 'Lap. Service'],
        //         ['route' => 'laporan-penjualan.getTable', 'icon' => 'sell', 'label' => 'Lap. Penjualan'],
        //     ],
        // ],
        [
            'label' => 'Settings',
            'items' => [
                ['route' => 'user.getTable', 'icon' => 'person', 'label' => 'Users', 'match' => ['user.*']],
                ['route' => 'settings.website', 'icon' => 'language', 'label' => 'Website'],
                ['route' => 'settings.env', 'icon' => 'settings', 'label' => 'Environment'],
                ['route' => 'native-bridge-test', 'icon' => 'phone_android', 'label' => 'Android App'],
            ],
        ],
    ],

    'bottom_nav' => [

        ['route' => 'dashboard', 'icon' => 'home', 'label' => 'Dashboard'],
        ['route' => 'aset.getTable', 'icon' => 'precision_manufacturing', 'label' => 'Data Aset'],
        ['route' => 'bbm-pengajuan.getTable', 'icon' => 'local_gas_station', 'label' => 'BBM'],
        ['route' => 'bbm-kuota.getTable', 'icon' => 'gas_meter', 'label' => 'Kuota'],

    ],

];
