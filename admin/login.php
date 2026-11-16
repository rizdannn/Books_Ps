<?php
require __DIR__ . '/../includes/admin-auth.php';
$base  = '../';
$error = '';
if (admin_sudah_login()) {
    header('Location: index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        $error = 'Sesi tidak valid, silakan muat ulang halaman.';
    } elseif (hash_equals(ADMIN_USER, $user) && password_verify($pass, ADMIN_HASH)) {
        session_regenerate_id(true);   // cegah session fixation
        $_SESSION['admin_login'] = true;
        $_SESSION['admin_nama']  = $user;
        header('Location: index.php');
        exit;
    } else {
        usleep(500000);                // perlambat tebak-tebakan password
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Neo Rental PS | Login Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
</head>
<body class="halaman-login">
    <main class="login-wrap">
        <div class="login-brand">
            <span class="login-logo"><img src="<?php echo $base; ?>assets/img/controller-ps4.svg" alt="" width="28" height="28"></span>
            <h1>Neo Rental PS</h1>
            <p>ADMIN DASHBOARD</p>
        </div>
        <form class="kartu login-form" method="post" action="login.php" autocomplete="off">
            <h2 class="judul-kartu">Masuk Admin</h2>
            <?php if ($error): ?>
                <div class="login-error" role="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
            <div class="field">
                <div class="field-label"><label for="username">Username</label></div>
                <div class="input-ikon">
                    <img src="<?php echo $base; ?>assets/img/orang.svg" alt="" width="20" height="20">
                    <input type="text" id="username" name="username" required autofocus
                           autocomplete="username" placeholder="Masukkan username"
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
            </div>
            <div class="field">
                <div class="field-label"><label for="password">Password</label></div>
                <div class="input-ikon">
                    <img src="<?php echo $base; ?>assets/img/info.svg" alt="" width="20" height="20">
                    <input type="password" id="password" name="password" required
                           autocomplete="current-password" placeholder="Masukkan password">
                </div>
            </div>
            <button type="submit" class="login-btn">Masuk</button>
        </form>
        <a class="login-balik" href="<?php echo $base; ?>index.php">&larr; Kembali ke halaman pelanggan</a>
    </main>
</body>
</html>