<?php
//UPDATE mengubah data yang sudah ada
//id booking dibawa dari tombol Edit lewat alamat (?id=...).
$id=$_GET['id'] ?? '';

// LANGKAH 1 READ= ambil data lama untuk mengisi form dan untuk mengecek hak akses.
// SQL=SELECT * FROM booking WHERE id=? AND mahasiswa_id=? LIMIT 1
//Syarat mahasiswa_id (dari session) membuat mahasiswa hanya bisa mengambil booking miliknya sendiri.
$data=$db->get("booking",['id'=>$id, 'mahasiswa_id'=>$_SESSION['id']]);

// Tolak kalau booking tidak ada, bukan milik sendiri, atau sudah diproses dosen.
// Hanya booking berstatus 'menunggu' yang boleh diedit.
if(empty($data) || $data['status']!="menunggu"){
  echo "<script>alert('Booking tidak bisa diubah. Hanya permintaan berstatus menunggu yang bisa diedit.');window.location.assign('./?page=booking-saya');</script>";
  return;
}
//berjalan setelah tombol Simpan ditekan.
if(isset($_POST['csimpan'])){
  $ttopik=$_POST['ttopik'];

  // LANGKAH 3 UPDATE= mengubah kolom topik saja.
  // SQL=UPDATE booking SET topik=? WHERE id=? AND mahasiswa_id=? AND status='menunggu'
  // Tiga syarat WHERE (id, mahasiswa_id, status) menjaga supaya tidak bisa mengubah booking orang lain atau booking yang sudah diproses dosen, walaupun alamat halamannya diutak-atik.
  $db->save("booking",[
    'topik'=>$ttopik
  ],['id'=>$id, 'mahasiswa_id'=>$_SESSION['id'], 'status'=>'menunggu']);

// Setelah tersimpan, kembali ke Booking Saya.
  echo "<script>window.location.assign('./?page=booking-saya');</script>";
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="mb-0 fs-3">Edit Booking</h1>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Form Booking</h3>
        </div>
        <div class="card-body">
          <form method="post" action="#">
            <table>
              <tr><td>Topik</td><td>
                <input type="text" name="ttopik" class="form-control" maxlength="200" required value="<?=e($data['topik'])?>">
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