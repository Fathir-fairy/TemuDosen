<?php
//DELETE menghapus slot
//id slot dibawa dari tombol Hapus (setelah dikonfirmasi lewat dialog).
$id=$_GET['id'] ?? '';

if(!empty($id)){
  //Sistem mengecek ke database apakah jadwal dengan $id tersebut benar-benar ada dan merupakan milik dosen yang sedang login ($_SESSION['id']).
  $d1=$db->get("slot_konsultasi",['id'=>$id, 'dosen_id'=>$_SESSION['id']]);

  //Jika data ditemukan (artinya jadwal memang valid dan milik dosen tersebut), proses pengecekan dilanjutkan.
  if(!empty($d1)){
    //Sistem mencari di tabel booking apakah ada mahasiswa yang sudah memesan jadwal (slot_id) ini dengan status 'disetujui' atau 'selesai'.
    $pakai=$db->sql("select id from booking where slot_id=? and status in ('disetujui','selesai')", [$id]);

    //Jika ditemukan minimal 1 data booking yang aktif atau sudah selesai, sistem menolak penghapusan dan memunculkan pesan peringatan (alert) agar riwayat atau janji konsultasi tidak hilang.
    if(count($pakai)>0){
      echo "<script>alert('Slot tidak bisa dihapus karena sudah punya booking yang disetujui atau selesai.');</script>";
    }else{
      //Jika tidak ada booking yang disetujui/selesai (misalnya jadwal masih kosong, atau hanya ada yang berstatus menunggu/ditolak/dibatalkan), barulah perintah $db->del(...)dijalankan untuk menghapus slot jadwal secara permanen.
      $db->del("slot_konsultasi",['id'=>$id]);
    }
  }
}
echo"<script>window.location.assign('./?page=slot');</script>";

?>