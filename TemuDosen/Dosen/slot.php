<script>
// Dialog konfirmasi. Kalau dijawab OK, buka hapus-slot (proses DELETE) dengan membawa id slot.
function konfirmasi(id) {
  if(confirm("Apakah slot akan dihapus?")==true){
    window.location.assign("./?page=hapus-slot&id="+id);
  }
}
</script>

<?php
//Kata kunci dari kotak cari, Kalau belum mencari isinya kosong.
$tcari=$_POST['tcari']??'';
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="mb-0 fs-3">Slot Konsultasi</h1>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Daftar Slot Konsultasi</h3>
        </div>
        <div class="card-body">
          <form method="post" action="#">
            <table>
              <tr>
                <td><a href="./?page=form-slot" class="btn btn-success btn-xs">Tambah</a></td>
                <td><input type="text" name="tcari" class="form-control" placeholder="Cari lokasi atau tanggal (2026-12)" value="<?=e($tcari)?>"></td>
                <td><input type="submit" name="ccari" value="Cari"></td>
              </tr>
            </table>
          </form>

          <table class='table table-striped table-hover'>
          <tr><th>No</th><th>Tanggal</th><th>Jam</th><th>Lokasi</th><th>Status</th><th>Opsi</th></tr>
          <?php
          $data=$db->sql("select * from slot_konsultasi where dosen_id=? and (lokasi like ? or tanggal like ?) order by tanggal desc, jam_mulai", [$_SESSION['id'], "%$tcari%", "%$tcari%"]);
          $n=0;
          //READ dan CARI
          //Mengambil daftar slot untuk ditampilkan di tabel.
          //where dosen_id=? = hanya slot milik dosen yang sedang login (dari session).
          // - like ? = fitur CARI di lokasi atau tanggal (tanggal tersimpan sebagai 2026-12-15).
          // - order by = tanggal terbaru di atas, lalu jam mulai.
          //Mengulang semua data dari database satu per satu dan membuat nomor urut ($n).
          foreach ($data as $d) {
            $n++;
            // Mengubah format tanggal menjadi format Indonesia (Tanggal-Bulan-Tahun, misal 14-12-2026).
            $tgl=date('d-m-Y', strtotime($d['tanggal']));
            //Mengambil jam dan menit saja (membuang detik) lalu menggabungkannya dengan tanda strip(misal 08:30-10:00).
            $jam=substr($d['jam_mulai'],0,5)." - ".substr($d['jam_selesai'],0,5);
            //Mengamankan teks lokasi sebelum ditampilkan ke layar, Fungsi e(...) (singkatan dari escape) mencegah kode HTML atau skrip berbahaya dieksekusi jika pengguna memasukkan karakter aneh di kolom lokasi.
            $lokasi=e($d['lokasi']);
             //Tombol Edit membuka edit-slot (UPDATE),Tombol Hapus memanggil konfirmasi() lalu hapus-slot(DELETE).
            echo"<tr><td>$n</td><td>$tgl</td><td>$jam</td><td>$lokasi</td><td>$d[status]</td><td>
            <a href='./?page=edit-form&id=$d[id]' class='btn btn-warning'>Edit</a> 
            <a href='javascript:konfirmasi($d[id])' class='btn btn-danger'>Hapus</a></td></tr>";
          }
          if($n==0){
            if(empty($tcari)){
              echo "<tr><td colspan='6' align='center'>Belum ada slot. Klik Tambah untuk membuat slot konsultasi.</td></tr>";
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