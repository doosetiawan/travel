<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Go Travel</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        /* -- CSS Kartu Ringkasan Atas -- */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .card-stat {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .card-stat h3 {
            margin: 0 0 10px 0;
            font-size: 0.95rem;
            color: #666;
            font-weight: normal;
        }
        .card-stat .amount {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
            margin: 0;
        }
        .c-blue { border-left: 5px solid #0056b3; }
        .c-green { border-left: 5px solid #28a745; }
        .c-orange { border-left: 5px solid #fd7e14; }
        .c-purple { border-left: 5px solid #6f42c1; }

        /* -- CSS Area Grafik -- */
        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .chart-box {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .chart-box h2 {
            margin-top: 0;
            font-size: 1.2rem;
            color: #333;
            margin-bottom: 1rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        /* Responsive Canvas */
        canvas {
            max-width: 100%;
        }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <div>
                <h1>Dashboard Utama</h1>
                <p style="margin: 5px 0 0; color: #666;">Ringkasan performa bisnis Go Travel Anda.</p>
            </div>
        </div>

        <div class="summary-cards">
            <div class="card-stat c-blue">
                <h3>Total Reservasi Bulan Ini</h3>
                <p class="amount">45 <span style="font-size: 1rem; color: #666; font-weight: normal;">Trip</span></p>
            </div>
            <div class="card-stat c-green">
                <h3>Pendapatan Bulan Ini</h3>
                <p class="amount">Rp 45,5 Jt</p>
            </div>
            <div class="card-stat c-orange">
                <h3>Reservasi Baru (Pending)</h3>
                <p class="amount">8 <span style="font-size: 1rem; color: #666; font-weight: normal;">Antrean</span></p>
            </div>
            <div class="card-stat c-purple">
                <h3>Total Paket Aktif</h3>
                <p class="amount">5 <span style="font-size: 1rem; color: #666; font-weight: normal;">Paket</span></p>
            </div>
        </div>

        <div class="charts-container">
            <div class="chart-box">
                <h2>Laporan Keuangan (6 Bulan Terakhir)</h2>
                <canvas id="financeChart"></canvas>
            </div>

            <div class="chart-box">
                <h2>Popularitas Paket Tour (Bulan Ini)</h2>
                <div style="max-height: 300px; display: flex; justify-content: center;">
                    <canvas id="tripChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        // 1. GRAFIK KEUANGAN (Bar Chart / Diagram Batang Berdampingan)
        const ctxFinance = document.getElementById('financeChart').getContext('2d');
        const financeChart = new Chart(ctxFinance, {
            type: 'bar', // Tipe grafik: batang
            data: {
                labels: ['Okt', 'Nov', 'Des', 'Jan', 'Feb', 'Mar'], // Label bawah (Bulan)
                datasets: [
                    {
                        label: 'Uang Masuk (Rp)',
                        data: [15000000, 22000000, 35000000, 28000000, 31000000, 12450000],
                        backgroundColor: 'rgba(40, 167, 69, 0.8)', // Hijau transparan
                        borderColor: '#28a745',
                        borderWidth: 1,
                        borderRadius: 4
                    },
                    {
                        label: 'Uang Keluar (Rp)',
                        data: [5000000, 8000000, 12000000, 9000000, 10000000, 3200000],
                        backgroundColor: 'rgba(220, 53, 69, 0.8)', // Merah transparan
                        borderColor: '#dc3545',
                        borderWidth: 1,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // 2. GRAFIK POPULARITAS TRIP (Doughnut Chart / Diagram Donat)
        const ctxTrip = document.getElementById('tripChart').getContext('2d');
        const tripChart = new Chart(ctxTrip, {
            type: 'doughnut', // Tipe grafik: donat melingkar
            data: {
                labels: ['City Tour', 'Wisata Alam', 'Outbound', 'Custom Trip'],
                datasets: [{
                    label: 'Jumlah Trip',
                    data: [15, 20, 8, 2], // Angka jumlah pemesanan per paket
                    backgroundColor: [
                        '#0056b3', // Biru
                        '#28a745', // Hijau
                        '#fd7e14', // Oranye
                        '#6f42c1'  // Ungu
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // Membiarkan grafik menyesuaikan tinggi div pembungkusnya
                plugins: {
                    legend: { position: 'right' } // Posisi keterangan warna ada di kanan
                }
            }
        });
    </script>

</body>
</html>