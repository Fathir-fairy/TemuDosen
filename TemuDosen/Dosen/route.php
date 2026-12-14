<?php
$p= ($_GET['page'] ?? '');

switch ($p) {
    case 'slot':
        include 'slot.php';
        break;

    case 'form-slot':
        include 'form-slot.php';
        break;

    case 'edit-form':
        include 'edit-form.php';
        break;

    case 'hapus-slot':
        include 'hapus-form.php';
        break;

    case 'booking':
        include 'booking.php';
        break;

    case 'proses-booking':
        include 'proses-booking.php';
        break;

    default: // kalau tidak ada ?page= (halaman awal)
        $n=$db->sql("select count(*) as n from booking b join slot_konsultasi s on s.id=b.slot_id where s.dosen_id=? and b.status='menunggu'", [$_SESSION['id']]);
        ?>
        <main class="app-main">
          <div class="app-content-header">
            <div class="container-fluid">
              <h1 class="mb-0 fs-3">Dashboard Dosen</h1>
              <div class="row mt-3">
                <div class="col-lg-3 col-6">
                  <div class="small-box text-bg-primary">
                    <div class="inner">
                      <h3><?=$n[0]['n']?></h3>
                      <p>Permintaan Menunggu</p>
                    </div>
                    <a href="./?page=booking" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                      Lihat permintaan <i class="bi bi-link-45deg"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </main>
        <?php
}