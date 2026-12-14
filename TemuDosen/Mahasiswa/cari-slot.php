<?php
// Kata kunci dari kotak Cari. Kalau belum mencari, isinya kosong.
$tcari=$_POST['tcari']??'';
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="mb-0 fs-3">Cari Slot Konsultasi</h1>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Slot yang Tersedia</h3>
        </div>
        <div class="card-body">
          <form method="post" action="#">
            <table>
              <tr>
                <td><input type="text" name="tcari" class="form-control" placeholder="Cari dosen, lokasi, atau tanggal (2026-12)" value="<?=e($tcari)?>"></td>
                <td><input type="submit" name="ccari" value="Cari"></td>
              </tr>
            </table>
          </form>

          <table class='table table-striped table-hover'>
          <tr><th>No</th><th>Dosen</th><th>Tanggal</th><th>Jam</th><th>Lokasi</th><th>Opsi</th></tr>
          <?php
          //READ dan CARI 
          // Mengambil data slot dari database untuk ditampilkan di tabel.
          //join users = slot hanya menyimpan dosen_id, jadi tabel users digabung agar nama dosen terbaca.
          //where status = hanya slot 'tersedia' dan yang waktu mulainya belum lewat.
          //like ? = fitur CARI. Kata kunci dicocokkan ke nama dosen, lokasi, atau tanggal.
          //"%$tcari%" = tanda % artinya "mengandung kata ini". Kalau kosong, semua slot cocok.
          //" ? " = diisi berurutan dari array di belakang query (aman dari SQL injection).
          $data=$db->sql("select s.id, s.tanggal, s.jam_mulai, s.jam_selesai, s.lokasi, u.user as dosen
            from slot_konsultasi s
            join users u on u.id=s.dosen_id
            where s.status='tersedia' and timestamp(s.tanggal, s.jam_mulai)>now()
              and (u.user like ? or s.lokasi like ? or s.tanggal like ?)
            order by s.tanggal, s.jam_mulai", ["%$tcari%", "%$tcari%", "%$tcari%"]);
          $n=0;

          //Tiap baris hasil query diulang (loop) menjadi satu baris tabel di layar.
          foreach ($data as $d) {
            $n++;
            $tgl=date('d-m-Y', strtotime($d['tanggal']));
            $jam=substr($d['jam_mulai'],0,5)." - ".substr($d['jam_selesai'],0,5);

            // Tombol Booking mengirim id slot ke halaman form-booking, yaitu awal proses CREATE.
            echo"<tr><td>$n</td><td>".e($d['dosen'])."</td><td>$tgl</td><td>$jam</td><td>".e($d['lokasi'])."</td><td>
            <a href='./?page=form-booking&id=$d[id]' class='btn btn-success'>Booking</a></td></tr>";
          }
          // Pesan di bawah tabel: belum ada data, data tidak ditemukan, atau jumlah data yang ditampilkan.
          if($n==0){
            if(empty($tcari)){
              echo "<tr><td colspan='6' align='center'>Belum ada slot konsultasi yang tersedia.</td></tr>";
            }else{
              echo "<tr><td colspan='6' align='center'>Tidak ditemukan data berdasarkan kata kunci <font color='red'>".e($tcari)."</font></td></tr>";
            }
          }else{
            if(!empty($tcari)){
              echo "<tr><td colspan='6' align='center'> Ditemukan <font color='green'>$n</font> data berdasarkan kata kunci <font color='green'>".e($tcari)."</font></td></tr>";
            }else{
              echo "<tr><td colspan='6' align='center'> Ditampilkan <font color='green'>$n</font> data.</td></tr>";
            }
          }
          ?>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>