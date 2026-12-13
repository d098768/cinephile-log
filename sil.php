<?php
require_once 'includes/auth.php';
require_once 'includes/storage.php';

girisKontrol();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = $_POST['id'] ?? '';

if ($id === '') {
    header('Location: index.php?mesaj=' . urlencode('Geçersiz film ID bilgisi.'));
    exit;
}

try {
    $filmler = jsonOku(MOVIES_FILE);
    $yeniListe = [];
    $silindi = false;

    foreach ($filmler as $film) {
        if ($film['id'] === $id) {
            $silindi = true;
            continue;
        }
        $yeniListe[] = $film;
    }

    if (!$silindi) {
        header('Location: index.php?mesaj=' . urlencode('Silinecek kayıt bulunamadı.'));
        exit;
    }

    jsonYaz(MOVIES_FILE, $yeniListe);
    header('Location: index.php?mesaj=' . urlencode('Film kaydı başarıyla silindi.'));
    exit;
} catch (Exception $e) {
    header('Location: index.php?mesaj=' . urlencode('Silme hatası: ' . $e->getMessage()));
    exit;
}