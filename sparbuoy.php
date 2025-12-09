<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SLK Tidung</title>
    <link rel="stylesheet" href="deskripsialat4.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo"><span class="logo-yellow">T</span>wilink</div>
    <ul class="nav-links">
        <li><a href="index.php">Beranda</a></li>
        <li class="dropdown">
            <a href="#">Data ⏷</a>
            <ul class="dropdown-content">
                <li><a href="tidung.php">SLK Tidung</a></li>
                <li><a href="pari.php">SLK Pari</a></li>
                <li><a href="buoy.php">Spar Buoy</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#">Alat ⏷</a>
            <ul class="dropdown-content">
                <li><a href="slktidung.php">SLK Tidung</a></li>
                <li><a href="slkpari.php">SLK Pari</a></li>
                <li><a href="sphericalbuoy.php">Spherical Buoy</a></li>
                <li><a href="sparbuoy.php">Spar Buoy</a></li>
            </ul>
        </li>
        <li><a href="kegiatan.php">Kegiatan</a></li>
        <li><a href="tentangkami.php" class="highlight">Tentang Kami</a></li>
    </ul>
</nav>

<div class="container">

    <!-- HEADER -->
    <section class="header">
        <h1>Spar <span class="header-yellow">B</span>uoy</h1>
        <p class="subtitle">Perangkat pemantauan laut dengan desain presisi dan keandalan tinggi.</p>
    </section>

    <!-- ABOUT -->
    <section class="slk-about smooth-section">
        <div class="slk-text">
            <h2>Deskripsi Alat</h2>
            <p>
                Spar Buoy merupakan Buoy yang berfungsi sebagai pelampung penghubung di laut yang bekerja sebagai repeater LoRa, meneruskan data dari satu perangkat ke perangkat lain agar komunikasi antar titik tetap tersambung meski tanpa jaringan seluler, sekaligus memantau perubahan posisi dan getaran melalui sensor gelombang untuk menjaga kestabilan dan kelancaran aliran data dalam sistem.
            </p>
        </div>

        <div class="slk-image">
            <img src="img/sparbuoy.jpg" alt="Spar Buoy">
        </div>
    </section>

    <!-- SPESIFIKASI -->
    <section class="slk-spec smooth-section">
        <h2>Spesifikasi Teknis</h2>

        <div class="spec-wrapper">
            <div class="spec-group">
                <h3>Elektronika</h3>
                <table class="spec-table">
                    <tr><td>Panel surya 10 WP</td><td>Mengubah energi cahaya matahari menjadi arus listrik</td></tr>
                    <tr><td>Solar Charge Controller (SCC)</td><td>Mengatur daya yang diterima aki agar stabil dan aman</td></tr>
                    <tr><td>Aki 12V 7A</td><td>Sumber utama daya listrik untuk menjalankan semua komponen</td></tr>
                    <tr><td>LM2596</td><td>Regulator penurun tegangan dari aki ke ESP 32</td></tr>
                    <tr><td>ESP32</td><td>Sebagai mikrokontroler otak utama pengatur seluruh komponen</td></tr>
                    <tr><td>LoRa SX1276</td><td>Chip transceiver nirkabel menggunakan sinyal radio dengan jangkauan 10 km</td></tr>
                    <tr><td>GPS GY-NEO6MV2</td><td>Menghitung posisi geografis, kecepatan, serta waktu dengan presisi</td></tr>
                    <tr><td>MPU 6050</td><td>Sensor gelombang yang akan mendeteksi adanya perubahan posisi atau getaran</td></tr>
                    <tr><td>Lampu Torpedo Navigator</td><td>Penanda visual pada malam hari dan identifikasi posisi buoy</td></tr>
                    <tr><td>Antena LoRa 915 Mhz</td><td>Meningkatkan kualitas sinyal dan memperluas jangkauan komunikasi</td></tr>
                </table>
            </div>

            <div class="spec-group">
                <h3>Mekanika</h3>
                <table class="spec-table">
                    <tr><td>Resin cair bening</td><td>Bahan bagian bawah buoy yang berbentuk setengah lingkaran</td></tr>
                    <tr><td>As batang stainless steel</td><td>Batang penyangga untuk solar panel</td></tr>
                    <tr><td>Triplek</td><td>Bahan penutup buoy</td></tr>
                    <tr><td>Kayu</td><td>Bahan rangka  penopang buoy</td></tr>
                    <tr><td>Rantai Kapal</td><td>Menjaga kestabilan dan posisi buoy</td></tr>
                    <tr><td>Tali Tambang</td><td>Penyambung rantai kapal</td></tr>
                    <tr><td>Paralon</td><td>Pemberat pada bagian dasar buoy</td></tr>
                    <tr><td>Penutup Paralon</td><td>Penutup bagian bawah paralon</td></tr>
                    <tr><td>Junction box</td><td>Wadah untuk meletakkan dan melindungi komponen</td></tr>
                    <tr><td>Baut Mur Stainless Steel</td><td>Penyambung dua komponen yang dapat dibongkar pasang</td></tr>
                    <tr><td>Katalis</td><td>Mempercepat proses pengerasan  resin</td></tr>
                    <tr><td>Plat stainlees steel</td><td>Penyangga dan penopang dari kedua panel surya</td></tr>
                    <tr><td>Talek</td><td>Mendempul dan menambah beban pada buoy</td></tr>
                    <tr><td>U Bolt</td><td>Mengikat dan mengamankan rantai ke bagian bawah buoy</td></tr>
                </table>
            </div>
        </div>
    </section>

    <!-- PERAWATAN -->
    <section class="slk-steps smooth-section">
        <h2>Langkah Perawatan</h2>

        <div class="step-cards">
            <div class="step-card">
                <h4>PEMBERSIHAN TERITIP SETIAP 1 BULAN SEKALI</h4>
                <p>
