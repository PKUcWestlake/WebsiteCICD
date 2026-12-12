# WebsiteCICD

Website multi-halaman berbasis PHP Native, HTML, CSS, dan JavaScript untuk eksperimen Git dan CI/CD.

## Fitur
- 12 halaman PHP termasuk beranda, katalog kompetisi, detail, agenda, galeri, artikel, tentang, panduan, kontak, status sistem, dan halaman 404.
- Komponen header/footer bersama melalui `includes/`.
- Data contoh berada di `includes/data.php`.
- Pencarian dan filter kompetisi dengan JavaScript.
- Form kontak demo (validasi browser, tidak mengirim atau menyimpan data).
- Responsif untuk desktop dan mobile.
- Tidak membutuhkan database, Composer, atau library eksternal.

## Menjalankan secara lokal
Pastikan PHP tersedia, lalu dari folder project jalankan:

```bash
php -S localhost:8000
```

Buka `http://localhost:8000`.

Jika menggunakan Laragon/XAMPP, letakkan folder `WebsiteCICD` di document root lalu akses folder tersebut melalui browser.

## Ide eksperimen CI/CD
1. Ubah teks hero pada `index.php`, commit, push, lalu amati deployment.
2. Ubah warna utama di `assets/css/style.css`.
3. Tambahkan item kompetisi di `includes/data.php`.
4. Ubah navigasi di `includes/header.php`.
5. Ubah interaksi filter pada `assets/js/app.js`.
6. Buat branch fitur, merge ke branch utama, lalu uji pipeline.

## Catatan
Konten dan tanggal adalah data demonstrasi. Form kontak tidak menggunakan backend dan tidak menyimpan data.
