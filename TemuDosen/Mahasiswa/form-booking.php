<?php
// CREATE (C dalam CRUD): menambah data baru ke tabel booking
// id slot yang dipilih dibawa dari tombol Booking lewat alamat (?id=...).
$id=$_GET['id'] ?? '';

// LANGKAH 1 READ = ambil data slot untuk ditampilkan di form sekaligus memastikan slot masih ada, masih tersedia, dan belum lewat waktunya
$slot=$db->sql("select s.*, u.user as dosen from slot_konsultasi s join users u on u.id=s.dosen_id
  where s.id=? and s.status='tersedia' and timestamp(s.tanggal, s.jam_mulai)>now()", [$id]);

// Slot tidak tersedia: tampilkan pesan lalu kembali ke daftar slot, return utk menghentikan file ini.
if(count($slot)==0){
  echo "<script>alert('Slot tidak tersedia.');window.location.assign('./?page=cari-slot');</script>";
  return;
}
// Analogi gampangnya, $slot itu kotak besar berisi 1 barang di urutan pertama ([0]), lalu barangnya di keluarkan dan ditaruh di meja ($s) supaya gampang diambil berkali-kali.
$s=$slot[0];

// LANGKAH 2: bagian ini akan berjalan setelah tombol Kirim Permintaan ditekan (form dikirim).
if(isset($_POST['csimpan'])){
  $ttopik=$_POST['ttopik'];

  // LANGKAH 3-validasi sebelum menyimpan: cari booking aktif milik mahasiswa ini yang jamnya bertumpuk dengan slot yang dipilih. Dua jadwal bertumpuk kalau: mulai_lama < selesai_baru DAN selesai_lama > mulai_baru
  $bentrok=$db->sql("select b.id from booking b join slot_konsultasi x on x.id=b.slot_id
    where b.mahasiswa_id=? and b.status in ('menunggu','disetujui')
      and x.tanggal=? and x.jam_mulai<? and x.jam_selesai>?",
    [$_SESSION['id'], $s['tanggal'], $s['jam_selesai'], $s['jam_mulai']]);

// Ada yang bertumpuk: tolak. Data tidak disimpan dan form tetap tampil.
  if(count($bentrok)>0){
    echo "<script>alert('Kamu sudah punya booking di waktu yang sama.');</script>";
  }else{
// LANGKAH 4-CREATE: menyimpan baris baru ke tabel booking.
    //SQL= INSERT INTO booking (slot_id, mahasiswa_id, topik, status) VALUES (?, ?, ?, 'menunggu')
    // -slot_id = slot yang dipilih.
    // -mahasiswa_id = diambil dari session (bukan dari form) supaya tercatat atas nama yang login dan tidak bisa dipalsukan.
    // -status = awalnya 'menunggu' sampai dosen menyetujui atau menolak.
    $db->insert("booking",[
      'slot_id'=>$id,
      'mahasiswa_id'=>$_SESSION['id'],
      'topik'=>$ttopik,
      'status'=>'menunggu'
    ]);

// Setelah tersimpan, pindah ke Booking Saya supaya mahasiswa langsung melihat hasilnya.
    echo "<script>window.location.assign('./?page=booking-saya');</script>";
  }
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="mb-0 fs-3">Booking Konsultasi</h1>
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
              <tr><td>Dosen</td><td><?=e($s['dosen'])?></td></tr>
              <tr><td>Tanggal</td><td><?=date('d-m-Y', strtotime($s['tanggal']))?></td></tr>
              <tr><td>Jam</td><td><?=substr($s['jam_mulai'],0,5)?> - <?=substr($s['jam_selesai'],0,5)?></td></tr>
              <tr><td>Lokasi</td><td><?=e($s['lokasi'])?></td></tr>
              <tr><td>Topik</td><td>
                <input type="text" name="ttopik" class="form-control" maxlength="200" placeholder="Contoh: Konsultasi KRS" required>
              </td></tr>
              <tr><td></td><td>
                <input type="submit" name="csimpan" value="Kirim Permintaan" class="btn btn-success">
              </td></tr>
            </table>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>