<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

//CREATE = nambah slot baru
// Berjalan setelah tombol Simpan ditekan (form dikirim).
if(isset($_POST['csimpan'])){
  // Ambil isi form: tanggal, jam mulai, jam selesai, dan lokasi.
  $ttanggal=$_POST['ttanggal'];
  $tmulai=$_POST['tmulai'];
  $tselesai=$_POST['tselesai'];
  $tlokasi=$_POST['tlokasi'];

 //Validasi = jam selesai harus lebih besar dari jam mulai. Format waktu:menit.
  if($tselesai<=$tmulai){
    echo "<script>alert('Jam selesai harus lebih besar dari jam mulai!');</script>";
  }else{
    //CREATE= menyimpan baris baru ke tabel slot_konsultasi.
    // SQL= INSERT INTO slot_konsultasi (dosen_id, tanggal, jam_mulai, jam_selesai, lokasi, status) VALUES (?, ?, ?, ?, ?, 'tersedia')
    //dosen_id= dari session, jadi slot tercatat milik dosen yang login.
    //status= awalnya 'tersedia' sampai ada booking yang disetujui.
    $db->insert("slot_konsultasi",[
      'dosen_id'=>$_SESSION['id'],
      'tanggal'=>$ttanggal,
      'jam_mulai'=>$tmulai,
      'jam_selesai'=>$tselesai,
      'lokasi'=>$tlokasi,
      'status'=>'tersedia'
    ]);

    echo "<script>window.location.assign('./?page=slot');</script>";
  }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="mb-0 fs-3">Tambah Slot Konsultasi</h1>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Form Slot Konsultasi</h3>
        </div>
        <div class="card-body">
          <form method="post" action="#">
            <table>
              <tr><td>Tanggal</td><td>
                <input type="date" name="ttanggal" class="form-control" required>
              </td></tr>
              <tr><td>Jam Mulai</td><td>
                <input type="time" name="tmulai" class="form-control" required>
              </td></tr>
              <tr><td>Jam Selesai</td><td>
                <input type="time" name="tselesai" class="form-control" required>
              </td></tr>
              <tr><td>Lokasi</td><td>
                <input type="text" name="tlokasi" class="form-control" placeholder="Contoh: Ruang Dosen / Online" required>
              </td></tr>
              <tr><td></td><td>
                <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
              </td></tr>
            </table>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>