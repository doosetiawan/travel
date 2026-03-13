<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi - Go Travel</title>
    <style>
        /* CSS untuk tampilan web */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
            color: #333;
        }
        header {
            background-color: #0056b3;
            color: white;
            text-align: center;
            padding: 3rem 1rem;
        }
        header h1 {
            margin: 0;
            font-size: 2.5rem;
        }
        header p {
            margin: 10px 0 0;
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .container {
            max-width: 700px;
            margin: -2rem auto 2rem;
            padding: 0 1rem;
            position: relative;
        }
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            padding: 2.5rem;
        }
        h2 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 2rem;
            color: #0056b3;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #444;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            font-family: inherit;
            transition: border-color 0.3s ease;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #0056b3;
        }
        button {
            background-color: #25d366; /* Warna khas WhatsApp */
            color: white;
            border: none;
            padding: 15px 20px;
            font-size: 1.1rem;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }
        button:hover {
            background-color: #128c7e;
        }
        footer {
            text-align: center;
            padding: 2rem;
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<header>
    <h1>Go Travel</h1>
    <p>Jelajahi destinasi impian dan pengalaman outbound terbaik bersama kami</p>
</header>

<div class="container">
    <div class="card">
        <h2>Formulir Reservasi</h2>
        <form id="reservationForm" onsubmit="submitToWhatsApp(event)">
            
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" required placeholder="Masukkan nama Anda">
            </div>

            <div class="form-group">
                <label for="paket">Pilihan Paket</label>
                <select id="paket" required>
                    <option value="">-- Pilih Paket Perjalanan / Outbound --</option>
                    <option value="City Tour">City Tour</option>
                    <option value="Outbound & Team Building">Outbound & Team Building</option>
                    <option value="Wisata Alam">Wisata Alam</option>
                    <option value="Custom Trip">Custom Trip / Menyesuaikan</option>
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal">Rencana Tanggal Keberangkatan</label>
                <input type="date" id="tanggal" required>
            </div>

            <div class="form-group">
                <label for="peserta">Jumlah Peserta</label>
                <input type="number" id="peserta" required min="1" placeholder="Contoh: 10">
            </div>

            <div class="form-group">
                <label for="catatan">Catatan Tambahan (Opsional)</label>
                <textarea id="catatan" rows="4" placeholder="Apakah ada permintaan khusus atau detail penjemputan?"></textarea>
            </div>

            <button type="submit">Pesan Sekarang via WhatsApp</button>
        </form>
    </div>
</div>

<footer>
    <p>&copy; 2026 PT. Go Travel</p>
</footer>

<script>
    // Javascript untuk memproses data form dan mengirimnya ke WhatsApp
    function submitToWhatsApp(event) {
        event.preventDefault(); // Mencegah halaman termuat ulang

        // Mengambil data dari inputan form
        const nama = document.getElementById('nama').value;
        const paket = document.getElementById('paket').value;
        const tanggal = document.getElementById('tanggal').value;
        const peserta = document.getElementById('peserta').value;
        const catatan = document.getElementById('catatan').value;

        // Format nomor WhatsApp dengan kode negara 62
        const noWA = "6285156781974";

        // Merangkai teks pesan yang akan dikirim
        let pesan = `Halo admin Teman Jalan Tour & Travel, saya ingin menanyakan reservasi dengan detail berikut:\n\n`;
        pesan += `*Nama:* ${nama}\n`;
        pesan += `*Pilihan Paket:* ${paket}\n`;
        pesan += `*Tanggal:* ${tanggal}\n`;
        pesan += `*Jumlah Peserta:* ${peserta} Orang\n`;
        
        if (catatan) {
            pesan += `*Catatan Tambahan:* ${catatan}\n`;
        }
        
        pesan += `\nMohon informasi ketersediaan dan harganya. Terima kasih!`;

        // Membuat tautan WhatsApp Web/App
        const waURL = `https://wa.me/${noWA}?text=${encodeURIComponent(pesan)}`;

        // Membuka tab baru yang mengarah ke WhatsApp
        window.open(waURL, '_blank');
    }
</script>

</body>
</html>