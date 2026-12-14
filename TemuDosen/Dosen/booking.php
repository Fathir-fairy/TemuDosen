<script>
//Tombol aksi memanggil proses()= meminta catatan atau konfirmasi, lalu membuka proses-booking
//(proses UPDATE status) dengan membawa id booking, aksi, dan catatan.
//Fungsi ini dipanggil saat tombol diklik, dengan membawa dua informasi: id (nomor booking) dan aksi (tindakan yang dipilih, seperti "disetujui", "ditolak", "dibatalkan", atau "selesai").
function proses(id, aksi) {
  //Menyiapkan variabel kosong untuk menampung pesan/alasan dari dosen.
  var catatan = "";
  //jika aksi di tolal/dibatalkan akan Muncul kotak dialog dengan kolom ketik agar dosen bisa menuliskan alasan penolakan/pembatalan untuk dibaca mahasiswa.
  if (aksi == "ditolak" || aksi == "dibatalkan") {
    catatan = prompt("Catatan untuk mahasiswa (boleh kosong):");
    //Jika dosen menekan tombol Cancel pada kotak prompt tersebut, fungsi langsung berhenti(return) dan tidak ada perubahan yang dikirim ke server.(Catatan: Jika dosen menekan OK tanpa mengetik apa-apa, nilainya adalah teks kosong "", sehingga proses tetap lanjut).
    if (catatan === null) { return; }
    //Dosen tidak perlu mengisi catatan, cukup muncul kotak konfirmasi sederhana (OK / Cancel). Jika dosen menekan Cancel (false), proses langsung dibatalkan (return).
  } else if (confirm("Lanjutkan?") == false) {
    return;
  }
  //Jika dosen menyetujui dialog di atas, browser akan diarahkan ke halaman ./?page=proses-booking sambil menyelipkan data id, aksi, dan catatan di alamat URL.
  window.location.assign("./?page=proses-booking&id="+id+"&aksi="+aksi+"&catatan="+
    //Mengamankan teks catatan (mengubah spasi atau tanda baca khusus seperti &, ?, /) agar tidak merusak struktur alamat URL saat dikirim.
    encodeURIComponent(catatan));
}
</script>

<?php
$tcari=$_POST['tcari']??'';
//Warna untuk tiap status booking.
$warna=['menunggu'=>'warning','disetujui'=>'success','ditolak'=>'danger','dibatalkan'=>'secondary','selesai'=>'info'];

function tombol($id,$aksi,$teks,$warna){
  return "<a href=\"javascript:proses($id,'$aksi')\" class=\"btn btn-$warna\">$teks</a> ";
}
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="mb-0 fs-3">Permintaan Booking</h1>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Daftar Permintaan Konsultasi</h3>
        </div>
        <div class="card-body">
          <form method="post" action="#">
            <table>
              <tr>
                <td><input type="text" name="tcari" class="form-control" placeholder="Cari NIM, topik, atau status" value="<?=e($tcari)?>"></td>
                <td><input type="submit" name="ccari" value="Cari"></td>
              </tr>
            </table>
          </form>

          <table class='table table-striped table-hover'>
          <tr><th>No</th><th>Mahasiswa</th><th>Jadwal</th><th>Topik</th><th>Status</th><th>Catatan</th><th>Opsi</th></tr>
          <?php
          //mengambil dan menggabungkan Join & SELECT
          //booking b = Mengambil ID booking, topik konsultasi, status booking, dan catatan dosen.
          //join slot_konsultasi s on s.id=b.slot_id = Mengambil tanggal, jam mulai, jam selesai, dan status jadwal berdasarkan slot_id.
          //join users u on u.id=b.mahasiswa_id = Mengambil nama mahasiswa (u.user as mahasiswa) berdasarkan mahasiswa_id.
          //where s.dosen_id=? = Memastikan dosen hanya melihat jadwal miliknya sendiri (menggunakan $_SESSION['id']).
          //and (u.user like ? or b.topik like ? or b.status like ?)= Fitur kotak pencarian ($tcari). Sistem akan mencari kecocokan kata kunci di tiga kolom sekaligus: nama mahasiswa, topik bimbingan, atau status (tanda % berarti mencari teks yang mengandung kata tersebut, baik di awal, tengah, maupun akhir).
          //field(b.status,'menunggu','disetujui','selesai','ditolak','dibatalkan')= Mengurutkan data berdasarkan prioritas tindakan, bukan abjad. Pengajuan yang berstatus menunggu akan selalu ditaruh di urutan paling atas agar segera direspons oleh dosen, disusul jadwal yang sudah disetujui, lalu riwayat lama di bagian bawah.
          //s.tanggal desc, s.jam_mulai: Jika statusnya sama, data diurutkan dari tanggal terbaru ke terlama (desc), lalu diurutkan dari jam paling pagi (asc).

          $data=$db->sql("select b.id, b.topik, b.status, b.catatan_dosen, s.tanggal, s.jam_mulai, s.jam_selesai, s.status as status_slot, u.user as mahasiswa
            from booking b
            join slot_konsultasi s on s.id=b.slot_id
            join users u on u.id=b.mahasiswa_id
            where s.dosen_id=? and (u.user like ? or b.topik like ? or b.status like ?)
            order by field(b.status,'menunggu','disetujui','selesai','ditolak','dibatalkan'), s.tanggal desc, s.jam_mulai",
            [$_SESSION['id'], "%$tcari%", "%$tcari%", "%$tcari%"]);
          $n=0;
          foreach ($data as $d) {
            $n++;
            $jadwal=date('d-m-Y', strtotime($d['tanggal']))."<br>".substr($d['jam_mulai'],0,5)." - ".substr($d['jam_selesai'],0,5);
            $w=$warna[$d['status']];

            //Tombol di kolom Opsi ditentukan oleh status booking:
            //menunggu= Setujui (kalau slot masih tersedia) dan Tolak.
            //disetujui= Selesai dan Batalkan.
            //lainnya= tidak ada tombol, hanya riwayat.
            if($d['status']=="menunggu"){
              if($d['status_slot']=="tersedia"){
                $opsi=tombol($d['id'],'disetujui','Setujui','success');
              }else{
                $opsi="<span class='text-muted'>Slot terisi</span> ";
              }
              $opsi.=tombol($d['id'],'ditolak','Tolak','danger');
            }elseif($d['status']=="disetujui"){
              $opsi=tombol($d['id'],'selesai','Selesai','primary').tombol($d['id'],'dibatalkan','Batalkan','warning');
            }else{
              $opsi="-";
            }

            echo"<tr><td>$n</td><td>".e($d['mahasiswa'])."</td><td>$jadwal</td><td>".e($d['topik'])."</td>
            <td><span class='badge text-bg-$w'>$d[status]</span></td><td>".e($d['catatan_dosen'])."</td><td>$opsi</td></tr>";
          }
          if($n==0){
            if(empty($tcari)){
              echo "<tr><td colspan='7' align='center'>Belum ada permintaan konsultasi.</td></tr>";
            }else{
              echo "<tr><td colspan='7' align='center'>Tidak ditemukan data berdasarkan kata kunci <font color='red'>".e($tcari)."</font></td></tr>";
            }
          }else{
            if(!empty($tcari)){
              echo "<tr><td colspan='7' align='center'> Ditemukan <font color='green'>$n</font> data berdasarkan kata kunci <font color='green'>".e($tcari)."</font></td></tr>";
            }else{
              echo "<tr><td colspan='7' align='center'> Ditampilkan <font color='green'>$n</font> data.</td></tr>";
            }
          }
          ?>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>