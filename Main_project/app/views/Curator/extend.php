<?php
$pageTitle = 'Extend Auction';
$active = 'items';
require __DIR__ . '/partials/header.php';
?>

<section class="max-w-xl mx-auto bg-white border border-sand rounded-xl p-5 md:p-6">
    <h1 class="text-xl md:text-2xl font-bold mb-1">Extend Auction Time</h1>
    <p class="text-gray-600 mb-4"><?= htmlspecialchars($item['Title']) ?></p>

    <p class="mb-4">Current end time: <span class="font-bold"><?= showDate($item['AuctionEndTime']) ?></span></p>

    <?php if ($error != ''): ?>
        <p class="mb-4 px-4 py-3 rounded-md bg-red-100 text-red-800"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= BASE_URL ?>index.php?url=curator/extend/<?= $item['ItemId'] ?>" class="flex flex-col gap-4">
        <div class="flex flex-col gap-1">
            <label for="end" class="font-medium">New end time</label>
            <input id="end" name="end" type="datetime-local" required
                   class="w-full px-3 py-2 bg-white border border-sand rounded-md focus:outline-none focus:border-gold">
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <button type="submit" class="flex-1 py-2 rounded-md bg-ink text-white hover:bg-black transition-colors">
                Save
            </button>
            <a href="<?= BASE_URL ?>index.php?url=curator/myItems"
               class="flex-1 text-center py-2 rounded-md border border-ink hover:bg-sand transition-colors">
                Cancel
            </a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
