1. Deskripsi Kerentanan (Soal 1)
Aplikasi pada folder /vulnerable sengaja dirancang dengan beberapa celah keamanan sebagai berikut:

A. Login (Weak Password & Brute Force)
Jenis Kerentanan: Autentikasi lemah dan tidak adanya pembatasan akses.

Penyebab: Kata sandi menggunakan teks biasa (plaintext) yang mudah ditebak (misal: admin123) dan tidak ada mekanisme rate limiting.

Parameter: username dan password pada metode POST.

B. Input Komentar (Stored XSS)
Jenis Kerentanan: Cross-Site Scripting (XSS) Tersimpan.

Penyebab: Input dari pengguna langsung ditampilkan ke halaman tanpa proses filter/sanitasi, sehingga skrip JavaScript berbahaya dapat dijalankan secara otomatis oleh browser.

Parameter: Bidang input comment.

C. File Viewer (Local File Inclusion - LFI)
Jenis Kerentanan: Local File Inclusion (LFI).

Penyebab: Aplikasi menggunakan fungsi include() yang mengambil input langsung dari URL tanpa validasi, memungkinkan akses ke file sistem di luar direktori web.

Parameter: Parameter page pada metode GET.

2. Teknik Mitigasi (Soal 2)
Aplikasi pada folder /secure menerapkan kontrol keamanan untuk menutup celah di atas:

A. Hashing Password & Rate Limiting
Mitigasi: Menggunakan password_hash() (bcrypt) untuk menyimpan sandi dan menerapkan jeda waktu (misal 30 detik) setelah 3 kali gagal login untuk mencegah serangan brute force.

B. CSRF Token
Mitigasi: Menambahkan token unik dan acak pada setiap formulir yang diverifikasi di sisi server untuk memastikan permintaan berasal dari pengguna yang sah, bukan dari situs pihak ketiga.

C. Whitelist & Penyimpanan Non-Public
Mitigasi: Membatasi akses file hanya pada daftar yang diizinkan (whitelist) dan menggunakan file_get_contents() agar file dibaca sebagai teks, bukan dieksekusi sebagai skrip.

3. Analisis Risiko Singkat (Soal 3)
A. Kerentanan: Weak Password & Brute Force
Dampak: Tinggi. Penyerang dapat mengambil alih akun administratif dan mengakses seluruh data sensitif.

Kemungkinan: Sangat Tinggi. Mudah dieksploitasi menggunakan bot otomatis jika tidak ada batasan login.

Prioritas Perbaikan: Critical. Harus menjadi prioritas utama untuk melindungi akses masuk sistem.

B. Kerentanan: Local File Inclusion (LFI)
Dampak: Tinggi. Kebocoran file konfigurasi server dan file sistem penting lainnya.

Kemungkinan: Tinggi. Sangat mudah dilakukan melalui manipulasi sederhana pada URL browser.

Prioritas Perbaikan: High. Penting untuk mencegah penyerang memetakan struktur server.

C. Kerentanan: Stored XSS
Dampak: Sedang. Risiko pencurian session cookies pengguna lain atau pengalihan ke situs phishing.

Kemungkinan: Tinggi. Kolom komentar publik sering menjadi sasaran injeksi skrip.

Prioritas Perbaikan: High. Melindungi integritas data yang ditampilkan kepada pengguna.
