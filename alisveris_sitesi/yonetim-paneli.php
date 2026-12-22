<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: giris.php");
    exit;
}

$urunler = [
    ['no' => 1,  'ad' => 'Asus 4GB GT970 Ekran Kartı',       'fiyat' => 1300],
    ['no' => 2,  'ad' => 'Kingston 16GB 4x4 DDR4 RAM',        'fiyat' => 649],
    ['no' => 3,  'ad' => 'Gigabyte Z170M Anakart',            'fiyat' => 460],
    ['no' => 4,  'ad' => '550GB Samsung SSD HDD',             'fiyat' => 470],
    ['no' => 5,  'ad' => 'LG 24" UHD Geniş Monitör',          'fiyat' => 520],
    ['no' => 6,  'ad' => 'MSI Z92 Anakart',                   'fiyat' => 590],
    ['no' => 7,  'ad' => 'Logitech Gamer Mouse',              'fiyat' => 240],
    ['no' => 8,  'ad' => 'Logitech K410 Gamer Klavye',        'fiyat' => 299],
    ['no' => 9,  'ad' => 'Corsair 2400MHz DDR4 8GB RAM',      'fiyat' => 440],
    ['no' => 10, 'ad' => 'Asus 4GB GTX980 Ekran Kartı',       'fiyat' => 1559],
    ['no' => 11, 'ad' => 'Cooler Master Half 915 Kasa',       'fiyat' => 399],
    ['no' => 12, 'ad' => 'Intel Core i5 6520 Skylake',        'fiyat' => 1090],
    ['no' => 13, 'ad' => 'LG Curved UHD 28" Monitör',         'fiyat' => 880],
    ['no' => 14, 'ad' => 'Corsair Sıvı İşlemci Soğutucu',     'fiyat' => 400],
    ['no' => 15, 'ad' => 'Logitech Kablosuz Mouse',           'fiyat' => 37],
    ['no' => 16, 'ad' => 'Thermaltake 750W 80PLUS Güç Kaynağı','fiyat' => 330],
    ['no' => 17, 'ad' => 'Asus GTX950 2GB OC Ekran Kartı',    'fiyat' => 250],
    ['no' => 18, 'ad' => 'Thermaltake F20 Kasa',              'fiyat' => 300],
    ['no' => 19, 'ad' => 'Intel Core i7 Skylake',             'fiyat' => 1150],
    ['no' => 20, 'ad' => 'Thermaltake İşlemci Soğutucusu',    'fiyat' => 5],
    ['no' => 21, 'ad' => 'GSKiL 8GB DDR4 2400MHz RAM',        'fiyat' => 420],
    ['no' => 22, 'ad' => 'MSI i3 Mini PC',                    'fiyat' => 1100],
    ['no' => 23, 'ad' => 'DTM30 120GB USB Bellek',            'fiyat' => 370],
    ['no' => 24, 'ad' => 'Asus Sound Blaster Ses Kartı',      'fiyat' => 940],
    ['no' => 25, 'ad' => 'Logitech K510 Klavye',              'fiyat' => 410],
    ['no' => 26, 'ad' => 'HYPER 500W Güç Kaynağı',            'fiyat' => 110],
    ['no' => 27, 'ad' => 'ZyXEL HDD Kutusu',                  'fiyat' => 240],
    ['no' => 28, 'ad' => '4TB Huyky Sabit Disk',              'fiyat' => 310],
    ['no' => 29, 'ad' => 'Asus Z97 Anakart',                  'fiyat' => 610],
    ['no' => 30, 'ad' => 'Thelmark Gaming Mouse',             'fiyat' => 410],
    ['no' => 31, 'ad' => 'Asus 4GB GTX980 Ekran Kartı',       'fiyat' => 1400],
    ['no' => 32, 'ad' => 'Monster Tulpar T7 V3.1',            'fiyat' => 4680],
];

$fiyat_dosyasi = 'fiyatlar.json';
$fiyatlar = file_exists($fiyat_dosyasi) ? json_decode(file_get_contents($fiyat_dosyasi), true) : [];

$kullanici_dosyasi = 'kullanicilar.json';
$kullanicilar = file_exists($kullanici_dosyasi) ? json_decode(file_get_contents($kullanici_dosyasi), true) : [];
if (!is_array($kullanicilar)) {
    $kullanicilar = [];
}

