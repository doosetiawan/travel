<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Go Travel</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
            display: flex;
            height: 100vh;
        }
        
        /* Konten Utama */
        .main-content {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }

        /* -- Area Filter Tanggal -- */
        .filter-section {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        .filter-section label {
            font-weight: bold;
            color: #555;
            font-size: 0.95rem;
        }
        .filter-section input, .filter-section select {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 0.95rem;
        }
        .btn-filter {
            background-color: #ffc107;
            color: #333;
            border: none;
            padding: 9px 20px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-filter:hover { background-color: #e0a800; }
        .hidden { display: none !important; }

        /* Tabel Data */
        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background-color: #f8f9fa;
            color: #555;
            font-weight: 600;
        }
        tr:hover {
            background-color: #f1f5f9;
        }

        /* Label Status & Tombol */
        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .status.baru { background-color: #fff3cd; color: #856404; }
        .status.proses { background-color: #cce5ff; color: #004085; }
        .status.selesai { background-color: #d4edda; color: #155724; }
        
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            color: white;
            text-decoration: none;
        }
        .btn-wa { background-color: #25d366; }
        .btn-wa:hover { background-color: #128c7e; }
        .btn-edit { background-color: #ffc107; color: #333; }
        .btn-delete { background-color: #dc3545; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <div>
                <h1>Daftar Reservasi Masuk</h1>
                <p style="margin: 5px 0 0; color: #666;">Hari ini: <strong id="tanggal-hari-ini"></strong></p>
            </div>
        </div>

        <div class="filter-section">
            <div style="display: flex; gap: 10px; align-items: center;">
                <label for="tipe-filter">Tampilan:</label>
                <select id="tipe-filter" onchange="toggleFilter()">
                    <option value="harian">Harian (1 Tanggal)</option>
                    <option value="rentang">Rentang Waktu</option>
                </select>
            </div>

            <div style="display: flex; gap: 10px; align-items: center;">
                <label id="label-tanggal-mulai" for="tanggal-mulai">Pilih Tanggal:</label>
                <input type="date" id="tanggal-mulai">
            </div>

            <div id="filter-rentang" class="hidden" style="display: flex; gap: 10px; align-items: center;">
                <label for="tanggal-akhir">Sampai:</label>
                <input type="date" id="tanggal-akhir">
            </div>

            <button class="btn-filter">Cari Reservasi</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pemesan</th>
                        <th>Paket</th>
                        <th>Tanggal Trip</th>
                        <th>Peserta</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="data-reservasi">
                    <tr>
                        <td>#RES-001</td>
                        <td>Budi Santoso</td>
                        <td>Outbound & Team Building</td>
                        <td>25 Mar 2026</td>
                        <td>30 Orang</td>
                        <td><span class="status baru">Baru</span></td>
                        <td>
                            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-wa">Hubungi WA</a>
                            <button class="btn btn-delete">Hapus</button>
                        </td>
                    </tr>
                    <tr>
                        <td>#RES-002</td>
                        <td>Siti Aminah</td>
                        <td>City Tour</td>
                        <td>15 Apr 2026</td>
                        <td>4 Orang</td>
                        <td><span class="status proses">Diproses</span></td>
                        <td>
                            <a href="https://wa.me/6289876543210" target="_blank" class="btn btn-wa">Hubungi WA</a>
                            <button class="btn btn-delete">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Menampilkan tanggal hari ini secara otomatis
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('tanggal-hari-ini').innerText = new Date().toLocaleDateString('id-ID', options);

        // Script untuk mengatur kemunculan kolom tanggal kedua (Rentang)
        function toggleFilter() {
            const tipeFilter = document.getElementById('tipe-filter').value;
            const rentangDiv = document.getElementById('filter-rentang');
            const labelMulai = document.getElementById('label-tanggal-mulai');

            if (tipeFilter === 'rentang') {
                rentangDiv.classList.remove('hidden');
                labelMulai.innerText = 'Dari Tanggal:';
            } else {
                rentangDiv.classList.add('hidden');
                labelMulai.innerText = 'Pilih Tanggal:';
            }
        }
    </script>

</body>
</html>