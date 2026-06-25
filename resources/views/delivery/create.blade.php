<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Status Pengiriman - Apotek Karya Sehat</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { margin: 0; background: #f6f6f6; }
        .layout { display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar { width: 260px; background: #FFE1B3; padding: 20px; }
        .logo { font-weight: 700; font-size: 18px; margin-bottom: 30px; }
        .menu a {
            display: flex;
            padding: 12px 15px;
            border-radius: 10px;
            background: #fff;
            text-decoration: none;
            color: #333;
            margin-bottom: 10px;
        }
        .menu a.active { background: #22c55e; color: #fff; }
        .menu-bottom { margin-top: 40px; }
        .menu-bottom a {
            display: flex;
            padding: 12px 15px;
            border-radius: 20px;
            background: #fff;
            text-decoration: none;
            color: #333;
            margin-bottom: 10px;
        }

        /* MAIN */
        .main { flex: 1; padding: 25px; }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        /* TAB + TOMBOL */
        .tab-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .tab-box {
            background: #FFDFA8;
            padding: 18px;
            border-radius: 20px;
            display: flex;
            gap: 20px;
        }

        .tab {
            background: #fff;
            padding: 10px 30px;
            border-radius: 15px;
            font-weight: 600;
        }

        .btn-tambah {
            background: #22c55e;
            color: #fff;
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(34, 197, 94, 0.3);
            white-space: nowrap;
            transition: 0.2s;
            border: none;
            cursor: pointer;
        }
        .btn-tambah:hover {
            background: #16a34a;
            transform: translateY(-1px);
        }

        /* TABLE */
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
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        th { text-align: left; color: #666; }

        .status {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .status.menunggu { background: #fde68a; color: #92400e; }
        .status.diproses { background: #e0ecff; color: #1e40af; }
        .status.dikirim { background: #ddd6fe; color: #5b21b6; }
        .status.selesai { background: #c8f7dc; color: #166534; }
        .status.dikemas { background: #fde68a; color: #92400e; }

        /* Modal Overlay */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 20px;
            padding: 35px 40px;
            width: 90%;
            max-width: 550px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            margin-bottom: 25px;
        }

        .modal-header h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 15px;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            background: #f9f9f9;
            transition: all 0.3s;
            color: #333;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        select:focus {
            outline: none;
            border-color: #22c55e;
            background: white;
        }

        input[type="text"]::placeholder,
        input[type="number"]::placeholder {
            color: #aaa;
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1.5L6 6.5L11 1.5' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
            padding-right: 45px;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
            background: #22c55e;
            color: white;
            margin-top: 15px;
        }

        .btn-submit:hover {
            background: #16a34a;
        }

        .btn-cancel {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
            background: #e5e5e5;
            color: #666;
            margin-top: 10px;
        }

        .btn-cancel:hover {
            background: #d0d0d0;
            color: #333;
        }

        /* Date input calendar icon */
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            filter: opacity(0.6);
            width: 20px;
            height: 20px;
        }

        /* Hide number input arrows */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">APOTEK KARYA SEHAT</div>
        <div class="menu">
            <a href="/dashboard">Dashboard Administrasi</a>
            <a href="/inputpengadaan">Input Pengadaan</a>
            <a href="/monitoringstok">Monitoring Stok</a>
            <a href="/validasipengiriman" class="active">Validasi Pengiriman</a>
            <a href="/halamanpromo">Halaman Promo</a>
            <a href="/keluhan">Keluhan</a>
        </div>
        <div class="menu-bottom">
            <a href="/bantuan">Bantuan</a>
            <a href="/pengaturanakun">Pengaturan Akun</a>
            <a href="/keluar" style="color:red">Keluar</a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <div class="topbar">
            <h1>Validasi Status Pengiriman</h1>
        </div>

        <!-- TAB + BUTTON SEJAJAR -->
        <div class="tab-wrapper">
            <div class="tab-box">
                <div class="tab">Pesanan</div>
                <div class="tab">Detail Pesanan</div>
            </div>

            <button onclick="openModal()" class="btn-tambah">
                + Tambah Pesanan
            </button>
        </div>

        <!-- TABLE -->
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Nama Pasien</th>
                        <th>Nama Obat</th>
                        <th>Tanggal Kirim</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Belum ada pesanan
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>
</div>

<!-- Modal Form -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModalOnOverlay(event)">
    <div class="modal">
        <div class="modal-header">
            <h2>Tambah Pesanan</h2>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div style="background: #fee; border: 1px solid #fcc; padding: 12px; border-radius: 8px; margin-bottom: 20px; color: #c00;">
                <strong>Error:</strong>
                <ul style="margin: 5px 0 0 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/delivery" method="POST" id="formPesanan">
            @csrf
            
            <div class="form-group">
                <label for="id_admin">ID Admin</label>
                <input type="text" id="id_admin" name="id_admin" placeholder="Masukkan ID admin" required value="{{ old('id_admin') }}">
            </div>

            <div class="form-group">
                <label for="id_pasien">ID Pasien</label>
                <input type="text" id="id_pasien" name="id_pasien" placeholder="Masukkan ID pasien" required value="{{ old('id_pasien') }}">
            </div>

            <div class="form-group">
                <label for="tanggal_pengiriman">Tanggal Kirim</label>
                <input type="date" id="tanggal_pengiriman" name="tanggal_pengiriman" required value="{{ old('tanggal_pengiriman') }}">
            </div>

            <div class="form-group">
                <label for="status_pengiriman">Status Pengiriman</label>
                <select id="status_pengiriman" name="status_pengiriman" required>
                    <option value="dikemas" {{ old('status_pengiriman') == 'dikemas' ? 'selected' : '' }}>Dikemas</option>
                    <option value="dikirim" {{ old('status_pengiriman') == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ old('status_pengiriman') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="form-group">
                <label for="nama_obat">Nama Obat</label>
                <input type="text" id="nama_obat" name="nama_obat_display" placeholder="Ketik nama obat..." list="list-obat" autocomplete="off" required value="{{ old('nama_obat_display') }}">
                <input type="hidden" id="id_obat" name="details[0][id_obat]" value="{{ old('details.0.id_obat') }}">
                
                <datalist id="list-obat">
                    @foreach($obats ?? [] as $obat)
                        <option data-id="{{ $obat->id_obat }}" value="{{ $obat->nama_obat }}">
                    @endforeach
                </datalist>
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah</label>
                <input type="number" id="jumlah" name="details[0][jumlah]" min="1" required value="{{ old('details.0.jumlah') }}">
            </div>

            <button type="submit" class="btn-submit">Simpan Pesanan</button>
            <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
        </form>
    </div>
</div>

<script>
    // Modal Functions
    function openModal() {
        document.getElementById('modalOverlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('modalOverlay').classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    function closeModalOnOverlay(event) {
        if (event.target.id === 'modalOverlay') {
            closeModal();
        }
    }

    // Auto-complete untuk nama obat (case insensitive)
    const obatInput = document.getElementById('nama_obat');
    const idObatInput = document.getElementById('id_obat');
    const options = document.querySelectorAll('#list-obat option');

    obatInput.addEventListener('input', function () {
        let found = false;
        const inputValue = obatInput.value.trim().toLowerCase();
        
        options.forEach(opt => {
            const optValue = opt.value.trim().toLowerCase();
            if (optValue === inputValue) {
                idObatInput.value = opt.dataset.id;
                obatInput.value = opt.value; // Set dengan kapitalisasi yang benar
                found = true;
            }
        });

        if (!found) {
            idObatInput.value = '';
        }
    });

    // Saat blur (kehilangan fokus), cek apakah obat valid
    obatInput.addEventListener('blur', function() {
        if (obatInput.value && !idObatInput.value) {
            alert('Obat "' + obatInput.value + '" tidak ditemukan. Pilih dari daftar yang muncul.');
            obatInput.value = '';
        }
    });

    // Set today as default date (jika belum ada old value)
    if (!document.getElementById('tanggal_pengiriman').value) {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('tanggal_pengiriman').value = today;
    }

    // Auto open modal saat halaman load (untuk route /delivery/create)
    window.addEventListener('load', function() {
        if (window.location.pathname.includes('/delivery/create')) {
            openModal();
        }
    });

    // Form submission - validasi
    document.getElementById('formPesanan').addEventListener('submit', function(e) {
        if (!idObatInput.value) {
            e.preventDefault();
            alert('Pilih nama obat dari daftar yang tersedia!');
            return false;
        }
    });
</script>

</body>
</html>