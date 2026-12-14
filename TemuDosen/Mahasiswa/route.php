<?php
$p= ($_GET['page'] ?? '');

switch ($p) {
    case 'cari-slot':
        include 'cari-slot.php';
        break;

    case 'form-booking':
        include 'form-booking.php';
        break;

    case 'booking-saya':
        include 'booking-saya.php';
        break;

    case 'edit-booking':
        include 'edit-booking.php';
        break;

    case 'batal-booking':
        include 'batal-booking.php';
        break;

    default: // kalau tidak ada ?page= (halaman awal)
        $n=['menunggu'=>0, 'disetujui'=>0];
        $hit=$db->sql("select status, count(*) as jml from booking where mahasiswa_id=? and status in ('menunggu','disetujui') group by status", [$_SESSION['id']]);
        foreach ($hit as $h) {
            $n[$h['status']]=$h['jml'];
        }
        ?>
        <main class="app-main">
          <div class="app-content-header">
            <div class="container-fluid">
              <h1 class="mb-0 fs-3">Dashboard Mahasiswa</h1>
              <div class="row mt-3">
                <div class="col-lg-3 col-6">
                  <div class="small-box text-bg-warning">
                    <div class="inner">
                      <h3><?=$n['menunggu']?></h3>
                      <p>Booking Menunggu</p>
                    </div>
                    <a href="./?page=booking-saya" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                      Lihat booking <i class="bi bi-link-45deg"></i>
                    </a>
                  </div>
                </div>
                <div class="col-lg-3 col-6">
                  <div class="small-box text-bg-success">
                    <div class="inner">
                      <h3><?=$n['disetujui']?></h3>
                      <p>Booking Disetujui</p>
                    </div>
                    <a href="./?page=booking-saya" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                      Lihat booking <i class="bi bi-link-45deg"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </main>
        <?php
}