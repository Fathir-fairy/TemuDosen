# TemuDosen

**Sistem Informasi Booking Konsultasi Dosen Berbasis Web**

Proyek UAS - Program Studi Informatika, UIN Prof. K.H. Saifuddin Zuhri.

> Dibuat oleh: **Fathir Achmad Ghaniy** - **254110601017**

---

## Latar Belakang

Mahasiswa sering kesulitan menemui dosen untuk berkonsultasi: jadwal dosen tidak jelas,
komunikasi dilakukan satu per satu lewat pesan pribadi, jadwal sering bentrok, dan tidak ada
catatan konsultasi yang rapi. **TemuDosen** menyelesaikan masalah itu dengan cara sederhana:
dosen membuka slot waktu konsultasi, mahasiswa memesan slot yang tersedia, lalu dosen
menyetujui atau menolak permintaan tersebut.

## Fitur

### Semua pengguna
- Login dengan hak akses berdasarkan role (dosen dan mahasiswa), serta logout.

### Dosen
- **Slot konsultasi:** tambah, ubah, hapus, dan cari (berdasarkan lokasi atau tanggal).
- **Permintaan booking:** lihat permintaan mahasiswa, lalu setujui, tolak (dengan catatan), tandai selesai, atau batalkan.
- Cari permintaan berdasarkan NIM, topik, atau status.
- Dashboard berisi jumlah permintaan yang menunggu.

### Mahasiswa
- **Cari slot:** lihat slot yang tersedia, cari berdasarkan dosen, lokasi, atau tanggal.
- **Booking:** kirim permintaan konsultasi dengan topik.
- **Booking saya:** lihat riwayat, cari, ubah topik (selama masih menunggu), dan hapus atau batalkan booking.
- Dashboard berisi jumlah booking yang menunggu dan disetujui.

## Alur Penggunaan

```
Dosen membuat slot  ->  Mahasiswa memilih slot dan mengirim booking (status: menunggu)
                                      |
              +-----------------------+-----------------------+
              v                                               v
   Dosen menyetujui                                   Dosen menolak (ditolak)
   (status: disetujui, slot jadi terisi)
              |
              +--> Dosen menandai selesai (selesai)
              +--> Dosen atau mahasiswa membatalkan (dibatalkan, slot tersedia lagi)
```

## Aturan Sistem

- Mahasiswa hanya melihat slot yang masih tersedia dan belum lewat waktunya.
- Mahasiswa tidak bisa punya dua booking aktif di jam yang bertumpuk.
- Satu slot hanya boleh punya satu booking yang disetujui.
- Booking hanya bisa diubah mahasiswa selama berstatus **menunggu**.
- Slot yang sudah terisi tidak bisa diubah, dan slot yang punya booking disetujui atau selesai tidak bisa dihapus.
- Jam selesai slot harus lebih besar dari jam mulai.
- Setiap pengguna hanya bisa mengakses data miliknya sendiri, dan halaman dosen dan mahasiswa dipisahkan oleh login.

## Teknologi

| Bagian | Yang dipakai |
|---|---|
| Bahasa | PHP native (PDO) |
| Database | MySQL / MariaDB |
| Tampilan | AdminLTE 4 (Bootstrap 5) |
| Server lokal | XAMPP |

## Struktur Folder

