<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pending Items | Antique Auction Marketplace</title>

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
                    <a href="<?= BASE_URL ?>index.php?url=admin/pendingItems" class="block py-3 md:py-0 hover:text-gold transition-colors text-gold md:border-b-2 md:border-gold">Pending Items</a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>index.php?url=admin/liveWallItems" class="block py-3 md:py-0 hover:text-gold transition-colors text-white">Live Wall Items</a>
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

        <!-- Item cards: 1 per row on phone, 2 on tablet, 3 on laptop -->
        <section id="itemsList" class="flex flex-row flex-wrap gap-4">
            <?php foreach ($items as $item): ?>
                <article class="item-card flex flex-col gap-3 w-full sm:w-[calc(50%-0.5rem)] lg:w-[calc(33.333%-0.75rem)] bg-white border border-sand rounded-xl p-4"
                         data-id="<?= htmlspecialchars($item['ItemId'], ENT_QUOTES, 'UTF-8') ?>">

                    <div class="relative h-48 md:h-56 rounded-lg overflow-hidden bg-sand">
                        <?php if (!empty($item['Image'])): ?>
                            <img src="<?= BASE_URL ?>uploads/items/<?= htmlspecialchars($item['Image'], ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($item['Title'], ENT_QUOTES, 'UTF-8') ?>"
                                 class="w-full h-full object-cover">
                        <?php endif; ?>
                        <span class="absolute bottom-0 left-0 px-3 py-1 bg-yellow-300 font-bold uppercase text-sm md:text-base rounded-tr-lg">
                            <?= htmlspecialchars($item['Category'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>

                    <div class="flex flex-col gap-1">
                        <h2 class="text-lg md:text-xl font-bold">
                            <?= htmlspecialchars($item['Title'], ENT_QUOTES, 'UTF-8') ?>
                        </h2>
                        <p>By <?= htmlspecialchars($item['CuratorName'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p>Initial Price: $<?= number_format((float) $item['InitialPrice']) ?></p>
                        <p>
                            Start/End:
                            <?= date('d/m/Y', strtotime($item['AuctionStartTime'])) ?>
                            – <?= date('d/m/Y', strtotime($item['AuctionEndTime'])) ?>
                        </p>
                    </div>

                    <div class="flex flex-row gap-3 mt-auto pt-2">
                        <button type="button" onclick="approveItem(this)"
                                data-endpoint="<?= BASE_URL ?>index.php?url=admin/approveItem"
                                class="action-btn flex-1 py-2 rounded-md bg-green-700 text-white font-medium hover:bg-green-800 transition-colors">
                            Approve &amp; Publish
                        </button>
                        <button type="button" onclick="rejectItem(this)"
                                data-endpoint="<?= BASE_URL ?>index.php?url=admin/rejectItem"
                                class="action-btn flex-1 py-2 rounded-md border border-red-700 text-red-700 font-medium hover:bg-red-50 transition-colors">
                            Reject
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <!-- Shown by JS when every card has been handled -->
        <p id="emptyMsg" class="<?= empty($items) ? '' : 'hidden' ?> text-center text-gray-600 py-10">No pending items.</p>
    </main>

    <script src="<?= BASE_URL ?>../app/views/Admin/js/navbar.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= BASE_URL ?>../app/views/Admin/js/pending-items.js?v=3"></script>
</body>
</html>