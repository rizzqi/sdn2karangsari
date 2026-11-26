<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balasan Pesan</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9;padding:40px 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.06);">

                    <!-- Header -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#0ea5e9,#2563eb);padding:32px 40px;text-align:center;">
                            <h1 style="color:#ffffff;font-size:22px;margin:0;font-weight:700;">SDN 2 Karangsari</h1>
                            <p style="color:rgba(255,255,255,0.8);font-size:13px;margin:6px 0 0;">Balasan Pesan</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:36px 40px;">
                            <p style="color:#374151;font-size:15px;margin:0 0 20px;">Halo <strong>{{ $contactMessage->name }}</strong>,</p>
                            <p style="color:#6b7280;font-size:14px;line-height:1.7;margin:0 0 24px;">Berikut adalah balasan dari pesan Anda yang berjudul:</p>

                            <!-- Original Message Box -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
                                <tr>
                                    <td style="background-color:#f8fafc;border-left:4px solid #0ea5e9;padding:16px 20px;border-radius:0 8px 8px 0;">
                                        <p style="color:#94a3b8;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;margin:0 0 4px;">Subjek</p>
                                        <p style="color:#1e293b;font-size:14px;font-weight:600;margin:0 0 12px;">{{ $contactMessage->subject ?? 'Tanpa Subjek' }}</p>
                                        <p style="color:#94a3b8;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;margin:0 0 4px;">Pesan Anda</p>
                                        <p style="color:#64748b;font-size:13px;line-height:1.6;margin:0;">{{ $contactMessage->message }}</p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Reply Box -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
                                <tr>
                                    <td style="background-color:#eff6ff;border-left:4px solid #2563eb;padding:16px 20px;border-radius:0 8px 8px 0;">
                                        <p style="color:#3b82f6;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;margin:0 0 8px;">Balasan</p>
                                        <p style="color:#1e293b;font-size:14px;line-height:1.7;margin:0;white-space:pre-wrap;">{{ $contactMessage->reply }}</p>
                                    </td>
                                </tr>
                            </table>

                            <p style="color:#94a3b8;font-size:12px;margin:0;text-align:center;">Email ini dikirim secara otomatis dari website SDN 2 Karangsari</p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#f8fafc;padding:20px 40px;text-align:center;border-top:1px solid #e2e8f0;">
                            <p style="color:#94a3b8;font-size:11px;margin:0;">&copy; {{ date('Y') }} SDN 2 Karangsari. All rights reserved.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
