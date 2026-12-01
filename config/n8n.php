<?php

return [
    // Alamat webhook n8n (URL Production), mis. http://localhost:5678/webhook/predict-kesehatan
    'url' => env('N8N_WEBHOOK_URL'),
    // Kunci rahasia yang dikirim lewat header X-API-Key; harus sama dengan yang ada di workflow n8n
    'secret' => env('N8N_WEBHOOK_SECRET', ''),
    // Webhook n8n untuk KIRIM EMAIL hasil kuesioner. Jika diisi, email dikirim oleh n8n.
    // Jika dikosongkan, email dikirim langsung oleh Laravel (memakai pengaturan MAIL_* di .env).
    'email_url' => env('N8N_EMAIL_WEBHOOK_URL'),
    // Batas waktu tunggu (detik). Lewat dari ini, aplikasi memakai perhitungan lokal.
    'timeout' => (int) env('N8N_TIMEOUT', 8),
];
