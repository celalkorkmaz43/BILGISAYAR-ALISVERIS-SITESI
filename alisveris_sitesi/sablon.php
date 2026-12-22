<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kat = isset($_POST['kategori']) ? $_POST['kategori'] : 'Tümü';
    $redirect = ($kat !== 'Tümü' && $kat !== '')
        ? "sablon.php?kategori=" . urlencode($kat)
        : "sablon.php";

    // Sepete Ekle
    if (isset($_POST['sepet_ekle'])) {
        $no = (int)$_POST['sepet_ekle'];
        if (!isset($_SESSION['sepet'])) {
            $_SESSION['sepet'] = [];
        }
        if (!in_array($no, $_SESSION['sepet'])) {
            $_SESSION['sepet'][] = $no;
        }
        header("Location: $redirect");
        exit;
    }

    // Sepetten Sil
    if (isset($_POST['sepet_sil'])) {
        $no = (int)$_POST['sepet_sil'];
        if (isset($_SESSION['sepet'])) {
            $_SESSION['sepet'] = array_values(array_diff($_SESSION['sepet'], [$no]));
        }
        header("Location: $redirect");
        exit;
    }
}

$giris_yapildi = isset($_SESSION['kullanici']) || isset($_SESSION['admin']);

$urunler = [
    ['no' => 1,  'ad' => 'Asus 4GB GT970 Ekran Kartı',        'fiyat' => 1300, 'kategori' => 'Ekran Kartları'],
    ['no' => 2,  'ad' => 'Kingston 16GB 4x4 DDR4 RAM',         'fiyat' => 649,  'kategori' => 'RAM'],
    ['no' => 3,  'ad' => 'Gigabyte Z170M Anakart',             'fiyat' => 460,  'kategori' => 'Anakart'],
    ['no' => 4,  'ad' => '550GB Samsung SSD HDD',              'fiyat' => 470,  'kategori' => 'Çevre Birimleri'],
    ['no' => 5,  'ad' => 'LG 24" UHD Geniş Monitör',           'fiyat' => 520,  'kategori' => 'Çevre Birimleri'],
    ['no' => 6,  'ad' => 'MSI Z92 Anakart',                    'fiyat' => 590,  'kategori' => 'Anakart'],
    ['no' => 7,  'ad' => 'Logitech Gamer Mouse',               'fiyat' => 240,  'kategori' => 'Çevre Birimleri'],
    ['no' => 8,  'ad' => 'Logitech K410 Gamer Klavye',         'fiyat' => 299,  'kategori' => 'Çevre Birimleri'],
    ['no' => 9,  'ad' => 'Corsair 2400MHz DDR4 8GB RAM',       'fiyat' => 440,  'kategori' => 'RAM'],
    ['no' => 10, 'ad' => 'Asus 4GB GTX980 Ekran Kartı',        'fiyat' => 1559, 'kategori' => 'Ekran Kartları'],
    ['no' => 11, 'ad' => 'Cooler Master Half 915 Kasa',        'fiyat' => 399,  'kategori' => 'Çevre Birimleri'],
    ['no' => 12, 'ad' => 'Intel Core i5 6520 Skylake',         'fiyat' => 1090, 'kategori' => 'İşlemci'],
    ['no' => 13, 'ad' => 'LG Curved UHD 28" Monitör',          'fiyat' => 880,  'kategori' => 'Çevre Birimleri'],
    ['no' => 14, 'ad' => 'Corsair Sıvı İşlemci Soğutucu',      'fiyat' => 400,  'kategori' => 'Çevre Birimleri'],
    ['no' => 15, 'ad' => 'Logitech Kablosuz Mouse',            'fiyat' => 37,   'kategori' => 'Çevre Birimleri'],
    ['no' => 16, 'ad' => 'Thermaltake 750W 80PLUS Güç Kaynağı','fiyat' => 330,  'kategori' => 'Çevre Birimleri'],
    ['no' => 17, 'ad' => 'Asus GTX950 2GB OC Ekran Kartı',     'fiyat' => 250,  'kategori' => 'Ekran Kartları'],
    ['no' => 18, 'ad' => 'Thermaltake F20 Kasa',               'fiyat' => 300,  'kategori' => 'Çevre Birimleri'],
    ['no' => 19, 'ad' => 'Intel Core i7 Skylake',              'fiyat' => 1150, 'kategori' => 'İşlemci'],
    ['no' => 20, 'ad' => 'Thermaltake İşlemci Soğutucusu',     'fiyat' => 5,    'kategori' => 'Çevre Birimleri'],
    ['no' => 21, 'ad' => 'GSKiL 8GB DDR4 2400MHz RAM',         'fiyat' => 420,  'kategori' => 'RAM'],
    ['no' => 22, 'ad' => 'MSI i3 Mini PC',                     'fiyat' => 1100, 'kategori' => 'İşlemci'],
    ['no' => 23, 'ad' => 'DTM30 120GB USB Bellek',             'fiyat' => 370,  'kategori' => 'Çevre Birimleri'],
    ['no' => 24, 'ad' => 'Asus Sound Blaster Ses Kartı',       'fiyat' => 940,  'kategori' => 'Çevre Birimleri'],
    ['no' => 25, 'ad' => 'Logitech K510 Klavye',               'fiyat' => 410,  'kategori' => 'Çevre Birimleri'],
    ['no' => 26, 'ad' => 'HYPER 500W Güç Kaynağı',             'fiyat' => 110,  'kategori' => 'Çevre Birimleri'],
    ['no' => 27, 'ad' => 'ZyXEL HDD Kutusu',                   'fiyat' => 240,  'kategori' => 'Çevre Birimleri'],
    ['no' => 28, 'ad' => '4TB Huyky Sabit Disk',               'fiyat' => 310,  'kategori' => 'Çevre Birimleri'],
    ['no' => 29, 'ad' => 'Asus Z97 Anakart',                   'fiyat' => 610,  'kategori' => 'Anakart'],
    ['no' => 30, 'ad' => 'Thelmark Gaming Mouse',              'fiyat' => 410,  'kategori' => 'Çevre Birimleri'],
    ['no' => 31, 'ad' => 'Asus 4GB GTX980 Ekran Kartı',        'fiyat' => 1400, 'kategori' => 'Ekran Kartları'],
    ['no' => 32, 'ad' => 'Monster Tulpar T7 V3.1',             'fiyat' => 4680, 'kategori' => 'Çevre Birimleri'],
];

