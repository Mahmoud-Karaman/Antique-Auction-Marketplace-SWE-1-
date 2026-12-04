<?php
if (file_exists(__DIR__ . "/../../core/Controller.php")) {
    require_once __DIR__ . "/../../core/Controller.php";
}

if (file_exists(__DIR__ . "/../../core/Database.php")) {
    require_once __DIR__ . "/../../core/Database.php";
}

if (file_exists(__DIR__ . "/../../models/CollectorModel.php")) {
    require_once __DIR__ . "/../../models/CollectorModel.php";
} elseif (file_exists(__DIR__ . "/../models/CollectorModel.php")) {
    require_once __DIR__ . "/../models/CollectorModel.php";
}

class CollectorController extends Controller
{
    private $model;

    public function __construct($conn = null)
    {
        if ($conn === null && class_exists('Database')) {
            $conn = Database::getInstance()->getConnection();
        }
        $this->model = new CollectorModel($conn);
    }

    public function filterItems(string $category = '', string $tag = ''): array
    {
        $category = trim($category);
        $tag = trim($tag);
        return $this->model->getFilteredItems($category, $tag);
    }

    public function placeBid(string $itemId, $bidAmount, string $collectorId = 'USR-COL-1'): array
    {
        $item = $this->model->getItemById($itemId);

        if (!$item) {
            return ["success" => false, "message" => "Item unavailable."];
        }

        if ($item['Status'] !== 'Active') {
            return ["success" => false, "message" => "The auction is not currently active."];
        }

        $now = time();
        $startTime = strtotime($item['AuctionStartTime']);
        $endTime   = strtotime($item['AuctionEndTime']);

        if ($now < $startTime || $now >= $endTime) {
            return ["success" => false, "message" => "The auction is outside the allowed time window."];
        }

        $minAllowedBid = (int)$item['CurrentPrice'] + 10;
        $bidAmount = (int)$bidAmount;

        if ($bidAmount < $minAllowedBid) {
            return [
                "success" => false,
                "message" => "Your bid must be at least \$$minAllowedBid (\$10 higher than the current price)."
            ];
        }

        $bidId = "BID-" . uniqid();
        $inserted = $this->model->insertBid($bidId, $bidAmount, $collectorId, $itemId);

        if ($inserted) {
            return ["success" => true, "message" => "Your bid of \$$bidAmount has been placed successfully!"];
        }

        return ["success" => false, "message" => "An error occurred while placing your bid."];
    }

    public function viewBidHistory(string $itemId): array
    {
        $item = $this->model->getItemById($itemId);
        $bids = $this->model->getBidsByItemId($itemId);

        return [
            "item" => $item,
            "bids" => $bids
        ];
    }
}

$conn = null;
if (class_exists('Database')) {
    $conn = Database::getInstance()->getConnection();
}

$controller = new CollectorController($conn);
$feedback = $_SESSION['collector_feedback'] ?? null;
unset($_SESSION['collector_feedback']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'place_bid') {
    $itemId = $_POST['item_id'] ?? '';
    $amount = $_POST['bid_amount'] ?? 0;
    $collectorId = $_POST['collector_id'] ?? 'USR-COL-1';
    $_SESSION['collector_feedback'] = $controller->placeBid($itemId, $amount, $collectorId);
    header('Location: ' . BASE_URL . 'index.php?url=collector/dashboard', true, 303);
    exit;
}

$selectedCategory = $_GET['category'] ?? '';
$selectedTag      = $_GET['tag'] ?? '';
$items = $controller->filterItems($selectedCategory, $selectedTag);