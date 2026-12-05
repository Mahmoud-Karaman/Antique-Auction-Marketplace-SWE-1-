<?php
// البيانات جاية من HomeController::bidHistory
$item         = $item ?? null;
$bids         = $bids ?? [];
$currentUser  = $currentUser ?? ($_SESSION['user'] ?? null);
$activeCategory = null;
$entry        = BASE_URL . 'index.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bid History | Antique Auction</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style><?php include __DIR__ . '/collector-style.css'; ?></style>
</head>
<body>

<?php include __DIR__ . '/partials-navbar.php'; ?>

<main class="container" style="margin-bottom:0;margin-top:20px;padding-bottom:0"><a href="<?= $entry ?>?url=home/index" class="btn btn-secondary">&larr; Back to Home</a></main>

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
