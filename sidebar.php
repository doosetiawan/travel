<?php
// Mengambil nama file halaman yang sedang dibuka (misal: admin.php atau paket.php)
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
    .sidebar {
        width: 250px;
        background-color: #003366;
        color: white;
        display: flex;
        flex-direction: column;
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
        background-color: #0056b3; /* Warna saat menu aktif atau disorot */
    }
</style>

<div class="sidebar">
    <h2>Admin Go Travel</h2>
    
     <a href="dashboard.php" class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">Dashboard</a>

    <a href="admin.php" class="<?php echo ($current_page == 'admin.php') ? 'active' : ''; ?>">Data Reservasi</a>
    
    <a href="paket.php" class="<?php echo ($current_page == 'paket.php') ? 'active' : ''; ?>">Paket Tour</a>
    
    <a href="keuangan.php" class="<?php echo ($current_page == 'keuangan.php') ? 'active' : ''; ?>">Laporan Keuangan</a>
    
      <a href="laporan.php" class="<?php echo ($current_page == 'laporan.php') ? 'active' : ''; ?>">Laporan Bulanan</a>
    
    <!-- <a href="pengaturan.php" class="<?php echo ($current_page == 'pengaturan.php') ? 'active' : ''; ?>">Pengaturan</a>
    
    <a href="logout.php" style="margin-top: auto;">Logout</a> -->
</div>