<?php
$categories = ['POTTERY', 'MANUSCRIPT', 'JEWELRY', 'FURNITURE', 'COINS'];

$feedback         = $feedback ?? null;
$selectedCategory = $selectedCategory ?? ($_GET['category'] ?? '');
$selectedTag      = $selectedTag ?? ($_GET['tag'] ?? '');
$items            = $items ?? [];
$currentUser      = $currentUser ?? ($_SESSION['user'] ?? null);
$isCollector      = $currentUser && (($currentUser['role'] ?? '') === 'Collector');
$entry            = BASE_URL . 'index.php';
$activeCategory   = $selectedCategory;

function resolveItemImageUrl(?string $imagePath): ?string
{
    $imagePath = trim((string)$imagePath);
    if ($imagePath === '') {
        return null;
    }

    if (preg_match('#^https?://#i', $imagePath)) {
        return $imagePath;
    }

    $cleanPath = ltrim(str_replace('\\', '/', $imagePath), '/');
    $fileName  = basename($cleanPath);

    // الصور بترفعها الـ Curator في public/uploads/items
    $dirs = [
        ['disk' => __DIR__ . '/../../../public/uploads/items',  'url' => BASE_URL . 'uploads/items'],
        ['disk' => __DIR__ . '/../../../public/images',         'url' => BASE_URL . 'images'],
        ['disk' => __DIR__ . '/../../../public/assets/images',  'url' => BASE_URL . 'assets/images'],
    ];

    foreach ($dirs as $dir) {
        if (is_dir($dir['disk'])) {
            $candidates = [$fileName];
            if (!str_contains($fileName, '.')) {
                $candidates[] = $fileName . '.webp';
                $candidates[] = $fileName . '.jpg';
                $candidates[] = $fileName . '.jpeg';
                $candidates[] = $fileName . '.png';
            }

            foreach ($candidates as $candidate) {
                if (is_file($dir['disk'] . '/' . $candidate)) {
                    return $dir['url'] . '/' . $candidate;
                }
            }
        }
    }

    return null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home | Antique Auction Marketplace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style><?php include __DIR__ . '/collector-style.css'; ?></style>
</head>
<body>

<?php include __DIR__ . '/partials-navbar.php'; ?>

<main class="container">
    <?php if ($feedback): ?>
        <div class="alert <?= $feedback['success'] ? 'alert-success' : 'alert-error' ?>">
            <?= htmlspecialchars($feedback['message']) ?>
        </div>
    <?php endif; ?>

    <form class="filter-box" method="GET" action="<?= $entry ?>">
        <input type="hidden" name="url" value="home/index">
        <div class="filter-group">
            <label for="category">Filter by Category</label>
            <select name="category" id="category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat) ?>" <?= ($selectedCategory === $cat) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="tag">Filter by Tag</label>
            <input type="text" name="tag" id="tag"
                   value="<?= htmlspecialchars($selectedTag) ?>"
                   placeholder="e.g., vintage, bronze, 19th-century">
        </div>

        <button type="submit" class="btn btn-primary">Filter Items</button>
        <a href="<?= $entry ?>?url=home/index" class="btn btn-secondary">Reset</a>
    </form>

    <div class="items-grid">
        <?php if (empty($items)): ?>
            <div class="panel">No active antique items match your filter.</div>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <?php
                    $minNextBid = (int)$item['CurrentPrice'] + 10;
                    $imageUrl   = resolveItemImageUrl($item['Image'] ?? null);
                ?>
                <div class="item-card">
                    <div>
                        <?php if ($imageUrl !== null): ?>
                            <div class="item-image-box">
                                <img src="<?= htmlspecialchars($imageUrl) ?>"
                                     alt="<?= htmlspecialchars($item['Title']) ?>"
                                     class="item-image">
                            </div>
                        <?php endif; ?>

                        <div class="card-top">
                            <span class="badge-cat"><?= htmlspecialchars($item['Category']) ?></span>
                            <span class="badge-status"><?= htmlspecialchars($item['Status']) ?></span>
                        </div>

                        <h3 class="item-title" style="margin-top:10px;">
                            <?= htmlspecialchars($item['Title']) ?>
                        </h3>
                        <p class="item-desc" style="margin-top:6px;">
                            <?= htmlspecialchars($item['Description']) ?>
                        </p>

                        <?php if (!empty($item['Tags'])): ?>
                            <div class="item-tags">
                                <?php foreach (explode(',', $item['Tags']) as $tagName): ?>
                                    <a href="<?= $entry ?>?url=home/index&tag=<?= urlencode(trim($tagName)) ?>" class="tag-pill">
                                        #<?= htmlspecialchars(trim($tagName)) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="meta-info">
                        <div><strong>Curator:</strong> <?= htmlspecialchars($item['CuratorName']) ?></div>
                        <div><strong>Initial Price:</strong> $<?= (int)$item['InitialPrice'] ?></div>
                        <div><strong>Current Highest:</strong> $<?= (int)$item['CurrentPrice'] ?></div>
                        <div><strong>Min Next Bid:</strong> $<?= $minNextBid ?></div>
                        <div><strong>Ends At:</strong> <?= htmlspecialchars($item['AuctionEndTime']) ?></div>
                    </div>

                    <?php if ($isCollector): ?>
                        <form class="bid-form" method="POST" action="<?= $entry ?>?url=home/placeBid">
                            <input type="hidden" name="item_id" value="<?= htmlspecialchars($item['ItemId']) ?>">
                            <input type="hidden" name="category" value="<?= htmlspecialchars($selectedCategory) ?>">
                            <input type="hidden" name="tag" value="<?= htmlspecialchars($selectedTag) ?>">
                            <input type="number" name="bid_amount"
                                   min="<?= $minNextBid ?>"
                                   step="1"
                                   placeholder="Min $<?= $minNextBid ?>" required>
                            <button type="submit" class="btn btn-primary">Place Bid</button>
                        </form>
                    <?php elseif ($currentUser): ?>
                        <div class="login-to-bid">Only Collector accounts can place bids.</div>
                    <?php else: ?>
                        <div class="login-to-bid">
                            <span>Log in to place a bid.</span>
                            <a href="<?= $entry ?>?url=user/login" class="btn btn-primary">Login to Bid</a>
                        </div>
                    <?php endif; ?>

                    <div class="card-actions">
                        <a href="<?= $entry ?>?url=home/bidHistory/<?= urlencode($item['ItemId']) ?>" class="btn btn-secondary">
                            View Bid History
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

</body>
</html>
