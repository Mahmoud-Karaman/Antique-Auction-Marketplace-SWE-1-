<?php
if (!function_exists('statusClass')) {
    function statusClass($status)
    {
        if ($status == 'Active') {
            return 'bg-green-700 text-white';
        }
        if ($status == 'Rejected') {
            return 'bg-red-700 text-white';
        }
        if ($status == 'Sold') {
            return 'bg-ink text-white';
        }
        return 'bg-yellow-300';
    }
}

if (!function_exists('showDate')) {
    function showDate($value)
    {
        $time = strtotime($value);
        return $time ? date('d/m/Y H:i', $time) : '-';
    }
}

$links = [
    'dashboard' => ['Dashboard', 'curator/dashboard'],
    'items' => ['My Items', 'curator/myItems'],
    'add' => ['Add Item', 'curator/create'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?> | Antique Auction Marketplace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= BASE_URL ?>../app/views/Curator/js/tailwind-config.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<body class="font-sans bg-cream text-ink min-h-screen">

    <header class="relative bg-ink text-white">
        <nav class="flex flex-row items-center justify-between px-5 py-4">

            <button id="menuBtn" type="button"
                    class="mr-3 flex md:hidden flex-col justify-center gap-1 p-2"
                    aria-label="Toggle menu" aria-expanded="false" aria-controls="navLinks">
                <span class="block w-6 h-0.5 bg-white"></span>
                <span class="block w-6 h-0.5 bg-white"></span>
                <span class="block w-6 h-0.5 bg-white"></span>
            </button>

            <a href="<?= BASE_URL ?>index.php?url=curator/dashboard" class="font-brand text-gold text-lg md:text-xl lg:text-2xl leading-tight">
                Antique Auction Marketplace
            </a>

            <ul id="navLinks"
                class="fixed inset-y-0 left-0 z-40 w-64 h-screen -translate-x-full transition-transform duration-300
                       flex flex-col bg-ink px-5 pt-16 gap-0
                       md:static md:z-auto md:w-auto md:h-auto md:translate-x-0 md:flex-row md:items-center
                       md:bg-transparent md:p-0 md:gap-4 lg:gap-6">
                <li class="md:hidden">
                    <button id="closeBtn" type="button" class="absolute top-4 right-4 text-3xl leading-none" aria-label="Close menu">&times;</button>
                </li>
                <?php foreach ($links as $key => $link): ?>
                    <li>
                        <a href="<?= BASE_URL ?>index.php?url=<?= $link[1] ?>"
                           class="block py-3 md:py-0 hover:text-gold transition-colors <?= $active == $key ? 'text-gold md:border-b-2 md:border-gold' : 'text-white' ?>">
                            <?= $link[0] ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="flex flex-row items-center gap-2 md:gap-3">
                <?php if (!$previewMode): ?>
                    <a href="<?= BASE_URL ?>index.php?url=auth/logout"
                       class="px-3 py-1.5 text-sm md:px-4 md:py-2 md:text-base rounded-md bg-red-700 text-white hover:bg-red-800 transition-colors">
                        Logout
                    </a>
                <?php endif; ?>

            </div>
        </nav>
    </header>

    <div id="overlay" class="hidden fixed inset-0 bg-black/50 z-30 md:hidden"></div>

    <main class="px-5 py-6">

        <?php if ($previewMode): ?>
            <div class="mb-4 px-4 py-3 rounded-md bg-sand text-ink">
                Read-only curator preview. No account data or editing actions are available.
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash'])): ?>
            <div class="mb-4 px-4 py-3 rounded-md <?= $_SESSION['flash']['type'] == 'error' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' ?>">
                <?= htmlspecialchars($_SESSION['flash']['text']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>
