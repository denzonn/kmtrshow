<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tiket Anda — Christmas Movie Night</title>
</head>

<body
    style="margin:0; padding:0; background: linear-gradient(180deg, #4b0000, #7b0000, #b00000); font-family: 'Segoe UI', sans-serif; color:#fff;">
    <div
        style="max-width:600px; margin:40px auto; background:rgba(255,255,255,0.1); border:1px solid rgba(255,215,0,0.3); border-radius:16px; padding:30px; text-align:center; backdrop-filter:blur(6px);">

        <div style="font-size:48px; margin-bottom:10px;">🎄</div>
        <h2 style="color:#FFD700; margin-bottom:8px;">Tiket Anda Siap!</h2>
        <p style="color:#ffdddd; font-size:15px; margin-bottom:20px;">
            Selamat! Pemesanan Anda untuk acara <b>Christmas Movie Night</b> telah dikonfirmasi.
        </p>

        <div style="background:rgba(255,255,255,0.1); padding:15px; border-radius:10px; margin-bottom:20px;">
            <p style="margin:6px 0;"><b>🎬 Film:</b> KMTR Show</p>
            <p style="margin:6px 0;"><b>💺 Kursi:</b> {{ implode(', ', $pemesanan->kursi) }}</p>
            <p style="margin:6px 0;"><b>📧 Email:</b> {{ $pemesanan->email }}</p>
        </div>

        <p style="margin:15px 0; font-size:15px;">Tunjukkan QR berikut saat memasuki area studio:</p>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ urlencode($qrUrl) }}" alt="QR Ticket"
            style="border-radius:12px; border:3px solid #FFD700;">

        <p style="margin:20px 0;">Atau klik link di bawah untuk membuka tiket Anda:</p>
        <a href="{{ $qrUrl }}"
            style="background:linear-gradient(to right, #FFD700, #ff4d4d); color:#4b0000; padding:10px 18px; border-radius:8px; font-weight:bold; text-decoration:none; display:inline-block;">
            🎫 Lihat Tiket Anda
        </a>

        <hr style="margin:30px 0; border:0; border-top:1px solid rgba(255,215,0,0.3);">
        <p style="font-size:14px; color:#ffcccc;">Terima kasih telah menjadi bagian dari <b>Christmas Movie Night</b>!
            🎅✨</p>
        <p style="font-size:13px; color:#ffbbbb;">— Tim BioskopKu 🎬</p>
    </div>
</body>

</html>
