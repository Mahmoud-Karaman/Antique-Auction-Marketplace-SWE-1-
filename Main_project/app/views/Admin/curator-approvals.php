<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Curator Approvals | Antique Auction Marketplace</title>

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
                    <a href="<?= BASE_URL ?>index.php?url=admin/curatorApprovals" class="block py-3 md:py-0 hover:text-gold transition-colors text-gold md:border-b-2 md:border-gold">Curator Approvals</a>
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

        <!-- Tabs + search -->
        <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">

            <div class="flex flex-row gap-5 border-b border-sand">
                <button type="button" data-tab="pending"  class="tab-btn pb-2 border-b-2 border-ink font-bold">
                    Pending (<span id="count-pending">0</span>)
                </button>
                <button type="button" data-tab="approved" class="tab-btn pb-2 border-b-2 border-transparent text-gray-600">
                    Approved (<span id="count-approved">0</span>)
                </button>
                <button type="button" data-tab="rejected" class="tab-btn pb-2 border-b-2 border-transparent text-gray-600">
                    Rejected (<span id="count-rejected">0</span>)
                </button>
            </div>

            <input id="searchInput" type="search" placeholder="Search curators"
                   class="w-full sm:w-56 px-3 py-2 text-sm bg-white border border-sand rounded-md focus:outline-none focus:border-gold">
        </section>

        <!-- Curators table -->
        <section class="bg-white border border-sand rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-sand">
                        <tr>
                            <th class="px-3 py-3 md:px-5 font-medium">Artist</th>
                            <th class="px-3 py-3 md:px-5 font-medium">Contact Info</th>
                            <th class="px-3 py-3 md:px-5 font-medium">City</th>
                            <th class="px-3 py-3 md:px-5 font-medium">National ID</th>
                            <th class="px-3 py-3 md:px-5 font-medium">Status</th>
                            <th class="px-3 py-3 md:px-5 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- MVC: Loop dynamic curators from Controller here later (first 3 for now) -->
                        <tr class="curator-row border-t border-sand text-sm md:text-base"
                            data-id="1" data-status="pending"
                            data-search="youssef al-khalidi youssef@mail.com +20 100 000 0001 cairo nid-846200">
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">Youssef Al-Khalidi</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">
                                youssef@mail.com<br>
                                <span class="text-gray-600">+20 100 000 0001</span>
                            </td>
                            <td class="px-3 py-3 md:px-5 md:py-4">Cairo</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">NID-846200</td>
                            <td class="px-3 py-3 md:px-5 md:py-4">
                                <span class="status-badge px-3 py-1 rounded-full bg-yellow-300">Pending</span>
                            </td>
                            <td class="px-3 py-3 md:px-5 md:py-4">
                                <div class="actions flex flex-col gap-1 w-24">
                                    <button type="button" data-action="approved" class="action-btn py-1 rounded-md bg-green-700 text-white hover:bg-green-800 transition-colors">Approve</button>
                                    <button type="button" data-action="rejected" class="action-btn py-1 rounded-md border border-red-700 text-red-700 hover:bg-red-50 transition-colors">Reject</button>
                                </div>
                            </td>
                        </tr>
                        <tr class="curator-row border-t border-sand text-sm md:text-base"
                            data-id="2" data-status="pending"
                            data-search="mona ahmed mona@mail.com +20 100 000 0002 alexandria nid-842010">
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">Mona Ahmed</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">
                                mona@mail.com<br>
                                <span class="text-gray-600">+20 100 000 0002</span>
                            </td>
                            <td class="px-3 py-3 md:px-5 md:py-4">Alexandria</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">NID-842010</td>
                            <td class="px-3 py-3 md:px-5 md:py-4">
                                <span class="status-badge px-3 py-1 rounded-full bg-yellow-300">Pending</span>
                            </td>
                            <td class="px-3 py-3 md:px-5 md:py-4">
                                <div class="actions flex flex-col gap-1 w-24">
                                    <button type="button" data-action="approved" class="action-btn py-1 rounded-md bg-green-700 text-white hover:bg-green-800 transition-colors">Approve</button>
                                    <button type="button" data-action="rejected" class="action-btn py-1 rounded-md border border-red-700 text-red-700 hover:bg-red-50 transition-colors">Reject</button>
                                </div>
                            </td>
                        </tr>
                        <tr class="curator-row border-t border-sand text-sm md:text-base"
                            data-id="3" data-status="pending"
                            data-search="sameh mohamed sameh@mail.com +20 100 000 0003 giza nid-840210">
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">Sameh Mohamed</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">
                                sameh@mail.com<br>
                                <span class="text-gray-600">+20 100 000 0003</span>
                            </td>
                            <td class="px-3 py-3 md:px-5 md:py-4">Giza</td>
                            <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">NID-840210</td>
                            <td class="px-3 py-3 md:px-5 md:py-4">
                                <span class="status-badge px-3 py-1 rounded-full bg-yellow-300">Pending</span>
                            </td>
                            <td class="px-3 py-3 md:px-5 md:py-4">
                                <div class="actions flex flex-col gap-1 w-24">
                                    <button type="button" data-action="approved" class="action-btn py-1 rounded-md bg-green-700 text-white hover:bg-green-800 transition-colors">Approve</button>
                                    <button type="button" data-action="rejected" class="action-btn py-1 rounded-md border border-red-700 text-red-700 hover:bg-red-50 transition-colors">Reject</button>
                                </div>
                            </td>
                        </tr>

                        <!-- Shown by JS when nothing matches the tab/search -->
                        <tr id="emptyRow" class="hidden border-t border-sand">
                            <td colspan="6" class="px-5 py-6 text-center text-gray-600">No curators found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="<?= BASE_URL ?>../app/views/Admin/js/navbar.js"></script>
    <script src="<?= BASE_URL ?>../app/views/Admin/js/curator-approvals.js"></script>
</body>
</html>