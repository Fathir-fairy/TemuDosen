<?php
//DELETE menghapus / membatalkan data
// id booking dibawa dari tombol Hapus atau Batalkan (setelah dikonfirmasi lewat dialog).
$id=$_GET['id'] ?? '';

if(!empty($id)){
  //READ= ambil booking milik sendiri, Kalau tidak ada atau bukan milik sendiri, $d kosong dan tidak ada yang diubah.
  $d=$db->get("booking",['id'=>$id, 'mahasiswa_id'=>$_SESSION['id']]);

  //Memastikan data booking ($d) benar-benar ada di database sebelum sistem memproses pembatalan.
  if(!empty($d)){
    if($d['status']=="menunggu"){
      //masih 'menunggu' (dosen belum memproses)->baris dihapus permanen.
      //DELETE= SQL= DELETE FROM booking WHERE id=? AND status='menunggu'
      //Syarat status ikut dicek supaya tidak terhapus kalau dosen baru saja menyetujuinya.
      $db->del("booking",['id'=>$id, 'status'=>'menunggu']);
      // Dijalankan jika jadwal sebenarnya sudah disetujui oleh dosen, namun tiba-tiba dibatalkan.
    }elseif($d['status']=="disetujui"){
      //Data tidak dihapus dari database agar riwayat/jejak pembatalan tetap tercatat, Sistem hanya mengubah statusnya menjadi 'dibatalkan'.
      $db->save("booking",['status'=>'dibatalkan'],['id'=>$id]);
      //Karena jadwal ini batal, jam konsultasi dosen yang tadinya terkunci sekarang dibuka kembali (status diubah menjadi 'tersedia') supaya bisa dipesan oleh mahasiswa lain.
      $db->save("slot_konsultasi",['status'=>'tersedia'],['id'=>$d['slot_id']]);
    }
  }
}
echo"<script>window.location.assign('./?page=booking-saya');</script>";

?>