<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Pengadaan</title>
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
        .main { flex: 1; padding: 25px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .summary { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
        .box { background: #FFD28D; padding: 20px; border-radius: 20px; }
        .btn-add { 
            background: #fff; 
            border: 2px dashed #ccc; 
            padding: 15px; 
            border-radius: 15px; 
            text-align: center; 
            font-weight: 600; 
            margin-bottom: 20px; 
            cursor: pointer; 
        }
        .btn-add:hover {
            background: #FFE1B3;
        }
        .table-box { background: #fff; padding: 20px; border-radius: 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; }
        th { text-align: left; color: #666; }
        
        /* Action Buttons - TAMBAHAN BARU */
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        .btn-edit {
            background-color: #3b82f6;
            color: white;
            padding: 6px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
        }
        .btn-edit:hover {
            background-color: #2563eb;
        }
        .btn-hapus {
            background-color: #ef4444;
            color: white;
            padding: 6px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
        }
        .btn-hapus:hover {
            background-color: #dc2626;
        }
        
        /* Alert Messages - TAMBAHAN BARU */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        
        /* Modal Styles */
        #modalPengadaan {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }
        #modalPengadaan.active {
            display: flex !important;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .modal-content h3 {
            margin-top: 0;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            font-size: 14px;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #FFD28D;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn-group button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-simpan {
            background: #FFD28D;
            color: #333;
        }
        .btn-simpan:hover {
            background: #FFB347;
        }
        .btn-batal {
            background: #f0f0f0;
            color: #333;
        }
        .btn-batal:hover {
            background: #e0e0e0;
        }
    </style>
</head>
<body>
<div class="layout">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">APOTEK KARYA SEHAT</div>
        <div class="menu">
            <a href="{{ url('/dashboard') }}">Dashboard Administrasi</a>
            <a href="{{ url('/inputpengadaan') }}" class="active">Input Pengadaan</a>
            <a href="{{ url('/monitoringstok') }}">Monitoring & Pembaruan Stok</a>
            <a href="{{ url('/validasipengiriman') }}">Validasi Status Pengiriman</a>
            <a href="{{ url('/halamanpromo') }}">Halaman Promo</a>
            <a href="{{ url('/keluhan') }}">Keluhan</a>
        </div>
        <div class="menu-bottom">
            <a href="#">Bantuan</a>
            <a href="{{ route('pengaturanakun') }}" class="menu-item">Pengaturan Akun</a>
            <a href="{{ url('/Keluar') }}" class="keluar">Keluar</a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main">
        <div class="topbar">
            <h1>Input Pengadaan</h1>
            <div>Admin</div>
        </div>

        {{-- ERROR VALIDASI --}}
@if ($errors->any())
    <div class="alert alert-error">
        <strong>Terjadi kesalahan:</strong>
        <ul style="margin-top:8px; padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


        <!-- ALERT MESSAGES - TAMBAHAN BARU -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="summary">
            <div class="box">
                <h3>Ringkasan stok obat terbaru</h3>
                <ul>
                    <li>Obat masuk hari ini: 15</li>
                    <li>Total stok: 1.500</li>
                    <li>Kedaluwarsa terdekat: Paracetamol - 27/12/2025</li>
                </ul>
            </div>
            <div class="box">
                <h3>Riwayat Input Pengadaan Terakhir</h3>
                <ul>
                    <li>Amoxicillin - 20 (22/12/2025)</li>
                    <li>Vitamin C - 15 (10/12/2025)</li>
                    <li>Ibuprofen - 18 (25/11/2025)</li>
                </ul>
            </div>
        </div>

        <div class="btn-add" onclick="openModal()">+ Tambah Data Pengadaan</div>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ID Admin</th>
                        <th>Nama Obat</th>
                        <th>Stok</th>
                        <th>Distributor</th>
                        <th>Tanggal Pengadaan</th>
                        <th>Tanggal Kedaluwarsa</th>
                        <th>Total Biaya</th>
                        <th>Aksi</th> <!-- KOLOM BARU -->
                    </tr>
                </thead>
                <tbody>
@forelse($pengadaans ?? [] as $pengadaan)
<tr>
    <!-- ID -->
    <td>{{ $pengadaan->id_pengadaan }}</td>

    <!-- ID Admin -->
    <td>{{ $pengadaan->id_admin }}</td>

    <!-- Nama Obat -->
    <td>
        {{ $pengadaan->detailPengadaan->first()->nama_obat ?? '-' }}
    </td>


    <!-- Stok -->
    <td>{{ $pengadaan->total_stok }}</td>


    <!-- Distributor -->
    <td>{{ $pengadaan->distributor ?? '-' }}</td>



    <!-- Tanggal Pengadaan -->
    <td>
        {{ \Carbon\Carbon::parse($pengadaan->tanggal_pengadaan)->format('d/m/Y') }}
    </td>
    
     <!-- Tanggal Kedaluwarsa -->
<td>
    {{
        optional($pengadaan->detailPengadaan->first())
            ? \Carbon\Carbon::parse(
                $pengadaan->detailPengadaan->first()->tanggal_kedaluarsa
              )->format('d/m/Y')
            : '-'
    }}
</td>

    <!-- Total Biaya -->
    <td>
        Rp{{ number_format($pengadaan->total_biaya, 0, ',', '.') }}
    </td>

    <!-- Aksi -->
    <td style="text-align:center;">
        <div class="action-buttons" style="justify-content:center;">
            <button class="btn-edit"
        onclick="editData({{ $pengadaan->id_pengadaan }})"
        data-update-url="{{ route('pengadaan.update', $pengadaan->id_pengadaan) }}">
    Edit
</button>


            <form action="{{ route('pengadaan.destroy', $pengadaan->id_pengadaan) }}"
                  method="POST"
                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-hapus">Hapus</button>
            </form>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="9" style="text-align:center; padding:30px; color:#999;">
        Tidak ada data pengadaan.
    </td>
</tr>
@endforelse
</tbody>

            </table>
        </div>
    </main>
</div>

<!-- MODAL PENGADAAN -->
<div id="modalPengadaan">
    <div class="modal-content">
        <h3 id="modalTitle">Tambah Data Pengadaan</h3>
        
        <form id="formPengadaan" action="{{ route('pengadaan.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id_admin" id="id_admin" value="1">
            <input type="hidden" name="_method" value="POST" id="formMethod">

            <div class="form-group">
    <label>Nama Obat</label>
    <input type="text" id="nama_obat" name="details[0][nama_obat]" required>
</div>


<div class="form-group">
    <label>Stok</label>
    <input
    type="number"
    id="stok"
    name="details[0][stok]"
    required
>

</div>

<div class="form-group">
    <label>Tanggal Pengadaan</label>
    <input type="date" id="tanggal_pengadaan" name="tanggal_pengadaan" required>
</div>

<div class="form-group">
    <label>Tanggal Kedaluwarsa</label>
    <input
    type="date"
    id="tanggal_kedaluarsa"
    name="details[0][tanggal_kedaluwarsa]"
    required
>
</div>


<div class="form-group">
    <label>Distributor</label>
    <input type="text" id="distributor" name="distributor">
</div>

<div class="form-group">
    <label>Jumlah Biaya</label>
    <input
        type="number"
        id="jumlah_biaya"
        name="details[0][jumlah_biaya]"
        required
        min="0">
</div>

   
            <!-- Hidden Fields -->
            

            <div class="btn-group">
                <button type="submit" class="btn-simpan">Simpan</button>
                <button type="button" onclick="closeModal()" class="btn-batal">Batal</button>
            </div>
        </form>
    </div>
</div>


<script>
    console.log('JavaScript loaded');
    
    function openModal() {
    document.getElementById('modalTitle').innerText = 'Tambah Data Pengadaan';
    document.getElementById('formPengadaan').action = "{{ route('pengadaan.store') }}";
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('formPengadaan').reset();
    document.getElementById('modalPengadaan').classList.add('active');
}


    // FUNGSI BARU UNTUK EDIT
    function editData(id) {
    fetch(`/inputpengadaan/${id}/edit`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => {
        if (!res.ok) throw new Error('Fetch gagal');
        return res.json();
    })
    .then(data => {
        console.log(data);

        document.getElementById('modalTitle').innerText = 'Edit Pengadaan';

        document.getElementById('id_admin').value = data.id_admin;
        document.getElementById('tanggal_pengadaan').value = data.tanggal_pengadaan;

        document.getElementById('nama_obat').value = data.detail.nama_obat;


        document.getElementById('stok').value = data.detail.stok;
        document.getElementById('jumlah_biaya').value = data.detail.jumlah_biaya;
        document.getElementById('tanggal_kedaluarsa').value = data.detail.tanggal_kedaluarsa;
        document.getElementById('distributor').value = data.distributor ?? '';



        document.getElementById('formPengadaan').action = `/inputpengadaan/${id}`;
        document.getElementById('formMethod').value = 'PUT';

        document.getElementById('modalPengadaan').classList.add('active');
    })
    .catch(err => {
        console.error(err);
        alert('Gagal mengambil data pengadaan');
    });
}


    function closeModal() {
        console.log('closeModal called');
        document.getElementById('modalPengadaan').classList.remove('active');
        document.getElementById('formPengadaan').reset();
    }

    // Close modal when clicking outside
    document.getElementById('modalPengadaan').addEventListener('click', function(e) {
        if(e.target === this) {
            closeModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if(e.key === 'Escape') {
            closeModal();
        }
    });

    // Auto hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>
</body>
</html>