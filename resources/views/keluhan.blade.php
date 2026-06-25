<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keluhan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { margin: 0; background: #f6f6f6; }
        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 260px;
            background: #FFE1B3;
            padding: 20px;
        }

        .logo {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 30px;
        }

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

        .menu a.active {
            background: #22c55e;
            color: #fff;
        }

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

        .main {
            flex: 1;
            padding: 25px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .table-box {
            background: #fff;
            padding: 20px;
            border-radius: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        th {
            text-align: left;
            color: #666;
        }

        .btn-icon {
            border: none;
            background: none;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-delete { color: red; }
        .btn-reply { color: green; }
    </style>
</head>
<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">APOTEK KARYA SEHAT</div>

        <div class="menu">
            <a href="{{ url('/dashboard') }}">Dashboard Administrasi</a>
            <a href="{{ url('/inputpengadaan') }}">Input Pengadaan</a>
            <a href="{{ url('/monitoringstok') }}">Monitoring & Pembaruan Stok</a>
            <a href="{{ url('/validasipengiriman') }}">Validasi Status Pengiriman</a>
            <a href="{{ url('/halamanpromo') }}">Halaman Promo</a>
            <a href="{{ url('/keluhan') }}" class="active">Keluhan</a>
        </div>

        <div class="menu-bottom">
            <a href="#">Bantuan</a>
            <a href="{{ route('pengaturanakun') }}" class="menu-item">Pengaturan Akun</a>
            <a href="{{ url('/Keluar') }}" style="color:red">Keluar</a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main">
        <div class="topbar">
            <h1>Keluhan</h1>
            <div>Admin</div>
        </div>

        <div class="table-box">
            <h3>Data Keluhan Pasien</h3>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pasien</th>
                        <th>No HP</th>
                        <th>Isi Keluhan</th>
                        <th>Hapus</th>
                        <th>Balas</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Suprapto Sinaga</td>
                        <td>0893426718</td>
                        <td>Saya sakit kepala dan flu tapi tidak membaik</td>
                        <td>
                            <button class="btn-icon btn-delete">🗑</button>
                        </td>
                        <td>
                            <button class="btn-icon btn-reply">↩</button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Suprapto Sinaga</td>
                        <td>0893426718</td>
                        <td>Saya batuk berdahak tapi tidak lekas membaik</td>
                        <td>
                            <button class="btn-icon btn-delete">🗑</button>
                        </td>
                        <td>
                            <button class="btn-icon btn-reply">↩</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

</div>

</body>
</html>
