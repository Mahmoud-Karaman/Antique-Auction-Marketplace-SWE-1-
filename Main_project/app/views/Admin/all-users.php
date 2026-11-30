<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Users | Antique Auction Marketplace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= BASE_URL ?>../app/views/Admin/js/tailwind-config.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>


<body class="font-sans bg-cream text-ink min-h-screen">

    <header class="relative bg-ink text-white">
        <nav class="flex flex-row items-center justify-between px-5 py-4">

            <a href="<?= BASE_URL ?>index.php?url=admin/dashboard" class="font-brand text-gold text-lg md:text-xl lg:text-2xl leading-tight">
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
                <li>
                    <a href="<?= BASE_URL ?>index.php?url=admin/dashboard" class="block py-3 md:py-0 hover:text-gold transition-colors text-white">Home</a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>index.php?url=admin/curatorApprovals" class="block py-3 md:py-0 hover:text-gold transition-colors text-white">Curator Approvals</a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>index.php?url=admin/pendingItems" class="block py-3 md:py-0 hover:text-gold transition-colors text-white">Pending Items</a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>index.php?url=admin/liveWallItems" class="block py-3 md:py-0 hover:text-gold transition-colors text-white">Live Wall Items</a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>index.php?url=admin/allUsers" class="block py-3 md:py-0 hover:text-gold transition-colors text-gold md:border-b-2 md:border-gold">All Users</a>
                </li>
            </ul>

            <div class="flex flex-row items-center gap-2 md:gap-3">
                <a href="<?= BASE_URL ?>index.php?url=auth/login"
                   class="px-3 py-1.5 text-sm md:px-4 md:py-2 md:text-base rounded-md border border-gold text-gold hover:bg-gold hover:text-ink transition-colors">
                    Login
                </a>
                <a href="<?= BASE_URL ?>index.php?url=auth/logout"
                   class="px-3 py-1.5 text-sm md:px-4 md:py-2 md:text-base rounded-md bg-red-700 text-white hover:bg-red-800 transition-colors">
                    Logout
                </a>

                <button id="menuBtn" type="button"
                        class="flex md:hidden flex-col justify-center gap-1 p-2"
                        aria-label="Toggle menu" aria-expanded="false" aria-controls="navLinks">
                    <span class="block w-6 h-0.5 bg-white"></span>
                    <span class="block w-6 h-0.5 bg-white"></span>
                    <span class="block w-6 h-0.5 bg-white"></span>
                </button>
            </div>
        </nav>
    </header>

    <div id="overlay" class="hidden fixed inset-0 bg-black/50 z-30 md:hidden"></div>

    <main class="px-5 py-6">

        <!-- Search -->
        <section class="flex flex-row sm:justify-end mb-4">
            <input id="searchInput" type="search" placeholder="Search users"
                   class="w-full sm:w-56 px-3 py-2 text-sm bg-white border border-sand rounded-md focus:outline-none focus:border-gold">
        </section>

        <section class="bg-white border border-sand rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-sand">
                        <tr>
                            <th class="px-3 py-3 md:px-5 font-medium">Name</th>
                            <th class="px-3 py-3 md:px-5 font-medium">Contact Info</th>
                            <th class="px-3 py-3 md:px-5 font-medium">City</th>
                            <th class="px-3 py-3 md:px-5 font-medium">National ID</th>
                        </tr>
                    </thead>
                    <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                        <?php
                            $searchText = strtolower(
                                $user['Name'] . ' ' .
                                $user['Email'] . ' ' .
                                $user['Phone'] . ' ' .
                                $user['City'] . ' ' .
                                $user['NationalId']
                            );
                        ?>
                        <tr class="user-row border-t border-sand text-sm md:text-base"
                            data-search="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8') ?>">
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">
                                <?= htmlspecialchars($user['Name'], ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">
                                <?= htmlspecialchars($user['Email'], ENT_QUOTES, 'UTF-8') ?><br>
                                <span class="text-gray-600">
                                    <?= htmlspecialchars($user['Phone'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td class="px-3 py-3 md:px-5 md:py-4">
                                <?= htmlspecialchars($user['City'], ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">
                                <?= htmlspecialchars($user['NationalId'], ENT_QUOTES, 'UTF-8') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>

                <tr id="emptyRow" class="<?= empty($users) ? '' : 'hidden' ?> border-t border-sand">
                    <td colspan="4" class="px-5 py-6 text-center text-gray-600">No users found.</td>
                </tr>
            </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="<?= BASE_URL ?>../app/views/Admin/js/navbar.js"></script>
    <script src="<?= BASE_URL ?>../app/views/Admin/js/all-users.js"></script>
</body>
</html>