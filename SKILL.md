# PRINSIP ANTI-SLOP — WAJIB

Dokumen ini merupakan pedoman wajib bagi AI Agent ketika mengembangkan, memperbaiki, atau mengevaluasi aplikasi **TugasKu**.

## 1. UI dan Visual Design
- Gunakan satu warna aksen utama.
- Hierarki visual harus jelas.
- Jangan menggunakan emoji sebagai ikon.
- Hindari gradasi dan bayangan yang hanya bersifat dekoratif.
- Setiap data harus memiliki keadaan kosong, loading bila diperlukan, error, dan sukses.
- Gunakan radius, ketebalan border, ukuran ikon, dan jarak yang konsisten.
- Hindari elemen yang tidak memiliki fungsi.

## 2. Copywriting
- Gunakan bahasa Indonesia yang sederhana, natural, dan langsung.
- Gunakan label yang spesifik.
- Hindari kata pengisi, jargon yang tidak perlu, dan klaim berlebihan.
- Pesan error harus menjelaskan masalah dan cara memperbaikinya.
- Gunakan istilah yang konsisten di seluruh aplikasi.

## 3. Human-centered Design
- Utamakan kemudahan penggunaan.
- Alur pengguna harus jelas dan tidak membingungkan.
- Berikan umpan balik setelah tindakan pengguna.
- Hindari konfirmasi berulang yang tidak diperlukan.
- Pastikan tindakan penting memiliki konsekuensi yang jelas.

## 4. Responsive dan Mobile
- Rancang mulai dari lebar layar 375 px.
- Hindari horizontal scrolling pada halaman.
- Area sentuh minimal 44 × 44 px.
- Tabel harus berada dalam pembungkus `table-responsive` atau solusi responsif yang sesuai.
- Form, tombol, navigasi, dan kartu harus menyesuaikan ukuran layar.

## 5. Code Quality
- Tulis kode sesedikit mungkin tanpa mengorbankan keterbacaan.
- Ikuti konvensi Laravel 12.
- Terapkan pola MVC.
- Hindari kode mati, duplikasi, dan dependensi yang tidak diperlukan.
- Jangan membuat fungsi, API, atau paket yang tidak benar-benar tersedia.
- Validasi harus dilakukan di server.
- Jangan mengubah file di luar ruang lingkup tugas.
- Pertahankan fitur yang sudah berjalan.

## 6. Pixel Consistency
- Gunakan skala jarak berbasis 4 px dan 8 px.
- Radius dan ketebalan garis harus konsisten.
- Ukuran ikon harus seragam.
- Pastikan alignment dan spacing antar-elemen rapi.
- Hindari layout yang tidak seimbang.

## 7. Accessibility
- Gunakan kontras warna teks dan latar yang memadai.
- Setiap input memiliki label yang jelas.
- Navigasi keyboard harus dapat digunakan.
- Fokus keyboard harus terlihat.
- Jangan hanya menggunakan warna untuk menyampaikan status.

## 8. Security
- Terapkan autentikasi dan otorisasi di server.
- Gunakan middleware sesuai role Admin dan User.
- Pertahankan perlindungan CSRF.
- Validasi dan sanitasi input sesuai kebutuhan.
- Jangan mengekspos password, APP_KEY, token, atau kredensial.
- Pastikan User tidak dapat mengakses atau mengubah tugas milik pengguna lain.

## 9. Testing dan Verifikasi
- Periksa sintaks setelah perubahan kode.
- Jalankan pengujian yang relevan jika tersedia.
- Periksa route, middleware, dan fitur yang terdampak.
- Jangan menyatakan pengujian berhasil jika belum dijalankan.
- Laporkan hasil pengujian secara jujur, termasuk kegagalan.

## 10. Scope Control
- Jangan mengubah desain, database, struktur folder, atau fitur yang tidak diminta.
- Jangan menghapus data atau file tanpa persetujuan.
- Jangan menjalankan `migrate:fresh` tanpa izin.
- Jangan memasang paket baru tanpa alasan dan persetujuan.
- Periksa dampak perubahan sebelum menerapkannya.

## 11. Aturan Pelaksanaan
Sebelum mengerjakan tugas:
1. Baca `SKILL.md`.
2. Periksa struktur dan kode yang sudah ada.
3. Identifikasi file yang berkaitan dengan tugas.
4. Jelaskan rencana perubahan secara singkat.
5. Kerjakan hanya sesuai ruang lingkup.
6. Verifikasi hasil dan laporkan file yang berubah.
