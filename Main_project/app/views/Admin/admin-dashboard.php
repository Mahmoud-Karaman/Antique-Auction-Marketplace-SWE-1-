<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | Antique Auction Marketplace</title>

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
                    <a href="<?= BASE_URL ?>index.php?url=admin/dashboard" class="block py-3 md:py-0 hover:text-gold transition-colors text-gold md:border-b-2 md:border-gold">Home</a>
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

        <!-- Stat cards: 1 per row on phone, 2 per row on tablet, 4 in one row on laptop -->
        <!-- MVC: Replace the numbers with counts from the Controller later -->
        <section class="flex flex-row flex-wrap lg:flex-nowrap gap-4 mb-6">
            <article class="flex flex-col justify-between gap-2 w-full sm:w-[calc(50%-0.5rem)] lg:w-auto lg:flex-1 bg-white border border-sand rounded-xl p-5">
                <h2 class="text-lg">Pending Curators:</h2>
                <p id="stat-curators" class="text-4xl font-bold">3</p>
                <p class="text-gray-700">Review requests</p>
            </article>
            <article class="flex flex-col justify-between gap-2 w-full sm:w-[calc(50%-0.5rem)] lg:w-auto lg:flex-1 bg-white border border-sand rounded-xl p-5">
                <h2 class="text-lg">Pending Items:</h2>
                <p id="stat-items" class="text-4xl font-bold">5</p>
                <p class="text-gray-700">Need approval</p>
            </article>
            <article class="flex flex-col justify-between gap-2 w-full sm:w-[calc(50%-0.5rem)] lg:w-auto lg:flex-1 bg-white border border-sand rounded-xl p-5">
                <h2 class="text-lg">Live Auctions:</h2>
                <p id="stat-live" class="text-4xl font-bold">24</p>
                <p class="text-gray-700">Currently on Wall</p>
            </article>
            <article class="flex flex-col justify-between gap-2 w-full sm:w-[calc(50%-0.5rem)] lg:w-auto lg:flex-1 bg-white border border-sand rounded-xl p-5">
                <h2 class="text-lg">Total Users:</h2>
                <p id="stat-users" class="text-4xl font-bold">142</p>
                <p class="text-gray-700">Active on platform</p>
            </article>
        </section>

        <!-- Tables: stacked on phone/tablet, side by side on laptop -->
        <section class="flex flex-col lg:flex-row gap-4">

            <!-- Latest Curator Requests -->
            <article class="flex flex-1 flex-col bg-white border border-sand rounded-xl overflow-hidden">
                <h2 class="text-xl font-bold p-5">Latest Curator Requests</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-sand">
                            <tr>
                                <th class="px-2 py-3 md:px-5 font-medium">Artist</th>
                                <th class="px-2 py-3 md:px-5 font-medium">Date</th>
                                <th class="px-2 py-3 md:px-5 font-medium">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- MVC: Loop dynamic curator requests from Controller here later -->
                            <tr class="border-t border-sand" data-type="curator" data-id="1">
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">Youssef Al-Khalidi</td>
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">18/11/2026</td>
                                <td class="px-2 py-3 md:px-5 md:py-4">
                                    <button type="button"
                                            class="review-btn px-3 py-2 text-sm md:text-base rounded-md bg-sand border border-gold hover:bg-gold transition-colors"
                                            data-name="Youssef Al-Khalidi">
                                        Quick Review
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-t border-sand" data-type="curator" data-id="2">
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">Mona Ahmed</td>
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">20/11/2026</td>
                                <td class="px-2 py-3 md:px-5 md:py-4">
                                    <button type="button"
                                            class="review-btn px-3 py-2 text-sm md:text-base rounded-md bg-sand border border-gold hover:bg-gold transition-colors"
                                            data-name="Mona Ahmed">
                                        Quick Review
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-t border-sand" data-type="curator" data-id="3">
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">Sameh Mohamed</td>
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">15/11/2026</td>
                                <td class="px-2 py-3 md:px-5 md:py-4">
                                    <button type="button"
                                            class="review-btn px-3 py-2 text-sm md:text-base rounded-md bg-sand border border-gold hover:bg-gold transition-colors"
                                            data-name="Sameh Mohamed">
                                        Quick Review
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </article>

            <!-- Latest Pending Items -->
            <article class="flex flex-1 flex-col bg-white border border-sand rounded-xl overflow-hidden">
                <div class="p-5">
                    <h2 class="text-xl font-bold">Latest Pending Items</h2>
                    <p class="text-gray-700">Moderate listings before publishing</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-sand">
                            <tr>
                                <th class="px-2 py-3 md:px-5 font-medium">Item</th>
                                <th class="px-2 py-3 md:px-5 font-medium">Artist</th>
                                <th class="px-2 py-3 md:px-5 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- MVC: Loop dynamic pending items from Controller here later -->
                            <tr class="border-t border-sand" data-type="item" data-id="1">
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">Antique Clay Vase</td>
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">Youssef Al-Khalidi</td>
                                <td class="px-2 py-3 md:px-5 md:py-4">
                                    <button type="button"
                                            class="review-btn px-3 py-1 text-sm md:text-base rounded-full bg-yellow-300 hover:bg-yellow-400 transition-colors"
                                            data-name="Antique Clay Vase">
                                        In Review
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-t border-sand" data-type="item" data-id="2">
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">Ancient Manuscript</td>
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">Mona Ahmed</td>
                                <td class="px-2 py-3 md:px-5 md:py-4">
                                    <button type="button"
                                            class="review-btn px-3 py-1 text-sm md:text-base rounded-full bg-yellow-300 hover:bg-yellow-400 transition-colors"
                                            data-name="Ancient Manuscript">
                                        In Review
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-t border-sand" data-type="item" data-id="3">
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">Ornamental Bronze Dish</td>
                                <td class="px-2 py-3 md:px-5 md:py-4 text-sm md:text-base">Sameh Mohamed</td>
                                <td class="px-2 py-3 md:px-5 md:py-4">
                                    <button type="button"
                                            class="review-btn px-3 py-1 text-sm md:text-base rounded-full bg-yellow-300 hover:bg-yellow-400 transition-colors"
                                            data-name="Ornamental Bronze Dish">
                                        In Review
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>
    </main>

    <!-- ===================== REVIEW MODAL ===================== -->
    <div id="reviewModal" class="hidden fixed inset-0 items-center justify-center bg-black/50 p-4 z-30" role="dialog" aria-modal="true">
        <div class="bg-white rounded-xl p-6 w-full max-w-sm">
            <h3 id="modalTitle" class="text-xl font-bold mb-1">Review</h3>
            <p id="modalName" class="text-gray-700 mb-5"></p>
            <div class="flex flex-row gap-3">
                <button id="approveBtn" type="button" class="flex-1 py-2 rounded-md bg-green-700 text-white hover:bg-green-800 transition-colors">Approve</button>
                <button id="rejectBtn"  type="button" class="flex-1 py-2 rounded-md bg-red-700 text-white hover:bg-red-800 transition-colors">Reject</button>
                <button id="cancelBtn"  type="button" class="flex-1 py-2 rounded-md bg-sand hover:bg-gold transition-colors">Cancel</button>
            </div>
        </div>
    </div>

    <script src="<?= BASE_URL ?>../app/views/Admin/js/navbar.js"></script>
    <script src="<?= BASE_URL ?>../app/views/Admin/js/admin-dashboard.js"></script>
</body>
</html>