<?php
require_once __DIR__ . "/../../controllers/Collectorcontroller.php";
$categories = ['POTTERY', 'MANUSCRIPT', 'JEWELRY', 'FURNITURE', 'COINS'];

$feedback         = $feedback ?? null;
$selectedCategory = $selectedCategory ?? ($_GET['category'] ?? '');
$selectedTag      = $selectedTag ?? ($_GET['tag'] ?? '');
$items            = $items ?? [];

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

    // من views/Collector إلى Main_project/public/... نحتاج ../../../
    $dirs = [
        ['disk' => __DIR__ . '/../../../public/images',        'url' => '../../../public/images'],
        ['disk' => __DIR__ . '/../../../public/assets/images', 'url' => '../../../public/assets/images'],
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
    <title>Collector Marketplace | Antique Auction</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>../app/views/Collector/collector-style.css">
</head>
<body>

<header class="topbar">
    <div class="brand-title">Antique Auction Marketplace</div>
    <nav class="nav-links">
        <a href="<?= BASE_URL ?>index.php?url=collector/dashboard" class="active">Collector Wall</a>
        <a href="<?= BASE_URL ?>index.php?url=collector/dashboard&amp;category=COINS">Coins</a>
        <a href="<?= BASE_URL ?>index.php?url=collector/dashboard&amp;category=JEWELRY">Jewelry</a>
        <a href="<?= BASE_URL ?>index.php?url=collector/dashboard&amp;category=POTTERY">Pottery</a>
    </nav>
</header>

<main class="container">
    <?php if ($feedback): ?>
        <div class="alert <?= $feedback['success'] ? 'alert-success' : 'alert-error' ?>">
            <?= htmlspecialchars($feedback['message']) ?>
        </div>
    <?php endif; ?>

    <form class="filter-box" method="GET" action="<?= BASE_URL ?>index.php">
        <input type="hidden" name="url" value="collector/dashboard">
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
        <a href="<?= BASE_URL ?>index.php?url=collector/dashboard" class="btn btn-secondary">Reset</a>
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
                                    <a href="<?= BASE_URL ?>index.php?url=collector/dashboard&amp;tag=<?= urlencode(trim($tagName)) ?>" class="tag-pill">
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

                    <form class="bid-form" method="POST" action="<?= BASE_URL ?>index.php?url=collector/dashboard">
                        <input type="hidden" name="action" value="place_bid">
                        <input type="hidden" name="item_id" value="<?= htmlspecialchars($item['ItemId']) ?>">
                        <input type="number" name="bid_amount"
                               min="<?= $minNextBid ?>"
                               step="1"
                               placeholder="Min $<?= $minNextBid ?>" required>
                        <button type="submit" class="btn btn-primary">Place Bid</button>
                    </form>

                    <div class="card-actions">
                        <a href="<?= BASE_URL ?>index.php?url=collector/bid-history&amp;item_id=<?= urlencode($item['ItemId']) ?>" class="btn btn-secondary">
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