Bersihkan teritip dan biofouling lainnya yang menempel pada badan spar buoy. Penumpukan teritip dapat mengganggu stabilitas buoy dan mempercepat kerusakan struktur buoy.
</p>
            </div>

            <div class="step-card">
                <h4>KALIBRASI SENSOR ULANG</h4>
                <p>Lakukan kalibrasi ulang terhadap seluruh sensor yang terpasang pada spar buoy untuk memastikan akurasi data pengukuran. Kalibrasi diperlukan karena sensor dapat mengalami penurunan akurasi seiring waktu akibat paparan lingkungan laut.</p>
            </div>

            <div class="step-card">
                <h4>PENGECEKAN MASING-MASING KOMPONEN</h4>
                <p>Lakukan pengecekan terhadap komponen elektronik spar buoy, meliputi kondisi sensor, aki/baterai, solar panel, sistem komunikasi, dan kabel koneksi. Periksa tegangan aki, performa pengisian solar panel, serta kondisi fisik komponen apakah terdapat korosi, kerusakan, atau keausan.</p>
            </div>
        </div>
    </section>

</div>

</body>
</html>

<footer class="footer-new">
    <div class="footer-center">

        <!-- SOSMED -->
        <div class="footer-social-icons">
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-youtube"></i></a>
            <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="#"><i class="fa-brands fa-linkedin"></i></a>
            <a href="#"><i class="fa-brands fa-tiktok"></i></a>
        </div>

        <!-- LOGO + NAME -->
        <div class="footer-logo-block">
            <img src="image/twilinklogo.png" class="footer-main-logo" alt="logo">
            <h2 class="footer-title"><span>T</span>wilink</h2>
        </div>

        <!-- SLOGAN -->
        <p class="footer-slogan">Connecting Through Love</p>

        <!-- CONTACT -->
        <p class="footer-contact">
            E: info@twilink.com &nbsp;|&nbsp; WA: +62 800 0000 0000
        </p>

    </div>
</footer>
</div>