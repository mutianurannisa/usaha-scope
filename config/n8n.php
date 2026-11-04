<?php

return [
    // Alamat webhook n8n (URL Production), mis. https://mutiaannisa.app.n8n.cloud/webhook/predict-kesehatan
    'url' => env('N8N_WEBHOOK_URL'),
    // Kunci rahasia yang dikirim lewat header X-API-Key; harus sama dengan yang ada di workflow n8n
    'secret' => env('N8N_WEBHOOK_SECRET', ''),
    // Batas waktu tunggu (detik). Lewat dari ini, aplikasi memakai perhitungan lokal.
    'timeout' => (int) env('N8N_TIMEOUT', 8),
];
