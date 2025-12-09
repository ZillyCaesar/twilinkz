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
        <h1>SLK <span class="header-yellow">T</span>idung</h1>
        <p class="subtitle">Perangkat pemantauan laut dengan desain presisi dan keandalan tinggi.</p>
    </section>

    <!-- ABOUT -->
    <section class="slk-about smooth-section">
        <div class="slk-text">
            <h2>Deskripsi Alat</h2>
            <p>
                SLK Pulau Tidung merupakan Stasiun lapang yang berfungsi sebagai titik pemantau pasang surut yang memanfaatkan sensor ultrasonik untuk membaca ketinggian muka air laut secara presisi dan mengkalifikasikan cuaca yang ada di Pulau Tidung menggunakan beberapa sensor pndukung, kemudian mengalirkan data tersebut melalui jaringan LoRa sehingga informasi tetap tersampaikan dengan andal tanpa bergantung pada jaringan seluler.
            </p>
        </div>

        <div class="slk-image">
            <img src="img/slk.jpg" alt="SLK Tidung">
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
                    <tr><td>Wind direction sensor</td><td>Sensor yang membaca arah angin</td></tr>
                    <tr><td>Wind speed sensor</td><td>Mengukur kecepatan angin dengan jangkauan 0-30 m/s</td></tr>
                    <tr><td>Rainfall sensor</td><td>Sensor curah hujan dan pembaca suhu dengan jangkauan 0-70° C dan kelembaban <100% tanpa kondensasi </td></tr>
                    <tr><td>MAX485</td><td>Mengubah sinyal output RS-485   menjadi sinyal TTL (Transistor-Transistor Logic)</td></tr>
                    <tr><td>GSM SIM800L V2</td><td>Berfungsi untuk berkomunikasi secara nirkabel melalui jaringan seluler</td></tr>
                    <tr><td>Micro SD Mobile</td><td>Modul adaptor penghubung SD card dan mikrokontroler</td></tr>
                    <tr><td>Micro SDHC 16GB</td><td>Penyimpan data parameter klimatologi dan oseanografi dari sensor</td></tr>
                    <tr><td>Antena LoRa 915 Mhz</td><td>Meningkatkan kualitas sinyal dan memperluas jangkauan komunikasi</td></tr>
                    <tr><td>Antena GSM 823 Mhz</td><td>Meningkatkan kualitas sinyal dan memperluas jangkauan komunikasi</td></tr>
                    <tr><td>Max Sonar MB7354-100</td><td>Mengukur data jarak sebagai ketinggian permukaan air</td></tr>
                </table>
            </div>

            <div class="spec-group">
                <h3>Mekanika</h3>
                <table class="spec-table">
                    <tr><td>Tiang galvanis</td><td>Sebagai tiang utama dari SLK, kaki penyangga tiang utama, dan penyangga sensor pasang-surut</td></tr>
                    <tr><td>Junction box</td><td>Wadah untuk meletakkan dan melindungi komponen utama</td></tr>
                    <tr><td>Anchor bolt</td><td>Menahan posisi tiang dan menjaga stabilitas tiang</td></tr>
                    <tr><td>Plat besi</td><td>Menjaga dan menopang komponen - komponen di tiang SLK</td></tr>
                </table>
            </div>
        </div>
    </section>

    <!-- PERAWATAN -->
    <section class="slk-steps smooth-section">
        <h2>Langkah Perawatan</h2>

        <div class="step-cards">
            <div class="step-card">
                <h4>CEK KONDISI AKI</h4>
                <p>Periksa voltase aki dengan melihat di layar SCC. Aki dalam kondisi baik akan menunjukkan angka 12.4V ke atas. Jika voltase di bawah 12V, artinya aki kurang terisi dan perlu segera dicek apakah solar panel dan SCC bekerja dengan baik.</p>
            </div>

            <div class="step-card">
                <h4>PEMERIKSAAN JUNCTION BOX</h4>
                <p>Periksa kondisi junction box dan pastikan tidak mengalami overheating. Junction box yang terlalu panas dapat merusak komponen elektronik seperti SCC dan modul sensor di dalamnya.</p>
            </div>

            <div class="step-card">
                <h4>BERSIHKAN DAN KALIBRASI SENSOR AIR LAUT</h4>
                <p>Bersihkan sensor pasang surut dari biofouling seperti lumut atau kotoran yang menempel pada permukaan sensor. Lakukan kalibrasi dengan membandingkan pembacaan sensor terhadap pengukuran manual ketinggian air. </p>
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