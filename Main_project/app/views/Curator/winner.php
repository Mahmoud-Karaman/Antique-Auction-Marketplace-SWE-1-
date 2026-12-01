<?php
$pageTitle = 'Winning Bidder';
$active = 'items';
require __DIR__ . '/partials/header.php';
?>

<section class="max-w-3xl mx-auto flex flex-col gap-4">

    <div class="bg-white border border-sand rounded-xl p-5 md:p-6">
        <h1 class="text-xl md:text-2xl font-bold mb-1"><?= htmlspecialchars($item['Title']) ?></h1>
        <p class="text-gray-600">Auction ends: <?= showDate($item['AuctionEndTime']) ?></p>
    </div>

    <?php if (!$ended): ?>
        <p class="px-4 py-3 rounded-md bg-yellow-100 text-yellow-900">
            This auction has not ended yet. The winning bidder will be available after <?= showDate($item['AuctionEndTime']) ?>.
        </p>
    <?php elseif (!$winner): ?>
        <p class="px-4 py-3 rounded-md bg-sand">This auction ended without any bids.</p>
    <?php else: ?>
        <div class="bg-white border border-sand rounded-xl p-5 md:p-6">
            <h2 class="text-lg md:text-xl font-bold mb-3">Winning Bidder</h2>
            <div class="flex flex-col gap-1">
                <p>Name: <?= htmlspecialchars($winner['Name']) ?></p>
                <p>Email: <?= htmlspecialchars($winner['Email']) ?></p>
                <p>Phone: <?= htmlspecialchars($winner['Phone']) ?></p>
                <p>City: <?= htmlspecialchars($winner['City']) ?></p>
                <p>Winning bid: <span class="font-bold">$<?= number_format($winner['Amount']) ?></span></p>
                <p>Bid time: <?= showDate($winner['TimeTamp']) ?></p>
            </div>
        </div>

        <div class="bg-white border border-sand rounded-xl overflow-hidden">
            <h2 class="text-lg md:text-xl font-bold p-5">All Bids</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-sand">
                        <tr>
                            <th class="px-3 py-3 md:px-5 font-medium">Collector</th>
                            <th class="px-3 py-3 md:px-5 font-medium">Amount</th>
                            <th class="px-3 py-3 md:px-5 font-medium">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bids as $bid): ?>
                            <tr class="border-t border-sand text-sm md:text-base">
                                <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap"><?= htmlspecialchars($bid['Name']) ?></td>
                                <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap">$<?= number_format($bid['Amount']) ?></td>
                                <td class="px-3 py-3 md:px-5 md:py-4 whitespace-nowrap"><?= showDate($bid['TimeTamp']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <a href="<?= BASE_URL ?>index.php?url=curator/myItems" class="text-gold hover:underline">Back to my items</a>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
