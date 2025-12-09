<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "diklat";
$koneksi = new mysqli($host, $username, $password, $database);
if ($koneksi->connect_error) { die("Koneksi gagal: " . $koneksi->connect_error); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Twilink</title>
    <link rel="stylesheet" href="beranda7.css" />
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
<header class="header">
    <h1><span class="header-yellow">T</span>wilink</h1>
</header>

<!-- HERO -->
<section class="hero">
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <h2>Monitoring Cuaca Berbasis LoRa</h2>
        <p>Menghubungkan riset, masyarakat, dan teknologi secara real-time.</p>
        <a href="#akses" class="cta-button">Cara Mengakses Data</a>
    </div>

    <div class="coverflow-wrapper">
    <div class="coverflow-carousel">
        <img src="image/1.png" class="cover-item active">
        <img src="image/1.png" class="cover-item right1">
        <img src="image/1.png" class="cover-item right2">
        <img src="image/1.png" class="cover-item left1">
        <img src="image/1.png" class="cover-item left2">
    </div>

    <button class="cover-btn prev">❮</button>
    <button class="cover-btn next">❯</button>
</div>

<script>
document.querySelector('a[href="#akses"]').addEventListener('click', function(e) {
    e.preventDefault();
    document.querySelector('#akses').scrollIntoView({
        behavior: "smooth"
    });
});
</script>
<!-- SPONSOR & PARTNER -->
<section class="sponsor-wrapper"; style="margin-top: 30px;">
    <div class="sponsor-card">
        <h3>Sponsor & Partner</h3>

        <div class="sponsor-logos">

            <!-- Contoh: tinggal ganti gambarnya -->
            <div class="sponsor-item">
                <img src="image/pertlubri.png" alt="Sponsor 1">
            </div>

            <div class="sponsor-item">
                <img src="image/sponsor2.png" alt="Sponsor 2">
            </div>

            <div class="sponsor-item">
                <img src="image/sponsor3.png" alt="Sponsor 3">
            </div>

        </div>
    </div>
</section>

    <div class="hero-cards">
        <div class="hero-row">
            <div class="hero-card">
                <h3>Apa itu Twilink?</h3>
                <p>Twilink merupakan sistem pemantauan cuaca otomatis yang dirancang untuk beroperasi baik secara daring maupun luring. Alat ini terdiri dari dua stasiun utama yang berfungsi sebagai pusat pengumpulan dan pengolahan data, serta dua jenis buoy yaitu Spherical Buoy dan Spar Buoy yang ditempatkan di perairan untuk mengukur berbagai parameter cuaca, pasang surut, dan gelombang air laut. Melalui integrasi sensor cuaca, sistem komunikasi, dan modul kontrol yang saling terhubung, Twilink mampu melakukan pengamatan kondisi lingkungan secara real-time dan berkelanjutan.<br></br>
	Prinsip kerja Twilink mengadaptasi konsep Automatic Weather Station (AWS) dengan kemampuan transmisi data. Transmisi data dalam mode daring dikirimkan dan ditampilkan melalui website yang memungkinkan pemantauan jarak jauh oleh pengguna. Sementara mode luring, memanfaatkan teknologi komunikasi LoRa dan Meshtastic yang memungkinkan pertukaran data secara efisien tanpa bergantung pada jaringan internet. Dengan desain yang fleksibel dan sistem komunikasi ganda, Twilink diharapkan dapat menjadi solusi inovatif untuk pemantauan cuaca dan kondisi perairan di berbagai lokasi, termasuk daerah terpencil atau dengan keterbatasan akses jaringan.</p>
            </div>

            <div class="hero-card">
                <h3>Tujuan Kami</h3>
                <p> 1. Mendeteksi dan memantau kondisi cuaca dan pasang surut untuk mendukung segala bentuk aktivitas di Pulau Tidung dan Pulau Pari.<br></br>
                    2. Membangun layanan komunikasi gratis berbasis Meshtastic yang memungkinkan masyarakat di kedua pulau saling terhubung tanpa jaringan seluler atau internet, sekaligus membangun ekosistem komunikasi offline yang mandiri antara dua pulau, baik dengan maupun tanpa ketersediaan jaringan seluler.<br></br>
                    3. Menyediakan informasi cuaca secara online dan real-time bagi masyarakat di luar pulau untuk mendukung kelancaran pariwisata dan aktivitas ekonomi.</p>
            </div>
        </div>

        <div class="hero-row-full">
            <div class="hero-card map-card-large">
                <h3>Peta Alat</h3>
                <p>Berikut lokasi alat monitoring laut Twilink secara langsung:</p>

                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/d/u/0/embed?mid=1D6FYBqFYJK7MWKXf3SYuXfXLRMJPPI8&ehbc=2E312F&noprof=1"
                        style="border:0; width:100%; height:600px; border-radius:18px;"
                        allowfullscreen
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- AKSES DATA -->
<section id="akses" class="akses-wrapper">
    <h2 class="section-title">Cara <span>Mengakses</span> Data</h2>

    <!-- ADD START -->
    <div class="slider-deco-bg"></div>

    <!-- ADD END -->
    <div class="slider-container">
        <div class="slider-track">

            <!-- SLIDE 1 -->
            <div class="slide">
                <div class="step-card">
                    <div class="step-header">Melalui Website</div>

                    <div class="step-item">
                        <img src="image/searchbartutor.png">
                        <div class="step-text">
                            <h3 style="font-size: 28px;">Buka Twilink.com</h3>
                            <p>Akses Twilink melalui browser pilihanmu.</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <img src="image/data.png">
                        <div class="step-text">
                            <h3 style="font-size: 28px;">Klik Menu "Pulau"</h3>
                            <p>Pilih menu Pulau untuk memulai melihat data.</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <img src="image/pilihdata.png">
                        <div class="step-text">
                            <h3 style="font-size: 28px;">Pilih Lokasi</h3>
                            <p>Pilih pulau atau alat monitoring yang ingin kamu cek.</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <img src="image/tutordata.png">
                        <div class="step-text">
                            <h3 style="font-size: 28px;">Lihat Data</h3>
                            <p>Tampilan data langsung muncul secara real-time.</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <img src="image/tutordownload.png">
                        <div class="step-text">
                            <h3 style="font-size: 28px;">Data Lengkap</h3>
                            <p>Kamu dapat mengunduh data historis lengkap melalui tombol khusus.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SLIDE 2 -->
            <div class="slide">
                <div class="step-card">
                    <div class="step-header">Melalui Meshtastic</div>

                    <div class="step-item">
                        <img src="image/tutormeshtastic.png">
                        <div class="step-text">
                            <h3 style="font-size: 28px;">Unduh Aplikasi</h3>
                            <p>Download Meshtastic di Google Play atau App Store.</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <img src="image/logobluetooth1.png">
                        <div class="step-text">
                            <h3 style="font-size: 28px;">Aktifkan Bluetooth</h3>
                            <p>Nyalakan Bluetooth di perangkatmu.</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <img src="image/mesh.png">
                        <div class="step-text">
                            <h3 style="font-size: 28px;">Hubungkan ke Meshtastic</h3>
                            <p>Pindah ke menu Bluetooth di aplikasi untuk mulai terhubung.</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <button class="slider-btn prev">❮</button>
        <button class="slider-btn next">❯</button>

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
            <img src="image/Twilinkzz'.png" class="footer-main-logo" alt="logo" style="width: 125px; height: auto;" />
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


<script>
let currentSlide = 0;
const track = document.querySelector('.slider-track');
const slides = document.querySelectorAll('.slide');
const total = slides.length;

document.querySelector('.next').onclick = () => {
    currentSlide = (currentSlide + 1) % total;
    updateSlider();
};

document.querySelector('.prev').onclick = () => {
    currentSlide = (currentSlide - 1 + total) % total;
    updateSlider();
};

function updateSlider(){
    track.style.transform = `translateX(-${currentSlide * 100}%)`;
}
</script>

<script>
const items = document.querySelectorAll('.cover-item');
let index = 0;

function update() {
    items.forEach((item, i) => item.className = 'cover-item');

    const total = items.length;

    items[index].classList.add("active");
    items[(index - 1 + total) % total].classList.add("left1");
    items[(index - 2 + total) % total].classList.add("left2");
    items[(index + 1) % total].classList.add("right1");
    items[(index + 2) % total].classList.add("right2");
}

document.querySelector('.cover-btn.next').onclick = () => {
    index = (index + 1) % items.length;
    update();
};

document.querySelector('.cover-btn.prev').onclick = () => {
    index = (index - 1 + items.length) % items.length;
    update();
};

update();
</script>

<script>
// SLIDER TUTORIAL (AKSES DATA)
let slideIndex = 0;
const track2 = document.querySelector('.slider-track');
const slides2 = document.querySelectorAll('.slider-container .slide');
const total2 = slides2.length;

const prevBtn2 = document.querySelector('.slider-btn.prev');
const nextBtn2 = document.querySelector('.slider-btn.next');

// update tombol + posisi slide
function updateSlider2() {
    track2.style.transform = `translateX(-${slideIndex * 100}%)`;

    // Tombol kiri hilang di slide pertama
    if (slideIndex === 0) {
        prevBtn2.style.display = "none";
    } else {
        prevBtn2.style.display = "flex";
    }

    // Tombol kanan hilang di slide terakhir
    if (slideIndex === total2 - 1) {
        nextBtn2.style.display = "none";
    } else {
        nextBtn2.style.display = "flex";
    }
}

// Next
nextBtn2.onclick = () => {
    if (slideIndex < total2 - 1) {
        slideIndex++;
        updateSlider2();
    }
};

// Prev
prevBtn2.onclick = () => {
    if (slideIndex > 0) {
        slideIndex--;
        updateSlider2();
    }
};

updateSlider2(); // panggil awal biar tombol kiri langsung hilang
</script>




</body>
</html>
