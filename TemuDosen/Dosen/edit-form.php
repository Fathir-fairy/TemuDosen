<?php
//UPDATE mengubah slot yang sudah ada
// id slot dibawa dari tombol Edit lewat alamat (?id=...).
$id=$_GET['id'] ?? '';
//READ= ambil data lama untuk mengisi form dan mengecek hak akses.
// Syarat dosen_id (dari session) membuat dosen hanya bisa mengambil slot miliknya sendiri.
$data=$db->get("slot_konsultasi",['id'=>$id, 'dosen_id'=>$_SESSION['id']]);

//Slot tidak ada atau bukan milik dosen ini: kembali ke daftar. return menghentikan file ini.
if(empty($data)){
  echo "<script>window.location.assign('./?page=slot');</script>";
  return;
}
//Slot yang sudah terisi (ada booking disetujui) tidak boleh diubah, supaya jadwal mahasiswa tidak berubah diam-diam.
if($data['status']=="terisi"){
  echo "<script>alert('Slot sudah terisi, tidak bisa diubah. Batalkan bookingnya dulu.');window.location.assign('./?page=slot');</script>";
  return;
}

if(isset($_POST['csimpan'])){
  $ttanggal=$_POST['ttanggal'];
  $tmulai=$_POST['tmulai'];
  $tselesai=$_POST['tselesai'];
  $tlokasi=$_POST['tlokasi'];

  //Memastikan waktu jadwal masuk akal sebelum disimpan ke database dmn selesai harus lbh besar dari mulai
  if($tselesai<=$tmulai){
    echo "<script>alert('Jam selesai harus lebih besar dari jam mulai!');</script>";
  }else{
    //nama table yang diperbarui
    $db->save("slot_konsultasi",[
      'tanggal'=>$ttanggal,
      'jam_mulai'=>$tmulai,
      'jam_selesai'=>$tselesai,
      'lokasi'=>$tlokasi
      //Memastikan hanya baris jadwal dengan ID tertentu yang diubah dan memastikan
      //jadwal tersebut benar-benar milik dosen yang sedang login ($_SESSION['id']), sehingga dosen tidak bisa mengedit jadwal milik dosen lain meskipun mencoba memanipulasi ID di URL.
    ],['id'=>$id, 'dosen_id'=>$_SESSION['id']]);

    echo "<script>window.location.assign('./?page=slot');</script>";
  }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="mb-0 fs-3">Edit Slot Konsultasi</h1>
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
                <input type="date" name="ttanggal" class="form-control" required value="<?=e($data['tanggal'])?>">
              </td></tr>
              <tr><td>Jam Mulai</td><td>
                <input type="time" name="tmulai" class="form-control" required value="<?=substr($data['jam_mulai'],0,5)?>">
              </td></tr>
              <tr><td>Jam Selesai</td><td>
                <input type="time" name="tselesai" class="form-control" required value="<?=substr($data['jam_selesai'],0,5)?>">
              </td></tr>
              <tr><td>Lokasi</td><td>
                <input type="text" name="tlokasi" class="form-control" required value="<?=e($data['lokasi'])?>">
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