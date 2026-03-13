<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - Admin Go Travel</title>
    <style>
        /* CSS Utama Dashboard Admin */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
            display: flex;
            height: 100vh;
        }
        
        /* -- CSS Sidebar -- */
        .sidebar {
            width: 250px;
            background-color: #003366;
            color: white;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
        .sidebar h2 {
            text-align: center;
            padding: 1.5rem 1rem;
            margin: 0;
            background-color: #002244;
            font-size: 1.2rem;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 1rem 1.5rem;
            display: block;
            border-bottom: 1px solid #004080;
            transition: background 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #0056b3;
        }

        /* -- CSS Konten Utama -- */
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

        /* -- Grup Tombol Aksi -- */
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        .btn-action {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.3s;
        }
        .btn-action:hover { opacity: 0.8; }
        .btn-in { background-color: #28a745; }
        .btn-out { background-color: #dc3545; }
        .btn-export { background-color: #0056b3; }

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

        /* -- CSS Kartu Ringkasan Keuangan -- */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .card-stat {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .card-stat.in { border-left: 5px solid #28a745; }
        .card-stat.out { border-left: 5px solid #dc3545; }
        .card-stat.saldo { border-left: 5px solid #0056b3; }
        
        .card-stat h3 {
            margin: 0 0 10px 0;
            font-size: 1rem;
            color: #666;
            font-weight: normal;
        }
        .card-stat .amount {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
            margin: 0;
        }

        /* -- CSS Tabel Data -- */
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
        tr:hover { background-color: #f1f5f9; }
        
        .text-green { color: #28a745; font-weight: bold; }
        .text-red { color: #dc3545; font-weight: bold; }

        .badge {
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.85rem;
            background-color: #e2e8f0;
            color: #475569;
        }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <h1>Buku Kas / Keuangan</h1>
            
            <div class="action-buttons">
                <button class="btn-action btn-in">+ Tambah Uang Masuk</button>
                <button class="btn-action btn-out">- Tambah Uang Keluar</button>
                <button class="btn-action btn-export">Cetak (PDF)</button>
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

            <button class="btn-filter">Tampilkan Data</button>
        </div>

        <div class="summary-cards">
            <div class="card-stat in">
                <h3>Total Pemasukan</h3>
                <p class="amount">Rp 12.450.000</p>
            </div>
            <div class="card-stat out">
                <h3>Total Pengeluaran</h3>
                <p class="amount">Rp 3.200.000</p>
            </div>
            <div class="card-stat saldo">
                <h3>Saldo Bersih</h3>
                <p class="amount">Rp 9.250.000</p>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan / Deskripsi</th>
                        <th>Kategori</th>
                        <th>Metode</th>
                        <th>Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>12 Mar 2026</td>
                        <td>Pelunasan Reservasi #RES-045 (Budi Santoso)</td>
                        <td><span class="badge">Paket Tour</span></td>
                        <td>Transfer BCA</td>
                        <td class="text-green">+ Rp 4.500.000</td>
                    </tr>
                    
                    <tr>
                        <td>12 Mar 2026</td>
                        <td>Bensin & E-Toll Hiace (Trip #RES-045)</td>
                        <td><span class="badge">Operasional Trip</span></td>
                        <td>Tunai</td>
                        <td class="text-red">- Rp 450.000</td>
                    </tr>

                    <tr>
                        <td>11 Mar 2026</td>
                        <td>Pembayaran Tiket Masuk Wisata Alam</td>
                        <td><span class="badge">Tiket Wisata</span></td>
                        <td>Tunai</td>
                        <td class="text-red">- Rp 850.000</td>
                    </tr>

                    <tr>
                        <td>10 Mar 2026</td>
                        <td>DP Reservasi #RES-046 (PT. Maju Mundur)</td>
                        <td><span class="badge">Paket Tour</span></td>
                        <td>Transfer Mandiri</td>
                        <td class="text-green">+ Rp 7.450.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function toggleFilter() {
            const tipeFilter = document.getElementById('tipe-filter').value;
            const rentangDiv = document.getElementById('filter-rentang');
            const labelMulai = document.getElementById('label-tanggal-mulai');

            if (tipeFilter === 'rentang') {
                // Munculkan kolom kedua, ubah teks label pertama
                rentangDiv.classList.remove('hidden');
                labelMulai.innerText = 'Dari Tanggal:';
            } else {
                // Sembunyikan kolom kedua, kembalikan teks label pertama
                rentangDiv.classList.add('hidden');
                labelMulai.innerText = 'Pilih Tanggal:';
            }
        }
    </script>

</body>
</html>