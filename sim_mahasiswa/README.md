# Sistem Informasi Akademik Mahasiswa

Tugas praktik: Sistem Informasi berbasis web (PHP native + MySQL).
Studi kasus: **Data Mahasiswa & KRS (Kartu Rencana Studi)**.

## Fitur
1. **Login & Hak Akses** — 2 role: `admin` (petugas akademik) dan `mahasiswa`. Mahasiswa
   login memakai **nama** (bukan NIM); NIM tetap dipakai di belakang layar untuk
   menghubungkan akun ke data mahasiswa & KRS miliknya.
2. **CRUD Data Utama** — Data Mahasiswa (tambah/lihat/ubah/hapus), khusus admin.
   Setiap kali mahasiswa baru ditambahkan, akun login-nya **otomatis dibuat**
   (username = nama, password awal = NIM).
3. **Kelola Akun Mahasiswa** — Admin bisa membuat akun untuk mahasiswa yang belum
   punya akun, mengganti username, atau me-reset password mahasiswa manapun lewat
   ikon kunci di halaman Data Mahasiswa.
4. **CRUD Data Pendukung** — Data Mata Kuliah (tambah/lihat/ubah/hapus), khusus admin.
5. **Transaksi** — Mahasiswa mengambil mata kuliah (KRS). Kuota mata kuliah otomatis
   berkurang (dihitung dinamis dari jumlah baris KRS yang ada).
6. **Penyelesaian Transaksi** — Admin menginput nilai akhir, status KRS berubah dari
   `aktif` menjadi `selesai`.
7. **Dashboard** — Ringkasan jumlah mahasiswa, mata kuliah, KRS aktif/selesai (admin),
   dan ringkasan KRS pribadi (mahasiswa).

## Keamanan
- Koneksi database pakai **PDO + prepared statement** (anti SQL Injection) di semua query.
- Password disimpan dengan `password_hash()` / diverifikasi dengan `password_verify()`.
- Semua output ditampilkan lewat fungsi `clean()` (htmlspecialchars) untuk mencegah XSS.
- Proteksi akses per halaman lewat `requireRole()` (role-based access control).

## Instalasi (XAMPP/Laragon)
1. Salin folder `sim_mahasiswa` ke folder `htdocs` (XAMPP) atau `www` (Laragon).
2. Buka phpMyAdmin, import file `database.sql` (otomatis membuat database `sim_mahasiswa`
   beserta data contoh).
3. Cek kredensial database di `config/database.php` (default: host `localhost`,
   user `root`, password kosong — sesuaikan bila berbeda).
4. Akses lewat browser: `http://localhost/sim_mahasiswa/`

> Catatan: jika nama folder project di server kamu BUKAN `sim_mahasiswa`, ubah fungsi
> `basePath()` di `includes/auth.php` sesuai nama folder yang dipakai.

## Akun Awal (dari database.sql)
| Role      | Username (Login)  | Password  |
|-----------|--------------------|-----------|
| Admin     | admin              | admin123  |
| Mahasiswa | Ahmad Fauzi        | mhs123    |
| Mahasiswa | Siti Nurhaliza     | siti123   |
| Mahasiswa | Budi Santoso       | budi123   |

> Halaman login sendiri tidak lagi menampilkan akun demo (sudah dihapus dari tampilan),
> supaya tidak membingungkan/berisiko di lingkungan produksi. Kredensial di atas hanya
> untuk referensi awal saat development.
>
> Mahasiswa **baru** yang ditambahkan admin lewat menu Data Mahasiswa otomatis mendapat
> akun (username = nama, password awal = NIM). Admin bisa membuat akun manual atau
> reset password kapan saja lewat ikon kunci (🔑) di halaman Data Mahasiswa. Karena nama
> dipakai sebagai username dan harus unik, sistem otomatis menambahkan angka di belakang
> (misalnya "Rizky Ramadhan 2") kalau ada nama yang sama persis.

## Struktur Folder
```
sim_mahasiswa/
├── config/database.php      -> koneksi PDO
├── includes/                -> auth, helper, header/footer layout
├── assets/css/style.css     -> styling custom
├── mahasiswa/                -> CRUD data utama (admin)
├── matakuliah/               -> CRUD data pendukung (admin)
├── krs/                      -> transaksi & penyelesaian transaksi
├── index.php                 -> halaman login
├── dashboard.php
├── logout.php
└── database.sql              -> schema + data contoh
```

## Ada bug / mau nambah fitur?
Tinggal balikin ke chat ini aja — kirim pesan error / screenshot / behavior yang aneh,
nanti dibantu fix.
