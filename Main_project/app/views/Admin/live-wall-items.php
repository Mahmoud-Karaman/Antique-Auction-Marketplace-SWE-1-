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

            <!-- Auth buttons + hamburger -->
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
                        <!-- MVC: Loop dynamic live wall items from Controller here later (first 3 for now) -->
                        <tr class="item-row border-t border-sand text-sm md:text-base"
                            data-id="1" data-title="Imperial Persian Rug"
                            data-search="imperial persian rug sameh al-kahf $1,800 28/11/2026 05/12/2026">
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">Imperial Persian Rug</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">Sameh Al-Kahf</td>
                            <td class="px-3 py-3 md:px-5 md:py-4">$1,800</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">28/11/2026 – 05/12/2026</td>
                            <td class="px-3 py-3 md:px-5 md:py-4">
                                <button type="button"
                                        class="remove-btn px-3 py-2 text-sm md:text-base whitespace-nowrap rounded-md border border-red-700 text-red-700 hover:bg-red-50 transition-colors">
                                    Remove from Wall
                                </button>
                            </td>
                        </tr>
                        <tr class="item-row border-t border-sand text-sm md:text-base"
                            data-id="2" data-title="Bronze Incense Burner"
                            data-search="bronze incense burner mona ahmed $1,800 28/11/2026 05/12/2026">
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">Bronze Incense Burner</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">Mona Ahmed</td>
                            <td class="px-3 py-3 md:px-5 md:py-4">$1,800</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">28/11/2026 – 05/12/2026</td>
                            <td class="px-3 py-3 md:px-5 md:py-4">
                                <button type="button"
                                        class="remove-btn px-3 py-2 text-sm md:text-base whitespace-nowrap rounded-md border border-red-700 text-red-700 hover:bg-red-50 transition-colors">
                                    Remove from Wall
                                </button>
                            </td>
                        </tr>
                        <tr class="item-row border-t border-sand text-sm md:text-base"
                            data-id="3" data-title="Antique Clay Vase"
                            data-search="antique clay vase youssef al-khalidi $1,200 28/11/2026 05/12/2026">
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">Antique Clay Vase</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">Youssef Al-Khalidi</td>
                            <td class="px-3 py-3 md:px-5 md:py-4">$1,200</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">28/11/2026 – 05/12/2026</td>
                            <td class="px-3 py-3 md:px-5 md:py-4">
                                <button type="button"
                                        class="remove-btn px-3 py-2 text-sm md:text-base whitespace-nowrap rounded-md border border-red-700 text-red-700 hover:bg-red-50 transition-colors">
                                    Remove from Wall
                                </button>
                            </td>
                        </tr>

                        <!-- Shown by JS when nothing matches the search / all removed -->
                        <tr id="emptyRow" class="hidden border-t border-sand">
                            <td colspan="5" class="px-5 py-6 text-center text-gray-600">No items found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="<?= BASE_URL ?>../app/views/Admin/js/navbar.js"></script>
    <script src="<?= BASE_URL ?>../app/views/Admin/js/live-wall-items.js"></script>
</body>
</html>