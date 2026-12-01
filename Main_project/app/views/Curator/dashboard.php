<?php
$pageTitle = 'Dashboard';
$active = 'dashboard';
require __DIR__ . '/partials/header.php';
?>

<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border border-sand rounded-xl p-5">
        <h2 class="text-lg">My Items:</h2>
        <p class="text-4xl font-bold py-2"><?= $total ?></p>
        <p class="text-gray-600">All your listings</p>
    </div>
    <div class="bg-white border border-sand rounded-xl p-5">
        <h2 class="text-lg">Pending Approval:</h2>
        <p class="text-4xl font-bold py-2"><?= $pending ?></p>
        <p class="text-gray-600">Waiting for the admin</p>
    </div>
    <div class="bg-white border border-sand rounded-xl p-5">
        <h2 class="text-lg">Live Auctions:</h2>
        <p class="text-4xl font-bold py-2"><?= $live ?></p>
        <p class="text-gray-600">Open for bidding</p>
    </div>
    <div class="bg-white border border-sand rounded-xl p-5">
        <h2 class="text-lg">Ended Auctions:</h2>
        <p class="text-4xl font-bold py-2"><?= $ended ?></p>
        <p class="text-gray-600">Winners are ready</p>
    </div>
</section>

<section class="bg-white border border-sand rounded-xl overflow-hidden">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-5">
        <h2 class="text-lg md:text-xl font-bold">Latest Items</h2>
        <a href="<?= BASE_URL ?>index.php?url=curator/create"
           class="text-center px-4 py-2 rounded-md bg-ink text-white hover:bg-black transition-colors">
            Add New Item
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-sand">
                <tr>
                    <th class="px-3 py-3 md:px-5 font-medium">Item</th>
                    <th class="px-3 py-3 md:px-5 font-medium">Category</th>
                    <th class="px-3 py-3 md:px-5 font-medium">Status</th>
                    <th class="px-3 py-3 md:px-5 font-medium">Ends</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latest as $item): ?>
                    <tr class="border-t border-sand text-sm md:text-base">
                        <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap"><?= htmlspecialchars($item['Title']) ?></td>
                        <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap"><?= htmlspecialchars($item['Category']) ?></td>
                        <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full <?= statusClass($item['Status']) ?>"><?= htmlspecialchars($item['Status']) ?></span>
                        </td>
                        <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap"><?= showDate($item['AuctionEndTime']) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($latest)): ?>
                    <tr class="border-t border-sand">
                        <td colspan="4" class="px-5 py-6 text-center text-gray-600">You have no items yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="p-5 border-t border-sand">
        <a href="<?= BASE_URL ?>index.php?url=curator/myItems" class="text-gold hover:underline">View all my items</a>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
