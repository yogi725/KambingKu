<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengingat Jadwal Vaksinasi Besok (H-1) - KambingKu</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f7f4; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f7f4; padding: 40px 15px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 580px; background-color: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid #e2ebe1;">
                    
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #112d20 0%, #1e6642 100%); padding: 28px 24px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 24px; font-weight: 800; letter-spacing: -0.5px;">KambingKu</h1>
                            <p style="margin: 6px 0 0 0; color: #a7f3d0; font-size: 13px; font-weight: 500;">Pengingat Jadwal Vaksinasi Ternak (H-1)</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px;">
                            <div style="display: inline-block; background-color: #fef3c7; color: #92400e; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 5px 12px; border-radius: 9999px; margin-bottom: 14px;">
                                Pengingat Besok (H-1)
                            </div>

                            <h2 style="margin: 0 0 12px 0; color: #112d20; font-size: 19px; font-weight: 700;">
                                Halo, {{ $jadwalVaksin->user->name ?? 'Peternak' }}!
                            </h2>
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #4b5563;">
                                Ini adalah pengingat otomatis bahwa <strong>besok</strong> Anda memiliki jadwal pemberian vaksin ternak pada peternakan <strong>{{ $jadwalVaksin->user->nama_peternakan ?? 'KambingKu' }}</strong>:
                            </p>

                            <!-- Detail Jadwal -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-left: 4px solid #1e6642; border-radius: 12px; margin-bottom: 22px;">
                                <tr>
                                    <td style="padding: 18px 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="5" border="0" style="font-size: 13px;">
                                            <tr>
                                                <td style="color: #166534; width: 130px; font-weight: 600;">Nama Vaksin</td>
                                                <td style="color: #112d20; font-weight: 800; font-size: 14px;">: {{ $jadwalVaksin->nama_vaksin }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #166534; font-weight: 600;">Target Kambing</td>
                                                <td style="color: #112d20; font-weight: 700;">
                                                    : @if($jadwalVaksin->ternak)
                                                        {{ $jadwalVaksin->ternak->kode_ternak }}{{ $jadwalVaksin->ternak->jenis_ras ? ' (' . $jadwalVaksin->ternak->jenis_ras . ')' : '' }}
                                                    @else
                                                        Semua Ternak / Vaksinasi Massal
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="color: #166534; font-weight: 600;">Tanggal &amp; Jam</td>
                                                <td style="color: #b45309; font-weight: 700;">
                                                    : {{ \Carbon\Carbon::parse($jadwalVaksin->tanggal_jadwal)->locale('id')->translatedFormat('l, d F Y') }}
                                                    {{ $jadwalVaksin->waktu_jadwal ? '• ' . $jadwalVaksin->waktu_jadwal . ' WIB' : '' }}
                                                </td>
                                            </tr>
                                            @if($jadwalVaksin->dosis_catatan)
                                            <tr>
                                                <td style="color: #166534; font-weight: 600; vertical-align: top;">Dosis / Catatan</td>
                                                <td style="color: #374151;">: {{ $jadwalVaksin->dosis_catatan }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0 0 22px 0; font-size: 13px; line-height: 1.6; color: #4b5563;">
                                Mohon siapkan vaksin, jarum suntik steril, dan kondisi kandang agar pelaksanaan vaksinasi besok berjalan lancar. Setelah selesai, Anda dapat menandai jadwal sebagai <strong>Selesai</strong> di menu Kesehatan.
                            </p>

                            <!-- Action Button -->
                            <div style="text-align: center;">
                                <a href="{{ route('kesehatan.index') }}#jadwal-vaksin" style="display: inline-block; background-color: #1e6642; color: #ffffff; font-size: 14px; font-weight: 700; text-decoration: none; padding: 12px 26px; border-radius: 12px;">
                                    Buka Jadwal Vaksin di KambingKu
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 20px 32px; border-top: 1px solid #e5e7eb; text-align: center;">
                            <p style="margin: 0; font-size: 12px; color: #9ca3af; line-height: 1.5;">
                                &copy; {{ date('Y') }} KambingKu. Pengingat otomatis H-1 dikirim melalui Email &amp; Aplikasi.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
