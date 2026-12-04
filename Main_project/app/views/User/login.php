<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = $pageTitle ?? 'Login | Antique Auction Marketplace';
$activePage = $activePage ?? 'login';
$errors = $errors ?? [];
$old = $old ?? [];
$flashSuccess = $flashSuccess ?? null;
$entryPoint = '/Antique-Auction-Marketplace-SWE-1--main/Main_project/public/index.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <style>
        <?php include __DIR__ . '/style.css'; ?>
    </style>
</head>
<body>
    <header class="navbar">
        <a href="<?= $entryPoint ?>?url=home/index" class="brand">Antique Auction Marketplace</a>

        <nav class="nav-links">
            <a href="<?= $entryPoint ?>?url=home/index">Home</a>
            <a href="<?= $entryPoint ?>?url=user/login" class="<?= $activePage === 'login' ? 'active' : '' ?>">Login</a>
            <a href="<?= $entryPoint ?>?url=user/register" class="<?= $activePage === 'register' ? 'active' : '' ?>">Register</a>
        </nav>

        <div class="nav-actions">
            <?php if (!empty($_SESSION['user'])): ?>
                <span style="color: #f5ebd6; font-size: 13px;">
                    <?= htmlspecialchars($_SESSION['user']['name']) ?>
                </span>
                <a href="<?= $entryPoint ?>?url=user/logout" class="btn-danger-solid">Logout</a>
            <?php else: ?>
                <a href="<?= $entryPoint ?>?url=user/register" class="btn-outline-gold">Register</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="auth-wrapper">
        <div class="auth-card">
            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-subtitle">Sign in to bid on antiques or manage your listings.</p>

            <?php if (!empty($flashSuccess)): ?>
                <div class="alert-success"><?= htmlspecialchars($flashSuccess) ?></div>
            <?php endif; ?>

            <?php if (!empty($errors['login'])): ?>
                <div class="alert-error"><?= htmlspecialchars($errors['login']) ?></div>
            <?php endif; ?>

            <form action="<?= $entryPoint ?>?url=user/doLogin" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                        placeholder="name@example.com"
                    >
                    <?php if (!empty($errors['email'])): ?>
                        <span class="field-error"><?= htmlspecialchars($errors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                    >
                    <?php if (!empty($errors['password'])): ?>
                        <span class="field-error"><?= htmlspecialchars($errors['password']) ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-submit">Login</button>
            </form>

            <p class="auth-footer">
                Don't have an account? <a href="<?= $entryPoint ?>?url=user/register">Create one here</a>
            </p>
        </div>
    </main>
</body>
</html>