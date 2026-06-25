<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Monitoring & Pembaruan Stok</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; margin: 0; padding: 0; }
        body { background: #f6f6f6; }
        .layout { display: flex; min-height: 100vh; }
        
        /* Sidebar */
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
        
        /* Main Content */
        .main { flex: 1; padding: 25px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        
        /* Box dengan tombol Input Barang Masuk */
        .input-box {
            background: #FFD28D;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 25px;
        }
        
        .btn-input-barang {
            background: #fff;
            border: 2px solid #333;
            padding: 15px 30px;
            border-radius: 50px;
            text-align: center;
            font-weight: 600;
            cursor: pointer;
            display: inline-block;
            margin-bottom: 20px;
        }
        .btn-input-barang:hover {
            background: #f0f0f0;
        }
        
        /* Container tombol filter */
        .filter-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            background: #fff;
            border: 2px solid #333;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .filter-btn:hover {
            background: #333;
            color: #fff;
        }
        
        .filter-btn.active {
            background: #22c55e;
            color: #fff;
            border-color: #22c55e;
        }
        
        /* Search Box */
        .search-box {
            background: #FFD28D;
            padding: 15px 20px;
            border-radius: 50px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .search-box input {
            border: none;
            background: transparent;
            flex: 1;
            outline: none;
            font-size: 14px;
        }
        
        /* Table */
        .table-box { background: #fff; padding: 20px; border-radius: 20px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; min-width: 800px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { color: #666; font-weight: 600; }
        tbody tr:hover { background: #f9f9f9; }
        
        /* Action Buttons */
        .btn-edit {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 5px;
            font-size: 12px;
        }
        
        .btn-hapus {
            background: #ef4444;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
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
            <a href="{{ url('/inputpengadaan') }}">Input Pengadaan</a>
            <a href="{{ url('/monitoringstok') }}" class="active">Monitoring & Pembaruan Stok</a>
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
            <h1>Monitoring Pembaruan dan Stok</h1>
            <div>Admin</div>
        </div>

        <!-- Box dengan Input Barang Masuk dan Filter Buttons -->
        <div class="input-box">
            <div class="btn-input-barang" onclick="openModal()">
                + Input Obat Masuk
            </div>
            
            <div class="filter-buttons">
                <button class="filter-btn active" onclick="filterData('all')">Riwayat Pengadaan</button>
                <button class="filter-btn" onclick="filterData('penerimaan')">Riwayat Penerimaan</button>
                <button class="filter-btn" onclick="filterData('stok')">Stok</button>
            </div>
        </div>

        <!-- Search Box -->
        <div class="search-box">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" placeholder="Cari barang..." id="searchInput">
        </div>

        <!-- Table -->
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nama Obat</th>
                        <th>Stok Tersedia</th>
                        <th>Stok Minimum</th>
                        <th>Jenis Obat</th>
                        <th>Tanggal Kedaluarsa</th>
                        <th>Status Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
    @forelse($obats ?? [] as $obat)
    <tr>
        <td>{{ $obat->id_obat }}</td>
        <td>{{ $obat->nama_obat }}</td>
        <td>{{ $obat->stok_tersedia }}</td>
        <td>{{ $obat->stok_minimum }}</td>
        <td>{{ $obat->jenis_obat }}</td>
        <td>{{ date('d/m/Y', strtotime($obat->tanggal_kedaluarsa)) }}</td>
        <td>
            @if($obat->status_stok == 'Aman')
                <span style="background: #22c55e; color: #fff; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">Aman</span>
            @elseif($obat->status_stok == 'Menipis')
                <span style="background: #f59e0b; color: #fff; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">Menipis</span>
            @else
                <span style="background: #ef4444; color: #fff; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">Habis</span>
            @endif
        </td>
        <td>
            <button class="btn-edit" onclick='openEditModal({{ json_encode($obat) }})'>
                Edit
            </button>

            <form action="{{ route('monitoringstok.destroy', $obat->id_obat) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus obat {{ $obat->nama_obat }}?');">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8" style="text-align: center; padding: 40px; color: #999;">
            Belum ada data obat
        </td>
    </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </main>
</div>

<!-- MODAL INPUT BARANG MASUK -->
<!-- MODAL INPUT BARANG MASUK -->
<div id="modalBarangMasuk" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: white; padding: 30px; border-radius: 15px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <h3 style="margin-bottom: 20px;">Input Obat Masuk</h3>
        
        <form action="{{ route('monitoringstok.store') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Nama Obat</label>
                <input type="text" name="nama_obat" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Stok Tersedia</label>
                <input type="number" name="stok_tersedia" required min="0" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Stok Minimum</label>
                <input type="number" name="stok_minimum" value="10" required min="0" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Jenis Obat</label>
                <select name="jenis_obat" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                    <option value="Kapsul">Kapsul</option>
                    <option value="Tablet">Tablet</option>
                    <option value="Botol">Botol</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Tanggal Kedaluarsa</label>
                <input type="date" name="tanggal_kedaluarsa" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" style="flex: 1; background: #22c55e; color: #fff; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Simpan
                </button>
                <button type="button" onclick="closeModal()" style="flex: 1; background: #f0f0f0; color: #333; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT OBAT -->
<div id="modalEditObat" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: white; padding: 30px; border-radius: 15px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto;">
        <h3 style="margin-bottom: 20px;">Edit Data Obat</h3>
        
        <form id="formEditObat" method="POST">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Nama Obat</label>
                <input type="text" name="nama_obat" id="edit_nama_obat" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Stok Tersedia</label>
                <input type="number" name="stok_tersedia" id="edit_stok_tersedia" required min="0" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Stok Minimum</label>
                <input type="number" name="stok_minimum" id="edit_stok_minimum" value="10" required min="0" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Jenis Obat</label>
                <select name="jenis_obat" id="edit_jenis_obat" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                    <option value="Kapsul">Kapsul</option>
                    <option value="Tablet">Tablet</option>
                    <option value="Botol">Botol</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px;">Tanggal Kedaluarsa</label>
                <input type="date" name="tanggal_kedaluarsa" id="edit_tanggal_kedaluarsa" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" style="flex: 1; background: #3b82f6; color: #fff; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Update
                </button>
                <button type="button" onclick="closeEditModal()" style="flex: 1; background: #f0f0f0; color: #333; border: none; padding: 12px; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
    
<script>
    function openModal() {
        document.getElementById('modalBarangMasuk').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('modalBarangMasuk').style.display = 'none';
    }

   function openEditModal(obat) {
    document.getElementById('edit_nama_obat').value = obat.nama_obat;
    document.getElementById('edit_stok_tersedia').value = obat.stok_tersedia;
    document.getElementById('edit_stok_minimum').value = obat.stok_minimum ?? '';
    document.getElementById('edit_jenis_obat').value = obat.jenis_obat ?? '';
    document.getElementById('edit_tanggal_kedaluarsa').value = obat.tanggal_kedaluarsa;
    
    const baseUrl = window.location.origin;
    document.getElementById('formEditObat').action = `${baseUrl}/monitoringstok/${obat.id_obat}`;
    
    document.getElementById('modalEditObat').style.display = 'flex';
}

    function closeEditModal() {
        document.getElementById('modalEditObat').style.display = 'none';
    }

    function filterData(type) {
        // Remove active class from all buttons
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Add active class to clicked button
        event.target.classList.add('active');
        
        // Filter logic here
        console.log('Filter:', type);
    }

    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Close modal when clicking outside
    document.getElementById('modalBarangMasuk').addEventListener('click', function(e) {
        if(e.target === this) {
            closeModal();
        }
    });

    document.getElementById('modalEditObat').addEventListener('click', function(e) {
        if(e.target === this) {
            closeEditModal();
        }
    });
</script>

</body>
</html>