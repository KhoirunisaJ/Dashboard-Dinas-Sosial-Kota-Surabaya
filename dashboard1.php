<!--
=========================================================
* Argon Dashboard 2 - v2.0.4
=========================================================

* Product Page: https://www.creative-tim.com/product/argon-dashboard
* Copyright 2022 Creative Tim (https://www.creative-tim.com)
* Licensed under MIT (https://www.creative-tim.com/license)
* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.-->
<?php
    $dbHost = "localhost:4307";
    $dbDatabase = "data_dinsos";
    $dbUser = "root";
    $dbPasswrod = "";

    $mysqli = mysqli_connect($dbHost, $dbUser, $dbPasswrod, $dbDatabase);

    //Bar Chart
    $sqlBar = "SELECT kec.nama_kec, 
                    SUM(wm.miskin) AS total_miskin, 
                    SUM(wm.miskin_ekstrim) AS total_miskin_ekstrim, 
                    SUM(wm.pra_miskin) AS total_pramiskin
              FROM kecamatan kec
              JOIN kelurahan kel ON kec.id_kec = kel.id_kec
              JOIN gamis wm ON kel.id_kel = wm.id_kel
              GROUP BY kec.nama_kec";
    $resultBar = mysqli_query($mysqli, $sqlBar);
    $dataBar = [];
    while ($row = mysqli_fetch_assoc($resultBar)) {
    $dataBar[] = $row;
    }

  // Pie Chart
  $sqlTotal = "SELECT SUM(miskin) AS total_miskin, SUM(miskin_ekstrim) AS total_miskin_ekstrim, SUM(pra_miskin) AS total_pra_miskin
              FROM gamis";
  $resultTotal = mysqli_query($mysqli, $sqlTotal);
  $totalData = mysqli_fetch_assoc($resultTotal);

  // Line Chart
  $sqlTrend = "SELECT tahun, SUM(miskin) AS total_miskin, SUM(miskin_ekstrim) AS total_miskin_ekstrim, SUM(pra_miskin) AS total_pra_miskin
              FROM gamis
              GROUP BY tahun";
  $resultTrend = mysqli_query($mysqli, $sqlTrend);
  $years = [];
  $total_miskin = [];
  $total_miskin_ekstrim = [];
  $total_pramiskin = [];
  while ($row = mysqli_fetch_assoc($resultTrend)) {
    $years[] = $row['tahun'];
    $total_miskin[] = $row['total_miskin'];
    $total_miskin_ekstrim[] = $row['total_miskin_ekstrim'];
    $total_pramiskin[] = $row['total_pra_miskin'];
  }
  
  // Donut Chart 1
  $sqlData2022 = "SELECT SUM(miskin) AS total_miskin, SUM(miskin_ekstrim) AS total_miskin_ekstrim, SUM(pra_miskin) AS total_pra_miskin
                  FROM gamis
                  WHERE tahun = 2022";
  $resultData2022 = mysqli_query($mysqli, $sqlData2022);
  $data2022 = mysqli_fetch_assoc($resultData2022);
  $doughnut2022_miskin = $data2022['total_miskin'];
  $doughnut2022_miskin_ekstrim = $data2022['total_miskin_ekstrim'];
  $doughnut2022_pramiskin = $data2022['total_pra_miskin'];
  // Donut Chart 2
  $sqlData2023 = "SELECT SUM(miskin) AS total_miskin, SUM(miskin_ekstrim) AS total_miskin_ekstrim, SUM(pra_miskin) AS total_pra_miskin
                  FROM gamis
                  WHERE tahun = 2023";
  $resultData2023 = mysqli_query($mysqli, $sqlData2023);
  $data2023 = mysqli_fetch_assoc($resultData2023);
  $doughnut2023_miskin = $data2023['total_miskin'];
  $doughnut2023_miskin_ekstrim = $data2023['total_miskin_ekstrim'];
  $doughnut2023_pramiskin = $data2023['total_pra_miskin'];
  // Donut Chart 3
  $sqlData2024 = "SELECT SUM(miskin) AS total_miskin, SUM(miskin_ekstrim) AS total_miskin_ekstrim, SUM(pra_miskin) AS total_pra_miskin
                  FROM gamis
                  WHERE tahun = 2024";
  $resultData2024 = mysqli_query($mysqli, $sqlData2024);
  $data2024 = mysqli_fetch_assoc($resultData2024);
  $doughnut2024_miskin = $data2024['total_miskin'];
  $doughnut2024_miskin_ekstrim = $data2024['total_miskin_ekstrim'];
  $doughnut2024_pramiskin = $data2024['total_pra_miskin'];

  // box1
  $sqlbox1 = "SELECT 
            SUM(miskin + miskin_ekstrim + pra_miskin) AS t_2022
            FROM gamis WHERE tahun = 2022;";
  $m2022 = mysqli_query($mysqli,$sqlbox1);
  $total_2022 = mysqli_fetch_assoc($m2022);
  // box2
  $sqlbox2 = "SELECT 
            SUM(miskin + miskin_ekstrim + pra_miskin) AS t_2023
            FROM gamis WHERE tahun = 2023;";
  $m_2023 = mysqli_query($mysqli,$sqlbox2);
  $total_2023 = mysqli_fetch_assoc($m_2023);
  // box3
  $sqlbox3 = "SELECT 
            SUM(miskin + miskin_ekstrim + pra_miskin) AS t_2024
            FROM gamis
            WHERE tahun = 2024;";
  $m_2024= mysqli_query($mysqli,$sqlbox3);
  $total_2024 = mysqli_fetch_assoc($m_2024);

  $sql = "SELECT k.nama_kec, k.latitude, k.longitude, SUM(g.miskin) AS total_miskin
        FROM kecamatan k
        JOIN kelurahan l ON k.id_kec = l.id_kec
        JOIN gamis g ON l.id_kel = g.id_kel
        GROUP BY k.nama_kec, k.latitude, k.longitude";

$result = mysqli_query($mysqli, $sql);

// Simpan data dalam array
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

// Konversi data ke format JSON
$json_data = json_encode($data);
  ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="./assets/img/dinsosicons.png">
  <link rel="icon" type="image/png" href="./assets/img/dinsosicons.png">
  <title>
    DINSOS Dashboard by Creative Tim 
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="./assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="./assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="./assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- CSS Files -->
  <link id="pagestyle" href="./assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <link rel="stylesheet" href="./assets/css/index.css">
</head>

<!-- BAR SIDE-->
<body class="g-sidenav-show   bg-gray-100">
  <div class="min-height-300 bg-primary position-absolute w-100"></div>
  <aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0" href=" https://demos.creative-tim.com/argon-dashboard/pages/dashboard.html " target="_blank">
        <img src="./assets/img/dinsosicon.png" class="navbar-brand-img h-100" alt="main_logo">
        <span class="font-weight-bold">DINSOS SURABAYA</span>
      </a>
    </div>
    <!-- Dashboard-->
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        <!-- Profil Dinsos-->
        <li class="nav-item">
          <a class="nav-link " href="./pages/profiledinsos.html">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-calendar-grid-58 text-warning text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Profile DINSOS</span>
          </a>
        </li>
        <!-- Profil UPTD-->
        <li class="nav-item">
          <a class="nav-link"  href="#submenu-uptd" data-bs-toggle="collapse" aria-expanded="false" aria-controls="submenu-uptd">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center" >
              <i class="ni ni-calendar-grid-58 text-warning text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1" >Profile UPTD</span>
          </a>
          <ul class="collapse list-unstyled" id="submenu-uptd">
            <!-- UPTD KAMPUNG ANAK NEGERI -->
            <li class="nav-item bg-gray-100">
              <a class="nav-link" href="./pages/profileuptd1.html">
                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                  <i class="ni ni-building text-primary text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1">Kampung Anak Negeri</span>
              </a>
            </li>
            <!-- UPTD LIPONSOS KEPUTIH -->
            <li class="nav-item bg-gray-100">
              <a class="nav-link" href="./pages/profileuptd2.html">
                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                  <i class="ni ni-building  text-danger text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1">Lingkungan Pondok Sosial</span>
              </a>
            </li>
            <!-- UPTD GRIYA WEDA -->
            <li class="nav-item bg-gray-100">
              <a class="nav-link" href="./pages/profileuptd3.html">
                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                  <i class="ni ni-single-02 text-success text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1">Griya Weda</span>
              </a>
            </li>
          </ul>
         <!-- UPTD GRIYA WEDA --> 
        <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6"></h6>
        </li>
      </ul>
    </div>
    <div class="sidenav-footer mx-3 ">
      <div class="card card-plain shadow-none" id="sidenavCard">
        <img class="w-50 mx-auto" src="./assets/img/illustrations/icon-documentation.svg" alt="sidebar_illustration">
        <div class="card-body text-center p-3 w-100 pt-0">
        </div>
      </div>
    </div>
  </aside>
  <main class="main-content position-relative border-radius-lg ">
    <!-- Navbar -->
    <div class="card mx-3 my-3">
      <div class="page-header align-items-start min-vh-3 pt-1 pb-2 m-2 border-radius-lg" style="background-color: #667BC6;">
        <span class="mask bg-gradient-dark opacity-1"></span>
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-8 text-center mx-auto">
              <h3 class="text-white mb-4 mt-4">Dashboard Kemiskinan Kota Surabaya</h3>
            </div>
          </div>
        </div>
      </div>
    <!-- End Navbar -->
    <!--DASHBOARD-->
    <div class="container-fluid">
      <!-- Dropdown -->
      <div class="custom-select mb-3" id="pageSelectContainer">
        <div class="select-selected">Pilih Dashboard: </div>
          <div class="select-items select-hide">
            <div data-value="dashboard1.php">Dashboard Kemiskinan di Surabaya</div>
            <div data-value="dashboard2.php">Dashbaoard Program Bantuan Dinas Sosial</div>
          </div>
        </div>

        <!-- DASHBOARD 1 -->
        <div class="row mt-2">
          <div class="col-lg-4 px-2">
            <div class="row">
              <div class="col-12 mb-1">
                <!-- box 1 -->
                <div class="card bg-color-1 px-3 py-3">
                  <div>Total Kemiskinan Tahun 2022
                    <h2 style="color:white;"><?php echo $total_2022['t_2022']; ?></h2>  
                  </div>
                </div>
              </div>
              <div class="col-12 mb-1">
                <!-- box 2 -->
                <div class="card bg-color-2 px-3 py-3">
                  <div>Total Kemiskinan Tahun 2023
                    <h2 style="color:white;"><?php echo $total_2023['t_2023']; ?></h2>
                  </div>
                </div>
              </div>
              <div class="col-12 mb-1">
                <!-- box 3 -->
                <div class="card bg-color-3 px-3 py-3">
                  <div>Total Kemiskinan Tahun 2024
                    <h2 style="color:white;"><?php echo $total_2024['t_2024']; ?></h2>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- BAR CHART -->
          <div class="col-lg-8">
            <div class="card p-3">
              <h6>Perbandingan Jumlah Keluarga Miskin antar Kecamatan</h6>
              <canvas id="barChart" width="400" height="200"></canvas>
            </div>
          </div>
        </div>

        <!-- DASHBOARD 2 -->
         <!-- Line Chart -->
        <div class="row mt-2">
          <div class="col-lg-6 mb-4">
            <div class="card z-index-2 h-100">
              <div class="card-header pb-0 pt-3 bg-transparent">
                <h5>Tren Keluarga Miskin per Tahun</h5>
                <canvas id="lineChart" width="400" height="200"></canvas>
              </div>
            </div>
          </div>
          <!-- Donut Charts 1 -->
          <div class="col-lg-2">
            <div class="card z-index-2 h-100">
              <div class="card-header bg-transparent">
                <h6>Tahun 2022</h6>
              </div>
              <canvas id="myDoughnutChart2022"></canvas>
            </div>
          </div>
          <!-- Donut Charts 1 -->
          <div class="col-lg-2">
            <div class="card z-index-2 h-100">
              <div class="card-header bg-transparent">
                <h6>Tahun 2023</h6>
              </div>
              <canvas id="myDoughnutChart2023" width="300" height="300"></canvas>
            </div>
          </div>
          <!-- Donut Charts 1 -->
          <div class="col-lg-2">
            <div class="card z-index-2 h-100">
              <div class="card-header bg-transparent">
                <h6>Tahun 2024</h6>
              </div>
              <canvas id="myDoughnutChart2024" width="300" height="300"></canvas>
            </div>
          </div>
        </div>

        <!-- DASHBOARD 3 -->
         <!-- Map -->
        <div class="row mt-2">
          <div class="col-lg-8 mb-1">
            <div class="card z-index-2 h-100">
              <div class="card-header pb-0 pt-3 bg-transparent">
                <h6>Map Keluarga Miskin per Wilayah</h6>
                <div id="map" style="height: 300px;"></div>
              </div>
            </div>
          </div>
          <!-- Pie Chart -->
          <div class="col-lg-4">
            <div class="card z-index-2 h-100">
              <div class="card-header pb-0 pt-3 bg-transparent">
                <h6>Distribusi Keluarga Miskin</h6>
                <canvas id="myPieChart" width="400" height="200"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    <!-- DASHBOARD END-->
    

      <!-- FOOTER-->
      <footer class="footer pt-3  ">
      <div class="container-fluid">
          <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6 mb-lg-0 mb-4">
              <div class="copyright text-center text-sm text-muted text-lg-start">
                © <script>
                  document.write(new Date().getFullYear())
                </script>,
                made with <i class="fa fa-heart"></i> by
                <a href="https://www.creative-tim.com" class="font-weight-bold" target="_blank">Annisa Nisa</a>
                For Dinas Sosial Kota Surabaya.
              </div>
            </div>
            <div class="col-lg-6">
              <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                <li class="nav-item">
                  <a href="https://www.creative-tim.com" class="nav-link text-muted" target="_blank">Creative Tim</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/presentation" class="nav-link text-muted" target="_blank">About Us</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/blog" class="nav-link text-muted" target="_blank">Blog</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/license" class="nav-link pe-0 text-muted" target="_blank">License</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </main>

<!--Setting-->
  <div class="fixed-plugin">
    <a class="fixed-plugin-button text-dark position-fixed px-3 py-2">
      <i class="fa fa-cog py-2"> </i>
    </a>
    <div class="card shadow-lg">
      <div class="card-header pb-0 pt-3 ">
        <div class="float-start">
          <h5 class="mt-3 mb-0">Argon Configurator</h5>
          <p>See our dashboard options.</p>
        </div>
        <div class="float-end mt-4">
          <button class="btn btn-link text-dark p-0 fixed-plugin-close-button">
            <i class="fa fa-close"></i>
          </button>
        </div>
        <!-- End Toggle Button -->
      </div>
      <hr class="horizontal dark my-1">
      <div class="card-body pt-sm-3 pt-0 overflow-auto">
        <!-- Sidebar Backgrounds -->
        <div>
          <h6 class="mb-0">Sidebar Colors</h6>
        </div>
        <a href="javascript:void(0)" class="switch-trigger background-color">
          <div class="badge-colors my-2 text-start">
            <span class="badge filter bg-gradient-primary active" data-color="primary" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-dark" data-color="dark" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-info" data-color="info" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-success" data-color="success" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-warning" data-color="warning" onclick="sidebarColor(this)"></span>
            <span class="badge filter bg-gradient-danger" data-color="danger" onclick="sidebarColor(this)"></span>
          </div>
        </a>
        <!-- Sidenav Type -->
        <div class="mt-3">
          <h6 class="mb-0">Sidenav Type</h6>
          <p class="text-sm">Choose between 2 different sidenav types.</p>
        </div>
        <div class="d-flex">
          <button class="btn bg-gradient-primary w-100 px-3 mb-2 active me-2" data-class="bg-white" onclick="sidebarType(this)">White</button>
          <button class="btn bg-gradient-primary w-100 px-3 mb-2" data-class="bg-default" onclick="sidebarType(this)">Dark</button>
        </div>
        <p class="text-sm d-xl-none d-block mt-2">You can change the sidenav type just on desktop view.</p>
        <!-- Navbar Fixed -->
        <div class="d-flex my-3">
          <h6 class="mb-0">Navbar Fixed</h6>
          <div class="form-check form-switch ps-0 ms-auto my-auto">
            <input class="form-check-input mt-1 ms-auto" type="checkbox" id="navbarFixed" onclick="navbarFixed(this)">
          </div>
        </div>
        <hr class="horizontal dark my-sm-4">
        <div class="mt-2 mb-5 d-flex">
          <h6 class="mb-0">Light / Dark</h6>
          <div class="form-check form-switch ps-0 ms-auto my-auto">
            <input class="form-check-input mt-1 ms-auto" type="checkbox" id="dark-version" onclick="darkMode(this)">
          </div>
        </div>
        <a class="btn bg-gradient-dark w-100" href="https://www.creative-tim.com/product/argon-dashboard">Free Download</a>
        <a class="btn btn-outline-dark w-100" href="https://www.creative-tim.com/learning-lab/bootstrap/license/argon-dashboard">View documentation</a>
        <div class="w-100 text-center">
          <a class="github-button" href="https://github.com/creativetimofficial/argon-dashboard" data-icon="octicon-star" data-size="large" data-show-count="true" aria-label="Star creativetimofficial/argon-dashboard on GitHub">Star</a>
          <h6 class="mt-3">Thank you for sharing!</h6>
          <a href="https://twitter.com/intent/tweet?text=Check%20Argon%20Dashboard%20made%20by%20%40CreativeTim%20%23webdesign%20%23dashboard%20%23bootstrap5&amp;url=https%3A%2F%2Fwww.creative-tim.com%2Fproduct%2Fargon-dashboard" class="btn btn-dark mb-0 me-2" target="_blank">
            <i class="fab fa-twitter me-1" aria-hidden="true"></i> Tweet
          </a>
          <a href="https://www.facebook.com/sharer/sharer.php?u=https://www.creative-tim.com/product/argon-dashboard" class="btn btn-dark mb-0 me-2" target="_blank">
            <i class="fab fa-facebook-square me-1" aria-hidden="true"></i> Share
          </a>
        </div>
      </div>
    </div>
  </div>
  
  <!--   Core JS Files   -->
  <script src="./assets/js/core/popper.min.js"></script>
  <script src="./assets/js/core/bootstrap.min.js"></script>
  <script src="./assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="./assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script src="./assets/js/plugins/chartjs.min.js"></script>
  <script>
  function openProfilePage(event) {
      event.stopPropagation(); // Mencegah event klik merambat ke elemen parent
      window.location.href = './pages/profileuptd.html'; // Buka halaman baru
  }
  function toggleSubmenu(event) {
      event.preventDefault(); // Mencegah perilaku default dari tautan
      event.stopPropagation(); // Mencegah event klik merambat ke elemen parent
      var submenu = document.getElementById('submenu-uptd');
      var bsCollapse = new bootstrap.Collapse(submenu, {
          toggle: false
      });
      if (submenu.classList.contains('show')) {
          bsCollapse.hide();
      } else {
          bsCollapse.show();
      }
  }
  </script>
  <script>
    var ctx1 = document.getElementById("chart-line").getContext("2d");

    var gradientStroke1 = ctx1.createLinearGradient(0, 230, 0, 50);

    gradientStroke1.addColorStop(1, 'rgba(94, 114, 228, 0.2)');
    gradientStroke1.addColorStop(0.2, 'rgba(94, 114, 228, 0.0)');
    gradientStroke1.addColorStop(0, 'rgba(94, 114, 228, 0)');
    new Chart(ctx1, {
      type: "line",
      data: {
        labels: ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        datasets: [{
          label: "Mobile apps",
          tension: 0.4,
          borderWidth: 0,
          pointRadius: 0,
          borderColor: "#5e72e4",
          backgroundColor: gradientStroke1,
          borderWidth: 3,
          fill: true,
          data: [50, 40, 300, 220, 500, 250, 400, 230, 500],
          maxBarThickness: 6

        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          }
        },
        interaction: {
          intersect: false,
          mode: 'index',
        },
        scales: {
          y: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [5, 5]
            },
            ticks: {
              display: true,
              padding: 10,
              color: '#fbfbfb',
              font: {
                size: 11,
                family: "Open Sans",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
          x: {
            grid: {
              drawBorder: false,
              display: false,
              drawOnChartArea: false,
              drawTicks: false,
              borderDash: [5, 5]
            },
            ticks: {
              display: true,
              color: '#ccc',
              padding: 20,
              font: {
                size: 11,
                family: "Open Sans",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
        },
      },
    });
  </script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>

<!--SCRIPT FILTER DASHBAORD-->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    var selectContainer = document.getElementById("pageSelectContainer");
    var selected = selectContainer.querySelector(".select-selected");
    var itemsContainer = selectContainer.querySelector(".select-items");

    selected.addEventListener("click", function (e) {
        e.stopPropagation();
        closeAllSelect(this);
        itemsContainer.style.display = itemsContainer.style.display === "none" ? "block" : "none";
    });

    var items = itemsContainer.getElementsByTagName("div");
    for (var i = 0; i < items.length; i++) {
      items[i].addEventListener("click", function () {
        var value = this.getAttribute("data-value");
        selected.innerHTML = this.innerHTML;
        itemsContainer.style.display = "none";
        if (value) {
          window.location.href = value;
        }
      });
    }
    document.addEventListener("click", closeAllSelect)
    function closeAllSelect(elmnt) {
      if (elmnt != selected) {
          itemsContainer.style.display = "none";
      }
    }
  });
</script>

<!--SCRIPT DASHBOARD-->
<script>
  // Bar Chart    
  var ctxBar = document.getElementById('barChart').getContext('2d');
  var barChart = new Chart(ctxBar, {
    type: 'bar',
    data: {
      labels: <?php echo json_encode(array_column($dataBar, 'nama_kec')); ?>,
      datasets: [{
        label: 'Miskin',
        data: <?php echo json_encode(array_column($dataBar, 'total_miskin')); ?>,
        backgroundColor: '#5C2FC2',
        borderColor: '#5C2FC2',
        borderWidth: 5,
      }, {
        label: 'Miskin Ekstrim',
        data: <?php echo json_encode(array_column($dataBar, 'total_miskin_ekstrim')); ?>,
        backgroundColor: '#5C88C4',
        borderColor: '#5C88C4',
        borderWidth: 5,  
      }, {
        label: 'Pramiskin',
        data: <?php echo json_encode(array_column($dataBar, 'total_pramiskin')); ?>,
        backgroundColor: '#6FDCE3',
        borderColor: '#6FDCE3',
        borderWidth: 5,  
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'buttom',
          labels: {
            font: {
              size: 14
            }
          }
        },
        tooltip: {
          callbacks: {
            label: function(tooltipItem) {
              return tooltipItem.dataset.label + ': ' + tooltipItem.formattedValue;
            }
          }
        }
      },
      scales: {
        x: {
          beginAtZero: true,
          grid: {
            display: false
          },
          ticks: {
            font: {
              size: 12
            }
          }
        },
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0, 0, 0, 0.1)'
          },
          ticks: {
            font: {
              size: 12
            }
          }
        }
      }
    }
  });
  // Line chart
  var ctxLine = document.getElementById('lineChart').getContext('2d');
  var lineChart = new Chart(ctxLine, {
    type: 'line',
    data: {
      labels: <?php echo json_encode($years); ?>,
      datasets: [{
        label: 'Miskin',
        data: <?php echo json_encode($total_miskin); ?>,
        borderColor: '#5C2FC2',
        borderWidth: 1,  
      }, {
        label: 'Miskin Ekstrim',
        data: <?php echo json_encode($total_miskin_ekstrim); ?>,
        borderColor: '#5C88C4',
        borderWidth: 1,
        }, {
        label: 'Pramiskin',
        data: <?php echo json_encode($total_pramiskin); ?>,
        borderColor: '#6FDCE3',
        borderWidth: 1,
      }]
    },
    options: {
    scales: {
      x: {
        grid: {
          display: false // Hilangkan garis vertikal
        }
      },
      y: {
        grid: {
          display: false // Hilangkan garis horizontal
        }
      }
    }
  }
  });

  // Pie chart
  const ctx = document.getElementById('myPieChart').getContext('2d');
  new Chart(ctx, {
    type: 'pie',
    data: {
      labels: ['Miskin', 'Miskin Ekstrim', 'Pra Miskin'],
      datasets: [{
        label: 'Kategori Kemiskinan',
        data: [<?php echo $totalData['total_miskin']; ?>, <?php echo $totalData['total_miskin_ekstrim']; ?>, <?php echo $totalData['total_pra_miskin']; ?>],
        backgroundColor: ['#5C88C4', '#5C2FC2', '#6FDCE3'],
        borderColor: ['#ffffff', '#ffffff', '#ffffff'],
        borderWidth: 3
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            boxWidth: 5,
            padding: 10
          }
        },
        tooltip: {
          callbacks: {
            label: function(tooltipItem) {
              const dataset = tooltipItem.dataset;
              const total = dataset.data.reduce((acc, value) => acc + value, 0);
              const value = dataset.data[tooltipItem.dataIndex];
              const percentage = ((value / total) * 100).toFixed(2);
              return `${tooltipItem.label}: ${value} (${percentage}%)`;
            }
          }
        }
      }
    }
  });
  // Doughnut Chart 2022
  const doughnutCtx2022 = document.getElementById('myDoughnutChart2022').getContext('2d');
  new Chart(doughnutCtx2022, {
    type: 'doughnut',
    data: {
      labels: ['Miskin', 'Miskin Ekstrim', 'Pra Miskin'],
      datasets: [{
        label: 'Kategori Kemiskinan Tahun 2022',
        data: [<?php echo $doughnut2022_miskin; ?>, <?php echo $doughnut2022_miskin_ekstrim; ?>, <?php echo $doughnut2022_pramiskin; ?>],
        backgroundColor: ['#5C88C4', '#6FDCE3', '#5C2FC2'],
        borderColor: ['#ffffff', '#ffffff', '#ffffff'],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
            position: 'bottom',
            labels: {
                boxWidth: 5,
                padding: 2,
                usePointStyle: true
            }
        },
        tooltip: {
          callbacks: {
            label: function(tooltipItem) {
              const dataset = tooltipItem.dataset;
              const total = dataset.data.reduce((acc, value) => acc + value, 0);
              const value = dataset.data[tooltipItem.dataIndex];
              const percentage = ((value / total) * 100).toFixed(2);
              return `${tooltipItem.label}: ${value} (${percentage}%)`;
            }
          }
        }
      }
    }
  });
  // Doughnut Chart 2023
  const doughnutCtx2023 = document.getElementById('myDoughnutChart2023').getContext('2d');
        new Chart(doughnutCtx2023, {
            type: 'doughnut',
            data: {
                labels: ['Miskin', 'Miskin Ekstrim', 'Pra Miskin'],
                datasets: [{
                    label: 'Kategori Kemiskinan Tahun 2023',
                    data: [<?php echo $doughnut2023_miskin; ?>, <?php echo $doughnut2023_miskin_ekstrim; ?>, <?php echo $doughnut2023_pramiskin; ?>],
                    backgroundColor: ['#5C88C4', '#6FDCE3', '#5C2FC2'],
                    borderColor: ['#ffffff', '#ffffff', '#ffffff'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 5,
                            padding: 2,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                const dataset = tooltipItem.dataset;
                                const total = dataset.data.reduce((acc, value) => acc + value, 0);
                                const value = dataset.data[tooltipItem.dataIndex];
                                const percentage = ((value / total) * 100).toFixed(2);
                                return `${tooltipItem.label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
  // Doughnut Chart 2024
  const doughnutCtx2024 = document.getElementById('myDoughnutChart2024').getContext('2d');
  new Chart(doughnutCtx2024, {
    type: 'doughnut',
    data: {
      labels: ['Miskin', 'Miskin Ekstrim', 'Pra Miskin'],
      datasets: [{
        label: 'Kategori Kemiskinan Tahun 2024',
        data: [<?php echo $doughnut2024_miskin; ?>, <?php echo $doughnut2023_miskin_ekstrim; ?>, <?php echo $doughnut2023_pramiskin; ?>],
        backgroundColor: ['#5C88C4', '#6FDCE3', '#5C2FC2'],
        borderColor: ['#ffffff', '#ffffff', '#ffffff'],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            boxWidth: 5,
            padding: 2,
            usePointStyle: true
          }
        },
        tooltip: {
          callbacks: {
            label: function(tooltipItem) {
              const dataset = tooltipItem.dataset;
              const total = dataset.data.reduce((acc, value) => acc + value, 0);
              const value = dataset.data[tooltipItem.dataIndex];
              const percentage = ((value / total) * 100).toFixed(2);
              return `${tooltipItem.label}: ${value} (${percentage}%)`;
            }
          }
        }
      }
    }
  });
  </script>
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    // Inisialisasi peta
    var map = L.map('map').setView([-7.2754417, 112.6302803], 12); // Pusatkan pada koordinat Surabaya
    
    // Tambahkan tile layer dari OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Data dari PHP (diambil dari database dan dikonversi ke JSON)
    var data = <?php echo $json_data; ?>;

    // Tambahkan marker untuk setiap kecamatan
    data.forEach(function (kecamatan) {
        var marker = L.marker([kecamatan.latitude, kecamatan.longitude]).addTo(map);
        marker.bindPopup(
            '<b>' + kecamatan.nama_kec + '</b><br>' +
            'Total Miskin: ' + kecamatan.total_miskin
        );
    });
</script>

  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="./assets/js/argon-dashboard.min.js?v=2.0.4"></script>
</body>
</html>