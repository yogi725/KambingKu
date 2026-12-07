<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP Pendaftaran Akun - KambingKu</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f7f4; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f7f4; padding: 40px 15px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" max-width="560" cellspacing="0" cellpadding="0" border="0" style="max-width: 560px; background-color: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid #e2ebe1;">
                    
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #112d20 0%, #1e6642 100%); padding: 32px 24px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 26px; font-weight: 800; letter-spacing: -0.5px;">KambingKu</h1>
                            <p style="margin: 6px 0 0 0; color: #a7f3d0; font-size: 13px; font-weight: 500;">Sistem Informasi Manajemen Peternakan Kambing</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 36px 32px;">
                            <h2 style="margin: 0 0 14px 0; color: #112d20; font-size: 20px; font-weight: 700;">Halo, {{ $name }}!</h2>
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #4b5563;">
                                Terima kasih telah mendaftar di <strong>KambingKu</strong>. Gunakan kode verifikasi (OTP) 6 digit di bawah ini untuk mengonfirmasi email Anda dan melanjutkan ke pembuatan kata sandi:
                            </p>

                            <!-- OTP Box -->
                            <div style="background-color: #f0fdf4; border: 2px dashed #16a34a; border-radius: 14px; padding: 22px; text-align: center; margin: 26px 0;">
                                <div style="font-size: 11px; text-transform: uppercase; font-weight: 700; color: #15803d; letter-spacing: 1.5px; margin-bottom: 8px;">KODE VERIFIKASI OTP</div>
                                <div style="font-size: 38px; font-weight: 800; letter-spacing: 10px; color: #14532d; font-family: 'Courier New', Courier, monospace; line-height: 1;">
                                    {{ $otp }}
                                </div>
                                <div style="margin-top: 10px; font-size: 12px; color: #166534; font-weight: 600;">
                                    ⏱️ Berlaku selama 15 menit
                                </div>
                            </div>

                            <!-- Instructions & Warnings -->
                            <div style="background-color: #fffbeb; border-left: 4px solid #f59e0b; padding: 14px 16px; border-radius: 8px; margin: 24px 0;">
                                <p style="margin: 0; font-size: 12px; line-height: 1.5; color: #92400e;">
                                    <strong>PENTING:</strong> Jangan berikan kode OTP ini kepada siapa pun. Kode ini digunakan untuk memvalidasi pendaftaran akun peternak Anda.
                                </p>
                            </div>

                            <p style="margin: 0 0 10px 0; font-size: 13px; line-height: 1.6; color: #6b7280;">
                                Jika Anda tidak pernah merasa mendaftarkan email ini di KambingKu, abaikan email ini dan tidak ada akun yang akan dibuat.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 24px 32px; border-top: 1px solid #e5e7eb; text-align: center;">
                            <p style="margin: 0; font-size: 12px; color: #9ca3af; line-height: 1.5;">
                                &copy; 2026 KambingKu. Seluruh hak cipta dilindungi.<br>
                                Email ini dikirim secara otomatis oleh sistem, mohon tidak membalas email ini.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
