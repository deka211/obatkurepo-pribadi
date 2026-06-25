<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { margin: 0; background: #f6f6f6; }
        .layout { display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: #FFE1B3;
            padding: 20px;
        }
        .logo { font-weight: 700; font-size: 18px; margin-bottom: 30px; }
        .menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border-radius: 10px;
            color: #333;
            text-decoration: none;
            margin-bottom: 10px;
            background: #fff;
        }
        .menu a.active { background: #22c55e; color: #fff; }
        .menu-bottom { margin-top: 40px; }

        .menu-bottom a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 15px;
        border-radius: 25px; 
        color: #333;
        text-decoration: none;
        margin-bottom: 10px;
        background: #fff; 
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); 
        font-weight: 500;
        transition: background-color 0.2s;
    }
        .menu-bottom a.keluar {
        background-color: #fce4e4;
        color: #a30e0e;
        font-weight: 600;
        border: 1px solid #fce4e4; 
        box-shadow: 0 3px 6px rgba(163, 14, 14, 0.2); 
    }

        .menu-bottom a.keluar:hover {
        background-color: #f8d4d4; 
    }
    
        .menu-bottom a.keluar svg {
        stroke: #a30e0e;
    }

        /* MAIN */
        .main { flex: 1; padding: 25px; }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .card {
            padding: 20px;
            border-radius: 20px;
            color: #000;
            background: #fff;
        }
        .card.blue { background: linear-gradient(135deg,#8da2fb,#b4c0ff); }
        .card.orange { background: linear-gradient(135deg,#ffd6a5,#ffb703); }
        .card.red { background: linear-gradient(135deg,#ff8fa3,#ff5d8f); }
        .card.yellow { background: linear-gradient(135deg,#fff3b0,#ffd166); }
        .card h2 { margin: 5px 0 0; }

        .content { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-top: 25px; }

        .table-box, .activity-box {
            background: #fff;
            padding: 20px;
            border-radius: 20px;
        }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; font-size: 14px; }
        th { text-align: left; color: #666; }

        .activity-item { font-size: 14px; padding: 8px 0; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
<div class="layout">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">APOTEK KARYA SEHAT</div>
        <div class="menu">
            <a href="#" class="active">Dashboard Administrasi</a>
            <a href="{{ url('/inputpengadaan') }}">Input Pengadaan</a>
            <a href="{{ url('/monitoringstok') }}">Monitoring & Pembaruan Stok</a>
            <a href="{{ url('/validasipengiriman') }}">Validasi Status Pengiriman</a>
            <a href="{{ url('/halamanpromo') }}">Halaman Promo</a>
            <a href="{{ url('/keluhan') }}">Keluhan</a>
             <a href="{{ route('transactions.checkout') }}">Pembayaran</a>
        </div>
        <div class="menu-bottom">
            <a href="#">Bantuan</a>
            <a href="{{ route('pengaturanakun') }}" class="menu-item">Pengaturan Akun</a>
            <a href="{{ url('/Keluar') }}" style="color:red">Keluar</a> 
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">
        <div class="topbar">
            <h1>Dashboard Administrasi</h1>
            <div>Admin Apoteker</div>
        </div>

        <!-- CARDS -->
        <div class="cards">
            <div class="card blue">
                <p>Stock Obat Tersedia</p>
                <h2>125</h2>
            </div>
            <div class="card orange">
                <p>Obat Masuk</p>
                <h2>15</h2>
            </div>
            <div class="card red">
                <p>Obat Terjual</p>
                <h2>21</h2>
            </div>
            <div class="card yellow">
                <p>Obat Kadaluarsa</p>
                <h2>125</h2>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="content">
            <div class="table-box">
                <h3>Keluhan Terbaru</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pasien</th>
                            <th>No HP</th>
                            <th>Isi Keluhan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Suprapto Sinaga</td>
                            <td>0893426718</td>
                            <td>Saya sakit kepala dan flu tapi tidak membaik...</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Suprapto Sinaga</td>
                            <td>0893426718</td>
                            <td>Saya sakit kepala dan flu tapi tidak membaik...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="activity-box">
                <h3>Aktivitas Terbaru</h3>
                <div class="activity-item">09:23 - Keluhan baru dari pelanggan</div>
                <div class="activity-item">10:11 - Stok Paracetamol diperbarui</div>
                <div class="activity-item">11:25 - Pengiriman Oskadon diterima</div>
            </div>
        </div>
    </main>
</div>
</body>
</html>
