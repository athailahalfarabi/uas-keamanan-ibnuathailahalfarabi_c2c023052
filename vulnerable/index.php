<?php
// 1. Modul Login (Rentan Brute Force & Hardcoded Credential)
session_start();
$message = "";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    
    // KERENTANAN: Password sederhana tanpa limitasi percobaan
    if ($user == 'admin' && $pass == 'admin123') {
        $_SESSION['user'] = $user;
    } else {
        $message = "Login Gagal!";
    }
}

// 2. Modul Input Komentar (Rentan XSS)
$comments = [];
if (isset($_POST['submit_comment'])) {
    // KERENTANAN: Input langsung ditampilkan tanpa sanitasi
    $new_comment = $_POST['comment']; 
    // Simpan di file txt sederhana untuk simulasi database
    file_put_contents('comments.txt', $new_comment . "\n", FILE_APPEND);
}
if (file_exists('comments.txt')) {
    $comments = file('comments.txt');
}
?>

<!DOCTYPE html>
<html>
<body>
    <h1>Vulnerable App</h1>
    
    <h2>1. Login (Weak Auth)</h2>
    <form method="POST">
        User: <input type="text" name="username"><br>
        Pass: <input type="password" name="password"><br>
        <button type="submit" name="login">Login</button>
    </form>
    <p style="color:red"><?= $message ?></p>

    <h2>2. Komentar (XSS Vulnerable)</h2>
    <form method="POST">
        <textarea name="comment"></textarea>
        <button type="submit" name="submit_comment">Kirim</button>
    </form>
    <h3>Komentar Masuk:</h3>
    <div>
        <?php foreach ($comments as $c) { 
            // XSS akan dieksekusi di sini
            echo $c . "<br>"; 
        } ?>
    </div>

    <h2>3. File Viewer (LFI Vulnerable)</h2>
    <p>Lihat file (contoh: ?page=info.txt)</p>
    <?php
        if (isset($_GET['page'])) {
            // KERENTANAN: Mengambil input file langsung dari URL tanpa validasi
            $file = $_GET['page'];
            include($file);
        }
    ?>
</body>
</html>