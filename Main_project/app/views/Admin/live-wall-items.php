<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Live Wall Items | Antique Auction Marketplace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= BASE_URL ?>../app/views/Admin/js/tailwind-config.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<!--
    Responsive design is done with Tailwind's media-query classes (mobile-first):
    no prefix = phone, sm: >=640px, md: >=768px, lg: >=1024px
-->
<body class="font-sans bg-cream text-ink min-h-screen">

    <!-- ===================== NAVBAR ===================== -->
    <header class="relative bg-ink text-white">
        <nav class="flex flex-row items-center justify-between px-5 py-4">

            <!-- Logo -->
            <button id="menuBtn" type="button"
                    class="mr-3 flex md:hidden flex-col justify-center gap-1 p-2"
                    aria-label="Toggle menu" aria-expanded="false" aria-controls="navLinks">
                <span class="block w-6 h-0.5 bg-white"></span>
                <span class="block w-6 h-0.5 bg-white"></span>
                <span class="block w-6 h-0.5 bg-white"></span>
            </button>

            <a href="<?= BASE_URL ?>index.php?url=admin/dashboard" class="font-brand text-gold text-lg md:text-xl lg:text-2xl leading-tight">
                Antique Auction Marketplace
            </a>

            <!-- Main five items: full-height drawer from the left on phone/tablet, flex row from md up -->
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
                    <a href="<?= BASE_URL ?>index.php?url=admin/liveWallItems" class="block py-3 md:py-0 hover:text-gold transition-colors text-gold md:border-b-2 md:border-gold">Live Wall Items</a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>index.php?url=admin/allUsers" class="block py-3 md:py-0 hover:text-gold transition-colors text-white">All Users</a>
                </li>
            </ul>

            <!-- Auth buttons -->
            <div class="flex flex-row items-center gap-2 md:gap-3">
                <a href="<?= BASE_URL ?>index.php?url=auth/login"
                   class="px-3 py-1.5 text-sm md:px-4 md:py-2 md:text-base rounded-md border border-gold text-gold hover:bg-gold hover:text-ink transition-colors">
                    Login
                </a>
                <a href="<?= BASE_URL ?>index.php?url=auth/logout"
                   class="px-3 py-1.5 text-sm md:px-4 md:py-2 md:text-base rounded-md bg-red-700 text-white hover:bg-red-800 transition-colors">
                    Logout
                </a>

            </div>
        </nav>
    </header>

    <!-- Dark backdrop behind the drawer (phone/tablet only) -->
    <div id="overlay" class="hidden fixed inset-0 bg-black/50 z-30 md:hidden"></div>

    <!-- ===================== MAIN ===================== -->
    <main class="px-5 py-6">

        <!-- Search -->
        <section class="mb-4">
            <input id="searchInput" type="search" placeholder="Search items..."
                   class="w-full sm:w-72 px-3 py-2 text-sm bg-white border border-sand rounded-md focus:outline-none focus:border-gold">
        </section>

        <!-- Live items table -->
        <section class="bg-white border border-sand rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-sand">
                        <tr>
                            <th class="px-3 py-3 md:px-5 font-medium">Item</th>
                            <th class="px-3 py-3 md:px-5 font-medium">Curator Name</th>
                            <th class="px-3 py-3 md:px-5 font-medium">Initial Price</th>
                            <th class="px-3 py-3 md:px-5 font-medium">Auction Period</th>
                            <th class="px-3 py-3 md:px-5 font-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <?php
                                $startDate = date('d/m/Y', strtotime($item['AuctionStartTime']));
                                $endDate = date('d/m/Y', strtotime($item['AuctionEndTime']));
                                $searchText = strtolower(
                                    $item['Title'] . ' ' .
                                    $item['CuratorName'] . ' ' .
                                    number_format((float) $item['InitialPrice']) . ' ' .
                                    $startDate . ' ' .
                                    $endDate
                                );
                            ?>
                            <tr class="item-row border-t border-sand text-sm md:text-base"
                                data-id="<?= htmlspecialchars($item['ItemId'], ENT_QUOTES, 'UTF-8') ?>"
                                data-title="<?= htmlspecialchars($item['Title'], ENT_QUOTES, 'UTF-8') ?>"
                                data-search="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8') ?>">
                                <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">
                                    <?= htmlspecialchars($item['Title'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">
                                    <?= htmlspecialchars($item['CuratorName'], ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td class="px-3 py-3 md:px-5 md:py-4">
                                    $<?= number_format((float) $item['InitialPrice']) ?>
                                </td>
                                <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">
                                    <?= $startDate ?> – <?= $endDate ?>
                                </td>
                                <td class="px-3 py-3 md:px-5 md:py-4">
                                    <button type="button" onclick="removeItem(this)"
                                            data-endpoint="<?= BASE_URL ?>index.php?url=admin/removeItem"
                                            class="remove-btn px-3 py-2 text-sm md:text-base whitespace-nowrap rounded-md border border-red-700 text-red-700 hover:bg-red-50 transition-colors">
                                        Remove from Wall
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <!-- Shown by JS when nothing matches the search / all removed -->
                        <tr id="emptyRow" class="<?= empty($items) ? '' : 'hidden' ?> border-t border-sand">
                            <td colspan="5" class="px-5 py-6 text-center text-gray-600">No items found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="<?= BASE_URL ?>../app/views/Admin/js/navbar.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= BASE_URL ?>../app/views/Admin/js/live-wall-items.js?v=2"></script>
</body>
</html>