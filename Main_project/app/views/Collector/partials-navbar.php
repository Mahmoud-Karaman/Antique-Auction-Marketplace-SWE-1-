<?php
// Navbar مشتركة لصفحات الـ Collector (Home + Bid History)
// المتغيرات المتوقعة: $currentUser (array|null), $activeCategory (string, اختياري)
$base           = BASE_URL . 'index.php';
$currentUser    = $currentUser ?? ($_SESSION['user'] ?? null);
$activeCategory = $activeCategory ?? null;
$isHomeActive   = ($activeCategory === '');
?>
<header class="topbar">
    <a href="<?= $base ?>?url=home/index" class="brand-title">Antique Auction Marketplace</a>

    <nav class="nav-links">
        <a href="<?= $base ?>?url=home/index" class="<?= $isHomeActive ? 'active' : '' ?>">Home</a>
        <a href="<?= $base ?>?url=home/index&category=COINS" class="<?= $activeCategory === 'COINS' ? 'active' : '' ?>">Coins</a>
        <a href="<?= $base ?>?url=home/index&category=JEWELRY" class="<?= $activeCategory === 'JEWELRY' ? 'active' : '' ?>">Jewelry</a>
        <a href="<?= $base ?>?url=home/index&category=POTTERY" class="<?= $activeCategory === 'POTTERY' ? 'active' : '' ?>">Pottery</a>
    </nav>

    <div class="nav-actions">
        <?php if ($currentUser): ?>
            <?php if (($currentUser['role'] ?? '') === 'Curator'): ?>
                <a href="<?= $base ?>?url=curator/dashboard" class="nav-btn nav-btn-outline">My Dashboard</a>
            <?php elseif (($currentUser['role'] ?? '') === 'Admin'): ?>
                <a href="<?= $base ?>?url=admin/dashboard" class="nav-btn nav-btn-outline">Admin Panel</a>
            <?php endif; ?>
            <span class="nav-user"><?= htmlspecialchars($currentUser['name'] ?? '') ?></span>
            <a href="<?= $base ?>?url=user/logout" class="nav-btn nav-btn-danger">Log out</a>
        <?php else: ?>
            <a href="<?= $base ?>?url=user/login" class="nav-btn nav-btn-outline">Login</a>
            <a href="<?= $base ?>?url=user/register" class="nav-btn nav-btn-gold">Register</a>
        <?php endif; ?>
    </div>
</header>