```
TemuDosen/
├── assets/                 # file AdminLTE (css, js, gambar)
├── database/
│   └── temudosen.sql       # struktur database dan akun contoh
├── config.php              # koneksi database dan fungsi CRUD (class Database)
├── index.php               # halaman login
├── logout.php
├── dosen/
│   ├── index.php           # tata letak halaman dosen
│   ├── route.php           # pengatur halaman (?page=...) dan dashboard
│   ├── slot.php            # daftar slot + cari (Read)
│   ├── form-slot.php       # tambah slot (Create)
│   ├── edit-form.php       # ubah slot (Update)
│   ├── hapus-form.php      # hapus slot (Delete)
│   ├── booking.php         # daftar permintaan booking + cari (Read)
│   └── proses-booking.php  # setujui, tolak, selesai, batalkan (Update)
└── mahasiswa/
    ├── index.php           # tata letak halaman mahasiswa
    ├── route.php           # pengatur halaman dan dashboard
    ├── cari-slot.php       # daftar slot tersedia + cari (Read)
    ├── form-booking.php    # kirim booking (Create)
    ├── booking-saya.php    # riwayat booking + cari (Read)
    ├── edit-booking.php    # ubah topik (Update)
    └── batal-booking.php   # hapus atau batalkan booking (Delete)
```

## Struktur Database

Database `temudosen` terdiri dari tiga tabel:

| Tabel | Isi | Kolom utama |
|---|---|---|
| `users` | akun dosen dan mahasiswa | id, user, password, role |
| `slot_konsultasi` | jadwal yang dibuka dosen | id, dosen_id, tanggal, jam_mulai, jam_selesai, lokasi, status |
| `booking` | permintaan mahasiswa | id, slot_id, mahasiswa_id, topik, status, catatan_dosen, dibuat_pada |

Relasi: `slot_konsultasi.dosen_id -> users.id`, `booking.slot_id -> slot_konsultasi.id`,
dan `booking.mahasiswa_id -> users.id` (semuanya `ON DELETE CASCADE`).

## Cara Menjalankan di Komputer Sendiri

1. Pasang **XAMPP**, lalu jalankan **Apache** dan **MySQL**.
2. Salin folder `TemuDosen` ke `C:\xampp\htdocs\`.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Impor**, lalu impor `database/temudosen.sql`.
4. Cek pengaturan koneksi di `config.php` (bawaan XAMPP: host `localhost`, user `root`, password kosong, database `temudosen`).
5. Buka `http://localhost/TemuDosen/`.

### Akun contoh

| Role | Username | Password |
|---|---|---|
| Dosen | `dosen1` | `dosen1` |
| Mahasiswa | `mhs1` | `mhs1` |

Untuk menambah akun, tambahkan baris ke tabel `users`. Password disimpan dalam bentuk MD5:

```sql
INSERT INTO users (user, password, role)
VALUES ('blblbl', MD5('lblblb'), 'mahasiswa');
```

## Panduan Singkat Pengujian

1. Login sebagai **dosen1**, buka **Slot Konsultasi**, lalu tambah slot dengan tanggal di masa depan.
2. Keluar, login sebagai **mhs1**, buka **Cari Slot Konsultasi**, lalu klik **Booking** dan isi topik.
3. Keluar, login lagi sebagai **dosen1**, buka **Permintaan Booking**, lalu klik **Setujui**.
4. Login sebagai **mhs1** lagi: status booking sudah berubah menjadi *disetujui*.

> Satu browser hanya punya satu session. Untuk menguji dua role sekaligus, buka salah satunya di jendela Incognito.

## Keamanan

- Semua query memakai *prepared statement* (tanda `?`) sehingga aman dari SQL injection.
- Teks dari pengguna ditampilkan lewat fungsi `e()` (`htmlspecialchars`) untuk mencegah XSS.
- Hak akses dicek di setiap halaman, dan data dibatasi per pengguna lewat session.
- Catatan: password memakai MD5 mengikuti pola praktikum. Untuk penggunaan sungguhan, sebaiknya diganti dengan `password_hash()` dan `password_verify()`.

## Rencana Pengembangan

- Halaman pendaftaran akun mandiri.
- Batas jam kerja saat dosen membuat slot.
- Ganti jadwal booking tanpa harus menghapus dan memesan ulang.
- Notifikasi saat booking disetujui atau ditolak.
- Penyimpanan password dengan `password_hash()`.

## Kredit

Template tampilan: [AdminLTE](https://adminlte.io) (lisensi MIT).
