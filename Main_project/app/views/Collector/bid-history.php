<?php
require_once __DIR__ . "/../../controllers/Collectorcontroller.php";

$itemId = $_GET['item_id'] ?? '';
$historyData = $controller->viewBidHistory($itemId);
$item = $historyData['item'];
$bids = $historyData['bids'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bid History | Antique Auction</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>../app/views/Collector/collector-style.css">
</head>
<body>

<header class="topbar">
    <div class="brand-title">Antique Auction Marketplace</div>
    <nav class="nav-links">
        <a href="<?= BASE_URL ?>index.php?url=collector/dashboard">Back to Collector Wall</a>
    </nav>
</header>

<main class="container">
    <div class="panel">
        <?php if (!$item): ?>
            <h2>Item not found</h2>
        <?php else: ?>
            <h2>Bid History — <?= htmlspecialchars($item['Title']) ?></h2>
            <p class="item-desc" style="margin-top:6px;">
                Initial Price: <strong>$<?= (int)$item['InitialPrice'] ?></strong> |
                Current Price: <strong>$<?= (int)$item['CurrentPrice'] ?></strong>
            </p>

            <table>
                <thead>
                    <tr>
                        <th>Collector</th>
                        <th>Bid Amount</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bids)): ?>
                        <tr>
                            <td colspan="3">No bids placed on this item yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bids as $bid): ?>
                            <tr>
                                <td><?= htmlspecialchars($bid['CollectorName']) ?></td>
                                <td><strong>$<?= (int)$bid['Amount'] ?></strong></td>
                                <td><?= htmlspecialchars($bid['TimeTamp']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>

</body>
</html>