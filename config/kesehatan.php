<?php

/**
 * Kuesioner Kesehatan Organisasi: 6 faktor x 4 pertanyaan, skala 1-5.
 * Skor tiap faktor = rata-rata 4 jawaban. Total = jumlah 6 faktor (rentang 6-30).
 */
return [
    // Salinan (BCC) setiap hasil kuesioner dikirim ke alamat ini. Pisahkan dengan koma. Kosongkan jika tidak perlu.
    'email_salinan' => array_values(array_filter(array_map('trim', explode(',', (string) env('HASIL_EMAIL_SALINAN', ''))))),

    'skala' => [
        1 => 'Sangat tidak setuju',
        2 => 'Tidak setuju',
        3 => 'Netral',
        4 => 'Setuju',
        5 => 'Sangat setuju',
    ],

    'faktor' => [
        'sumber_daya' => [
            'label' => 'Sumber daya',
            'kode' => 'R10',
            'deskripsi' => 'Modal, peralatan, tenaga kerja, dan bahan baku.',
            'saran' => 'Hitung kebutuhan modal kerja satu bulan, buat daftar peralatan yang paling menghambat, dan cari satu pemasok cadangan untuk bahan utama. Jika kekurangan tenaga, pertimbangkan pekerja paruh waktu saat ramai.',
            'pertanyaan' => [
                'sd1' => 'Modal usaha cukup untuk operasional sebulan ke depan tanpa harus berutang.',
                'sd2' => 'Peralatan dan tempat usaha memadai untuk melayani pesanan saat ramai.',
                'sd3' => 'Jumlah dan keterampilan orang yang bekerja di usaha ini cukup untuk pekerjaan yang ada.',
                'sd4' => 'Bahan baku atau stok tersedia tepat waktu dan harganya bisa diperkirakan.',
            ],
        ],
        'kepemimpinan' => [
            'label' => 'Kepemimpinan',
            'kode' => 'R11',
            'deskripsi' => 'Arah usaha, pengambilan keputusan, dan pembagian tugas.',
            'saran' => 'Tuliskan target usaha 3 bulan ke depan dan sampaikan ke seluruh tim. Buat pembagian tugas tertulis (siapa mengerjakan apa), dan biasakan rapat singkat mingguan 15 menit.',
            'pertanyaan' => [
                'kp1' => 'Pemilik atau pengelola menyampaikan arah dan target usaha dengan jelas kepada tim.',
                'kp2' => 'Keputusan penting diambil berdasarkan catatan atau data, bukan hanya perasaan.',
                'kp3' => 'Tugas dan tanggung jawab tiap orang dibagi dengan jelas.',
                'kp4' => 'Pemilik terbuka menerima masukan dari karyawan dan pelanggan.',
            ],
        ],
        'lingkungan_kerja' => [
            'label' => 'Lingkungan kerja',
            'kode' => 'R12',
            'deskripsi' => 'Kenyamanan, hubungan antarpekerja, dan beban kerja.',
            'saran' => 'Tanyakan langsung ke tim apa yang paling mengganggu kerja mereka, lalu perbaiki satu hal dalam dua minggu. Atur jadwal dan beban kerja agar lebih merata.',
            'pertanyaan' => [
                'lk1' => 'Tempat kerja bersih, aman, dan nyaman.',
                'lk2' => 'Hubungan antarpekerja saling membantu dan jarang ada konflik berkepanjangan.',
                'lk3' => 'Jam kerja dan beban kerja terasa wajar bagi tim.',
                'lk4' => 'Orang di usaha ini merasa bebas menyampaikan masalah atau ide.',
            ],
        ],
        'nilai_organisasi' => [
            'label' => 'Nilai organisasi',
            'kode' => 'R13',
            'deskripsi' => 'Prinsip, standar kualitas, dan aturan bersama.',
            'saran' => 'Tentukan 3 prinsip usaha (misalnya jujur, bersih, tepat waktu) dan tuliskan standar kualitas produk dalam satu lembar yang mudah dibaca semua orang.',
            'pertanyaan' => [
                'no1' => 'Usaha punya nilai atau prinsip yang dipegang bersama, misalnya kejujuran, kualitas, atau pelayanan.',
                'no2' => 'Semua orang di usaha memahami standar kualitas produk atau layanan.',
                'no3' => 'Pelanggan dilayani dengan standar yang sama oleh siapa pun yang bertugas.',
                'no4' => 'Aturan di usaha jelas dan berlaku adil untuk semua, termasuk pemilik.',
            ],
        ],
        'stabilitas' => [
            'label' => 'Stabilitas',
            'kode' => 'R14',
            'deskripsi' => 'Kestabilan penjualan, pelanggan tetap, dan kesiapan menghadapi masa sepi.',
            'saran' => 'Kumpulkan kontak pelanggan tetap (WhatsApp) dan tawarkan program langganan atau poin. Sisihkan sebagian laba setiap bulan sebagai dana cadangan minimal untuk satu bulan biaya tetap.',
            'pertanyaan' => [
                'st1' => 'Penjualan relatif stabil dari bulan ke bulan.',
                'st2' => 'Usaha punya pelanggan tetap yang membeli berulang.',
                'st3' => 'Orang-orang inti di usaha bertahan lama dan jarang keluar-masuk.',
                'st4' => 'Usaha punya dana cadangan atau rencana jika penjualan turun.',
            ],
        ],
        'kinerja' => [
            'label' => 'Kinerja',
            'kode' => 'R15',
            'deskripsi' => 'Pencapaian target, laba, kepuasan pelanggan, dan pencatatan.',
            'saran' => 'Tetapkan target penjualan bulanan yang realistis dan cek tiap minggu di dashboard. Catat keluhan pelanggan dan tanggapi dalam 24 jam. Lengkapi pencatatan agar evaluasi bisa memakai data.',
            'pertanyaan' => [
                'kj1' => 'Target penjualan bulanan umumnya tercapai.',
                'kj2' => 'Usaha menghasilkan laba yang cukup setelah semua biaya dihitung.',
                'kj3' => 'Keluhan pelanggan jarang terjadi dan cepat ditangani.',
                'kj4' => 'Pencatatan keuangan dilakukan rutin dan dipakai untuk evaluasi.',
            ],
        ],
    ],
];
