<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Twilink - Kegiatan</title>
    <link rel="stylesheet" href="kegiatan4.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Pindahkan script ke dalam head -->
    <script>
    window.addEventListener("scroll", () => {
        const progressBar = document.querySelector(".timeline_progress-bar");
        const circles = document.querySelectorAll(".timeline_circle");

        let lastVisibleCircle = 0;

        circles.forEach(circle => {
            const rect = circle.getBoundingClientRect();

            if (rect.top < window.innerHeight * 0.5) {
                lastVisibleCircle = circle.offsetTop;
                circle.classList.add("glow");
            } else {
                circle.classList.remove("glow");
            }
        });

        progressBar.style.height = lastVisibleCircle + "px";
    });
    </script>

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

<<section class="hero-card-section">
    <div class="hero-card">

        <!-- HEADER DALAM KARTU -->
        <div class="hero-header">
            <h2>ROADMAP <span class="header-accent">TWILINK</span></h2>
            <p class="hero-desc">
                Menyajikan perjalanan pengembangan, kegiatan, serta dokumentasi aktivitas dalam timeline interaktif dan terstruktur.
            </p>
        </div>

        <!-- KARTU MENU DALAM KARTU YANG SAMA -->
        <div class="hero-menu-wrapper">
            <a href="#roadmap-section" class="hero-menu-card">
                <h3>Roadmap</h3>
                <p>Lihat alur dan perjalanan pengembangan.</p>
            </a>

            <a href="#kegiatan-section" class="hero-menu-card">
                <h3>Kegiatan Kami</h3>
                <p>Dokumentasi acara & aktivitas komunitas.</p>
            </a>
        </div>

    </div>
</section>



<!-- tambahkan spacer agar scroll-nya turun bener -->
<div id="roadmap-section" style="padding-top:80px; margin-top:-80px;"></div>


    </div>
</section>
<script>
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute("href"))
            .scrollIntoView({ behavior: "smooth" });
    });
});
</script>

<div id="roadmap-section" style="padding-top:80px; margin-top:-80px;"></div>

    <!-- TIMELINE SECTION -->
    <div class="section-timeline">
        <div class="container">
            <div class="timeline_component">
                <div class="timeline_progress">
                    <div class="timeline_progress-bar"></div>
                </div>

                <!-- TIMELINE ITEMS -->
                
<!-- 2025 -->
<div class="timeline_item">
  <div class="timeline_left"><div class="timeline_date-text">24 Desember 2025</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-xlarge"><div class="timeline_text">Deployment alat di Pulau Pari dan Pulau Tidung</div></div>
    <div class="timeline_image-wrapper"><img src="image/pulauparitidung.jpg" loading="lazy" width="480" /></div>
  </div>
</div>

<!-- 2026 -->
<div class="timeline_item">
  <div class="timeline_left"><div class="timeline_date-text">25 Desember 2025</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-medium">
      <div class="timeline_text">Pada tanggal ini, kami melakukan sosialisasi alat dan juga membagikan buku panduan penggunaan dan perawatan alat.</div>
    </div>
    <div class="timeline_image-wrapper"><img src="image/paritidung.jpg" loading="lazy" width="480" /></div>
  </div>
</div>

<!-- 2027 -->
<div class="timeline_item">
  <div class="timeline_left"><div class="timeline_date-text">26 Desember 2025</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-medium"><div class="timeline_text">Penanaman mangrove dan coastal clean up sebagai bagian dari rangkaian pengabdian masyarakat dan lingkungan dilaksanakan.</div></div>
    <div class="timeline_image-wrapper margin-bottom-medium"><img src="image/pramuka.jpg" loading="lazy" width="480" /></div>
  </div>
</div>

<!-- 2028 -->
<div class="timeline_item">
  <div class="timeline_left"><div class="timeline_date-text">2028</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-medium"><div class="timeline_text">Pulau Harapan, 9,5 km dari Pulau Pramuka, memiliki ekosistem laut kaya. Pemasangan TWILINK pada 2028 akan meningkatkan komunikasi real-time untuk nelayan dan wisata.</div></div>
    <div class="timeline_image-wrapper margin-bottom-medium"><img src="image/harapan.jpg" loading="lazy" width="480" /></div>
  </div>
</div>

<!-- 2029 -->
<div class="timeline_item">
  <div class="timeline_left"><div class="timeline_date-text">2029</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-medium"><div class="timeline_text">Pulau Sepa berjarak 9,5 km dari Pulau Pramuka. Kehadiran LoRa pada 2029 akan meningkatkan aktivitas pariwisata secara aman, mengurangi risiko kapal kandas, dan melindungi ekosistem.</div></div>
    <div class="timeline_image-wrapper"><img src="image/sepa.jpg" loading="lazy" width="480" /></div>
  </div>
</div>

                <div class="overlay-fade-top"></div>
                <div class="overlay-fade-bottom"></div>
            </div>
        </div>

        <div style="height: 24vh;"></div>
    </div>
</div>
<section class="kegiatan-section-final" id="kegiatan-section">
    <h2 class="kegiatan-final-title">Dokumentasi Kegiatan</h2>
    <p class="kegiatan-final-desc">
        Berikut adalah aktivitas riset, pembangunan, edukasi, dan pengabdian yang telah dilakukan oleh tim TWILINK.
    </p>

    <div class="kegiatan-slider">

        <!-- CARD 1 -->
        <div class="kegiatan-card">
            <img src="image/proposal.png" alt="">
            <div class="kegiatan-card-body">
                <h3>3 November 2025</h3>
                <p>Penyusunan proposal Twilink</p>
            </div>
        </div>

        <!-- CARD 2 -->
        <div class="kegiatan-card">
            <img src="image/fotoprof.jpeg" alt="">
            <div class="kegiatan-card-body">
                <h3>6 November 2025</h3>
                <p>Audiensi perihal perizinan penggunaan alat dan bahan workshop instrumen dan robotika kelautan ITK IPB</p>
            </div>
        </div>

        <!-- CARD 3 -->
        <div class="kegiatan-card">
            <img src="image/buoy.jpg" alt="">
            <div class="kegiatan-card-body">
                <h3>8 November 2025</h3>
                <p>Pembuatan rangka Spherical Buoy dan Spar Buoy</p>
            </div>
        </div>

        <!-- CARD 4 -->
        <div class="kegiatan-card">
            <img src="image/lorara.jpg" alt="">
            <div class="kegiatan-card-body">
                <h3>14 November 2025</h3>
                <p>Pemantapan konfigurasi LoRa</p>
            </div>
        </div>

        <!-- CARD 5 -->
        <div class="kegiatan-card">
            <img src="image/web.png" alt="">
            <div class="kegiatan-card-body">
                <h3>28 November 2025</h3>
                <p>Awal pembuatan website Twilink</p>
            </div>
        </div>

        <!-- CARD 6 -->
        <div class="kegiatan-card">
            <img src="image/tes lora.jpg" alt="">
            <div class="kegiatan-card-body">
                <h3>30 November 2025</h3>
                <p>Tes kedap dan komunikasi LoRa dan GSM</p>
            </div>
        </div>
        <div class="kegiatan-card">
            <img src="image/penyusunanrangkaian.jpeg" alt="">
            <div class="kegiatan-card-body">
                <h3>6 Desember 2025</h3>
                <p>Penyusunan rangkaian elektronika</p>
            </div>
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