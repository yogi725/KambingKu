<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balasan Tim KambingKu</title>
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
                            <p style="margin: 6px 0 0 0; color: #a7f3d0; font-size: 13px; font-weight: 500;">Balasan Resmi dari Tim KambingKu</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px;">
                            <h2 style="margin: 0 0 12px 0; color: #112d20; font-size: 19px; font-weight: 700;">Halo, {{ $pesanKontak->nama }}!</h2>
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #4b5563;">
                                Terima kasih telah menghubungi tim <strong>KambingKu</strong> mengenai topik <strong>{{ $pesanKontak->kategori }}</strong>. Berikut adalah tanggapan dari tim kami:
                            </p>

                            <!-- Balasan Admin -->
                            <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-left: 4px solid #1e6642; border-radius: 10px; padding: 18px 20px; margin-bottom: 24px;">
                                <div style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #15803d; letter-spacing: 0.8px; margin-bottom: 8px;">BALASAN TIM KAMBINGKU</div>
                                <p style="margin: 0; font-size: 14px; line-height: 1.7; color: #14532d; white-space: pre-line;">{{ $pesanKontak->balasan }}</p>
                            </div>

                            <!-- Pesan Asli Pengirim -->
                            <div style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 14px 18px;">
                                <div style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #6b7280; letter-spacing: 0.8px; margin-bottom: 6px;">PESAN ANDA SEBELUMNYA</div>
                                <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #4b5563; white-space: pre-line;">{{ $pesanKontak->pesan }}</p>
                            </div>

                            <p style="margin: 22px 0 0 0; font-size: 13px; line-height: 1.6; color: #6b7280;">
                                Jika ada pertanyaan lanjutan, Anda dapat membalas melalui halaman kontak website kami atau menghubungi WhatsApp resmi kami di <strong>+62 896-0692-5384</strong>.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 20px 32px; border-top: 1px solid #e5e7eb; text-align: center;">
                            <p style="margin: 0; font-size: 12px; color: #9ca3af; line-height: 1.5;">
                                &copy; {{ date('Y') }} KambingKu. Sistem Informasi Peternakan Kambing.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
