<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>🎄 Konfirmasi Pemesanan — Christmas Movie Night</title>
</head>

<body
    style="font-family: 'Poppins', sans-serif; background: linear-gradient(180deg, #4b0000, #7b0000, #b00000); color: #fff; padding: 20px;">

    <table width="100%" cellpadding="0" cellspacing="0"
        style="max-width: 600px; margin: auto; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,215,0,0.3); border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
        <tr>
            <td align="center" style="padding: 30px 20px;">
                <h1 style="color: #ffd700; font-size: 24px; margin-bottom: 8px;">🎄 Christmas Movie Night 🎬</h1>
                <p style="font-size: 14px; color: #ffe5b4;">Terima kasih telah memesan kursi Anda!</p>
            </td>
        </tr>

        <tr>
            <td
                style="background: rgba(255,255,255,0.08); padding: 20px 30px; border-top: 1px solid rgba(255,215,0,0.2); border-bottom: 1px solid rgba(255,215,0,0.2);">
                <p style="font-size: 16px; margin-bottom: 10px;">Halo,</p>
                <p style="font-size: 14px; line-height: 1.6;">
                    Anda baru saja memesan kursi untuk acara <strong style="color: #ffdd66;">Christmas Movie
                        Night</strong> kami.
                    Berikut detail kursi Anda:
                </p>
                <p style="font-size: 18px; margin: 12px 0; font-weight: bold; color: #ffd700;">
                    🎟️ Kursi: {{ implode(', ', $pemesanan->kursi) }}
                </p>
                <p style="font-size: 14px;">Silakan konfirmasi pemesanan Anda dalam waktu <strong>5 menit</strong>
                    dengan menekan tombol di bawah ini:</p>

                <div style="text-align: center; margin: 25px 0;">
                    <a href="{{ route('pemesanan.konfirmasi', $pemesanan->konfirmasi_token) }}"
                        style="background: linear-gradient(to right, #ffd700, #ff4444); color: #300000; font-weight: bold; padding: 12px 24px; border-radius: 30px; text-decoration: none; display: inline-block; box-shadow: 0 0 10px rgba(255,215,0,0.5);">
                        Konfirmasi Pemesanan
                    </a>
                </div>

                <p style="font-size: 13px; color: #ffcccc;">
                    Jika tidak dikonfirmasi dalam waktu 5 menit, kursi Anda akan otomatis dibatalkan.
                </p>
            </td>
        </tr>

        <tr>
            <td align="center" style="padding: 20px; font-size: 13px; color: #ffdddd;">
                Terima kasih telah menjadi bagian dari malam penuh sukacita kami! 🎅✨<br>
                <span style="color: #ffd700;">BioskopKu</span> — Christmas Movie Night 2025
            </td>
        </tr>
    </table>

</body>

</html>
