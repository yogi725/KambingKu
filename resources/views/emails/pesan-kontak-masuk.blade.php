<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kontak Baru - KambingKu</title>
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
                            <p style="margin: 6px 0 0 0; color: #a7f3d0; font-size: 13px; font-weight: 500;">Notifikasi Pesan Kontak Baru untuk Administrator</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px;">
                            <h2 style="margin: 0 0 12px 0; color: #112d20; font-size: 18px; font-weight: 700;">Ada Pesan Baru dari Pengunjung Website</h2>
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #4b5563;">
                                Seseorang baru saja mengirimkan pertanyaan atau pesan melalui formulir kontak <strong>KambingKu</strong> dengan detail berikut:
                            </p>

                            <!-- Detail Pengirim -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 20px;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="4" border="0" style="font-size: 13px;">
                                            <tr>
                                                <td style="color: #64748b; width: 130px; font-weight: 600;">Nama Lengkap</td>
                                                <td style="color: #0f172a; font-weight: 700;">: {{ $pesanKontak->nama }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748b; font-weight: 600;">Email</td>
                                                <td style="color: #0f172a;">: <a href="mailto:{{ $pesanKontak->email }}" style="color: #1e6642; text-decoration: none; font-weight: 600;">{{ $pesanKontak->email }}</a></td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748b; font-weight: 600;">No. WhatsApp/HP</td>
                                                <td style="color: #0f172a;">: {{ $pesanKontak->telepon ?: '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748b; font-weight: 600;">Kategori</td>
                                                <td style="color: #15803d; font-weight: 700;">: {{ $pesanKontak->kategori }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color: #64748b; font-weight: 600;">Waktu Kirim</td>
                                                <td style="color: #475569;">: {{ $pesanKontak->created_at?->locale('id')->translatedFormat('d F Y, H:i') }} WIB</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Isi Pesan -->
                            <div style="background-color: #f0fdf4; border-left: 4px solid #1e6642; border-radius: 8px; padding: 16px 18px; margin-bottom: 24px;">
                                <div style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #166534; letter-spacing: 0.8px; margin-bottom: 8px;">ISI PESAN</div>
                                <p style="margin: 0; font-size: 14px; line-height: 1.65; color: #1f2937; white-space: pre-line;">{{ $pesanKontak->pesan }}</p>
                            </div>

                            <!-- Action Button -->
                            <div style="text-align: center; margin-top: 26px;">
                                <a href="{{ route('admin.pesan') }}" style="display: inline-block; background-color: #1e6642; color: #ffffff; font-size: 14px; font-weight: 700; text-decoration: none; padding: 12px 26px; border-radius: 12px;">
                                    Buka &amp; Balas di Panel Admin
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 20px 32px; border-top: 1px solid #e5e7eb; text-align: center;">
                            <p style="margin: 0; font-size: 12px; color: #9ca3af; line-height: 1.5;">
                                &copy; {{ date('Y') }} KambingKu. Anda juga dapat membalas langsung email ini (Reply-To diarahkan ke email pengirim).
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
