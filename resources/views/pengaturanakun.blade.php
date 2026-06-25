<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Akun Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        body { background: #f6f6f6; }

        .layout { display: flex; min-height: 100vh; }

        /* ===== SIDEBAR (SAMA PERSIS) ===== */
        .sidebar { width: 260px; background: #FFE1B3; padding: 20px; }
        .logo { font-weight: 700; font-size: 18px; margin-bottom: 30px; }

        .menu a {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 15px; border-radius: 10px;
            color: #333; text-decoration: none; margin-bottom: 10px;
            background: #fff;
        }

        .menu a.active { background: #22c55e; color: #fff; }

        .menu-bottom { margin-top: 40px; }

        .menu-bottom a {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 15px; border-radius: 25px;
            color: #333; text-decoration: none; margin-bottom: 10px;
            background: #fff;
        }

        .menu-bottom a.keluar { background-color: #fce4e4; color: #a30e0e; }

        /* ===== MAIN ===== */
        .main { flex: 1; padding: 25px; }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        /* ===== CSS LAMA (TIDAK DIUBAH) ===== */
        h2 { margin-bottom: 20px; }

        .card {
            background: #ffe0a3;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-add { background: #28c76f; color: white; }
        .btn-edit { background: #4c7cff; color: white; }
        .btn-delete { background: #ff4d4f; color: white; }

        table {
            width: 100%;
            background: white;
            border-radius: 15px;
            border-collapse: collapse;
            overflow: hidden;
        }

        th, td { padding: 12px; text-align: center; }
        th { background: #f8f8f8; }
        tr:not(:last-child) { border-bottom: 1px solid #eee; }

        input {
            padding: 6px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .aksi-form { display: inline-block; }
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
            <a href="{{ url('/keluhan') }}">Keluhan</a>
        </div>

        <div class="menu-bottom">
            <a href="#">Bantuan</a>
            <a href="{{ route('pengaturanakun') }}" class="active">Pengaturan Akun</a>
            <a href="{{ url('/Keluar') }}" class="keluar">Keluar</a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <div class="topbar">
            <h1>Pengaturan Akun Admin</h1>
            <div>Admin</div>
        </div>

        <!-- ===== KONTEN LAMA (UTUH, TIDAK DIUBAH) ===== -->

        <div class="card">
            <form method="POST" action="{{ route('pengaturanakun.store') }}">
                @csrf
                <input type="text" name="nama_admin" placeholder="Nama Admin" required>
                <input type="email" name="email_admin" placeholder="Email Admin" required>
                <input type="password" name="password_admin" placeholder="Password" required>
                <button class="btn btn-add">+ Tambah Admin</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Admin</th>
                    <th>Email Admin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($admins as $admin)
                <tr>
                    <td>{{ $admin->id_admin }}</td>
                    <td>{{ $admin->nama_admin }}</td>
                    <td>{{ $admin->email_admin }}</td>
                    <td>
                        <form class="aksi-form" method="POST" action="{{ route('pengaturanakun.update', $admin->id_admin) }}">
                            @csrf
                            @method('PUT')
                            <input type="text" name="nama_admin" value="{{ $admin->nama_admin }}" required>
                            <input type="email" name="email_admin" value="{{ $admin->email_admin }}" required>
                            <button class="btn btn-edit">Edit</button>
                        </form>

                        <form class="aksi-form" method="POST" action="{{ route('pengaturanakun.destroy', $admin->id_admin) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete" onclick="return confirm('Yakin hapus admin ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </main>
</div>
</body>
</html>
