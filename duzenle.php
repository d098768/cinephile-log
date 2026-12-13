<?php
require_once 'includes/auth.php';
require_once 'includes/storage.php';

girisKontrol();

$id = $_GET['id'] ?? ($_POST['id'] ?? '');
$hatalar = [];
$filmBulundu = null;
$filmler = [];

$gecerliTurler = ['Aksiyon', 'Bilim Kurgu', 'Dram', 'Komedi', 'Korku', 'Gerilim', 'Animasyon', 'Belgesel'];
$gecerliDurumlar = ['İzlendi', 'İzlenecek'];

try {
    $filmler = jsonOku(MOVIES_FILE);
    foreach ($filmler as $index => $item) {
        if ($item['id'] === $id) {
            $filmBulundu = $item;
            $bulunanIndex = $index;
            break;
        }
    }
} catch (Exception $e) {
    $hatalar[] = $e->getMessage();
}

if (!$filmBulundu && empty($hatalar)) {
    $hatalar[] = 'Düzenlenmek istenen film kaydı bulunamadı.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $filmBulundu) {
    $baslik = trim($_POST['baslik'] ?? '');
    $tur = trim($_POST['tur'] ?? '');
    $durum = trim($_POST['durum'] ?? '');
    $puanHam = trim($_POST['puan'] ?? '');
    $afis = trim($_POST['afis'] ?? '');
    $not = trim($_POST['not'] ?? '');

    if ($baslik === '') {
        $hatalar[] = 'Film adı boş bırakılamaz.';
    } elseif (mb_strlen($baslik) > 120) {
        $hatalar[] = 'Film adı en fazla 120 karakter olabilir.';
    }

    if (!in_array($tur, $gecerliTurler, true)) {
        $hatalar[] = 'Lütfen geçerli bir film türü seçin.';
    }

    if (!in_array($durum, $gecerliDurumlar, true)) {
        $hatalar[] = 'Lütfen geçerli bir izleme durumu seçin.';
    }

    if ($afis !== '' && filter_var($afis, FILTER_VALIDATE_URL) === false) {
        $hatalar[] = 'Afiş bağlantısı geçerli bir URL olmalıdır (https://... ile başlamalıdır).';
    }

    $puan = null;
    if ($durum === 'İzlendi') {
        if ($puanHam === '' || !ctype_digit($puanHam) || (int)$puanHam < 1 || (int)$puanHam > 10) {
            $hatalar[] = 'İzlenen filmler için puan 1 ile 10 arasında tam sayı olmalıdır.';
        } else {
            $puan = (int)$puanHam;
        }
    } elseif ($puanHam !== '') {
        if (!ctype_digit($puanHam) || (int)$puanHam < 1 || (int)$puanHam > 10) {
            $hatalar[] = 'Puan 1 ile 10 arasında olmalıdır.';
        } else {
            $puan = (int)$puanHam;
        }
    }

    if (empty($hatalar)) {
        try {
            $filmler[$bulunanIndex] = [
                'id' => $filmBulundu['id'],
                'baslik' => $baslik,
                'tur' => $tur,
                'durum' => $durum,
                'puan' => $puan,
                'afis' => $afis,
                'not' => $not
            ];

            jsonYaz(MOVIES_FILE, $filmler);

            header('Location: index.php?mesaj=' . urlencode('Film kaydı başarıyla güncellendi.'));
            exit;
        } catch (Exception $e) {
            $hatalar[] = 'Güncelleme hatası: ' . $e->getMessage();
        }
    } else {
        $filmBulundu['baslik'] = $baslik;
        $filmBulundu['tur'] = $tur;
        $filmBulundu['durum'] = $durum;
        $filmBulundu['puan'] = $puanHam;
        $filmBulundu['afis'] = $afis;
        $filmBulundu['not'] = $not;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Film Düzenle - CinePhile Log</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="brand">🎬 CinePhile Log</a>
            <div class="nav-actions">
                <button type="button" id="themeToggle" class="btn btn-outline btn-sm">🌙 Karanlık Mod</button>
                <a href="index.php" class="btn btn-outline btn-sm">← Listeye Dön</a>
            </div>
        </div>
    </nav>

    <div class="container" style="max-width:600px;">
        <div class="card">
            <h2 style="margin-bottom:20px;">Film Kaydını Düzenle</h2>

            <?php if (!empty($hatalar)): ?>
                <div class="alert alert-error">
                    <ul style="margin-left:18px;">
                        <?php foreach ($hatalar as $h): ?>
                            <li><?= temizle($h) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($filmBulundu): ?>
                <form method="POST" action="duzenle.php">
                    <input type="hidden" name="id" value="<?= temizle($filmBulundu['id']) ?>">

                    <div class="form-group">
                        <label for="baslik">Film Adı *</label>
                        <input type="text" id="baslik" name="baslik" value="<?= temizle($filmBulundu['baslik']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="tur">Tür *</label>
                        <select id="tur" name="tur">
                            <?php foreach ($gecerliTurler as $t): ?>
                                <option value="<?= $t ?>" <?= $filmBulundu['tur'] === $t ? 'selected' : '' ?>><?= $t ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="durum">İzleme Durumu *</label>
                        <select id="durum" name="durum">
                            <?php foreach ($gecerliDurumlar as $d): ?>
                                <option value="<?= $d ?>" <?= $filmBulundu['durum'] === $d ? 'selected' : '' ?>><?= $d ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="puan">Puan (1 - 10 arası, İzlendi ise zorunlu)</label>
                        <input type="number" id="puan" name="puan" min="1" max="10" value="<?= temizle($filmBulundu['puan'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="afis">Afiş Görsel URL'si (İsteğe bağlı)</label>
                        <input type="text" id="afis" name="afis" placeholder="https://..." value="<?= temizle($filmBulundu['afis'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="not">Kısa İnceleme / Not</label>
                        <textarea id="not" name="not" rows="3"><?= temizle($filmBulundu['not'] ?? '') ?></textarea>
                    </div>

                    <div style="display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary">Değişiklikleri Kaydet</button>
                        <a href="index.php" class="btn btn-outline">İptal</a>
                    </div>
                </form>
            <?php else: ?>
                <a href="index.php" class="btn btn-primary">Ana Sayfaya Dön</a>
            <?php endif; ?>
        </div>
    </div>

    <script src="assets/app.js"></script>
</body>
</html>