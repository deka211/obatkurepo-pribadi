<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Validasi Status Pengiriman</title>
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

        /* HEADER BAR ORANGE FULL WIDTH */
        .header-bar {
            background: #FFDFA8;
            padding: 18px 25px;
            border-radius: 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }

        .tab-pesanan {
            background: #22c55e;
            color: #fff;
            padding: 12px 40px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 16px;
        }

        .btn-tambah {
            background: #22c55e;
            color: #fff;
            padding: 12px 30px;
            border-radius: 15px;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(34, 197, 94, 0.3);
            transition: 0.2s;
            border: none;
            cursor: pointer;
            font-size: 16px;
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
            text-align: left;
        }

        th { color: #666; }

        .status {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            min-width: 80px;
            text-align: center;
        }
        .status.dikemas { background: #fde68a; color: #92400e; }
        .status.dikirim { background: #ddd6fe; color: #5b21b6; }
        .status.selesai { background: #c8f7dc; color: #166534; }

        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        .modal-overlay.active { display: flex; }

        .modal {
            background: white;
            border-radius: 20px;
            padding: 35px 40px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }

        .modal-header h2 { font-size: 20px; font-weight: 700; margin: 0 0 25px 0; }

        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; color: #333; }
        input, select {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
            font-size: 15px;
            background: #f9f9f9;
        }
        input:focus, select:focus { outline: none; border-color: #22c55e; background: white; }

        .obat-row {
            border: 1px solid #eee;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            position: relative;
        }
        .btn-hapus-obat {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ef4444;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-submit, .btn-cancel {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-submit { background: #22c55e; color: white; }
        .btn-cancel { background: #e5e5e5; color: #666; }

        .pagination { margin-top: 20px; text-align: center; }
        .pagination a {
            padding: 8px 12px;
            margin: 0 4px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
        }
        .pagination a.active { background: #22c55e; color: white; }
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
            <a href="{{ url('/monitoringstok') }}">Monitoring Stok</a>
            <a href="{{ url('/validasipengiriman') }}" class="active">Validasi Pengiriman</a>
            <a href="{{ url('/halamanpromo') }}">Halaman Promo</a>
            <a href="{{ url('/keluhan') }}">Keluhan</a>
        </div>
        <div class="menu-bottom">
            <a href="#">Bantuan</a>
            <a href="{{ route('pengaturanakun') ?? '#' }}">Pengaturan Akun</a>
            <a href="{{ url('/keluar') }}" style="color:red">Keluar</a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main">
        <div class="topbar">
            <h1>Validasi Status Pengiriman</h1>
        </div>

        <!-- HEADER BAR -->
        <div class="header-bar">
            <div class="tab-pesanan">Pesanan</div>
            <button type="button" class="btn-tambah" onclick="openModal()">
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
                    @forelse ($deliveries as $item)
                        <tr>
                            <td>TRX-{{ $item->id_delivery }}</td>
                            <td>{{ $item->id_pasien ?? '-' }}</td> <!-- Tampilkan string bebas -->
                            <td>
                                @foreach ($item->detailDelivery as $d)
                                    {{ $d->obat->nama_obat }} ({{ $d->jumlah }})<br>
                                @endforeach
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pengiriman)->format('d/m/Y') }}</td>
                            <td>
                                <div class="status {{ $item->status_pengiriman }}">
                                    <select onchange="updateStatus({{ $item->id_delivery }}, this)" style="background:transparent; border:none; color:inherit; font-weight:600; width:100%; text-align:center;">
                                        <option value="dikemas" {{ $item->status_pengiriman == 'dikemas' ? 'selected' : '' }}>Dikemas</option>
                                        <option value="dikirim" {{ $item->status_pengiriman == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                        <option value="selesai" {{ $item->status_pengiriman == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:50px; color:#999;">
                                Belum ada pesanan. Coba tambah pesanan baru!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination">
                {{ $deliveries->links() }}
            </div>
        </div>
    </main>
</div>

<!-- DATALIST OBAT -->
<datalist id="daftar-obat">
    @foreach($obats as $obat)
        <option data-id="{{ $obat->id_obat }}" value="{{ $obat->nama_obat }}"></option>
    @endforeach
</datalist>

<!-- MODAL TAMBAH PESANAN -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModalOnOverlay(event)">
    <div class="modal" onclick="event.stopPropagation();">
        <div class="modal-header">
            <h2>Tambah Pesanan Baru</h2>
        </div>

        <div id="error-container" style="display:none; background:#fee; border:1px solid #fcc; padding:15px; border-radius:12px; margin-bottom:20px; color:#c00;">
            <strong>Error:</strong>
            <ul id="error-list" style="margin:5px 0 0 20px;"></ul>
        </div>

        <form id="formPesanan">
            @csrf

            <!-- ADMIN BEBAS -->
            <div class="form-group">
                <label>Admin</label>
                <input type="text" name="id_admin" placeholder="Ketik nama atau ID admin (bebas)" required>
            </div>

            <!-- PASIEN BEBAS -->
            <div class="form-group">
                <label>Pasien</label>
                <input type="text" name="id_pasien" placeholder="Ketik nama atau ID pasien (bebas)" required>
            </div>

            <div class="form-group">
                <label>Tanggal Pengiriman</label>
                <input type="date" name="tanggal_pengiriman" required value="{{ date('Y-m-d') }}">
            </div>

            <div class="form-group">
                <label>Status Awal</label>
                <select name="status_pengiriman" required>
                    <option value="dikemas">Dikemas</option>
                    <option value="dikirim">Dikirim</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>

            <hr style="margin:30px 0; border:none; border-top:1px solid #eee;">

            <h3 style="margin-bottom:15px;">Daftar Obat</h3>

            <div id="obat-container">
                <div class="obat-row">
                    <button type="button" class="btn-hapus-obat" onclick="this.parentElement.remove()" style="display:none;">×</button>
                    <div class="form-group">
                        <label>Nama Obat</label>
                        <input type="text" class="nama-obat" list="daftar-obat" placeholder="Ketik nama obat..." required>
                        <input type="hidden" name="details[0][id_obat]" class="id-obat">
                    </div>
                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" name="details[0][jumlah]" min="1" required>
                    </div>
                </div>
            </div>

            <button type="button" onclick="tambahObat()" style="background:#22c55e; color:white; padding:12px 20px; border:none; border-radius:12px;">
                + Tambah Obat Lain
            </button>

            <button type="submit" class="btn-submit">Simpan Pesanan</button>
            <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
        </form>
    </div>
</div>

<script>
let indexObat = 1;

// Modal
function openModal() {
    document.getElementById('modalOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
    document.getElementById('error-container').style.display = 'none';
}
function closeModal() {
    document.getElementById('modalOverlay').classList.remove('active');
    document.body.style.overflow = 'auto';
    document.getElementById('error-container').style.display = 'none';
    document.getElementById('formPesanan').reset();

    document.getElementById('obat-container').innerHTML = `
        <div class="obat-row">
            <button type="button" class="btn-hapus-obat" onclick="this.parentElement.remove()" style="display:none;">×</button>
            <div class="form-group"><label>Nama Obat</label>
                <input type="text" class="nama-obat" list="daftar-obat" placeholder="Ketik nama obat..." required>
                <input type="hidden" name="details[0][id_obat]" class="id-obat">
            </div>
            <div class="form-group"><label>Jumlah</label>
                <input type="number" name="details[0][jumlah]" min="1" required>
            </div>
        </div>`;
    indexObat = 1;
    setupAllAutocomplete();
}
function closeModalOnOverlay(e) {
    if (e.target.id === 'modalOverlay') closeModal();
}

// Tambah obat
function tambahObat() {
    const container = document.getElementById('obat-container');
    const row = document.createElement('div');
    row.className = 'obat-row';
    row.innerHTML = `
        <button type="button" class="btn-hapus-obat" onclick="this.parentElement.remove()">×</button>
        <div class="form-group">
            <label>Nama Obat</label>
            <input type="text" class="nama-obat" list="daftar-obat" placeholder="Ketik nama obat..." required>
            <input type="hidden" name="details[${indexObat}][id_obat]" class="id-obat">
        </div>
        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="details[${indexObat}][jumlah]" min="1" required>
        </div>
    `;
    container.appendChild(row);
    setupAutocomplete(row.querySelector('.nama-obat'));
    indexObat++;

    document.querySelectorAll('.btn-hapus-obat').forEach(btn => {
        btn.style.display = document.querySelectorAll('.obat-row').length > 1 ? 'block' : 'none';
    });
}

// Autocomplete obat
function setupAutocomplete(input) {
    const hidden = input.closest('.obat-row').querySelector('.id-obat');
    input.addEventListener('input', function() {
        const val = this.value.trim().toLowerCase();
        let found = false;
        document.querySelectorAll('#daftar-obat option').forEach(opt => {
            if (opt.value.toLowerCase() === val) {
                hidden.value = opt.dataset.id;
                this.value = opt.value;
                found = true;
            }
        });
        if (!found) hidden.value = '';
    });
}
function setupAllAutocomplete() {
    document.querySelectorAll('.nama-obat').forEach(setupAutocomplete);
}
setupAllAutocomplete();

// Submit AJAX - BEBAS ADMIN & PASIEN
document.getElementById('formPesanan').addEventListener('submit', function(e) {
    e.preventDefault();

    // Hanya validasi obat
    let obatValid = true;
    document.querySelectorAll('.id-obat').forEach(h => {
        if (!h.value) obatValid = false;
    });
    if (!obatValid) {
        alert('Pastikan semua nama obat dipilih dari daftar yang tersedia!');
        return;
    }

    const formData = new FormData(this);
    const btnSimpan = this.querySelector('.btn-submit');
    btnSimpan.disabled = true;
    btnSimpan.textContent = 'Menyimpan...';

    fetch('{{ route("delivery.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Pesanan berhasil disimpan!');
            closeModal();
            location.reload();
        } else {
            let errorMsg = 'Terjadi kesalahan:\n';
            if (data.errors) {
                Object.keys(data.errors).forEach(key => {
                    errorMsg += '- ' + data.errors[key].join('\n- ') + '\n';
                });
            } else {
                errorMsg += data.message || 'Gagal menyimpan';
            }
            alert(errorMsg);
        }
    })
    .catch(() => alert('Gagal terhubung. Cek console.'))
    .finally(() => {
        btnSimpan.disabled = false;
        btnSimpan.textContent = 'Simpan Pesanan';
    });
});

// Update status
function updateStatus(id, select) {
    const status = select.value;

    fetch(`/delivery/${id}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status_pengiriman: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            select.parentElement.className = `status ${status}`;
        }
    });
}
</script>

</body>
</html>