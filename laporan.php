<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Bulanan - Admin Go Travel</title>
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
            margin-bottom: 2rem;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }

        /* -- Tombol Cetak -- */
        .btn-export {
            background-color: #0056b3;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-export:hover { background-color: #004080; }

        /* -- Area Filter -- */
        .filter-section {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .filter-section label {
            font-weight: bold;
            color: #555;
        }
        .filter-section select {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }
        .btn-filter {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 9px 20px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-filter:hover { background-color: #218838; }

        /* -- CSS Kartu Ringkasan -- */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .card-stat {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .card-stat h3 {
            margin: 0 0 10px 0;
            font-size: 0.95rem;
            color: #666;
            font-weight: normal;
        }
        .card-stat .amount {
            font-size: 1.6rem;
            font-weight: bold;
            color: #333;
            margin: 0;
        }
        .border-blue { border-left: 5px solid #0056b3; }
        .border-green { border-left: 5px solid #28a745; }
        .border-red { border-left: 5px solid #dc3545; }
        .border-purple { border-left: 5px solid #6f42c1; }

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
        .text-bold { font-weight: bold; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <h1>Laporan Bulanan</h1>
            <button class="btn-export">Unduh Laporan (PDF)</button>
        </div>

        <div class="filter-section">
            <label for="bulan">Pilih Bulan:</label>
            <select id="bulan">
                <option value="01">Januari</option>
                <option value="02">Februari</option>
                <option value="03" selected>Maret</option>
                <option value="04">April</option>
                </select>

            <label for="tahun">Tahun:</label>
            <select id="tahun">
                <option value="2025">2025</option>
                <option value="2026" selected>2026</option>
            </select>

            <button class="btn-filter">Tampilkan Data</button>
        </div>

        <div class="summary-cards">
            <div class="card-stat border-purple">
                <h3>Total Reservasi Sukses</h3>
                <p class="amount">42 Trip</p>
            </div>
            <div class="card-stat border-green">
                <h3>Total Pemasukan</h3>
                <p class="amount">Rp 45.500.000</p>
            </div>
            <div class="card-stat border-red">
                <h3>Total Pengeluaran</h3>
                <p class="amount">Rp 12.300.000</p>
            </div>
            <div class="card-stat border-blue">
                <h3>Laba Bersih</h3>
                <p class="amount">Rp 33.200.000</p>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jml Reservasi</th>
                        <th>Pemasukan</th>
                        <th>Pengeluaran</th>
                        <th>Saldo Harian</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>12 Mar 2026</td>
                        <td>2</td>
                        <td class="text-green">Rp 4.500.000</td>
                        <td class="text-red">Rp 450.000</td>
                        <td class="text-bold">Rp 4.050.000</td>
                    </tr>
                    <tr>
                        <td>11 Mar 2026</td>
                        <td>1</td>
                        <td class="text-green">Rp 500.000</td>
                        <td class="text-red">Rp 850.000</td>
                        <td class="text-bold" style="color: #dc3545;">- Rp 350.000</td>
                    </tr>
                    <tr>
                        <td>10 Mar 2026</td>
                        <td>3</td>
                        <td class="text-green">Rp 7.450.000</td>
                        <td class="text-red">Rp 0</td>
                        <td class="text-bold">Rp 7.450.000</td>
                    </tr>
                    <tr style="background-color: #f8f9fa; font-weight: bold;">
                        <td>TOTAL</td>
                        <td>6</td>
                        <td class="text-green">Rp 12.450.000</td>
                        <td class="text-red">Rp 1.300.000</td>
                        <td class="text-bold">Rp 11.150.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>