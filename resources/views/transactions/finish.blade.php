<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pembayaran - Apotek Karya Sehat</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { margin: 0; background: #f6f6f6; }
        .layout { display: flex; min-height: 100vh; }

        /* ── SIDEBAR (sama persis dengan dashboard) ── */
        .sidebar { width: 260px; background: #FFE1B3; padding: 20px; flex-shrink: 0; }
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

        /* ── STATUS CARD ── */
        .status-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 24px;
        }
        .status-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px 32px;
            text-align: center;
            width: 100%;
            max-width: 460px;
        }

        /* ikon lingkaran status */
        .status-icon {
            width: 80px; height: 80px;
            border-radius: 50%;
            display: flex; align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 36px;
        }
        .icon-success { background: #dcfce7; }
        .icon-pending { background: #fef9c3; }
        .icon-failed  { background: #fee2e2; }

        .status-title {
            font-size: 22px; font-weight: 700;
            margin-bottom: 6px;
        }
        .status-title.success { color: #16a34a; }
        .status-title.pending { color: #ca8a04; }
        .status-title.failed  { color: #dc2626; }

        .status-desc {
            font-size: 14px; color: #777;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        /* ── DETAIL TRANSAKSI ── */
        .detail-box {
            background: #f9fafb;
            border-radius: 14px;
            padding: 18px 20px;
            text-align: left;
            margin-bottom: 24px;
        }
        .detail-row {
            display: flex; justify-content: space-between;
            align-items: center; padding: 9px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-row .key { color: #888; }
        .detail-row .val { font-weight: 600; color: #111; }
        .detail-row .val.success { color: #16a34a; }
        .detail-row .val.pending { color: #ca8a04; }
        .detail-row .val.failed  { color: #dc2626; }

        /* ── BADGE STATUS ── */
        .badge {
            display: inline-flex; align-items: center;
            gap: 5px; padding: 4px 12px;
            border-radius: 20px; font-size: 12px; font-weight: 600;
        }
        .badge-success { background: #dcfce7; color: #16a34a; }
        .badge-pending { background: #fef9c3; color: #ca8a04; }
        .badge-failed  { background: #fee2e2; color: #dc2626; }
        .badge-dot {
            width: 6px; height: 6px;
            border-radius: 50%; background: currentColor;
        }

        /* ── TOMBOL ── */
        .btn-primary {
            display: block; width: 100%;
            padding: 13px; background: #22c55e;
            color: #fff; border: none; border-radius: 12px;
            font-size: 15px; font-weight: 700;
            cursor: pointer; text-decoration: none;
            text-align: center; margin-bottom: 10px;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-primary:hover { background: #16a34a; }
        .btn-primary:active { transform: scale(0.98); }

        .btn-secondary {
            display: block; width: 100%;
            padding: 11px; background: #fff;
            color: #555; border: 1.5px solid #e5e5e5;
            border-radius: 12px; font-size: 14px;
            font-weight: 500; cursor: pointer;
            text-decoration: none; text-align: center;
            margin-bottom: 10px;
            transition: border-color 0.2s;
        }
        .btn-secondary:hover { border-color: #bbb; color: #333; }

        .btn-danger {
            display: block; width: 100%;
            padding: 11px; background: #fff;
            color: #dc2626; border: 1.5px solid #fecaca;
            border-radius: 12px; font-size: 14px;
            font-weight: 500; cursor: pointer;
            text-decoration: none; text-align: center;
            transition: background 0.2s;
        }
        .btn-danger:hover { background: #fef2f2; }

        /* ── DETAIL RIWAYAT BOX ── */
        .history-box {
            background: #fff;
            border-radius: 20px;
            padding: 24px;
        }
        .history-box h3 {
            font-size: 16px; font-weight: 600;
            margin: 0 0 18px; padding-bottom: 12px;
            border-bottom: 1px solid #f0f0f0;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; font-size: 14px; }
        th { text-align: left; color: #666; font-weight: 500; }

        /* ── ANIMASI MASUK ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .status-card { animation: fadeUp 0.4s ease; }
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
            <h1>Status Pembayaran</h1>
            <div>{{ Auth::user()->name ?? 'Admin Apoteker' }}</div>
        </div>

        {{-- ════════════════════════════════════
             STATUS CARD
             ════════════════════════════════════ --}}
        <div class="status-wrap">
            <div class="status-card">

                {{-- Ikon & judul berdasarkan status --}}
                @if ($transaction->isPaid())
                    <div class="status-icon icon-success">✅</div>
                    <div class="status-title success">Pembayaran Berhasil!</div>
                    <div class="status-desc">
                        Transaksi Anda telah dikonfirmasi.<br>
                        Terima kasih telah menggunakan layanan Apotek Karya Sehat.
                    </div>

                @elseif ($transaction->isPending())
                    <div class="status-icon icon-pending">⏳</div>
                    <div class="status-title pending">Menunggu Pembayaran</div>
                    <div class="status-desc">
                        Pembayaran Anda sedang diproses.<br>
                        Selesaikan pembayaran sebelum batas waktu berakhir.
                    </div>

                @else
                    <div class="status-icon icon-failed">❌</div>
                    <div class="status-title failed">Pembayaran Gagal</div>
                    <div class="status-desc">
                        Transaksi dibatalkan atau kadaluarsa.<br>
                        Silakan buat transaksi baru untuk mencoba lagi.
                    </div>
                @endif

                {{-- Detail transaksi --}}
                <div class="detail-box">
                    <div class="detail-row">
                        <span class="key">No. Order</span>
                        <span class="val">{{ $transaction->order_id }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="key">Item</span>
                        <span class="val">{{ $transaction->item_name }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="key">Qty</span>
                        <span class="val">{{ $transaction->quantity }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="key">Total</span>
                        <span class="val">{{ $transaction->formatted_amount }}</span>
                    </div>
                    @if ($transaction->payment_type)
                    <div class="detail-row">
                        <span class="key">Metode</span>
                        <span class="val">{{ strtoupper(str_replace('_', ' ', $transaction->payment_type)) }}</span>
                    </div>
                    @endif
                    @if ($transaction->paid_at)
                    <div class="detail-row">
                        <span class="key">Waktu Bayar</span>
                        <span class="val">{{ $transaction->paid_at->format('d M Y, H:i') }}</span>
                    </div>
                    @endif
                    <div class="detail-row">
                        <span class="key">Status</span>
                        <span class="val">
                            @if ($transaction->isPaid())
                                <span class="badge badge-success">
                                    <span class="badge-dot"></span> Lunas
                                </span>
                            @elseif ($transaction->isPending())
                                <span class="badge badge-pending">
                                    <span class="badge-dot"></span> Pending
                                </span>
                            @else
                                <span class="badge badge-failed">
                                    <span class="badge-dot"></span> {{ ucfirst($transaction->status) }}
                                </span>
                            @endif
                        </span>
                    </div>
                </div>

                {{-- Tombol aksi sesuai status --}}
                @if ($transaction->isPaid())
                    <a href="{{ url('/dashboard') }}" class="btn-primary">
                        Kembali ke Dashboard
                    </a>
                    <a href="{{ route('transactions.index') }}" class="btn-secondary">
                        Lihat Riwayat Transaksi
                    </a>

                @elseif ($transaction->isPending())
                    <a href="{{ route('transactions.checkout') }}?order_id={{ $transaction->order_id }}"
                       class="btn-primary">
                        Selesaikan Pembayaran
                    </a>
                    <a href="{{ url('/dashboard') }}" class="btn-secondary">
                        Bayar Nanti
                    </a>

                @else
                    <a href="{{ route('transactions.checkout') }}" class="btn-primary">
                        Buat Transaksi Baru
                    </a>
                    <a href="{{ url('/dashboard') }}" class="btn-secondary">
                        Kembali ke Dashboard
                    </a>
                @endif

            </div>
        </div>

        {{-- ════════════════════════════════════
             RIWAYAT TRANSAKSI TERBARU
             ════════════════════════════════════ --}}
        @php
            $riwayat = \App\Models\Transaction::where('user_id', Auth::id())
                ->latest()->limit(5)->get();
        @endphp

        @if ($riwayat->count() > 0)
        <div class="history-box">
            <h3>Riwayat Transaksi Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>No. Order</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayat as $item)
                    <tr>
                        <td>{{ $item->order_id }}</td>
                        <td>{{ $item->item_name }}</td>
                        <td>{{ $item->formatted_amount }}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td>
                            @if ($item->isPaid())
                                <span class="badge badge-success"><span class="badge-dot"></span> Lunas</span>
                            @elseif ($item->isPending())
                                <span class="badge badge-pending"><span class="badge-dot"></span> Pending</span>
                            @else
                                <span class="badge badge-failed"><span class="badge-dot"></span> {{ ucfirst($item->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

    </main>
</div>
</body>
</html>