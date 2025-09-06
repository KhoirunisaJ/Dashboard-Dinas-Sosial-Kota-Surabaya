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
    
    //Box 1
    $sqlbox4 = "SELECT 
            SUM(jumlah) AS alat_2023
            FROM bantuan_alat WHERE tahun = 2023;";
    $a2023 = mysqli_query($mysqli,$sqlbox4);
    $ttl_2023 = mysqli_fetch_assoc($a2023);
    //Box 2
    $sqlbox5 = "SELECT 
            SUM(thn_2023) AS blt_2023
            FROM bantuan_blt";
    $b2023 = mysqli_query($mysqli,$sqlbox5);
    $ttlb_2023 = mysqli_fetch_assoc($b2023);
    //Box 3
    $sqlbox6 = "SELECT 
            SUM(thn_2024) AS blt_2024
            FROM bantuan_blt";
    $b2024 = mysqli_query($mysqli,$sqlbox6);
    $ttlb_2024 = mysqli_fetch_assoc($b2024);

    //Pie Chart 1
    $sql_alat1 = "SELECT SUM(jumlah) AS total_alat FROM bantuan_alat WHERE tahun = 2023";
    $result_alat1 = $mysqli->query($sql_alat1);
    $row_alat1 = $result_alat1->fetch_assoc();
    $total_alat1 = $row_alat1['total_alat'];
    $sql_blt1 = "SELECT SUM(thn_2023) AS total_blt FROM bantuan_blt";
    $result_blt1 = $mysqli->query($sql_blt1);
    $row_blt1 = $result_blt1->fetch_assoc();
    $total_blt1 = $row_blt1['total_blt'];
    $total_bantuan1 = $total_alat1 + $total_blt1;
    $persen_alat1 = ($total_alat1 / $total_bantuan1) * 100;
    $persen_blt1 = ($total_blt1 / $total_bantuan1) * 100;
    
    // Bar Chart
    $sql_alat = "SELECT kecamatan.nama_kec, SUM(bantuan_alat.jumlah) AS total_jumlah
    FROM bantuan_alat
    JOIN kelurahan ON bantuan_alat.id_kel = kelurahan.id_kel
    JOIN kecamatan ON kelurahan.id_kec = kecamatan.id_kec
    GROUP BY kecamatan.nama_kec";
    $result_alat = $mysqli->query($sql_alat);
    $data_alat = array();
    while($row = $result_alat->fetch_assoc()) {
    $data_alat[$row['nama_kec']] = array('total_jumlah' => $row['total_jumlah']);
    }
    $sql_blt = "SELECT kecamatan.nama_kec, SUM(bantuan_blt.thn_2023) AS total_thn_2023
    FROM bantuan_blt
    JOIN kelurahan ON bantuan_blt.id_kel = kelurahan.id_kel
    JOIN kecamatan ON kelurahan.id_kec = kecamatan.id_kec
    GROUP BY kecamatan.nama_kec";
    $result_blt = $mysqli->query($sql_blt);
    $data_blt = array();
    while($row = $result_blt->fetch_assoc()) {
    $data_blt[$row['nama_kec']] = array('total_thn_2023' => $row['total_thn_2023']);
    }

    //Line Chart
    $sql_alat_2023 = "SELECT kecamatan.nama_kec, SUM(bantuan_alat.jumlah) AS total_jumlah
                  FROM bantuan_alat
                  JOIN kelurahan ON bantuan_alat.id_kel = kelurahan.id_kel
                  JOIN kecamatan ON kelurahan.id_kec = kecamatan.id_kec
                  WHERE bantuan_alat.tahun = 2023
                  GROUP BY kecamatan.nama_kec";
    $result_alat_2023 = $mysqli->query($sql_alat_2023);

    $data_alat_2023 = array();
    while($row = $result_alat_2023->fetch_assoc()) {
        $data_alat_2023[$row['nama_kec']] = $row['total_jumlah'];
    }

    //Table
    $sql = "SELECT kecamatan.nama_kec, SUM(COALESCE(bantuan_blt.thn_2024, 0)) AS jumlah_blt_2024
        FROM kecamatan
        JOIN kelurahan ON kecamatan.id_kec = kelurahan.id_kec
        LEFT JOIN bantuan_blt ON kelurahan.id_kel = bantuan_blt.id_kel
        GROUP BY kecamatan.nama_kec";

    $result = $mysqli->query($sql);
    $data = array();
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    //Stacked Area Chart
    $sql_blt = "SELECT kecamatan.nama_kec, 
                   SUM(bantuan_blt.thn_2023) AS total_thn_2023, 
                   SUM(bantuan_blt.thn_2024) AS total_thn_2024
            FROM bantuan_blt
            JOIN kelurahan ON bantuan_blt.id_kel = kelurahan.id_kel
            JOIN kecamatan ON kelurahan.id_kec = kecamatan.id_kec
            GROUP BY kecamatan.nama_kec";
    $result_blt = $mysqli->query($sql_blt);

    $data_blt = array();
    while($row = $result_blt->fetch_assoc()) {
        $data_blt[$row['nama_kec']] = array(
            'total_thn_2023' => $row['total_thn_2023'],
            'total_thn_2024' => $row['total_thn_2024']
        );
    }
    
    //Pie lagi Chart
    $sql_pie2 = 'SELECT k.nama_kel, ba.jumlah FROM bantuan_alat ba JOIN kelurahan k ON ba.id_kel = k.id_kel';
    $result_pie2 = $mysqli->query($sql_pie2);

    // Format data for pie chart
    $labels_pie2 = [];
    $data_pie2 = [];
    while ($row = $result_pie2->fetch_assoc()) {
        $labels_pie2[] = $row['nama_kel'];
        $data_pie2[] = (int)$row['jumlah'];
    }

    // Convert data to JSON format for Pie Chart 2
    $data_json_pie2 = json_encode(['labels' => $labels_pie2, 'data' => $data_pie2]);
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
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="./assets/css/nucleo-svg.css" rel="stylesheet" />
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
  <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
  <!-- CSS Files -->
  <link id="pagestyle" href="./assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <link rel="stylesheet" href="./assets/css/index.css">
  <style>
    table {
            width: 100%;
            font-size: 12px; /* Ukuran font lebih kecil */
            border-collapse: collapse; /* Menghilangkan spasi antar border tabel */
            background-color: #f5f5f5; /* Warna latar belakang tabel abu-abu */
            color: #333; /* Warna teks tabel */
        }

        th, td {
            padding: 8px; /* Padding lebih besar */
            text-align: left; /* Penataan teks di kiri */
            border: 1px solid #ddd; /* Border tabel */
        }

        th {
            background-color: #e0e0e0; /* Warna latar belakang header tabel */
            color: #333; /* Warna teks header tabel */
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 2px 6px;
            font-size: 12px;
            color: #333;
            background-color: #e0e0e0; /* Warna latar belakang tombol paginasi */
            border: 1px solid #ddd; /* Border tombol paginasi */
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: #ccc; /* Warna latar belakang tombol paginasi saat hover */
        }
    </style>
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
          <a class="nav-link active" href="dashboard2.php">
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
              <h3 class="text-white mb-4 mt-4">Dashboard Program Dinas Sosial Kota Surabaya</h3>
            </div>
          </div>
        </div>
      </div>
    <!-- End Navbar -->
     
    <div class="container-fluid">
        <!-- Dropdown -->
        <div class="custom-select" id="pageSelectContainer">
            <div class="select-selected">Pilih Dashboard:</div>
            <div class="select-items select-hide">
                <div data-value="dashboard1.php">Dashboard Kemiskinan di Surabaya</div>
                <div data-value="dashboard2.php">Dashboard Program Bantuan Dinas Sosial</div>
            </div>
        </div>

        <!-- Info Boxes -->
        <div class="row mt-4">
            <div class="col-lg-4 mb-3">
                <!-- Box 1 -->
                <div class="card bg-color-1 px-3 py-3">
                    <h6 class="text-white">Penerima Usaha Tahun 2022</h6>
                    <h2 class="text-white"><?php echo $ttl_2023['alat_2023']; ?></h2>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <!-- Box 2 -->
                <div class="card bg-color-2 px-3 py-3">
                    <h6 class="text-white">Penerima BLT Tahun 2023</h6>
                    <h2 class="text-white"><?php echo $ttlb_2023['blt_2023']; ?></h2>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <!-- Box 3 -->
                <div class="card bg-color-3 px-3 py-3">
                    <h6 class="text-white">Penerima BLT Tahun 2024</h6>
                    <h2 class="text-white"><?php echo $ttlb_2024['blt_2024']; ?></h2>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row mt-1">
            <!-- Pie Chart 1 -->
            <div class="col-lg-4 mb-1">
                <div class="card z-index-2 h-100 p-4">
                    <h5>Presentase Bantuan Tahun 2023</h5>
                    <canvas id="myPieChartBantuan" width="400" height="200"></canvas>
                    <div class="legend-container" id="legend-container-bantuan"></div>
                </div>
            </div>
            <!-- Bar Chart -->
            <div class="col-lg-8 mb-1">
                <div class="card z-index-2 h-100">
                    <div class="card-header pb-4 pt-3 bg-transparent">
                        <h5>Perbandingan Bantuan Per Kecamatan Tahun 2023</h5>
                        <canvas id="horizontalBarChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-1">
            <!-- Line Chart -->
            <div class="col-lg-8 mb-1">
                <div class="card z-index-2 h-100">
                    <div class="card-header pb-4 pt-3 bg-transparent">
                        <h5>Jumlah Bantuan Alat Usaha Per Kecamatan Tahun 2023</h5>
                        <canvas id="lineChart1"></canvas>
                    </div>
                </div>
            </div>
            <!-- Pie Chart 2 -->
            <div class="col-lg-4 mb-1">
                <div class="card z-index-2 h-100 p-4">
                    <h6>Presentase Bantuan Alat Per Kelurahan Tahun 2023</h6>
                    <canvas id="myPieChart2" width="600" height="400"></canvas>
                </div>
            </div>
        </div>

        <div class="row mt-1">
            <!-- Stacked Area Chart -->
            <div class="col-lg-8 mb-1">
                <div class="card z-index-2 h-100 p-4">
                    <h5>Jumlah Bantuan BLT Per Kecamatan Tahun 2023 & 2024</h5>
                    <canvas id="stackedAreaChart" width="400" height="200"></canvas>
                </div>
            </div>
            <!-- Table -->
            <div class="col-lg-4 mb-1">
                <div class="card z-index-2 h-100 p-4">
                    <h5>Table bantuan BLT 2024</h5>
                    <table id="dataTable" class="display">
                        <thead>
                            <tr>
                                <th>Kecamatan</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data as $row): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nama_kec']); ?></td>
                                <td><?php echo htmlspecialchars($row['jumlah_blt_2024']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
      
      
        
      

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
  //Pie Chart 1
  const pieCtxBantuan = document.getElementById('myPieChartBantuan').getContext('2d');
        const myPieChartBantuan = new Chart(pieCtxBantuan, {
            type: 'pie',
            data: {
                labels: ['Bantuan Alat', 'Bantuan BLT'],
                datasets: [{
                    label: 'Persentase Bantuan Alat dan BLT 2023',
                    data: [<?php echo $persen_alat1; ?>, <?php echo $persen_blt1; ?>],
                    backgroundColor: [ '#134B70','#5C88C4'],
                    borderColor: '#ffffff',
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
                                const value = dataset.data[tooltipItem.dataIndex];
                                const percentage = value.toFixed(2);
                                return `${tooltipItem.label}: ${percentage}%`;
                            }
                        }
                    },
                },
            
            }
        });
  
  // Bar Chart  
  var dataAlat = <?php echo json_encode($data_alat); ?>;
    var dataBLT = <?php echo json_encode($data_blt); ?>;

    console.log("Data Alat:", dataAlat);
    console.log("Data BLT:", dataBLT);
    var labels = Object.keys(dataAlat);
    var bantuanAlat = labels.map(label => dataAlat[label].total_jumlah);
    var bantuanBLT2023 = labels.map(label => dataBLT[label] ? dataBLT[label].total_thn_2023 : 0);
    console.log("Labels:", labels);
    console.log("Bantuan Alat:", bantuanAlat);
    console.log("Bantuan BLT 2023:", bantuanBLT2023);
    var ctx = document.getElementById('horizontalBarChart').getContext('2d');
    var horizontalBarChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Bantuan Alat',
                    data: bantuanAlat,
                    backgroundColor: '#6FDCE3',
                    borderColor: '#6FDCE3',
                    borderWidth: 1
                },
                {
                    label: 'Bantuan BLT 2023',
                    data: bantuanBLT2023,
                    backgroundColor: '#5C88C4',
                    borderColor: '#5C88C4',
                    borderWidth: 1
                }
            ]
        },
        options: {
            indexAxis: 'y', // Membuat grafik batang horizontal
            scales: {
              x: {
                    grid: {
                      display: false // Hilangkan garis vertikal
                    }
                  },
                y: {
                    beginAtZero: true,
                    grid: {
                        display: false // Hilangkan garis horizontal
                      }
                }
            }
        }
    });
    
    //Line Chart 2
    var dataAlat2023 = <?php echo json_encode($data_alat_2023); ?>;
    console.log("Data Alat 2023:", dataAlat2023);
    var labels = Object.keys(dataAlat2023);
    var bantuanAlat2023 = labels.map(label => dataAlat2023[label]);

    console.log("Labels:", labels);
    console.log("Bantuan Alat 2023:", bantuanAlat2023);
    var ctx = document.getElementById('lineChart1').getContext('2d');
    var lineChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Bantuan Alat 2023',
                    data: bantuanAlat2023,
                    backgroundColor: '#6FDCE3',
                    borderColor: '#6FDCE3',
                    borderWidth: 1,
                    fill: false
                }
            ]
        },
        options: {
            scales: {
                  x: {
                    grid: {
                      display: false // Hilangkan garis vertikal
                    }
                  },
                y: {
                    beginAtZero: true,
                    grid: {
                        display: false // Hilangkan garis horizontal
                      }
                }
            }
        }
    });

    //table
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "searching": false, // Menghapus fitur pencarian
            "pageLength": 5, // Menentukan jumlah entri per halaman
            "lengthChange": false // Menghapus dropdown pengubahan jumlah entri per halaman
        });
    });


    //Stacked Area Chart 
    var dataBLT = <?php echo json_encode($data_blt); ?>;

    console.log("Data BLT:", dataBLT);

    // Memproses data untuk Chart.js
    var labels = Object.keys(dataBLT);
    var bantuanBLT2023 = labels.map(label => dataBLT[label].total_thn_2023);
    var bantuanBLT2024 = labels.map(label => dataBLT[label].total_thn_2024);

    console.log("Labels:", labels);
    console.log("Bantuan BLT 2023:", bantuanBLT2023);
    console.log("Bantuan BLT 2024:", bantuanBLT2024);

    // Membuat stacked area chart
    var ctx = document.getElementById('stackedAreaChart').getContext('2d');
    var stackedAreaChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Bantuan BLT 2023',
                    data: bantuanBLT2023,
                    backgroundColor: '#5C88C4',
                    borderColor: '#5C88C4',
                    fill: true
                },
                {
                    label: 'Bantuan BLT 2024',
                    data: bantuanBLT2024,
                    backgroundColor: '#6FDCE3',
                    borderColor: '#6FDCE3',
                    fill: true
                }
            ]
        },
        options: {
            scales: {
                y: {
                    stacked: true,
                    beginAtZero: true,
                    grid: {
                      display: false // Hilangkan garis vertikal
                    }
                },
                x: {
                    stacked: true,
                    grid: {
                      display: false // Hilangkan garis vertikal
                    }
                }
            }
        }
    });
    //Pie Chart 2
    const ctxPie2 = document.getElementById('myPieChart2').getContext('2d');
        const dataPie2 = <?php echo $data_json_pie2; ?>;
        new Chart(ctxPie2, {
            type: 'pie',
            data: {
                labels: dataPie2.labels,
                datasets: [{
                    label: 'Bantuan Alat per Kelurahan',
                    data: dataPie2.data,
                    backgroundColor: [ '#134B70','#5C88C4', '#6482AD', "#7FA1C3", "E2DAD6", "#5C2FC2"],
                    borderColor: '#ffffff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        display: false // Hide legend
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                const dataset = tooltipItem.dataset;
                                const value = dataset.data[tooltipItem.dataIndex];
                                const total = dataset.data.reduce((acc, val) => acc + val, 0);
                                const percentage = ((value / total) * 100).toFixed(2);
                                return `${tooltipItem.label}: ${percentage}% (${value})`;
                            }
                        }
                    }
                }
            }
        });
  </script>

  
    
  

  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="./assets/js/argon-dashboard.min.js?v=2.0.4"></script>
</body>
</html>