<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Apotek Karya Sehat</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

<header class="navbar">
    <div class="logo">
        <strong>APOTEK<br>KARYA SEHAT</strong>
    </div>
    <nav>
        <a href="#">Beranda</a>
        <a href="#">Artikel</a>
        <a href="#">Kontak Kami</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-text">
        <h1>Hallo, Selamat Datang</h1>
        <p>
            Apotek Karya Sehat dijalankan oleh tenaga profesional yang memiliki keahlian
            dan pengalaman di bidang farmasi serta kesehatan.
        </p>

        <p class="tagline">
            Platform Apotek Termurah, Terjangkau, Terpercaya
        </p>

        <div class="btn-group">
            <a href="{{ route('login') }}" class="btn">Masuk</a>
            <a href="#" class="btn outline">Daftar</a>
        </div>
    </div>

    <div class="hero-image">
        <img src="{{ asset('images/medicine.png') }}" alt="Medicine">
    </div>
</section>

<footer class="footer">
    <div class="footer-container">

        <div class="footer-brand">
            <p>
                Apotek Karya Sehat menyediakan layanan kesehatan
                terpercaya dan terjangkau untuk masyarakat.
            </p>
        </div>

        <div class="footer-column">
            <h4>Layanan</h4>
            <ul>
                <li>Resep & Konsultasi</li>
                <li>Pembelian Obat</li>
                <li>Cek Pengiriman</li>
                <li>Vitamin & Suplemen</li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>Informasi</h4>
            <ul>
                <li>Tentang Apotek</li>
                <li>Artikel Kesehatan</li>
                <li>Promo & Diskon</li>
                <li>FAQ</li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>Bantuan</h4>
            <ul>
                <li>Pusat Bantuan</li>
                <li>Kontak Kami</li>
                <li>Kebijakan Pengembalian</li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>Ikuti Kami</h4>
            <div class="social-icons">
                <a href="#">FB</a>
                <a href="#">IG</a>
                <a href="#">TW</a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        © 2025 Apotek Karya Sehat. All rights reserved.
    </div>
</footer>

</body>
</html>
