<script>
  // Dialog konfirmasi. Kalau dijawab OK, buka batal-booking (proses DELETE) dengan membawa id booking.
function batal(id) {
  if(confirm("Apakah booking ini akan dibatalkan?")==true){
    window.location.assign("./?page=batal-booking&id="+id);
  }
}
</script>

<?php
//Kata kunci dari kotak Cari, Kalau belum mencari, isinya kosong.
$tcari=$_POST['tcari']??'';
// Warna untuk tiap status di booking.
$warna=['menunggu'=>'warning','disetujui'=>'success','ditolak'=>'danger','dibatalkan'=>'secondary','selesai'=>'info'];
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="mb-0 fs-3">Booking Saya</h1>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Riwayat Booking Konsultasi</h3>
        </div>
        <div class="card-body">
          <form method="post" action="#">
            <table>
              <tr>
                <td><a href="./?page=cari-slot" class="btn btn-success btn-xs">Booking Baru</a></td>
                <td><input type="text" name="tcari" class="form-control" placeholder="Cari dosen, topik, atau status" value="<?=e($tcari)?>"></td>
                <td><input type="submit" name="ccari" value="Cari"></td>
              </tr>
            </table>
          </form>

          <table class='table table-striped table-hover'>
          <tr><th>No</th><th>Dosen</th><th>Jadwal</th><th>Lokasi</th><th>Topik</th><th>Status</th><th>Catatan Dosen</th><th>Opsi</th></tr>
          <?php
          //READ dan CARI 
          //mengambil riwayat booking untuk ditampilkan di tabel.
          //where b.mahasiswa_id=?= hanya booking milik mahasiswa yang sedang login(dari session).
          //join slot_konsultasi= untuk jadwal dan lokasi.   join users : untuk nama dosen.
          //like ?= fitur CARI di nama dosen, topik, atau status.
          //order by field(...)= mengurutkan berdasarkan status; yang disetujui dan menunggu ada di atas.
          $data=$db->sql("select b.id, b.topik, b.status, b.catatan_dosen, s.tanggal, s.jam_mulai, s.jam_selesai, s.lokasi, u.user as dosen
            from booking b join slot_konsultasi s on s.id=b.slot_id
            join users u on u.id=s.dosen_id
            where b.mahasiswa_id=? and (u.user like ? or b.topik like ? or b.status like ?)
            order by field(b.status,'disetujui','menunggu','selesai','ditolak','dibatalkan'), s.tanggal desc, s.jam_mulai",
            [$_SESSION['id'], "%$tcari%", "%$tcari%", "%$tcari%"]);
          $n=0;
          //Mengambil setiap baris data yang ada di dalam variabel array $data, lalu menyimpannya sementara ke dalam variabel $d untuk diproses.
          foreach ($data as $d) {
          //Menambah nilai variabel $n sebanyak 1 setiap kali perulangan berjalan.
            $n++;
          // Mengubah format tanggal dari database (yang biasanya Tahun-Bulan-Tanggal, misal 2026-12-14) menjadi format Indonesia (Tanggal-Bulan-Tahun, yaitu 14-12-2026).
            $jadwal=date('d-m-Y', strtotime($d['tanggal']))."<br>"
          //Mengambil 5 karakter pertama dari data jam mulai. Tujuannya membuang bagian detik (misal 08:30:00 dipotong menjadi 08:30).
            .substr($d['jam_mulai'],0,5)." - ".substr($d['jam_selesai'],0,5);
          //Mengambil kode atau nama warna dari array $warna berdasarkan nilai status yang ada di $d['status']. 
            $w=$warna[$d['status']];

            //Tombol di kolom Opsi ditentukan oleh status booking:
            //kalau status menunggu= muculkan opsi Edit (UPDATE topik) dan Hapus (DELETE baris).
            //disetujui= munculkan opsi Batalkan (status berubah menjadi dibatalkan, baris tetap ada sebagai riwayat).
            if($d['status']=="menunggu"){
              $opsi=
              "<a href='./?page=edit-booking&id=$d[id]' class='btn btn-warning'>Edit</a> 
              <a href='javascript:batal($d[id])' class='btn btn-danger'>Hapus</a>";
            }elseif($d['status']=="disetujui"){
              $opsi="<a href='javascript:batal($d[id])' class='btn btn-danger'>Batalkan</a>";
            }else{
              $opsi="-";
            }

            echo"<tr><td>$n</td><td>".e($d['dosen'])."</td><td>$jadwal</td><td>".e($d['lokasi'])."</td><td>".e($d['topik'])."</td>
            <td><span class='badge text-bg-$w'>$d[status]</span></td><td>".e($d['catatan_dosen'])."</td><td>$opsi</td></tr>";
          }
          if($n==0){
            if(empty($tcari)){
              echo "<tr><td colspan='8' align='center'>Belum ada booking. Klik Booking Baru untuk mencari slot.</td></tr>";
            }else{
              echo "<tr><td colspan='8' align='center'>Tidak ditemukan data berdasarkan kata kunci <font color='red'>".e($tcari)."</font></td></tr>";
            }
          }else{
            if(!empty($tcari)){
              echo "<tr><td colspan='8' align='center'> Ditemukan <font color='green'>$n</font> data berdasarkan kata kunci <font color='green'>".e($tcari)."</font></td></tr>";
            }else{
              echo "<tr><td colspan='8' align='center'> Ditampilkan <font color='green'>$n</font> data.</td></tr>";
            }
          }
          ?>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>
