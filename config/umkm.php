<?php

return [
    // margin_ideal = target margin laba bersih, hpp_maks = batas wajar HPP terhadap omzet
    'jenis_usaha' => [
        'kuliner'   => ['label' => 'Kuliner (makanan & minuman)', 'margin_ideal' => 0.15, 'hpp_maks' => 0.55],
        'fesyen'    => ['label' => 'Fesyen & tekstil',            'margin_ideal' => 0.20, 'hpp_maks' => 0.55],
        'retail'    => ['label' => 'Toko / retail',               'margin_ideal' => 0.10, 'hpp_maks' => 0.75],
        'jasa'      => ['label' => 'Jasa',                        'margin_ideal' => 0.30, 'hpp_maks' => 0.30],
        'kerajinan' => ['label' => 'Kerajinan & manufaktur kecil', 'margin_ideal' => 0.20, 'hpp_maks' => 0.50],
        'pertanian' => ['label' => 'Pertanian & perikanan',       'margin_ideal' => 0.15, 'hpp_maks' => 0.60],
        'lainnya'   => ['label' => 'Lainnya',                     'margin_ideal' => 0.15, 'hpp_maks' => 0.60],
    ],

    'kategori_biaya' => [
        'bahan_baku'  => 'Bahan baku',
        'gaji'        => 'Gaji & upah',
        'sewa'        => 'Sewa tempat',
        'listrik_air' => 'Listrik & air',
        'transport'   => 'Transport',
        'marketing'   => 'Pemasaran',
        'lainnya'     => 'Lainnya',
    ],

    'metode_bayar' => [
        'tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS', 'lainnya' => 'Lainnya',
    ],

    // Kuesioner kesehatan organisasi (jawaban Ya / Tidak)
    'kuesioner' => [
        'pencatatan'      => 'Penjualan dan pengeluaran dicatat setiap hari',
        'pembagian_tugas' => 'Tugas tiap orang di usaha sudah jelas',
        'nib'             => 'Usaha sudah punya NIB (Nomor Induk Berusaha)',
        'npwp'            => 'Usaha/pemilik sudah punya NPWP',
        'rekening'        => 'Uang usaha dipisah dari uang pribadi',
        'target'          => 'Ada target penjualan bulanan yang tertulis',
        'digital'         => 'Produk dipasarkan lewat media sosial atau marketplace',
        'stok'            => 'Stok bahan/barang dicek secara rutin',
    ],
];
