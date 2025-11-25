<?php
session_start();

if (isset($_GET["welcome"]) && isset($_SESSION["user"])) {
    echo "<script>alert('Selamat datang, " . $_SESSION['user']['nama'] . "!');</script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajah Travel</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>

    <!-- Navbar -->
    <header>
        <div class="top-nav">
            <!-- Bagian Kiri: Logo + Text -->
            <div class="left">
                <img src="../gambar/N-removebg-preview.png" alt="Logo" class="logo-img">
                <span class="logo-text">JELAJAH TRAVEL</span>
            </div>

            <!-- Bagian Tengah: Search -->
            <div class="search-container">
                <input type="text" placeholder="Cari Destinasi Atau Aktivitas" class="search-bar">
                <span class="search-icon">🔍</span>
            </div>


            <!-- Bagian Kanan (opsional untuk menu, login, dll) -->
            <div class="right">
                <!-- Pilihan Bendera -->
                <div class="select-wrapper">
                    <select class="flag-select">
    <option value="id" selected>🇮🇩 Indonesia</option>
    <option value="us">🇺🇸 English</option>
    <option value="jp">🇯🇵 Japan</option>
    <option value="kr">🇰🇷 Korea</option>
    </select>
                </div>

                <!-- Pilihan Mata Uang -->
                <div class="select-wrapper">
                    <select class="currency-select">
    <option value="idr" selected>IDR</option>
    <option value="usd">USD</option>
    <option value="jpy">JPY</option>
    <option value="krw">KRW</option>
    </select>

                </div>
                <a href="pages/home.html">Bantuan</a>
                <a href="../php/regist.php">Singup</a>
                <a href="../php/login.php">Login</a>
            </div>
        </div>
</header>
<!-- Bottom nav -->
<div class="bottom-nav">
<div class="nav-wrapper"> <!-- ini pembungkus -->
    <div class="dropdown">
    <a href="#">Area Populer</a>
    <div class="dropdown-area">
        <div class="dropdown-container">
            <div class="populer-grid">
            <div class="populer-item">
                <img src="../gambar/bener iklan/64702bde005eb.jpg" alt="Jepang">
                <div>
                <span>Aktivitas menarik di</span>
                <strong>Raja Ampat</strong>
        </div>
    </div>
            <div class="populer-item">
            <img src="../gambar/bener iklan/Bali.png.jpeg" alt="Cina">
            <div>
                <span>Aktivitas menarik di</span>
                <strong>Bali</strong>
        </div>
    </div>
                <div class="populer-item">
            <img src="../gambar/bener iklan/premium_photo-1682091701734-098893d659e2.avif" alt="Cina">
            <div>
                <span>Aktivitas menarik di</span>
                <strong>Korea</strong>
        </div>
    </div>
                <div class="populer-item">
            <img src="../gambar/bener iklan/8e0842284dd4fc3888591ebb3d1bdb5d.jpg" alt="Cina">
            <div>
                <span>Aktivitas menarik di</span>
                <strong>Singapore</strong>
        </div>
    </div>
            <div class="populer-item">
            <img src="../gambar/bener iklan/Young-Japanese-woman-in-a-traditional-Kimono-dress-at-Kiyomizu-dera-temple-in-Kyoto-Japan.jpg.avif" alt="Singapura">
            <div>
                <span>Aktivitas menarik di</span>
                <strong>Jepang</strong>
        </div>
            </div>
        </div>
        </div>
    </div>
    </div>

    <!-- Link nav lain -->
    <a href="#">Destinasi Populer</a>
    <a href="#">Tempat Populer</a>
    <a href="#">Riwayat Pesanan</a>
</div>
</div>

</header>

    </header>

    <!-- Carousel -->
    <section class="carousel">
        <!-- Radio controls -->
        <input type="radio" name="slide" id="slide1" checked hidden>
        <input type="radio" name="slide" id="slide2" hidden>
        <input type="radio" name="slide" id="slide3" hidden>

        <!-- Container gambar -->
        <div class="carousel-container">
            <div class="slide"><img src="../gambar/bener iklan/1279674.jpg" alt="Travel 1"></div>
            <div class="slide"><img src="../gambar/bener iklan/thumb-1920-874982.jpg" alt="Travel 2"></div>
            <div class="slide"><img src="../gambar/bener iklan/travel-ibk7fgrvtvhs7qzg.jpg" alt="Travel 3"></div>
        </div>
    <!-- === FORM TIKET PESAWAT === -->
    <div class="booking-box">
        <h2>✈ PILIHAN UTAMA UNTUK JELAJAH DUNIA<br><span>TIKET PESAWAT</span></h2>
    <form action="tiket.php" method="post" class="booking-form">
    <div class="form-frame">
    <!-- Baris 1: DARI & TUJUAN -->
    <div class="input-group">
        <label>Asal</label>
        <input type="text" name="asal" placeholder="Makassar">
    </div>

    <div class="swap-icon" title="Tukar arah">
        <i class="fa fa-exchange-alt"></i>
    </div>

    <div class="input-group">
        <label>Tujuan</label>
        <input type="text" name="tujuan" placeholder="Raja Ampat">
    </div>

    
    <!-- Baris 2: TANGGAL -->
    <div class="input-group">
        <label>Tanggal Pergi</label>
        <input type="date" name="tgl_pergi" required>
    </div>

    <div class="input-group">
        <label>Tanggal Pulang</label>
        <input type="date" name="tgl_pulang">
    </div>

    <!-- Baris 3: PENUMPANG & KELAS -->
    <div class="input-group">
        <label> Dewasa</label>
        <input type="number" name="dewasa" min="0" value="1">
    </div>

    <div class="input-group">
        <label> Anak-anak</label>
        <input type="number" name="anak" min="0" value="0">
    </div>
    <div class="input-group">
    <label>Kelas</label>
    <select name="kelas" required>
    <option value="Economy">Economy</option>
    <option value="BusinessClass">BusinessClass</option>
    <option value="FirstClass">FirstClass</option>
    </select>
</select>
<!-- 🔹 Tombol cari ikon di samping kelas -->
    <button type="submit" class="icon-search" title="Cari Tiket">
    <i class="fa fa-search"></i>
    </button>
    </div>
    </div>
</form>
</div>
        <!-- Tombol navigasi (tumpuk jadi 2 posisi) -->
        <div class="controls">
            <!-- Prev buttons -->
            <label for="slide3" class="prev" id="p1">⟨</label>
            <label for="slide1" class="prev" id="p2">⟨</label>
            <label for="slide2" class="prev" id="p3">⟨</label>
            <!-- Next buttons -->
            <label for="slide2" class="next" id="n1">⟩</label>
            <label for="slide3" class="next" id="n2">⟩</label>
            <label for="slide1" class="next" id="n3">⟩</label>
        </div>
    </section>

    <!-- Liburan -->
<section class="liburan">
<h2>Liburan Ke mana Ya?</h2>
<div class="destinations">
    <form action="tiket.php" method="post">
    <input type="hidden" name="destinasi" value="Raja Ampat">
    <button type="submit" class="card">
        <img src="../gambar/bener iklan/64702bde005eb.jpg" alt="">
        <p>Raja Ampat</p>
    </button>
    </form>

    <form action="tiket.php" method="post">
    <input type="hidden" name="destinasi" value="Rinjani">
    <button type="submit" class="card">
        <img src="../gambar/bener iklan/Bali.png.jpeg" alt="">
        <p>Bali</p>
    </button>
    </form>

    <form action="tiket.php" method="post">
    <input type="hidden" name="destinasi" value="Korea">
    <button type="submit" class="card">
        <img src="../gambar/bener iklan/premium_photo-1682091701734-098893d659e2.avif" alt="">
        <p>Korea</p>
    </button>
    </form>

    <form action="tiket.php" method="post">
    <input type="hidden" name="destinasi" value="Singapore">
    <button type="submit" class="card">
        <img src="../gambar/bener iklan/8e0842284dd4fc3888591ebb3d1bdb5d.jpg" alt="">
        <p>Singapura</p>
    </button>
    </form>

    <form action="tiket.php" method="post">
    <input type="hidden" name="destinasi" value="Jepang">
    <button type="submit" class="card">
        <img src="../gambar/bener iklan/Young-Japanese-woman-in-a-traditional-Kimono-dress-at-Kiyomizu-dera-temple-in-Kyoto-Japan.jpg.avif" alt="">
        <p>Jepang</p>
    </button>
    </form>
</div>

<div class="lihat-semua-container">
    <a href="destinations.html" class="lihat-semua">Lihat Semua</a>
</div>
</section>

    
    <!-- Kenapa -->
    <section class="kenapa">
        <!-- Overlay hitam transparan biar teks kebaca -->
        <div class="overlay"></div>
        <h2>| KENAPA JELAJAH TRAVEL?</h2>
        <!-- Tombol dipindahkan ke sini -->
        <h3>Agen Travel Wisata Terpercaya Untuk Liburan</h3>
        <div class="features">
            <div class="feature">
                <div class="icon">🔒</div>
                <p>
                    Agen Perjalanan Terpercaya<br>
                    <small>Liburan aman dengan layanan profesional.</small>
                </p>
            </div>
            <div class="feature">
                <div class="icon">🏷️</div>
                <p>
                    Paket Wisata & Harga Transparan<br>
                    <small>Tour lengkap tanpa biaya tersembunyi.</small>
                </p>
            </div>
            <div class="feature">
                <div class="icon phone">📞</div>
                <p>
                    Customer Support 24/7<br>
                    <small>Siap membantu 24 jam dengan driver berpengalaman.</small>
                </p>
            </div>
        </div>
    </section>

    <!-- Video -->
    <!-- Bagian Bawah (Video YouTube) -->
    <section class="bottom-section">
        <div class="video-container">

            <!-- trigger tersembunyi -->
            <input type="checkbox" id="playToggle" hidden>

            <!-- Thumbnail + tombol play -->
            <label for="playToggle" class="thumbnail-wrapper">
    <img src="../gambar/bener/wonderful_indonesia.jpg" 
        alt="Wonderful Indonesia" class="thumbnail">
    <div class="play-button">
        <img src="https://upload.wikimedia.org/wikipedia/commons/4/42/YouTube_icon_%282013-2017%29.png" alt="Play Button">
    </div>
    </label>

            <!-- Video -->
            <div class="video-box">
                <iframe width="560" height="315" src="https://www.youtube.com/embed/tRxagnoYPoM?autoplay=1&mute=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
</iframe>

            </div>

        </div>
    </section>

    <head>
        <!-- tambahkan ini di head -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    </head>
    <!-- Footer -->
    <footer>
        <div class="about">
            <h2>Tentang Kami</h2>
            <img src="../gambar/N-removebg-preview.png" alt="logo" class="about-img">
            <p>Jl. veteran 30, Makassar Ruko Sunset Indah II No.9, Makassar 80641</p>
            <p>
                <i class="fa-solid fa-envelope"></i>
                <a href="mailto:Jelajah@gmail.com">Jelajah@gmail.com</a>
            </p>

            <p>
                <i class="fa-brands fa-whatsapp"></i>
                <a href="https://wa.me/081246323998" target="_blank">081246323998</a>
            </p>
            <p>
                <i class="fa-brands fa-instagram"></i>
                <a href="https://instagram.com/akunmu" target="_blank">Jelajah Travel</a>
            </p>
            <p>
                <i class="fa-brands fa-facebook"></i>
                <a href="https://facebook.com/akunmu" target="_blank">Jelajah Travel</a>
            </p>
        </div>
        <div class="links">
            <h3>Halaman Kami</h3>
            <ul>
                <li><a href="#">Tentang Kami</a></li>
                <li><a href="#">Galeri</a></li>
                <li><a href="#">Kontak</a></li>
                <li><a href="#">Syarat & Ketentuan</a></li>
            </ul>
        </div>
        <div class="payment">
            <h3>Metode Pembayaran</h3>
            <p>Di Jelajah Travel, kami sangat menjaga keamanan online Ada Semua pembayaran yang diproses dijamin aman dan terenkripsi</p>
            <p>Anda dapat melakukan pembayaran menggunakan metode berikut:</p>
            <img src="../gambar/Payment/logo_bca,_bank_mandiri,_bni,_bri_(1)_1689600101.jpg" alt="BRI" class="img-pembayaran">
            <img src="../gambar/Payment/Salinan logo_bca,_bank_mandiri,_bni,_bri_(1)_1689600101 2.jpg" alt="BNI" class="img-pembayaran">
            <img src="../gambar/Payment/IMG_3733.jpg" alt="BTN" class="img-pembayaran">
            <img src="../gambar/Payment/Salinan logo-bank-indonesia 2.jpg" alt="MANDIRI" class="img-pembayaran">
            <img src="../gambar/Payment/logo_bca,_bank_mandiri,_bni,_bri_(1)_1689600101 2.jpg" alt="BCA" class="img-pembayaran">
            <img src="../gambar/Payment/IMG_3734.jpg" alt="BSI" class="img-pembayaran">
            <img src="../gambar/Payment/logo-bank-indonesia.jpg" alt="PERMATABANK" class="img-pembayaran">
            <img src="../gambar/Payment/logo-bank-indonesia 2.jpg" class="img-pembayaran">
        </div>
    </footer>
    <script src="../js/home.js"></script>
</body>

</html>