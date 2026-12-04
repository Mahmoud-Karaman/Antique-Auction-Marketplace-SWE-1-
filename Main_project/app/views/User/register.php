<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = $pageTitle ?? 'Register | Antique Auction Marketplace';
$activePage = $activePage ?? 'register';
$errors = $errors ?? [];
$old = $old ?? [];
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
                <a href="<?= $entryPoint ?>?url=user/login" class="btn-outline-gold">Login</a>
            <?php endif; ?>
        </div>
    </header>

    <main class="auth-wrapper">
        <div class="auth-card">
            <h1 class="auth-title">Create an Account</h1>
            <p class="auth-subtitle">Join as a Collector to bid or as a Curator to post antiques.</p>

            <?php if (!empty($errors['general'])): ?>
                <div class="alert-error"><?= htmlspecialchars($errors['general']) ?></div>
            <?php endif; ?>

            <form action="<?= $entryPoint ?>?url=user/storeRegister" method="POST">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                        placeholder="Enter your full name"
                    >
                    <?php if (!empty($errors['name'])): ?>
                        <span class="field-error"><?= htmlspecialchars($errors['name']) ?></span>
                    <?php endif; ?>
                </div>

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
                        placeholder="At least 6 characters"
                    >
                    <?php if (!empty($errors['password'])): ?>
                        <span class="field-error"><?= htmlspecialchars($errors['password']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="<?= htmlspecialchars($old['phone'] ?? '') ?>"
                        placeholder="01xxxxxxxxx"
                    >
                    <?php if (!empty($errors['phone'])): ?>
                        <span class="field-error"><?= htmlspecialchars($errors['phone']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="city">City</label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="<?= htmlspecialchars($old['city'] ?? '') ?>"
                        placeholder="Cairo, Giza, Alexandria..."
                    >
                    <?php if (!empty($errors['city'])): ?>
                        <span class="field-error"><?= htmlspecialchars($errors['city']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="national_id">National ID</label>
                    <input
                        type="text"
                        id="national_id"
                        name="national_id"
                        value="<?= htmlspecialchars($old['national_id'] ?? '') ?>"
                        placeholder="Enter your national ID"
                    >
                    <?php if (!empty($errors['national_id'])): ?>
                        <span class="field-error"><?= htmlspecialchars($errors['national_id']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="type_user">Account Role</label>
                    <?php $selectedRole = $old['type_user'] ?? 'Collector'; ?>
                    <select id="type_user" name="type_user">
                        <option value="Collector" <?= $selectedRole === 'Collector' ? 'selected' : '' ?>>Collector (Buyer)</option>
                        <option value="Curator" <?= $selectedRole === 'Curator' ? 'selected' : '' ?>>Curator (Artist)</option>
                    </select>
                </div>

                <button type="submit" class="btn-submit">Register</button>
            </form>

            <p class="auth-footer">
                Already have an account? <a href="<?= $entryPoint ?>?url=user/login">Log in here</a>
            </p>
        </div>
    </main>
</body>
</html>