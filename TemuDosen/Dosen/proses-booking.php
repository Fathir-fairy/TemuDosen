<?php
//UPDATE mengubah status booking
// id, aksi, dan catatan dibawa dari tombol di halaman Permintaan Booking.
$id=$_GET['id'] ?? '';
$aksi=$_GET['aksi'] ?? '';
$catatan=$_GET['catatan'] ?? '';

// Aturan perpindahan status: aksi => status sebelumnya yang dibutuhkan.
// Contoh: 'disetujui' hanya boleh dari 'menunggu', jadi urutan status tidak bisa dilompati
$boleh=['disetujui'=>'menunggu', 'ditolak'=>'menunggu', 'selesai'=>'disetujui', 'dibatalkan'=>'disetujui'];

//Memastikan nomor ID booking tidak kosong.
// Daftar putih (whitelist) keamanan. Variabel $boleh biasanya berisi daftar kata kunci yang sah saja (seperti 'disetujui', 'ditolak', 'dibatalkan', 'selesai'). Pengecekan ini mencegah orang iseng mengubah teks ?aksi=... di alamat URL menjadi kata-kata sembarangan atau merusak data.
if(!empty($id) && isset($boleh[$aksi])){
  //where b.id=? and s.dosen_id=?: Memastikan dua hal sekaligus: data booking tersebut benar-benar ada (b.id), dan jadwal tersebut memang milik dosen yang sedang login ($_SESSION['id']), sehingga dosen tidak bisa memproses bimbingan milik dosen lain.
  $d=$db->sql("select b.status, b.slot_id, s.status as status_slot from booking b join slot_konsultasi s on s.id=b.slot_id where b.id=? and s.dosen_id=?", [$id, $_SESSION['id']]);

  //Lanjut hanya kalau booking ada, slotnya milik dosen ini, dan statusnya sesuai aturan di atas.
  if(count($d)>0 && $d[0]['status']==$boleh[$aksi]){
    // Satu slot hanya boleh punya satu booking yang disetujui.
    if($aksi=="disetujui" && $d[0]['status_slot']!="tersedia"){
      echo "<script>alert('Slot sudah terisi oleh booking lain.');</script>";
    }else{
      //UPDATE 1= ubah status booking dan simpan catatan dosen.
      //SQL= UPDATE booking SET status=?, catatan_dosen=? WHERE id=?
      $db->save("booking",['status'=>$aksi, 'catatan_dosen'=>$catatan],['id'=>$id]);

      // UPDATE 2= setelah booking disetujui, slot menjadi 'terisi'.  SQL: UPDATE slot_konsultasi SET status='terisi' WHERE id=?
      if($aksi=="disetujui"){
        $db->save("slot_konsultasi",['status'=>'terisi'],['id'=>$d[0]['slot_id']]);
      }
      //UPDATE 2= kalau dosen membatalkan booking yang sudah disetujui, slot dibuka lagi ('tersedia').
      if($aksi=="dibatalkan"){
        $db->save("slot_konsultasi",['status'=>'tersedia'],['id'=>$d[0]['slot_id']]);
      }
    }
  }
}
//kembali ke Permintaan Booking.
echo"<script>window.location.assign('./?page=booking');</script>";

?>