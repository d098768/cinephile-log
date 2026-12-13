<?php
session_start();

function girisKontrol() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function temizle($veri) {
    return htmlspecialchars((string)$veri, ENT_QUOTES, 'UTF-8');
}