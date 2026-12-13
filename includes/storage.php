<?php

define('MOVIES_FILE', __DIR__ . '/../data/movies.json');
define('USERS_FILE', __DIR__ . '/../data/users.json');


function jsonOku($dosyaYolu) {
    if (!file_exists($dosyaYolu)) {
        throw new Exception("Veri dosyası bulunamadı: " . basename($dosyaYolu));
    }

    $icerik = file_get_contents($dosyaYolu);
    if ($icerik === false) {
        throw new Exception("Veri dosyası okunamadı.");
    }

    if (trim($icerik) === '') {
        return [];
    }

    $veri = json_decode($icerik, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($veri)) {
        throw new Exception("Veri dosyası bozuk (Geçersiz JSON formatı). Mevcut veri korundu.");
    }

    return $veri;
}


function jsonYaz($dosyaYolu, $veri) {
    $jsonMetin = json_encode($veri, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($jsonMetin === false) {
        throw new Exception("Veri JSON formatına dönüştürülemedi.");
    }


    $sonuc = file_put_contents($dosyaYolu, $jsonMetin, LOCK_EX);
    if ($sonuc === false) {
        throw new Exception("Veri dosyaya yazılamadı. Yazma izinlerini kontrol edin.");
    }
}