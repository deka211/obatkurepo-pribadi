<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Promo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { margin: 0; background: #f6f6f6; }
        .layout { display: flex; min-height: 100vh; }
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
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border-radius: 25px;
            color: #333;
            text-decoration: none;
            margin-bottom: 10px;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .main { flex: 1; padding: 25px; }
        .form-box {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            max-width: 900px;
        }
        .upload-box {
            border: 2px dashed #f59e0b;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            color: #f59e0b;
            margin-bottom: 20px;
        }
        label { font-size: 13px; color: #666; }
        input, textarea, select {
            width: 100%;
            padding: 10px 15px;
            border-radius: 10px;
            border: 1px solid #f59e0b;
            margin-bottom: 15px;
        }
        textarea { min-height: 80px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btns { display: flex; gap: 15px; margin-top: 20px; }
        .btn-primary { background: #f59e0b; color: #fff; padding: 12px 25px; border-radius: 12px; border: none; }
        .btn-secondary { background: #fff; border: 1px solid #333; padding: 12px 25px; border-radius: 12px; }
        .btn-danger { background: #fff; border: 1px solid red; color: red; padding: 12px 25px; border-radius: 12px; }
    </style>
</head>
<body>

<div class="layout">
    <aside class="sidebar">
        <div class="logo">APOTEK KARYA SEHAT</div>
        <div class="menu">
            <a href="{{ url('/dashboard') }}">Dashboard Administrasi</a>
            <a href="{{ url('/inputpengadaan') }}">Input Pengadaan</a>
            <a href="{{ url('/monitoringstok') }}">Monitoring & Pembaruan Stok</a>
            <a href="{{ url('/validasipengiriman') }}">Validasi Status Pengiriman</a>
            <a href="{{ url('/halamanpromo') }}" class="active">Halaman Promo</a>
            <a href="{{ url('/keluhan') }}">Keluhan</a>
        </div>
        <div class="menu-bottom">
            <a href="#">Bantuan</a>
            <a href="{{ route('pengaturanakun') }}" class="menu-item">Pengaturan Akun</a>
            <a href="{{ url('/Keluar') }}">Keluar</a>
        </div>
    </aside>

    <main class="main">
        <h1>Halaman Promo</h1>

        <!-- FORM (CUMA TAMBAHAN, TAMPILAN SAMA) -->
        <form id="promoForm" method="POST" action="{{ route('promo.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="status" id="status">

            <div class="form-box">

                <div class="upload-box">
                    <strong>Unggah Gambar Promo</strong><br>
                    <small>PNG, JPG hingga 10 MB</small><br><br>
                    <input type="file" name="gambar">
                </div>

                <label>Judul Promo</label>
                <input type="text" name="judul_promo" placeholder="Masukkan judul promo">

                <div class="row">
                    <div>
                        <label>Produk</label>
                        <select name="produk">
                            <option>Pilih Produk</option>
                            <option>Paracetamol</option>
                            <option>Vitamin C</option>
                        </select>
                    </div>
                    <div>
                        <label>Diskon</label>
                        <input type="text" name="diskon" value="20%">
                    </div>
                </div>

                <div class="row">
                    <div>
                        <label>Deskripsi</label>
                        <textarea name="deskripsi"></textarea>
                    </div>
                    <div>
                        <label>Syarat & Ketentuan</label>
                        <textarea name="syarat"></textarea>
                    </div>
                </div>

                <div class="row">
                    <div>
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai">
                    </div>
                    <div>
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai">
                    </div>
                </div>

                <div class="btns">
                    <button type="button" class="btn-primary" onclick="submitPromo('published')">Unggah Promo</button>
                    <button type="button" class="btn-secondary" onclick="submitPromo('draft')">Simpan Draft</button>
                    <button type="button" class="btn-danger" onclick="window.location.href='{{ url('/dashboard') }}'">Batal</button>
                </div>

            </div>
        </form>
    </main>
</div>

<script>
function submitPromo(status){
    document.getElementById('status').value = status;
    document.getElementById('promoForm').submit();
}
</script>

</body>
</html>

