<?php
require_once 'includes/auth.php';
require_once 'includes/storage.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $hata = 'Lütfen kullanıcı adı ve parolayı eksiksiz doldurun.';
    } else {
        try {
            $users = jsonOku(USERS_FILE);
            $girisBasarili = false;

            foreach ($users as $user) {
                if ($user['username'] === $username && password_verify($password, $user['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $girisBasarili = true;
                    break;
                }
            }

            if ($girisBasarili) {
                header('Location: index.php');
                exit;
            } else {
                $hata = 'Kullanıcı adı veya parola hatalı.';
            }
        } catch (Exception $e) {
            $hata = 'Sistem hatası: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - CinePhile Log</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="card login-box">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h2 style="color:var(--primary);">🎬 CinePhile Log</h2>
                <button type="button" id="themeToggle" class="btn btn-outline btn-sm">🌙 Karanlık Mod</button>
            </div>
            <p style="color:var(--muted-color); margin-bottom:20px;">Film ve dizi günlüğünüze erişmek için giriş yapın.</p>

            <?php if ($hata): ?>
                <div class="alert alert-error"><?= temizle($hata) ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="username">Kullanıcı Adı</label>
                    <input type="text" id="username" name="username" value="<?= temizle($_POST['username'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Parola</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Giriş Yap</button>
            </form>
        </div>
    </div>
    <script src="assets/app.js"></script>
</body>
</html>