$mesaj = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['guncelle'])) {
        $yeni_fiyatlar = [];
        foreach ($urunler as $u) {
            $no = $u['no'];
            $yeni_fiyatlar[$no] = [
                'normal' => (float)$_POST['normal'][$no],
                'uyelik' => (float)$_POST['uyelik'][$no]
            ];
        }
        file_put_contents($fiyat_dosyasi, json_encode($yeni_fiyatlar, JSON_PRETTY_PRINT));
        $fiyatlar = $yeni_fiyatlar;
        $mesaj = "<div class='alert alert-success'>Fiyatlar başarıyla güncellendi!</div>";
    }

    elseif (isset($_POST['islem'])) {
        $islem = $_POST['islem'];

        if ($islem === 'sifre_degistir') {
            $kadi = isset($_POST['kadi']) ? trim($_POST['kadi']) : '';
            $yeni_sifre = isset($_POST['yeni_sifre']) ? $_POST['yeni_sifre'] : '';

            if ($kadi === 'admin') {
                $mesaj = "<div class='alert alert-error'>Admin şifresi buradan değiştirilemez!</div>";
            } elseif (!isset($kullanicilar[$kadi])) {
                $mesaj = "<div class='alert alert-error'>Kullanıcı bulunamadı.</div>";
            } elseif (strlen($yeni_sifre) < 1) {
                $mesaj = "<div class='alert alert-error'>Yeni şifre boş olamaz.</div>";
            } else {
                $kullanicilar[$kadi] = password_hash($yeni_sifre, PASSWORD_DEFAULT);
                file_put_contents($kullanici_dosyasi, json_encode($kullanicilar, JSON_PRETTY_PRINT));
                $mesaj = "<div class='alert alert-success'>" . htmlspecialchars($kadi) . " kullanıcısının şifresi güncellendi.</div>";
            }
        }

        elseif ($islem === 'isim_degistir') {
            $eski = isset($_POST['eski_kadi']) ? trim($_POST['eski_kadi']) : '';
            $yeni  = isset($_POST['yeni_kadi'])  ? trim($_POST['yeni_kadi'])  : '';

            if ($eski === 'admin' || $yeni === 'admin') {
                $mesaj = "<div class='alert alert-error'>Admin kullanıcı adı değiştirilemez!</div>";
            } elseif (!isset($kullanicilar[$eski])) {
                $mesaj = "<div class='alert alert-error'>Kullanıcı bulunamadı.</div>";
            } elseif ($yeni === '') {
                $mesaj = "<div class='alert alert-error'>Yeni kullanıcı adı boş olamaz.</div>";
            } elseif (isset($kullanicilar[$yeni])) {
                $mesaj = "<div class='alert alert-error'>Bu kullanıcı adı zaten alınmış.</div>";
            } else {
                $kullanicilar[$yeni] = $kullanicilar[$eski];
                unset($kullanicilar[$eski]);
                file_put_contents($kullanici_dosyasi, json_encode($kullanicilar, JSON_PRETTY_PRINT));
                $mesaj = "<div class='alert alert-success'>Kullanıcı adı başarıyla değiştirildi.</div>";
            }
        }

        elseif ($islem === 'uyelik_sil') {
            $kadi = isset($_POST['kadi']) ? trim($_POST['kadi']) : '';

            if ($kadi === 'admin') {
                $mesaj = "<div class='alert alert-error'>Admin üyeliği silinemez!</div>";
            } elseif (!isset($kullanicilar[$kadi])) {
                $mesaj = "<div class='alert alert-error'>Kullanıcı bulunamadı.</div>";
            } else {
                unset($kullanicilar[$kadi]);
                file_put_contents($kullanici_dosyasi, json_encode($kullanicilar, JSON_PRETTY_PRINT));
                $mesaj = "<div class='alert alert-success'>" . htmlspecialchars($kadi) . " kullanıcısının üyeliği silindi.</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetim Paneli</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f4f9; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; text-align: center; }
        h3 { color: #333; margin-top: 30px; border-bottom: 2px solid #1e90ff; padding-bottom: 6px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-cikis { background: #dc143c; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background-color: #1e90ff; color: white; }
        input[type="number"] { width: 100px; padding: 5px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-kaydet { background: #2e8b57; color: white; border: none; padding: 12px 20px; cursor: pointer; border-radius: 5px; font-size: 16px; font-weight: bold; display: block; margin: 20px auto 0; }
        .btn-kaydet:hover { background: #236b43; }
        .alert { padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 15px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-error { background-color: #f8d7da; color: #721c24; }
        .fiyat-normal { color: green; font-weight: bold; }
        .fiyat-uyelik { color: red; font-weight: bold; }
        .inline-form { display: flex; gap: 5px; align-items: center; flex-wrap: nowrap; }
        .inline-form input[type="text"],
        .inline-form input[type="password"] { width: 130px; padding: 5px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-islem { background: #1e90ff; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 13px; white-space: nowrap; }
        .btn-islem:hover { background: #187bcd; }
        .btn-sil { background: #dc143c; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-sil:hover { background: #a31030; }
        .bos-mesaj { color: #666; font-style: italic; padding: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h2>Yönetim Paneli - Fiyat Ayarları</h2>
            <a href="cikis.php" class="btn-cikis">Çıkış Yap</a>
        </div>

        <?= $mesaj ?>

        <form method="POST" action="">
            <table>
                <thead>
                    <tr>
                        <th>Ürün Adı</th>
                        <th style="color: #a3e4d7;">Normal Fiyat (Yeşil)</th>
                        <th style="color: #f5b7b1;">Üyelere Özel Fiyat (Kırmızı)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($urunler as $u):
                        $no = $u['no'];
                        $normal = isset($fiyatlar[$no]['normal']) ? $fiyatlar[$no]['normal'] : $u['fiyat'];
                        $uyelik = isset($fiyatlar[$no]['uyelik']) ? $fiyatlar[$no]['uyelik'] : $u['fiyat'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($u['ad']) ?></td>
                        <td><input type="number" step="0.01" name="normal[<?= $no ?>]" value="<?= $normal ?>" required></td>
                        <td><input type="number" step="0.01" name="uyelik[<?= $no ?>]" value="<?= $uyelik ?>" required></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <button type="submit" name="guncelle" class="btn-kaydet">Fiyatları Güncelle</button>
        </form>

        <h3>Kullanıcı Yönetimi</h3>
        <?php
        $gosterilecek_kullanicilar = [];
        foreach ($kullanicilar as $kadi => $hash) {
            if ($kadi === 'admin') continue;
            $gosterilecek_kullanicilar[$kadi] = $hash;
        }
        ?>

        <?php if (empty($gosterilecek_kullanicilar)): ?>
            <p class="bos-mesaj">Sistemde kayıtlı (admin dışında) kullanıcı bulunmamaktadır.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th style="width: 180px;">Kullanıcı Adı</th>
                        <th>Şifre Değiştir</th>
                        <th>İsim Değiştir</th>
                        <th style="width: 110px;">Üyelik Sil</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gosterilecek_kullanicilar as $kadi => $hash): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($kadi) ?></strong></td>
                            <td>
                                <form method="POST" class="inline-form">
                                    <input type="hidden" name="islem" value="sifre_degistir">
                                    <input type="hidden" name="kadi" value="<?= htmlspecialchars($kadi) ?>">
                                    <input type="password" name="yeni_sifre" placeholder="Yeni şifre" required>
                                    <button type="submit" class="btn-islem">Değiştir</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" class="inline-form">
                                    <input type="hidden" name="islem" value="isim_degistir">
                                    <input type="hidden" name="eski_kadi" value="<?= htmlspecialchars($kadi) ?>">
                                    <input type="text" name="yeni_kadi" placeholder="Yeni kullanıcı adı" required>
                                    <button type="submit" class="btn-islem">Değiştir</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" onsubmit="return confirm('<?= htmlspecialchars($kadi) ?> kullanıcısının üyeliğini silmek istediğinize emin misiniz?');">
                                    <input type="hidden" name="islem" value="uyelik_sil">
                                    <input type="hidden" name="kadi" value="<?= htmlspecialchars($kadi) ?>">
                                    <button type="submit" class="btn-sil">Sil</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>