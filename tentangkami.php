<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "diklat";
$koneksi = new mysqli($host, $username, $password, $database);
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Twilink • Tentang Kami</title>
    <link rel="stylesheet" href="tentangkami2.css" />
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

<!-- HEADER -->
<section class="header">
    <h1><span class="header-yellow">T</span>entang Kami</h1>
</section>

<!-- HERO -->
<<section class="about-box">
    <div class="about-content">
        <div class="about-text">
            <h2>Siapa Kami?</h2>
            <p>
                Twilink adalah platform pemantauan laut berbasis IoT yang dikembangkan untuk meningkatkan
                keselamatan, efisiensi, dan akurasi data di lingkungan pesisir.
            </p>
            <p>
                Kami percaya bahwa teknologi adalah jembatan antara manusia dan lautan memastikan setiap
                perjalanan, penelitian, dan operasi berjalan lebih aman dan terukur.
            </p>
        </div>

    <div class="about-image">
        <img src="image/tim.png" alt="Tim Kami" />
    </div>
</section>

<!-- STATISTICS / COUNTERS -->
<section class="stats">
    <div class="stat-box">
        <h1>2</h1>
        <p>PEMBINA DAN PEMBIMBING</p>
    </div>
    <div class="stat-box">
        <h1>10</h1>
        <p>SUPERVISOR</p>
    </div>
    <div class="stat-box">
        <h1>14</h1>
        <p>ANGGOTA TIM</p>
    </div>
    <div class="stat-box">
        <h1>74</h1>
        <p>HARI PEMBUATAN</p>
    </div>
</section>

<!-- PEMBINA -->
<section class="team-section">
    <h2>Pembina dan Pembimbing</h2>

    <div class="team-grid">
        <div class="team-card">
            <img src="image/tim.png" />
            <h4>Prof. Dr. Ir. Indra Jaya, M. Sc.</h4>
            <p>Pembimbing</p>
        </div>

        <div class="team-card">
            <img src="image/tim.png" />
            <h4>Muhammad Iqbal, S.Pi., M.Si.</h4>
            <p>Pembina</p>
        </div>
    </div>
</section>

<!-- SUPERVISOR (11 org, scroll horizontal) -->
<section class="scroll-section">
    <h2>Supervisor</h2>

    <div class="scroll-wrapper">
        <div class="scroll-container">

            <!-- ulangi CARD sebanyak 11 -->
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Muhammad Ridha Ramadhan</h4>
                <p>Supervisor Desain dan Mekanika</p>
            </div>

            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Tito Dzullyardana Putra</h4>
                <p>Supervisor Desain dan Mekanika</p>
            </div>

            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Risang Adjie Pantjar Rabbani</h4>
                <p>Supervisor Desain dan Mekanika</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Akbar Hannan Ibrahim</h4>
                <p>Supervisor Elektronika</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Ardella Insya Firmanti</h4>
                <p>Supervisor Elektronika</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Nabila Aishi Octaviana</h4>
                <p>Supervisor Pemrograman Alat</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Rizkian Wahid Saputra</h4>
                <p>Supervisor Pemrograman Alat</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Tiara Anggraeni</h4>
                <p>Supervisor Pemrograman Website</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Daniel Hermans Manurung</h4>
                <p>Supervisor Pemrograman Website</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Sabrinna Tijjani Sari</h4>
                <p>Supervisor Administrasi</p>
            </div>
            <!-- ... lanjutkan sampai 11 orang ... -->

        </div>
    </div>
</section>

<!-- PESERTA (Program 2 + Elektro 4 + Mekanik 5 + Admin 3 = 14) -->
<section class="scroll-section">
    <h2>Tim</h2>

    <div class="scroll-wrapper">
        <div class="scroll-container">

            <!-- total 14 card -->
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Vania Siti Fauziah</h4>
                <p>Divisi Desain dan Mekanika</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Daffa Putra Annaba</h4>
                <p>Divisi Desain dan Mekanika</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Izzat Muhammad Athar</h4>
                <p>Divisi Desain dan Mekanika</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Cipta Wirya Pratama</h4>
                <p>Divisi Desain dan Mekanika</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Ghaniya Elmira Qisthi A.</h4>
                <p>Divisi Desain dan Mekanika</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Zilly Caesar Ibrahim</h4>
                <p>Divisi Program</p>
            </div>
           <div class="h-card">
                <img src="image/tim.png" />
                <h4>Dhafin Fakhridza Hidayat</h4>
                <p>Divisi Program</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Muhammad Dzaki Aulia</h4>
                <p>Divisi Elektro</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Deydra Alnayza R</h4>
                <p>Divisi Elektro</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Salmaa Maisuun</h4>
                <p>Divisi Elektro</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Nopia Alpina Pratiwi</h4>
                <p>Divisi Elektro</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Fitri Aulia</h4>
                <p>Divisi Administrasi</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Vebri Diaz Triyana</h4>
                <p>Divisi Administrasi</p>
            </div>
            <div class="h-card">
                <img src="image/tim.png" />
                <h4>Aprilliani Setyaningsih</h4>
                <p>Divisi Administrasi</p>
            </div>
            <!-- lanjut sampai total 14 orang -->

        </div>
    </div>
</section>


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

</body>
</html>