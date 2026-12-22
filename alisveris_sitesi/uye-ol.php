<?php
session_start();
$mesaj = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kadi = trim($_POST['kadi']);
    $sifre = $_POST['sifre'];

    if (strtolower($kadi) === 'admin') {
        $mesaj = "<div class='alert alert-error'>Hata: 'admin' kullanıcı adı ile üye olunamaz!</div>";
    } elseif (empty($kadi) || empty($sifre)) {
        $mesaj = "<div class='alert alert-error'>Hata: Lütfen tüm alanları doldurun.</div>";
    } else {
        $dosya = 'kullanicilar.json';
        $kullanicilar = file_exists($dosya) ? json_decode(file_get_contents($dosya), true) : [];
        
        if (isset($kullanicilar[$kadi])) {
            $mesaj = "<div class='alert alert-error'>Hata: Bu kullanıcı adı zaten alınmış.</div>";
        } else {
            // Şifreyi güvenli bir şekilde şifrele ve kaydet
            $kullanicilar[$kadi] = password_hash($sifre, PASSWORD_DEFAULT);
            file_put_contents($dosya, json_encode($kullanicilar, JSON_PRETTY_PRINT));
            $mesaj = "<div class='alert alert-success'>Başarıyla kayıt oldunuz! Giriş sayfasına yönlendiriliyorsunuz...</div>";
            header("Refresh: 2; url=giris.php");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Üye Ol</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 300px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #ff7f50; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
        button:hover { background-color: #e0663b; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; font-size: 14px; text-align: center; }
        .alert-error { background-color: #f8d7da; color: #721c24; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .links { text-align: center; margin-top: 15px; font-size: 14px; }
        .links a { color: #2e8b57; text-decoration: none; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Üye Ol</h2>
        <?= $mesaj ?>
        <form method="POST" action="">
            <input type="text" name="kadi" placeholder="Kullanıcı Adı" required>
            <input type="password" name="sifre" placeholder="Şifre" required>
            <button type="submit">Kayıt Ol</button>
        </form>
        <div class="links">
            Zaten hesabınız var mı? <a href="giris.php">Giriş Yap</a><br><br>
            <a href="sablon.php">Anasayfaya Dön</a>
        </div>
    </div>
</body>
</html>