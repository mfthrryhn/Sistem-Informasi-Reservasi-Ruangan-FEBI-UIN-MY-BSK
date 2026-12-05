@php
    $accent = $status === 'rejected' ? '#e11d48' : '#334155';
    $accentSoft = $status === 'rejected' ? '#fff1f2' : '#f4f4f5';
    $accentBorder = $status === 'rejected' ? '#fecdd3' : '#e2e8f0';
    $headline = match ($status) {
        'approved' => 'Reservasi Anda telah disetujui',
        'rejected' => 'Reservasi Anda ditolak',
        'pending' => 'Pengajuan reservasi diterima',
        'cancelled' => 'Reservasi dibatalkan',
        default => 'Pembaruan status reservasi',
    };
    $intro = match ($status) {
        'approved' => 'Kabar baik! Pengajuan reservasi Anda telah disetujui oleh administrator. Ruangan siap digunakan sesuai jadwal berikut.',
        'rejected' => 'Mohon maaf, pengajuan reservasi Anda belum dapat disetujui. Silakan periksa catatan administrator di bawah.',
        'pending' => 'Pengajuan reservasi Anda telah kami terima dan sedang menunggu peninjauan administrator.',
        'cancelled' => 'Reservasi Anda telah dibatalkan. Slot jadwal ruangan kembali tersedia untuk pengguna lain.',
        default => 'Ada pembaruan status pada reservasi Anda.',
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $headline }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f5;font-family:'Segoe UI',Arial,Helvetica,sans-serif;color:#1e293b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f5;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:18px;overflow:hidden;border:1px solid #e2e8f0;">
                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#232529 0%,#141518 100%);padding:26px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <p style="margin:0;font-size:10px;letter-spacing:2.5px;text-transform:uppercase;color:#e2e8f0;font-weight:700;">Sistem Informasi Reservasi Ruangan</p>
                                        <h1 style="margin:8px 0 0;font-size:21px;line-height:1.3;color:#ffffff;font-weight:800;">FEBI UIN MY BSK</h1>
                                    </td>
                                    <td align="right" valign="top">
                                        <span style="display:inline-block;padding:7px 13px;border-radius:999px;background-color:{{ $accent }};color:#ffffff;font-size:11px;font-weight:700;letter-spacing:.4px;">{{ $statusLabel }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:32px 32px 8px;">
                            <p style="margin:0 0 6px;font-size:13px;color:#64748b;">Halo, <strong style="color:#0f172a;">{{ $recipient->name }}</strong></p>
                            <h2 style="margin:0 0 12px;font-size:22px;line-height:1.35;color:#0f172a;font-weight:800;">{{ $headline }}</h2>
                            <p style="margin:0;font-size:14px;line-height:1.7;color:#475569;">{{ $intro }}</p>
                        </td>
                    </tr>

                    {{-- Detail reservasi --}}
                    <tr>
                        <td style="padding:22px 32px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:{{ $accentSoft }};border:1px solid {{ $accentBorder }};border-radius:14px;">
                                <tr>
                                    <td style="padding:18px 20px;">
                                        <p style="margin:0 0 4px;font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:#64748b;font-weight:700;">Kode Reservasi</p>
                                        <p style="margin:0 0 16px;font-family:'Courier New',monospace;font-size:16px;font-weight:800;color:{{ $accent }};">{{ $reservation->code }}</p>

                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:13px;color:#334155;">
                                            <tr>
                                                <td style="padding:5px 0;width:110px;color:#64748b;">Ruangan</td>
                                                <td style="padding:5px 0;font-weight:700;color:#0f172a;">{{ $reservation->room?->name ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:5px 0;color:#64748b;">Tanggal</td>
                                                <td style="padding:5px 0;font-weight:700;color:#0f172a;">{{ $reservation->date?->translatedFormat('l, d F Y') ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:5px 0;color:#64748b;">Waktu</td>
                                                <td style="padding:5px 0;font-weight:700;color:#0f172a;">{{ $reservation->start_label }} – {{ $reservation->end_label }} WITA</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:5px 0;color:#64748b;">Jumlah peserta</td>
                                                <td style="padding:5px 0;font-weight:700;color:#0f172a;">{{ $reservation->participants }} orang</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:5px 0;color:#64748b;">Keperluan</td>
                                                <td style="padding:5px 0;font-weight:700;color:#0f172a;">{{ $reservation->purpose }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:5px 0;color:#64748b;">Lokasi</td>
                                                <td style="padding:5px 0;font-weight:700;color:#0f172a;">{{ $reservation->room?->location ?? '-' }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    @if ($status === 'rejected' && $reservation->admin_note)
                        <tr>
                            <td style="padding:16px 32px 0;">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#fff1f2;border:1px solid #fecdd3;border-radius:14px;">
                                    <tr>
                                        <td style="padding:16px 18px;">
                                            <p style="margin:0 0 5px;font-size:10px;letter-spacing:1.4px;text-transform:uppercase;color:#be123c;font-weight:800;">Catatan Administrator</p>
                                            <p style="margin:0;font-size:13px;line-height:1.65;color:#881337;">{{ $reservation->admin_note }}</p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endif

                    {{-- CTA --}}
                    <tr>
                        <td style="padding:26px 32px 10px;" align="center">
                            <a href="{{ $url }}" style="display:inline-block;padding:14px 26px;border-radius:12px;background-color:#232529;color:#ffffff;font-size:14px;font-weight:700;text-decoration:none;">Lihat Detail Reservasi</a>
                            <p style="margin:14px 0 0;font-size:11px;line-height:1.6;color:#94a3b8;">Atau buka menu <strong>Reservasi Saya</strong> di aplikasi untuk melihat status terbaru.</p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:22px 32px 28px;">
                            <hr style="border:0;border-top:1px solid #e2e8f0;margin:0 0 16px;">
                            <p style="margin:0;font-size:11px;line-height:1.65;color:#94a3b8;">
                                Email ini dikirim otomatis oleh Sistem Informasi Reservasi Ruangan FEBI UIN MY BSK.
                                Mohon tidak membalas email ini.
                            </p>
                            <p style="margin:8px 0 0;font-size:11px;color:#94a3b8;">&copy; {{ date('Y') }} FEBI UIN MY BSK</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
