<?php
$pageTitle = 'My Items';
$active = 'items';
require __DIR__ . '/partials/header.php';
?>

<section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
    <form method="get" action="<?= BASE_URL ?>index.php" class="flex flex-row gap-2 w-full sm:w-auto">
        <input type="hidden" name="url" value="curator/myItems">
        <input type="search" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search by title"
               class="w-full sm:w-64 px-3 py-2 text-sm bg-white border border-sand rounded-md focus:outline-none focus:border-gold">
        <button type="submit" class="px-4 py-2 rounded-md border border-gold text-gold hover:bg-gold hover:text-ink transition-colors">
            Search
        </button>
    </form>

    <a href="<?= BASE_URL ?>index.php?url=curator/create"
       class="text-center px-4 py-2 rounded-md bg-ink text-white hover:bg-black transition-colors">
        Add New Item
    </a>
</section>

<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <?php foreach ($items as $item): ?>
        <?php $ended = strtotime($item['AuctionEndTime']) <= time(); ?>
        <article class="flex flex-col gap-3 bg-white border border-sand rounded-xl p-4">

            <div class="relative h-48 md:h-56 rounded-lg overflow-hidden bg-sand">
                <?php if (!empty($item['Image'])): ?>
                    <img src="<?= BASE_URL ?>uploads/items/<?= htmlspecialchars($item['Image']) ?>"
                         alt="<?= htmlspecialchars($item['Title']) ?>" class="w-full h-full object-cover">
                <?php endif; ?>
                <span class="absolute bottom-0 left-0 px-3 py-1 bg-yellow-300 font-bold uppercase text-sm md:text-base rounded-tr-lg">
                    <?= htmlspecialchars($item['Category']) ?>
                </span>
            </div>

            <div class="flex flex-col gap-1">
                <div class="flex flex-row items-start justify-between gap-2">
                    <h2 class="text-lg md:text-xl font-bold"><?= htmlspecialchars($item['Title']) ?></h2>
                    <span class="px-3 py-1 rounded-full text-sm <?= statusClass($item['Status']) ?>">
                        <?= htmlspecialchars($item['Status']) ?>
                    </span>
                </div>
                <p>Initial Price: $<?= number_format($item['InitialPrice']) ?></p>
                <p>Start: <?= showDate($item['AuctionStartTime']) ?></p>
                <p>End: <?= showDate($item['AuctionEndTime']) ?></p>
                <p>Bids: <?= (int) $item['BidCount'] ?></p>
            </div>

            <div class="flex flex-row flex-wrap gap-2 mt-auto pt-2">
                <?php if ($item['BidCount'] == 0): ?>
                    <a href="<?= BASE_URL ?>index.php?url=curator/edit/<?= $item['ItemId'] ?>"
                       class="flex-1 text-center py-2 px-3 rounded-md border border-ink hover:bg-sand transition-colors">
                        Edit
                    </a>
                <?php endif; ?>

                <?php if (!$ended): ?>
                    <a href="<?= BASE_URL ?>index.php?url=curator/extend/<?= $item['ItemId'] ?>"
                       class="flex-1 text-center py-2 px-3 rounded-md border border-gold text-gold hover:bg-gold hover:text-ink transition-colors">
                        Extend
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>index.php?url=curator/winner/<?= $item['ItemId'] ?>"
                       class="flex-1 text-center py-2 px-3 rounded-md bg-green-700 text-white hover:bg-green-800 transition-colors">
                        Winner
                    </a>
                <?php endif; ?>

                <?php if ($item['BidCount'] == 0): ?>
                    <form method="post" action="<?= BASE_URL ?>index.php?url=curator/delete/<?= $item['ItemId'] ?>"
                          onsubmit="return confirm('Delete this item?')" class="flex-1">
                        <button type="submit"
                                class="w-full py-2 px-3 rounded-md border border-red-700 text-red-700 hover:bg-red-50 transition-colors">
                            Delete
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<?php if (empty($items)): ?>
    <p class="text-center text-gray-600 py-10">No items found.</p>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>
