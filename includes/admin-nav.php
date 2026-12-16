<?php
$nav_aktif = $nav_aktif ?? '';

$__menu = [
    'tersedia' => ['Tersedia', 'tersedia.php', '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>'],
    'home'     => ['Home',     'index.php',    '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>'],
    'dipesan'  => ['Dipesan',  'dipesan.php',  '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
    'dipakai'  => ['Dipakai',  'dipakai.php',  '<circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/>'],
    'game'     => ['Kelola Game', 'game.php',  '<rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 12h4M8 10v4M15 11h.01M18 13h.01"/>'],
];
?>
    </main>

    <nav class="adm-nav" aria-label="Menu admin">
        <div class="adm-nav-isi">
            <?php foreach ($__menu as $kode => [$label, $file, $ikon]): ?>
            <a href="<?php echo $base; ?>admin/<?php echo $file; ?>" class="adm-nav-item<?php echo $kode === $nav_aktif ? ' aktif' : ''; ?>"<?php echo $kode === $nav_aktif ? ' aria-current="page"' : ''; ?>>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $ikon; ?></svg>
                <span><?php echo $label; ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </nav>

    <script src="<?php echo $base; ?>assets/js/admin.js?v=<?php echo @filemtime(dirname(__DIR__) . '/assets/js/admin.js'); ?>"></script>
</body>
</html>