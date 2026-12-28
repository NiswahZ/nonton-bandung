# Nonton Bandung

Website pemesanan tiket bioskop untuk Tugas Besar Komputasi Awan.
Dibuat dengan PHP dan MySQL, dijalankan di 2 webserver di belakang load balancer.
Film, jadwal, dan pembayaran hanya contoh.

Alur: pilih bioskop, pilih film dan jam, pilih kursi, isi data pemesan, bayar (simulasi), Tiket Saya.

## Menjalankan di Mac (XAMPP)

1. Buka manager-osx, nyalakan MySQL Database dan Apache Web Server.
2. Taruh folder `nonton-bandung` di `/Applications/XAMPP/xamppfiles/htdocs`.
3. Buka http://localhost/phpmyadmin, tab Import, pilih `database/nonton_bandung.sql`.
4. Buka http://localhost/nonton-bandung/

Import ulang akan mengembalikan semua data (termasuk tiket dan admin) seperti awal.

## Memasang di AWS

Butuh PHP 8 ke atas dengan ekstensi `pdo_mysql`.

Di instance database:

1. Import `database/nonton_bandung.sql` (database dibuat otomatis).
2. Buat akun database khusus untuk web, jangan pakai root.
3. Buka port 3306 hanya untuk kedua webserver, jangan untuk internet.

Di setiap webserver:

1. Salin isi repository ini ke folder web (biasanya `/var/www/html`). Folder `database` tidak perlu ikut.
2. Ubah `pengaturan.php` langsung di server:
   - `NOMOR_SERVER`: `'1'` di instance 1, `'2'` di instance 2
   - `DB_HOST`: IP private instance database
   - `DB_USER` dan `DB_PASS`: akun database untuk web

Jangan push `pengaturan.php` yang sudah berisi password AWS.

## Load balancer

- Path health check: `/sehat.php`
- Jangan aktifkan sticky session, supaya angka server terlihat berganti saat halaman di-refresh.
  Pesanan tetap aman karena session disimpan di database.

## Membuat akun admin

Admin bisa melihat semua pesanan lewat tulisan "Admin" di bawah halaman.

1. Buat hash dari password pilihan sendiri:

   ```
   php -r "echo password_hash('PasswordPilihanmu', PASSWORD_DEFAULT);"
   ```

2. Jalankan di database `nonton_bandung`, ganti `HASIL_HASH` dengan hasil langkah 1:

   ```sql
   INSERT INTO users (username, password) VALUES ('admin', 'HASIL_HASH');
   ```

## Catatan

- Semua jam tetap bisa dipesan walaupun sudah lewat, supaya demo bisa dilakukan kapan saja.
- Isi form pesanan dengan data contoh, bukan data pribadi asli.
