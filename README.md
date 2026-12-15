# Sahabat Satwa

Aplikasi UAS Rekayasa Web untuk kategori **Data Hewan Peliharaan** (NIM 251011700010). Halaman publik menampilkan profil hewan; panel admin menyediakan login, CRUD, DataTables, dan ekspor laporan PDF. Seluruh CSS, JavaScript, Bootstrap, dan DataTables dibundel lokal oleh Vite—tidak menggunakan CDN.

## Persyaratan

- PHP 8.3 atau lebih baru dan Composer
- Node.js dan npm
- MySQL/MariaDB

## Menjalankan aplikasi

1. Buat database MySQL `db_uas_251011700010`.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD`.
3. Jalankan:

   ```sh
   composer install
   php artisan key:generate
   npm install
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   php artisan serve
   ```

4. Buka `http://127.0.0.1:8000`.

Kredensial admin diambil dari `ADMIN_USERNAME` dan `ADMIN_PASSWORD` di `.env`. Nilai `admin` / `password` pada `.env.example` hanya untuk instalasi lokal awal; ubah nilainya sebelum aplikasi dipakai atau dipublikasikan, lalu jalankan `php artisan db:seed` untuk memperbarui akun admin.

## Fitur

- Halaman publik dan detail profil hewan tanpa login
- Login admin dengan username dan password
- CRUD data hewan: nama, gambar, jenis, usia, pemilik, dan ras/spesies
- Validasi data dan berkas gambar (JPG, PNG, WebP; maksimal 2 MB)
- DataTables untuk pencarian dan pagination daftar data
- Ekspor seluruh data ke laporan PDF

## Kredit foto lokal

Enam foto contoh disimpan sebagai thumbnail di `public/images/pets` dan dilayani dari proyek ini tanpa CDN:

- Luna: [Turkish Angora in Ankara Zoo (AOÇ).JPG](https://commons.wikimedia.org/wiki/File:Turkish_Angora_in_Ankara_Zoo_(AO%C3%87).JPG), Ankarakediler, [CC BY 3.0](https://creativecommons.org/licenses/by/3.0/)
- Kiko: [Holland Lop Bunny Standing On Her Back Feet.jpg](https://commons.wikimedia.org/wiki/File:Holland_Lop_Bunny_Standing_On_Her_Back_Feet.jpg), SirDukeOfAwe, [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/)
- Coco: [Golden hamster front 1.jpg](https://commons.wikimedia.org/wiki/File:Golden_hamster_front_1.jpg), Adamjennison111, [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/)
- Nala: [RedEaredSlider05.jpg](https://commons.wikimedia.org/wiki/File:RedEaredSlider05.jpg), Greg Hume, [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/)
- Rio: [HM Orange M Sarawut.jpg](https://commons.wikimedia.org/wiki/File:HM_Orange_M_Sarawut.jpg), Daniella Vereeken, [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/)
- Cici: [Budgerigar 2480.jpg](https://commons.wikimedia.org/wiki/File:Budgerigar_2480.jpg), JJ Harrison, [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/)

Untuk mengulang database pengembangan dari awal: `php artisan migrate:fresh --seed`. Perintah ini menghapus data tabel proyek.
