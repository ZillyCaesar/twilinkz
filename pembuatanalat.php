<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Twilink - Kegiatan</title>
    <link rel="stylesheet" href="pembuatanalat2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<script>
window.addEventListener("scroll", () => {
    const progressBar = document.querySelector(".timeline_progress-bar");
    const circles = document.querySelectorAll(".timeline_circle");

    let lastVisibleCircle = 0;

    circles.forEach(circle => {
        const rect = circle.getBoundingClientRect();

        if (rect.top < window.innerHeight * 0.5) {
            lastVisibleCircle = circle.offsetTop;
            circle.classList.add("glow"); // tambahkan glow
        } else {
            circle.classList.remove("glow"); // hilangkan glow
        }
    });

    progressBar.style.height = lastVisibleCircle + "px";
});
</script>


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

<div class="page-wrapper">

    <!-- HEADER -->
    <div class="section-timeline-heading">
        <div class="container">
            <div class="padding-vertical-xlarge">
                <div class="timeline-main_heading-wrapper">
                    <div class="margin-bottom-medium">
                        <h2>Pembuatan Alat <span class="header-twilink">Kami</span></h2>
                    </div>
                    <p class="paragraph-large">
                        Kami membangun alat TWILINK dengan memanfaatkan teknologi LoRa (Long Range) untuk komunikasi jarak jauh. Alat ini dirancang khusus untuk memenuhi kebutuhan komunikasi di wilayah kepulauan yang sulit dijangkau oleh jaringan konvensional. Dengan menggunakan modul LoRa, alat ini mampu mengirimkan data dalam jarak yang sangat jauh dengan konsumsi daya yang rendah, sehingga sangat cocok untuk digunakan di lingkungan laut.
                    </p>
                </div>
</div>
    </div>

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
  <div class="timeline_left"><div class="timeline_date-text">3 November 2025</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-xlarge"><div class="timeline_text">Penyusunan Proposal</div></div>
    <div class="timeline_image-wrapper"><img src="image/proposal.png" loading="lazy" width="480" /></div>
  </div>
</div>

<!-- 2026 -->
<div class="timeline_item">
  <div class="timeline_left"><div class="timeline_date-text">6 November 2025</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-medium">
      <div class="timeline_text">Audiensi perihal perizinan penggunaan alat dan bahan workshop instrumen dan robotika kelautan ITK IPB</div>
    </div>
    <div class="timeline_image-wrapper"><img src="image/fotoprof.jpeg" loading="lazy" width="480" /></div>
  </div>
</div>

<!-- 2027 -->
<div class="timeline_item">
  <div class="timeline_left"><div class="timeline_date-text">8 November 2025</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-medium"><div class="timeline_text">Pembuatan rangka Spherical Buoy dan Spar Buoy</div></div>
    <div class="timeline_image-wrapper margin-bottom-medium"><img src="image/buoy.jpg" loading="lazy" width="480" /></div>
  </div>
</div>

<!-- 2028 -->
<div class="timeline_item">
  <div class="timeline_left"><div class="timeline_date-text">14 November 2025</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-medium"><div class="timeline_text">Pemantapan konfigurasi LoRa.</div></div>
    <div class="timeline_image-wrapper margin-bottom-medium"><img src="image/lorara.jpg" loading="lazy" width="480" /></div>
  </div>
</div>
<div class="timeline_item">
  <div class="timeline_left"><div class="timeline_date-text">28 November 2025</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-medium"><div class="timeline_text">Pembuatan website Twilink.</div></div>
    <div class="timeline_image-wrapper"><img src="image/web.png" loading="lazy" width="480" /></div>
  </div>
</div>
<div class="timeline_item">
  <div class="timeline_left"><div class="timeline_date-text">30 November 2025</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-medium"><div class="timeline_text">Tes kedap dan komunikasi LoRa dan GSM.</div></div>
    <div class="timeline_image-wrapper"><img src="image/tes lora.jpg" loading="lazy" width="480" /></div>
  </div>
</div>
<div class="timeline_item">
  <div class="timeline_left"><div class="timeline_date-text">6 Desember 2025</div></div>
  <div class="timeline_centre"><div class="timeline_circle"></div></div>
  <div class="timeline_right">
    <div class="margin-bottom-medium"><div class="timeline_text">Penyusunan rangkaian elektronika.</div></div>
    <div class="timeline_image-wrapper"><img src="image/penyusunanrangkaian.jpeg" loading="lazy" width="480" /></div>
  </div>
</div>
</div>
                <div class="overlay-fade-top"></div>
                <div class="overlay-fade-bottom"></div>
            </div>
        </div>

        <div style="height: 24vh;"></div>
    </div>
</div>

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