$kategoriler = ['Ekran Kartları', 'RAM', 'Anakart', 'İşlemci', 'Çevre Birimleri'];

$secili_kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : 'Tümü';
if (!in_array($secili_kategori, $kategoriler) && $secili_kategori !== 'Tümü') {
    $secili_kategori = 'Tümü';
}

if ($secili_kategori === 'Tümü') {
    $gosterilecek_urunler = $urunler;
} else {
    $gosterilecek_urunler = array_values(array_filter($urunler, function ($u) use ($secili_kategori) {
        return $u['kategori'] === $secili_kategori;
    }));
}

$fiyat_dosyasi = 'fiyatlar.json';
$dinamik_fiyatlar = file_exists($fiyat_dosyasi) ? json_decode(file_get_contents($fiyat_dosyasi), true) : [];

function gorsel_base64($dosya_no) {
    $yol = __DIR__ . '/resim/' . $dosya_no . '.jpg';
    if (file_exists($yol)) {
        return 'data:image/jpeg;base64,' . base64_encode(file_get_contents($yol));
    }
    return 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=';
}

// ============================================================
// SEPETİ HAZIRLA (sidebar için)
// ============================================================
$sepet = isset($_SESSION['sepet']) ? $_SESSION['sepet'] : [];
$sepet_urunler = [];
$sepet_toplam = 0;
foreach ($urunler as $u) {
    if (in_array($u['no'], $sepet)) {
        $no = $u['no'];
        if ($giris_yapildi) {
            $fiyat = isset($dinamik_fiyatlar[$no]['uyelik']) ? $dinamik_fiyatlar[$no]['uyelik'] : $u['fiyat'];
        } else {
            $fiyat = isset($dinamik_fiyatlar[$no]['normal']) ? $dinamik_fiyatlar[$no]['normal'] : $u['fiyat'];
        }
        $sepet_urunler[] = ['no' => $no, 'ad' => $u['ad'], 'fiyat' => $fiyat];
        $sepet_toplam += $fiyat;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Kataloğu<?= $secili_kategori !== 'Tümü' ? ' - ' . htmlspecialchars($secili_kategori) : '' ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #272e34; color: #ffffff; min-height: 100vh; display: flex; flex-direction: column; }
        .page-container { display: grid; grid-template-rows: auto auto 1fr auto; min-height: 100vh; }
        .header { background-color: #ff7f50; color: #ffffff; padding: 20px; text-align: center; font-weight: bold; font-size: 1.5rem; }
        .menu { background-color: #dc143c; padding: 12px 20px; }
        .menu ul { display: flex; list-style: none; gap: 20px; justify-content: flex-start; }
        .menu a { color: #ffffff; text-decoration: none; font-weight: 500; }
        .menu a:hover { text-decoration: underline; }
        .main-wrapper { display: grid; grid-template-columns: 280px 1fr; gap: 15px; padding: 15px; }
        .sidebar { background-color: #272e34; padding: 20px; border-radius: 8px; border: 1px solid #ffffff; }

        .auth-buttons { display: flex; flex-direction: column; gap: 10px; margin-bottom: 25px; border-bottom: 2px solid #ffffff; padding-bottom: 20px; }
        .btn-auth { display: block; text-align: center; padding: 10px; border-radius: 5px; text-decoration: none; font-weight: bold; color: #ffffff; transition: background-color 0.2s; }
        .btn-login { background-color: #ff7f50; }
        .btn-login:hover { background-color: #dc143c; }
        .btn-register { background-color: #dc143c; }
        .btn-register:hover { background-color: #ff7f50; }

        .user-info { background: #272e34; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 20px; font-weight: bold; border: 1px solid #ffffff; color: #ffffff; }
        .user-info a { display: block; margin-top: 10px; color: #ffffff; text-decoration: none; font-size: 14px; }

        /* ====== SEPET KUTUSU ====== */
        .sepet-kutu {
            background: #272e34;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #ff7f50;
            margin-bottom: 20px;
        }
        .sepet-kutu h3 {
            color: #ff7f50;
            margin-bottom: 12px;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sepet-badge {
            background: #ff7f50;
            color: #fff;
            border-radius: 12px;
            padding: 1px 9px;
            font-size: 0.8rem;
        }
        .sepet-kutu ul { list-style: none; padding: 0; margin: 0 0 12px 0; }
        .sepet-kutu li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 7px 0;
            border-bottom: 1px solid #3f4850;
            font-size: 13px;
        }
        .sepet-kutu li:last-child { border-bottom: none; }
        .sepet-kutu li .sepet-urun-ad { flex: 1; line-height: 1.3; }
        .sepet-kutu li .sepet-urun-fiyat { white-space: nowrap; color: #ff7f50; font-weight: bold; }
        .btn-sepet-sil {
            background: #dc143c;
            color: #fff;
            border: none;
            padding: 4px 8px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            flex-shrink: 0;
        }
        .btn-sepet-sil:hover { background: #a31030; }
        .sepet-toplam {
            text-align: right;
            font-weight: bold;
            color: #ff7f50;
            font-size: 14px;
            margin-bottom: 12px;
            padding-top: 8px;
            border-top: 1px dashed #ff7f50;
        }
        .btn-tamamla {
            display: block;
            text-align: center;
            background: #2e8b57;
            color: #fff;
            padding: 11px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s;
        }
        .btn-tamamla:hover { background: #236b43; }
        .sepet-bos { color: #a0a8b0; font-size: 13px; font-style: italic; }

        .sidebar h3 { margin-bottom: 15px; color: #ffffff; }
        .sidebar ul { list-style: none; }
        .sidebar li { margin-bottom: 10px; }
        .sidebar a { color: #ffffff; text-decoration: none; font-weight: 500; display: block; padding: 4px 8px; border-radius: 4px; transition: background 0.2s; }
        .sidebar a:hover { background: #dc143c; }
        .sidebar a.aktif { background-color: #dc143c; color: #ffffff; font-weight: bold; }

        .content { background-color: #272e34; padding: 20px; border-radius: 8px; border: 1px solid #ffffff; }
        .content-title { color: #ffffff; margin-bottom: 20px; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .product-card { background-color: #272e34; border: 1px solid #ffffff; border-radius: 8px; padding: 15px; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s ease; }
        .product-card:hover { transform: translateY(-5px); border-color: #ff7f50; }
        .product-image { width: 100%; height: 150px; background-color: #ffffff; border-radius: 6px; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; overflow: hidden; }
        .product-image img { width: 100%; height: 100%; object-fit: contain; display: block; }
        .product-title { font-size: 1rem; margin-bottom: 8px; color: #ffffff; min-height: 2.5em; }

        .price-normal { font-size: 0.9rem; font-weight: bold; color: #ffffff; margin-bottom: 2px; }
        .price-member { font-size: 1.1rem; font-weight: bold; color: #ffffff; margin-bottom: 12px; }
        .price-guest { font-size: 0.85rem; color: #ffffff; margin-bottom: 12px; }
        .price-guest a { color: #ffffff; font-weight: bold; text-decoration: none; }
        .price-guest a:hover { text-decoration: underline; }

        .btn-add { background-color: #ff7f50; color: #ffffff; border: none; padding: 10px; border-radius: 5px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; width: 100%; }
        .btn-add:hover { background-color: #dc143c; }
        .btn-add:disabled { background-color: #5a6570; cursor: not-allowed; color: #d0d6db; }

        .bos-mesaj { color: #ffffff; font-size: 1.1rem; padding: 20px; background: #dc143c; border-radius: 8px; }
        .footer { background-color: #dc143c; color: #ffffff; text-align: center; padding: 15px; margin-top: auto; }
        @media (max-width: 768px) { .main-wrapper { grid-template-columns: 1fr; } .menu ul { justify-content: center; flex-wrap: wrap; } }
    </style>
</head>
<body>
    <div class="page-container">
        <header class="header">Üst Alan (Header)</header>
        <nav class="menu">
            <ul>
                <li><a href="sablon.php">Anasayfa</a></li>
                <li><a href="sablon.php">Ürünler</a></li>
                <li><a href="#">Kategoriler</a></li>
                <li><a href="#">Hakkımızda</a></li>
                <li><a href="#">İletişim</a></li>
            </ul>
        </nav>
        <div class="main-wrapper">
            <aside class="sidebar">
                <?php if (isset($_SESSION['admin'])): ?>
                    <div class="user-info">
                        Yönetici Girişi Yapıldı
                        <a href="yonetim-paneli.php">Panele Git</a>
                        <a href="cikis.php">Çıkış Yap</a>
                    </div>
                <?php elseif (isset($_SESSION['kullanici'])): ?>
                    <div class="user-info">
                        Hoş geldin, <?= htmlspecialchars($_SESSION['kullanici']) ?>
                        <a href="cikis.php">Çıkış Yap</a>
                    </div>
                <?php else: ?>
                    <div class="auth-buttons">
                        <a href="giris.php" class="btn-auth btn-login">Giriş Yap</a>
                        <a href="uye-ol.php" class="btn-auth btn-register">Üye Ol</a>
                    </div>
                <?php endif; ?>

                <!-- ============================================== -->
                <!-- SEPET KUTUSU -->
                <!-- ============================================== -->
                <div class="sepet-kutu">
                    <h3>
                        🛒 Sepetim
                        <?php if (count($sepet_urunler) > 0): ?>
                            <span class="sepet-badge"><?= count($sepet_urunler) ?></span>
                        <?php endif; ?>
                    </h3>

                    <?php if (empty($sepet_urunler)): ?>
                        <p class="sepet-bos">Sepetiniz şu an boş.</p>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($sepet_urunler as $su): ?>
                                <li>
                                    <span class="sepet-urun-ad"><?= htmlspecialchars($su['ad']) ?></span>
                                    <span class="sepet-urun-fiyat"><?= number_format($su['fiyat'], 0, ',', '.') ?> TL</span>
                                    <form method="POST" style="margin:0;">
                                        <input type="hidden" name="sepet_sil" value="<?= $su['no'] ?>">
                                        <input type="hidden" name="kategori" value="<?= htmlspecialchars($secili_kategori) ?>">
                                        <button type="submit" class="btn-sepet-sil" title="Sepetten çıkar">✕</button>
                                    </form>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="sepet-toplam">
                            Toplam: <?= number_format($sepet_toplam, 0, ',', '.') ?> TL
                        </div>
                        <a href="alisveris.php" class="btn-tamamla">Alışverişi Tamamla</a>
                    <?php endif; ?>
                </div>

                <h3>Kategoriler / Filtreler</h3>
                <ul>
                    <li>
                        <a href="sablon.php" class="<?= $secili_kategori === 'Tümü' ? 'aktif' : '' ?>">
                            Tümü (<?= count($urunler) ?>)
                        </a>
                    </li>
                    <?php foreach ($kategoriler as $kat): ?>
                        <li>
                            <a href="sablon.php?kategori=<?= urlencode($kat) ?>" class="<?= $secili_kategori === $kat ? 'aktif' : '' ?>">
                                <?= htmlspecialchars($kat) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </aside>
            <main class="content">
                <h2 class="content-title">
                    <?= $secili_kategori === 'Tümü' ? 'Ürün Kataloğu' : htmlspecialchars($secili_kategori) ?>
                    (<?= count($gosterilecek_urunler) ?> Ürün)
                </h2>

                <?php if (empty($gosterilecek_urunler)): ?>
                    <p class="bos-mesaj">Bu kategoride henüz ürün bulunmamaktadır.</p>
                <?php else: ?>
                    <div class="product-grid">
                        <?php foreach ($gosterilecek_urunler as $u):
                            $no = $u['no'];
                            $normal_fiyat = isset($dinamik_fiyatlar[$no]['normal']) ? $dinamik_fiyatlar[$no]['normal'] : $u['fiyat'];
                            $uyelik_fiyat = isset($dinamik_fiyatlar[$no]['uyelik']) ? $dinamik_fiyatlar[$no]['uyelik'] : $u['fiyat'];
                            $sepette = in_array($no, $sepet);
                        ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="<?= gorsel_base64($u['no']) ?>" alt="<?= htmlspecialchars($u['ad']) ?>">
                                </div>
                                <h4 class="product-title"><?= htmlspecialchars($u['ad']) ?></h4>

                                <p class="price-normal">
                                    Normal:
                                    <?php if ($giris_yapildi): ?>
                                        <del style="text-decoration-color: red;"><?= number_format($normal_fiyat, 0, ',', '.') ?> TL</del>
                                    <?php else: ?>
                                        <?= number_format($normal_fiyat, 0, ',', '.') ?> TL
                                    <?php endif; ?>
                                </p>

                                <?php if ($giris_yapildi): ?>
                                    <p class="price-member">Üyelik: <?= number_format($uyelik_fiyat, 0, ',', '.') ?> TL</p>
                                <?php else: ?>
                                    <p class="price-guest">
                                        Üyelik indirimi için <a href="giris.php">giriş yapın</a>
                                    </p>
                                <?php endif; ?>

                                <form method="POST" style="margin: 0;">
                                    <input type="hidden" name="sepet_ekle" value="<?= $no ?>">
                                    <input type="hidden" name="kategori" value="<?= htmlspecialchars($secili_kategori) ?>">
                                    <button type="submit" class="btn-add" <?= $sepette ? 'disabled' : '' ?>>
                                        <?= $sepette ? '✓ Sepette' : 'Sepete Ekle' ?>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>
        </div>
        <footer class="footer">Alt Alan (Footer) © 2026</footer>
    </div>
</body>
</html>