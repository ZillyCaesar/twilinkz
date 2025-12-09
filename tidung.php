<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "diklat";
$koneksi = new mysqli($host, $username, $password, $database);
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

/* -----------------------
   AMBIL 1 DATA TERBARU
-------------------------*/
$sql_latest = "SELECT * FROM web ORDER BY id DESC LIMIT 1";
$latest = $koneksi->query($sql_latest);

/* -----------------------
   AMBIL SEMUA DATA RIWAYAT
-------------------------*/
$sql_all = "SELECT * FROM web ORDER BY id DESC";
$all = $koneksi->query($sql_all);

/* -----------------------
   AMBIL 15 DATA TERAKHIR UNTUK GRAFIK
-------------------------*/
$waktu = [];
$suhu = [];
$kelembapan = [];
$anginV = [];
$arah = [];
$pasut = [];
$rain = [];

$sql_chart = "SELECT * FROM web ORDER BY id DESC LIMIT 15";
$res = $koneksi->query($sql_chart);

/* Balik supaya grafik berurutan dari data lama -> terbaru */
$data_chart = [];
while ($row = $res->fetch_assoc()) {
    $data_chart[] = $row;
}
$data_chart = array_reverse($data_chart);

/* Pisahkan per kolom */
foreach ($data_chart as $row) {
    $waktu[] = $row["id"];
    $suhu[] = $row["suhu"];
    $kelembapan[] = $row["kelembapan"];
    $anginV[] = $row["anginv"];
    $arah[] = $row["arah"];
    $pasut[] = $row["pasut"];
    $rain[] = $row["rain"];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Twilink</title>
    <link rel="stylesheet" href="tidung2.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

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

<section class="header">
    <h1><span class="header-yellow">Data </span>Pulau Tidung</h1>
</section>

<div class="hard-center">

<!-- ======================= -->
<!--   TABEL KARTU PARAMETER -->
<!-- ======================= -->
<table class="weather-table table-parameter" style="margin-left: -80px;">
<?php
if ($latest->num_rows > 0) {
    $col = $latest->fetch_assoc();
    echo '
    <tr>
        <td>
            <div class="card-parameter">
                <p class="label">Suhu</p>
                <div class="card-content">
                    <img src="image/termo.png" class="icon">
                    <div class="value-wrapper">
                        <h1 class="value">'.$col["suhu"].'</h1>
                        <span class="unit">°C</span>
                    </div>
                </div>
            </div>
        </td>

        <td>
            <div class="card-parameter">
                <p class="label">Kelembapan</p>
                <div class="card-content">
                    <img src="image/kelembaban.png" class="icon">
                    <div class="value-wrapper">
                        <h1 class="value">'.$col["kelembapan"].'</h1>
                        <span class="unit">%</span>
                    </div>
                </div>
            </div>
        </td>

        <td>
            <div class="card-parameter">
                <p class="label">Kecepatan Angin</p>
                <div class="card-content">
                    <img src="image/vangin.png" class="icon">
                    <div class="value-wrapper">
                        <h1 class="value">'.$col["anginv"].'</h1>
                        <span class="unit">km/jam</span>
                    </div>
                </div>
            </div>
        </td>
    </tr>

    <tr>
        <td>
            <div class="card-parameter">
                <p class="label1">Arah Angin</p>
                <div class="card-content">
                    <img src="image/arah.png" class="icon1">
                    <div class="value-wrapper">
                        <h1 class="value1">'.$col["arah"].'</h1>
                    </div>
                </div>
            </div>
        </td>

        <td>
            <div class="card-parameter">
                <p class="label">Pasang Surut</p>
                <div class="card-content">
                    <img src="image/pasut.png" class="icon">
                    <div class="value-wrapper">
                        <h1 class="value">'.$col["pasut"].'</h1>
                        <span class="unit">meter</span>
                    </div>
                </div>
            </div>
        </td>

        <td>
            <div class="card-parameter">
                <p class="label">Curah Hujan</p>
                <div class="card-content">
                    <img src="image/rain.png" class="icon">
                    <div class="value-wrapper">
                        <h1 class="value">'.$col["rain"].'</h1>
                        <span class="unit">mm</span>
                    </div>
                </div>
            </div>
        </td>
    </tr>';
}
?>
</table>

<!-- ======================= -->
<!--   TABEL RIWAYAT         -->
<!-- ======================= -->
<div class="table0">
<table class="table-secondary">
    <tr>
        <th>Suhu</th>
        <th>Kelembapan</th>
        <th>Kecepatan Angin</th>
        <th>Arah Angin</th>
        <th>Pasang Surut</th>
        <th>Curah Hujan</th>
    </tr>
    <?php
    if ($all->num_rows > 0) {
        while ($col = $all->fetch_assoc()) {
            echo "<tr>
                <td>{$col['suhu']}</td>
                <td>{$col['kelembapan']}</td>
                <td>{$col['anginv']}</td>
                <td>{$col['arah']}</td>
                <td>{$col['pasut']}</td>
                <td>{$col['rain']}</td>
            </tr>";
        }
    }
    ?>
</table>
</div>

<!-- ======================= -->
<!--        GRAFIK          -->
<!-- ======================= -->
<h1 style="text-align:center;margin-top:70px;font-size:45px;">Grafik 15 Data Terakhir</h1>

<!-- GRID GRAFIK -->
<div class="chart-grid">
    <div class="chart-box"><canvas id="chartSuhu"></canvas></div>
    <div class="chart-box"><canvas id="chartKelembapan"></canvas></div>
    <div class="chart-box"><canvas id="chartAnginV"></canvas></div>
    <div class="chart-box"><canvas id="chartPasut"></canvas></div>
    <div class="chart-box"><canvas id="chartRain"></canvas></div>
</div>

<div class="download-wrapper">
    <button class="download-pill" onclick="window.location.href='download_all.php'">
        <span>Data Lengkap</span>
        <svg class="download-pill-icon" xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke-width="2">
            <path d="M12 3v12" stroke="currentColor" stroke-linecap="round"/>
            <path d="M6 13l6 6 6-6" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5 21h14" stroke="currentColor" stroke-linecap="round"/>
        </svg>
    </button>
</div>

<script>
// LABELS
const labels = <?= json_encode($waktu); ?>;
const colorMap = {
    "Suhu (°C)": "rgb(255, 99, 132)",          
    "Kelembapan (%)": "rgb(54, 162, 235)",    
    "Kecepatan Angin (km/jam)": "rgb(255, 205, 86)",
    "Curah Hujan (mm)": "rgb(75, 192, 75)", 
    "Pasang Surut (m)": "rgb(153, 102, 255)"   // ungu
};

// CHART FUNCTION
function makeChart(id, label, data) {
    new Chart(document.getElementById(id), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: label,
                data: data,
                borderWidth: 3,
                tension: 0.3,
                pointRadius: 3,

                // ======================
                //   WARNA OTOMATIS
                // ======================
                borderColor: colorMap[label],
                backgroundColor: colorMap[label] + "40"   // versi transparan
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: false } }
        }
    });
}


// BUAT GRAFIK
makeChart("chartSuhu", "Suhu (°C)", <?= json_encode($suhu); ?>);
makeChart("chartKelembapan", "Kelembapan (%)", <?= json_encode($kelembapan); ?>);
makeChart("chartAnginV", "Kecepatan Angin (km/jam)", <?= json_encode($anginV); ?>);
makeChart("chartPasut", "Pasang Surut (m)", <?= json_encode($pasut); ?>);
makeChart("chartRain", "Curah Hujan (mm)", <?= json_encode($rain); ?>);
</script>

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
