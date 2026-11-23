<?php
// includes/admin-header.php
// Cara pakai di setiap halaman admin (sebelum include):
//   $page_title = "Bilik Tersedia";   // teks di tab browser
//   include __DIR__ . '/../includes/admin-header.php';
// Tutup halaman dengan includes/admin-nav.php (nav bawah + penutup HTML).

$__root = dirname(__DIR__);
$__dir  = dirname($_SERVER['SCRIPT_FILENAME']);
$__rel  = ltrim(str_replace('\\', '/', substr($__dir, strlen($__root))), '/');
$base   = $__rel === '' ? '' : str_repeat('../', substr_count($__rel, '/') + 1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Neo Rental PS Admin<?php echo isset($page_title) ? ' | ' . htmlspecialchars($page_title) : ''; ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css?v=<?php echo @filemtime($__root . '/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/admin.css?v=<?php echo @filemtime($__root . '/assets/css/admin.css'); ?>">
</head>
<body class="adm<?php echo !empty($body_class) ? ' ' . htmlspecialchars($body_class) : ''; ?>">

    <header class="adm-topbar">
        <div class="adm-topbar-isi">
            <a class="adm-brand" href="<?php echo $base; ?>admin/index.php">
                <span class="adm-logo">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><circle cx="15" cy="13" r="1"/><circle cx="18" cy="11" r="1"/><path d="M17.3 5H6.7a4 4 0 0 0-3.9 3.2l-1.5 7A3 3 0 0 0 4.2 19a3 3 0 0 0 2.4-1.2L8 16h8l1.4 1.8a3 3 0 0 0 2.4 1.2 3 3 0 0 0 2.9-3.8l-1.5-7A4 4 0 0 0 17.3 5z"/></svg>
                </span>
                <span>
                    <span class="adm-brand-nama">Neo Rental PS</span>
                    <span class="adm-brand-sub">ADMIN DASHBOARD</span>
                </span>
            </a>
            <div class="adm-topbar-aksi">
                <button type="button" class="adm-ikon-btn" aria-label="Notifikasi">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                    <span class="adm-notif-titik" aria-hidden="true"></span>
                </button>
            <a class="adm-avatar" href="logout.php" title="Keluar" aria-label="Keluar dari admin">
                <img src="<?php echo $base; ?>assets/img/orang.svg" alt="" width="18" height="18">
            </a>
            <span class="adm-admin-info">
                <span class="adm-admin-nama">Admin Utama</span>
                <span class="adm-admin-peran">Superadmin</span>
            </span>
            </div>
        </div>
    </header>

    <main class="adm-konten">