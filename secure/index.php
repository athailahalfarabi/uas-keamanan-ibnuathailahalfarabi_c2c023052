<?php
session_start();

// --- 1. MITIGASI RATE LIMITING SEDERHANA ---
// Membatasi percobaan login (maksimal 3 kali, delay 30 detik jika gagal)
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

if ($_SESSION['login_attempts'] >= 3 && (time() - $_SESSION['last_attempt_time'] < 30)) {
    die("Terlalu banyak percobaan login. Silakan tunggu 30 detik.");
}

// --- 2. GENERASI CSRF TOKEN ---
// Membuat token unik untuk setiap session jika belum ada
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // VALIDASI CSRF TOKEN: Memastikan request berasal dari form asli
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF Token Validation Failed!");
    }

    // Logika Login (Sederhana)
    if (isset($_POST['login'])) {
        $user = $_POST['username'];
        $pass = $_POST['password'];

        if ($user === 'admin' && $pass === 'admin123') {
            $_SESSION['login_attempts'] = 0; // Reset jika berhasil
            $message = "Login Berhasil!";
        } else {
            $_SESSION['login_attempts']++;
            $_SESSION['last_attempt_time'] = time();
            $message = "Login Gagal! Percobaan ke-" . $_SESSION['login_attempts'];
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Secure App</title></head>
<body>
    <h1>Secure Application (Mitigated)</h1>

    <fieldset>
        <legend>Secure Login</legend>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            
            Username: <input type="text" name="username" required><br>
            Password: <input type="password" name="password" required><br>
            <button type="submit" name="login">Login</button>
        </form>
        <p style="color:red"><?= $message ?></p>
    </fieldset>

    <hr>

    <fieldset>
        <legend>Secure File Viewer</legend>
        <p>Pilih file yang ingin dibaca (Akses terbatas):</p>
        <a href="?view=info">Baca Info</a> | <a href="?view=contact">Baca Kontak</a>
        
        <div style="background: #f0f0f0; padding: 10px; margin-top: 10px;">
            <?php
            if (isset($_GET['view'])) {
                $page = $_GET['view'];
                
                // MITIGASI: Whitelist & Non-Public Storage
                // File tidak dipanggil menggunakan include() (yang bisa mengeksekusi PHP jahat)
                // File disimpan di array/folder terpisah yang tidak bisa diakses via traversal ../
                $allowed_files = [
                    'info' => 'data_internal_01.txt',
                    'contact' => 'data_internal_02.txt'
                ];

                if (array_key_exists($page, $allowed_files)) {
                    // Menggunakan file_get_contents agar file hanya dibaca sebagai teks, bukan dieksekusi
                    echo "<strong>Isi File:</strong><br>";
                    echo nl2br(htmlspecialchars(file_get_contents($allowed_files[$page])));
                } else {
                    echo "<span style='color:red'>Akses Ditolak: File tidak diizinkan atau tidak ditemukan!</span>";
                }
            }
            ?>
        </div>
    </fieldset>
</body>
</html>