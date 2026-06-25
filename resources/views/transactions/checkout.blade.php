<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Apotek Karya Sehat</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Snap.js Midtrans — load dari sandbox atau production sesuai .env --}}
    @isset($snapUrl)
        <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
    @endisset

    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { margin: 0; background: #f6f6f6; }
        .layout { display: flex; min-height: 100vh; }

        /* ── SIDEBAR (sama persis dengan dashboard) ── */
        .sidebar { width: 260px; background: #FFE1B3; padding: 20px; }
        .logo { font-weight: 700; font-size: 18px; margin-bottom: 30px; }
        .menu a {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 15px; border-radius: 10px;
            color: #333; text-decoration: none;
            margin-bottom: 10px; background: #fff;
        }
        .menu a.active { background: #22c55e; color: #fff; }
        .menu-bottom { margin-top: 40px; }
        .menu-bottom a {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 15px; border-radius: 25px;
            color: #333; text-decoration: none;
            margin-bottom: 10px; background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            font-weight: 500; transition: background-color 0.2s;
        }
        .menu-bottom a.keluar {
            background-color: #fce4e4; color: #a30e0e;
            font-weight: 600; border: 1px solid #fce4e4;
            box-shadow: 0 3px 6px rgba(163,14,14,0.2);
        }
        .menu-bottom a.keluar:hover { background-color: #f8d4d4; }

        /* ── MAIN ── */
        .main { flex: 1; padding: 25px; }
        .topbar {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 25px;
        }
        .topbar h1 { font-size: 22px; margin: 0; }

        /* ── CHECKOUT LAYOUT ── */
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 20px;
            align-items: start;
        }

        .box {
            background: #fff;
            border-radius: 20px;
            padding: 24px;
        }
        .box h3 {
            margin: 0 0 20px;
            font-size: 16px;
            font-weight: 600;
            color: #111;
            padding-bottom: 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        /* ── FORM ── */
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block; font-size: 13px;
            color: #555; margin-bottom: 6px; font-weight: 500;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%; padding: 10px 14px;
            border: 1.5px solid #e5e5e5; border-radius: 10px;
            font-size: 14px; color: #333;
            background: #fafafa;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34,197,94,0.12);
            background: #fff;
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        /* ── RINGKASAN PESANAN ── */
        .summary-item {
            display: flex; justify-content: space-between;
            align-items: center; padding: 10px 0;
            border-bottom: 1px solid #f5f5f5;
            font-size: 14px;
        }
        .summary-item:last-of-type { border-bottom: none; }
        .summary-item .label { color: #666; }
        .summary-item .value { font-weight: 600; color: #111; }
        .summary-total {
            display: flex; justify-content: space-between;
            align-items: center; margin-top: 14px;
            padding: 14px; background: #f0fdf4;
            border-radius: 12px;
        }
        .summary-total .label { font-weight: 600; font-size: 15px; color: #111; }
        .summary-total .value { font-weight: 700; font-size: 20px; color: #16a34a; }

        /* ── TOMBOL ── */
        .btn-pay {
            width: 100%; padding: 14px;
            background: #22c55e; color: #fff;
            border: none; border-radius: 12px;
            font-size: 15px; font-weight: 700;
            cursor: pointer; margin-top: 16px;
            transition: background 0.2s, transform 0.1s;
            display: flex; align-items: center;
            justify-content: center; gap: 8px;
        }
        .btn-pay:hover { background: #16a34a; }
        .btn-pay:active { transform: scale(0.98); }
        .btn-pay:disabled {
            background: #86efac; cursor: not-allowed;
        }
        .btn-cancel {
            width: 100%; padding: 11px;
            background: #fff; color: #666;
            border: 1.5px solid #e5e5e5; border-radius: 12px;
            font-size: 14px; font-weight: 500;
            cursor: pointer; margin-top: 8px;
            transition: border-color 0.2s;
        }
        .btn-cancel:hover { border-color: #ccc; color: #333; }

        /* ── BADGE AMAN ── */
        .secure-badge {
            display: flex; align-items: center;
            justify-content: center; gap: 6px;
            font-size: 12px; color: #888;
            margin-top: 14px;
        }
        .secure-dot {
            width: 8px; height: 8px;
            background: #22c55e; border-radius: 50%;
        }

        /* ── ALERT ERROR ── */
        .alert-error {
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: 12px; padding: 12px 16px;
            color: #dc2626; font-size: 13px; margin-bottom: 20px;
        }

        /* ── LOADING STATE ── */
        .loading { display: none; }
        .btn-pay.is-loading .label-normal { display: none; }
        .btn-pay.is-loading .loading { display: inline; }
    </style>
</head>
<body>
<div class="layout">

    {{-- ── SIDEBAR ── --}}
    <aside class="sidebar">
        <div class="logo">APOTEK KARYA SEHAT</div>
        <div class="menu">
            <a href="{{ url('/dashboard') }}">Dashboard Administrasi</a>
            <a href="{{ url('/inputpengadaan') }}">Input Pengadaan</a>
            <a href="{{ url('/monitoringstok') }}">Monitoring & Pembaruan Stok</a>
            <a href="{{ url('/validasipengiriman') }}">Validasi Status Pengiriman</a>
            <a href="{{ url('/halamanpromo') }}">Halaman Promo</a>
            <a href="{{ url('/keluhan') }}">Keluhan</a>
            <a href="{{ route('transactions.checkout') }}" class="active">Pembayaran</a>
        </div>
        <div class="menu-bottom">
            <a href="#">Bantuan</a>
            <a href="{{ route('pengaturanakun') }}">Pengaturan Akun</a>
            <a href="{{ url('/Keluar') }}" class="keluar">Keluar</a>
        </div>
    </aside>

    {{-- ── MAIN CONTENT ── --}}
    <main class="main">
        <div class="topbar">
            <h1>Pembayaran</h1>
            <div>{{ Auth::user()->name ?? 'Admin Apoteker' }}</div>
        </div>

        {{-- Alert error jika ada --}}
        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- ════════════════════════════════════════════════════════
             TAHAP 1: Form input — tampil jika belum ada snap token
             ════════════════════════════════════════════════════════ --}}
        @if (!isset($snapToken))

        <form action="{{ route('transactions.processCheckout') }}" method="POST">
            @csrf
            <div class="checkout-grid">

                {{-- Kolom kiri: form data --}}
                <div class="box">
                    <h3>Detail Pembayaran</h3>

                    <div class="form-group">
                        <label>Nama Item / Layanan</label>
                        <input type="text" name="item_name"
                               value="{{ old('item_name') }}"
                               placeholder="contoh: Paracetamol 500mg"
                               required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Jumlah (Qty)</label>
                            <input type="number" name="quantity"
                                   value="{{ old('quantity', 1) }}"
                                   min="1" required
                                   id="input-qty">
                        </div>
                        <div class="form-group">
                            <label>Harga Satuan (Rp)</label>
                            <input type="number" name="unit_price"
                                   value="{{ old('unit_price') }}"
                                   placeholder="50000" min="1000"
                                   id="input-price"
                                   oninput="hitungTotal()">
                        </div>
                    </div>

                    {{-- Hidden field amount = qty × harga --}}
                    <input type="hidden" name="amount" id="input-amount">

                    <div class="form-group">
                        <label>Catatan (Opsional)</label>
                        <textarea name="catatan" rows="3"
                                  placeholder="Tambahkan catatan untuk transaksi ini..."></textarea>
                    </div>
                </div>

                {{-- Kolom kanan: ringkasan --}}
                <div>
                    <div class="box">
                        <h3>Ringkasan Pesanan</h3>

                        <div class="summary-item">
                            <span class="label">Nama Pembeli</span>
                            <span class="value">{{ Auth::guard('admin')->user()->nama_admin ?? '-' }}
</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Item</span>
                            <span class="value" id="preview-item">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Qty</span>
                            <span class="value" id="preview-qty">1</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Harga Satuan</span>
                            <span class="value" id="preview-price">Rp 0</span>
                        </div>

                        <div class="summary-total">
                            <span class="label">Total</span>
                            <span class="value" id="preview-total">Rp 0</span>
                        </div>

                        <button type="submit" class="btn-pay">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            Lanjut ke Pembayaran
                        </button>
                        <button type="button" class="btn-cancel"
                                onclick="history.back()">Batalkan</button>

                        <div class="secure-badge">
                            <span class="secure-dot"></span>
                            Transaksi aman diproses oleh Midtrans
                        </div>
                    </div>
                </div>

            </div>
        </form>

        {{-- ════════════════════════════════════════════════════════
             TAHAP 2: Snap token sudah ada — tampilkan tombol bayar
             ════════════════════════════════════════════════════════ --}}
        @else

        <div class="checkout-grid">
            <div class="box">
                <h3>Detail Pesanan</h3>
                <div class="summary-item">
                    <span class="label">No. Order</span>
                    <span class="value">{{ $transaction->order_id }}</span>
                </div>
                <div class="summary-item">
                    <span class="label">Item</span>
                    <span class="value">{{ $transaction->item_name }}</span>
                </div>
                <div class="summary-item">
                    <span class="label">Qty</span>
                    <span class="value">{{ $transaction->quantity }}</span>
                </div>
                <div class="summary-item">
                    <span class="label">Status</span>
                    <span class="value" style="color:#f59e0b">Menunggu Pembayaran</span>
                </div>
                <div class="summary-total">
                    <span class="label">Total Pembayaran</span>
                    <span class="value">{{ $transaction->formatted_amount }}</span>
                </div>
            </div>

            <div class="box" style="text-align:center; padding: 32px 24px;">
                <div style="font-size:40px; margin-bottom:12px;">💳</div>
                <div style="font-weight:700; font-size:18px; margin-bottom:6px;">
                    Selesaikan Pembayaran
                </div>
                <div style="font-size:13px; color:#888; margin-bottom:24px;">
                    Klik tombol di bawah untuk membuka halaman pembayaran Midtrans
                </div>

                <button id="pay-button" class="btn-pay" onclick="bayarSekarang()">
                    <span class="label-normal">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                        Bayar Sekarang — {{ $transaction->formatted_amount }}
                    </span>
                    <span class="loading">Membuka halaman bayar...</span>
                </button>

                <a href="{{ route('transactions.checkout') }}">
                    <button type="button" class="btn-cancel">Ganti Pesanan</button>
                </a>

                <div class="secure-badge">
                    <span class="secure-dot"></span>
                    SSL Aman · Powered by Midtrans
                </div>
            </div>
        </div>

        {{-- Snap token tersimpan di JS --}}
        <script>
            const SNAP_TOKEN = "{{ $snapToken }}";
            const FINISH_URL = "{{ route('transactions.finish') }}?order_id={{ $transaction->order_id }}";

            function bayarSekarang() {
                const btn = document.getElementById('pay-button');
                btn.classList.add('is-loading');
                btn.disabled = true;

                snap.pay(SNAP_TOKEN, {
                    onSuccess: function(result) {
                        window.location.href = FINISH_URL;
                    },
                    onPending: function(result) {
                        window.location.href = FINISH_URL;
                    },
                    onError: function(result) {
                        alert('Pembayaran gagal. Silakan coba lagi.');
                        btn.classList.remove('is-loading');
                        btn.disabled = false;
                    },
                    onClose: function() {
                        btn.classList.remove('is-loading');
                        btn.disabled = false;
                    }
                });
            }
        </script>
        @endif

    </main>
</div>

{{-- Script preview ringkasan & hitung total --}}
<script>
    function hitungTotal() {
        const qty   = parseInt(document.getElementById('input-qty')?.value)   || 0;
        const price = parseInt(document.getElementById('input-price')?.value) || 0;
        const total = qty * price;

        document.getElementById('input-amount').value  = total;
        document.getElementById('preview-qty').textContent   = qty;
        document.getElementById('preview-price').textContent = 'Rp ' + price.toLocaleString('id-ID');
        document.getElementById('preview-total').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    // Preview nama item live
    document.addEventListener('DOMContentLoaded', function () {
        const itemInput = document.querySelector('input[name="item_name"]');
        const qtyInput  = document.getElementById('input-qty');

        if (itemInput) {
            itemInput.addEventListener('input', function () {
                document.getElementById('preview-item').textContent = this.value || '-';
            });
        }
        if (qtyInput) {
            qtyInput.addEventListener('input', hitungTotal);
        }
    });
</script>
</body>
</html>