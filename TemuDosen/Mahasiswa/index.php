<?php
session_start();
include '../config.php';
$db = new Database();
if (!isset($_SESSION['mahasiswa'])) {
    header("Location: ../index.php");
    exit;
}
?>

<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TemuDosen | Mahasiswa</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
  </head>
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
          <h1 class="mb-0 fs-3">Sistem Manajemen Temu dosen</h1>
          <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a href="../logout.php" class="btn btn-light border">Keluar</a></li>
          </ul>
        </div>
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="./" class="brand-link">
            <span class="brand-text fw-light">TemuDosen</span>
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
              <li class="nav-item">
                <a href="./?page=index" class="nav-link">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>Dashboard mahasiswa</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=cari-slot" class="nav-link">
                  <i class="nav-icon bi bi-search"></i>
                  <p>Cari Slot Konsultasi</p>
                </a>
              </li>
             <li class="nav-item">
                <a href="./?page=booking-saya" class="nav-link">
                  <i class="nav-icon bi bi-journal-check"></i>
                  <p>Booking Saya</p>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>
      <!--end::Sidebar-->
      <?php include 'route.php'; ?>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="../assets/js/adminlte.js"></script>
  </body>
</html>