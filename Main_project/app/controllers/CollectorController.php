<?php
require_once __DIR__ . "/../models/CollectorModel.php";

class CollectorController
{
    /** @var CollectorModel */
    private $model;

    public function __construct($conn = null)
    {
        $conn = $conn ?? Database::getInstance()->getConnection();
        $this->model = new CollectorModel($conn);
    }

    // لو حد فتح ?url=collector بدون method، نوديه للـ Home
    public function index(): void
    {
        header('Location: ' . BASE_URL . 'index.php?url=home/index');
        exit;
    }

         public function filterItems(string $category = '', string $tag = ''): array
    {
        $category = trim($category);
        $tag = trim($tag);
        return $this->model->getFilteredItems($category, $tag);
    }


    public function placeBid(string $itemId, $bidAmount, string $collectorId): array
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
