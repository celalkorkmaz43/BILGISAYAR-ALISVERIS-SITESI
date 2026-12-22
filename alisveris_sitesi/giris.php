<?php
session_start();
$mesaj = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kadi = trim($_POST['kadi']);
    $sifre = $_POST['sifre'];

    // ADMIN GİRİŞ KONTROLÜ
    if ($kadi === 'admin' && $sifre === '12345678') {
        $_SESSION['admin'] = true;
        header("Location: yonetim-paneli.php");
        exit;
    } 
    // NORMAL ÜYE GİRİŞ KONTROLÜ
    else {
        $dosya = 'kullanicilar.json';
        $kullanicilar = file_exists($dosya) ? json_decode(file_get_contents($dosya), true) : [];
        
        if (isset($kullanicilar[$kadi]) && password_verify($sifre, $kullanicilar[$kadi])) {
            $_SESSION['kullanici'] = $kadi;
            header("Location: sablon.php");
            exit;
        } else {
            $mesaj = "<div class='alert alert-error'>Hata: Kullanıcı adı veya şifre yanlış.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 300px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #2e8b57; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #236b43; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; font-size: 14px; text-align: center; }
        .alert-error { background-color: #f8d7da; color: #721c24; }
        .links { text-align: center; margin-top: 15px; font-size: 14px; }
        .links a { color: #ff7f50; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Giriş Yap</h2>
        <?= $mesaj ?>
        <form method="POST" action="">
            <input type="text" name="kadi" placeholder="Kullanıcı Adı" required>
            <input type="password" name="sifre" placeholder="Şifre" required>
            <button type="submit">Giriş</button>
        </form>
        <div class="links">
            Hesabınız yok mu? <a href="uye-ol.php">Üye Ol</a><br><br>
            <a href="sablon.php">Anasayfaya Dön</a>
        </div>
    </div>
</body>
</html>