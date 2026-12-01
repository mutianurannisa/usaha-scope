@php
    $warna = $status[$survey->status]['warna'] ?? '#64748b';
    $nf = fn ($v) => number_format($v, 1, ',', '.');
    $lemah = collect($survey->skor_faktor)->filter(fn ($v) => $v < 3.5)->sort();
@endphp
<!DOCTYPE html>
<html lang="id">
<body style="margin:0;padding:0;background:#f1f4f7;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f4f7;">
<tr><td align="center" style="padding:24px 12px;">
  <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;">
    <tr><td style="background:#14213D;padding:18px 24px;border-radius:8px 8px 0 0;">
      <span style="color:#ffffff;font-size:18px;font-weight:bold;">UMKM Insight</span>
    </td></tr>

    <tr><td style="padding:24px;">
      <p style="margin:0 0 4px;font-size:13px;color:#64748b;">Hasil kuesioner kesehatan organisasi</p>
      <h1 style="margin:0 0 4px;font-size:22px;color:#14213D;">{{ $biz->nama }}</h1>
      <p style="margin:0 0 20px;font-size:13px;color:#64748b;">Diisi pada {{ $survey->created_at->locale('id')->translatedFormat('j F Y, H:i') }}</p>

      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-top:4px solid {{ $warna }};border-radius:6px;">
        <tr><td style="padding:18px;">
          <p style="margin:0;font-size:13px;color:#64748b;">Total skor</p>
          <p style="margin:2px 0 10px;font-size:40px;font-weight:bold;color:#14213D;">{{ $nf($survey->total_skor) }}<span style="font-size:18px;color:#94a3b8;font-weight:normal;"> / 30</span></p>
          <span style="display:inline-block;background:{{ $warna }};color:#ffffff;font-size:13px;font-weight:bold;padding:4px 10px;border-radius:4px;">{{ str_replace('_', ' ', $survey->status) }}</span>
          <p style="margin:10px 0 4px;font-size:15px;font-weight:bold;color:#14213D;">{{ $survey->label }}</p>
          <p style="margin:0;font-size:14px;line-height:1.5;color:#475569;">{{ $survey->rekomendasi }}</p>
        </td></tr>
      </table>

      <h2 style="margin:24px 0 10px;font-size:16px;color:#14213D;">Skor tiap faktor (1 sampai 5)</h2>
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        @foreach ($faktor as $fk => $f)
          @php $v = $survey->skor_faktor[$fk] ?? 0; $c = $v >= 4 ? '#059669' : ($v >= 3 ? '#d98e04' : '#dc2626'); @endphp
          <tr>
            <td style="padding:6px 0;font-size:14px;width:38%;">{{ $f['label'] }}</td>
            <td style="padding:6px 8px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#e2e8f0;border-radius:4px;">
                <tr><td style="width:{{ round($v / 5 * 100) }}%;background:{{ $c }};height:8px;border-radius:4px;font-size:1px;line-height:8px;">&nbsp;</td><td style="font-size:1px;">&nbsp;</td></tr>
              </table>
            </td>
            <td style="padding:6px 0;font-size:14px;font-weight:bold;text-align:right;width:12%;">{{ $nf($v) }}</td>
          </tr>
        @endforeach
      </table>

      <h2 style="margin:24px 0 10px;font-size:16px;color:#14213D;">Yang perlu diperkuat</h2>
      @if ($lemah->isEmpty())
        <p style="margin:0;font-size:14px;line-height:1.5;color:#475569;">Semua faktor bernilai 3,5 ke atas. Pertahankan, dan isi ulang kuesioner tiap 1 sampai 3 bulan.</p>
      @else
        @foreach ($lemah as $fk => $v)
          <p style="margin:0 0 12px;font-size:14px;line-height:1.5;color:#475569;border-left:4px solid {{ $v < 3 ? '#dc2626' : '#d98e04' }};padding-left:12px;">
            <strong style="color:#14213D;">{{ $faktor[$fk]['label'] }}</strong> (skor {{ $nf($v) }} dari 5)<br>{{ $faktor[$fk]['saran'] }}
          </p>
        @endforeach
      @endif

      <p style="margin:24px 0 0;"><a href="{{ $url }}" style="display:inline-block;background:#0F766E;color:#ffffff;text-decoration:none;font-size:14px;font-weight:bold;padding:10px 18px;border-radius:6px;">Buka hasil lengkap</a></p>
    </td></tr>

    <tr><td style="padding:16px 24px;border-top:1px solid #e2e8f0;font-size:12px;color:#94a3b8;">
      Status dihitung oleh {{ $survey->sumber === 'n8n' ? 'n8n (webhook)' : 'aplikasi (perhitungan lokal)' }}.
      Email ini dikirim otomatis oleh UMKM Insight.
    </td></tr>
  </table>
</td></tr>
</table>
</body>
</html>
