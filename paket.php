<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paket Tour - Admin Go Travel</title>
    <style>
        /* CSS Utama Dashboard Admin (Sama dengan admin.php) */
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
            flex-shrink: 0; /* Mencegah sidebar menyusut */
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
            margin-bottom: 2rem;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }

        /* -- Tombol Tambah -- */
        .btn-add {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-add:hover {
            background-color: #218838;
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
            vertical-align: middle;
        }
        th {
            background-color: #f8f9fa;
            color: #555;
            font-weight: 600;
        }
        tr:hover {
            background-color: #f1f5f9;
        }

        /* Gambar Thumbnail dalam Tabel */
        .thumb-img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            background-color: #dfe6e9;
        }

        /* -- CSS Tombol Aksi Tabel -- */
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            color: white;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
        }
        .btn-edit { background-color: #ffc107; color: #333; }
        .btn-edit:hover { background-color: #e0a800; }
        .btn-delete { background-color: #dc3545; }
        .btn-delete:hover { background-color: #c82333; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <h1>Manajemen Paket Tour</h1>
            <button class="btn-add">+ Tambah Paket Baru</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Paket</th>
                        <th>Deskripsi Singkat</th>
                        <th>Harga (Mulai Dari)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <img src="https://via.placeholder.com/80x60?text=City+Tour" alt="City Tour" class="thumb-img">
                        </td>
                        <td><strong>City Tour Eksklusif</strong></td>
                        <td>Jelajahi keindahan sudut kota, cicipi kuliner lokal terbaik...</td>
                        <td>Rp 250.000 / Pax</td>
                        <td>
                            <button class="btn btn-edit">Edit</button>
                            <button class="btn btn-delete">Hapus</button>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>
                            <img src="https://via.placeholder.com/80x60?text=Alam" alt="Wisata Alam" class="thumb-img">
                        </td>
                        <td><strong>Eksplorasi Alam</strong></td>
                        <td>Nikmati udara segar pegunungan, air terjun tersembunyi...</td>
                        <td>Rp 450.000 / Pax</td>
                        <td>
                            <button class="btn btn-edit">Edit</button>
                            <button class="btn btn-delete">Hapus</button>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <img src="https://via.placeholder.com/80x60?text=Outbound" alt="Outbound" class="thumb-img">
                        </td>
                        <td><strong>Outbound & Team Building</strong></td>
                        <td>Tingkatkan kekompakan tim Anda dengan berbagai permainan...</td>
                        <td>Rp 150.000 / Pax</td>
                        <td>
                            <button class="btn btn-edit">Edit</button>
                            <button class="btn btn-delete">Hapus</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>