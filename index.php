<?php
require_once 'includes/auth.php';
require_once 'includes/storage.php';

girisKontrol();

$filmler = [];
$hata = '';
$basari = $_GET['mesaj'] ?? '';

try {
    $filmler = jsonOku(MOVIES_FILE);
} catch (Exception $e) {
    $hata = $e->getMessage();
}

function turSinifi($tur) {
    $harita = [
        'Aksiyon' => 'genre-aksiyon',
        'Bilim Kurgu' => 'genre-bilim-kurgu',
        'Dram' => 'genre-dram',
        'Komedi' => 'genre-komedi',
        'Korku' => 'genre-korku',
        'Gerilim' => 'genre-gerilim',
        'Animasyon' => 'genre-animasyon',
        'Belgesel' => 'genre-belgesel'
    ];
    return $harita[$tur] ?? '';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CinePhile Log - Film Günlüğüm</title>
    <link rel="stylesheet" href="assets/style.css?v=5">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="brand">🎬 CinePhile Log</a>
            <div class="nav-actions">
                <span style="font-size:0.9rem; color:var(--muted-color);">👤 <?= temizle($_SESSION['username']) ?></span>
                <button type="button" id="themeToggle" class="btn btn-outline btn-sm">🌙 Karanlık Mod</button>
                <a href="logout.php" class="btn btn-outline btn-sm">Çıkış Yap</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if ($basari): ?>
            <div class="alert alert-success"><?= temizle($basari) ?></div>
        <?php endif; ?>

        <?php if ($hata): ?>
            <div class="alert alert-error"><?= temizle($hata) ?></div>
        <?php endif; ?>

        <div class="toolbar">
            <div class="filter-group">
                <select id="statusFilter" style="width:auto;">
                    <option value="Tümü">Durum: Tümü</option>
                    <option value="İzlendi">İzlendi</option>
                    <option value="İzlenecek">İzlenecek</option>
                </select>
                <input type="text" id="searchInput" placeholder="Film adı veya tür ara..." style="width:220px;">
            </div>
            <a href="ekle.php" class="btn btn-primary">+ Yeni Film Ekle</a>
        </div>

        <?php if (empty($filmler) && !$hata): ?>
            <div class="card empty-state">
                <h3>Henüz film kaydı eklenmedi.</h3>
                <p style="margin:10px 0 20px;">İlk filminizi ekleyerek izleme günlüğünüzü oluşturmaya başlayın.</p>
                <a href="ekle.php" class="btn btn-primary">+ İlk Filmi Ekle</a>
            </div>
        <?php else: ?>
            <div class="movie-grid">
                <?php foreach ($filmler as $film): ?>
                    <div class="movie-card"
                         data-durum="<?= temizle($film['durum']) ?>"
                         data-baslik="<?= temizle($film['baslik']) ?>"
                         data-tur="<?= temizle($film['tur']) ?>">
                        
                        <div class="movie-poster-wrap">
                            <?php if (!empty($film['afis'])): ?>
                                <img src="<?= temizle($film['afis']) ?>" 
                                     alt=""
                                     onerror="this.remove();">
                            <?php endif; ?>
                            <div class="poster-placeholder">
                                <span>🎬</span>
                                <strong><?= temizle($film['baslik']) ?></strong>
                            </div>

                            <span class="badge poster-badge-overlay <?= $film['durum'] === 'İzlendi' ? 'badge-watched' : 'badge-watchlist' ?>">
                                <?= temizle($film['durum']) ?>
                            </span>
                        </div>

                        <div class="movie-body">
                            <div>
                                <div style="margin-bottom:8px;">
                                    <span class="genre-badge <?= turSinifi($film['tur']) ?>">
                                        <?= temizle($film['tur']) ?>
                                    </span>
                                    <?php if ($film['durum'] === 'İzlendi' && $film['puan'] !== null): ?>
                                        <span style="font-size:0.85rem; font-weight:700; margin-left:6px;">⭐ <?= (int)$film['puan'] ?>/10</span>
                                    <?php endif; ?>
                                </div>

                                <h3 style="margin-bottom:6px;"><?= temizle($film['baslik']) ?></h3>

                                <?php if (!empty($film['not'])): ?>
                                    <p class="movie-note"><?= temizle($film['not']) ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="movie-actions">
                                <a href="duzenle.php?id=<?= urlencode($film['id']) ?>" class="btn btn-outline btn-sm">Düzenle</a>
                                <form method="POST" action="sil.php" onsubmit="return confirm('Bu film kaydını silmek istediğinize emin misiniz?');" style="margin:0;">
                                    <input type="hidden" name="id" value="<?= temizle($film['id']) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="noFilterResult" class="card empty-state" style="display:none; margin-top:20px;">
                <h3>Uygun kayıt bulunamadı.</h3>
                <p>Seçili filtre veya arama kriterine uyan film yok.</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="assets/app.js"></script>
</body>
</html>