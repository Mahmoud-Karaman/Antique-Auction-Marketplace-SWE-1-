<?php

require_once __DIR__ . '/Item.php';
require_once __DIR__ . '/../../core/Database.php';

class Bid
{
   
    public const MIN_INCREMENT = 10;

    private string $bidId = '';
    private int $amount = 0;
    private string $timestamp = '';
    private string $collectorId = '';
    private string $itemId = '';

    private mysqli $db;

    public function __construct(array $data = [])
    {
        $this->db = Database::getInstance()->getConnection();

        if (!empty($data)) {
            $this->bidId = (string) ($data['BidId'] ?? '');
            $this->timestamp = (string) ($data['TimeTamp'] ?? '');
            $this->collectorId = (string) ($data['CollectorId'] ?? '');
            $this->itemId = (string) ($data['ItemId'] ?? '');

         
            $amount = (string) ($data['Amount'] ?? '');
            $this->amount = ctype_digit($amount) ? (int) $amount : 0;
        }
    }

   
    public function setBidId(string $bidId): void
    {
        $this->bidId = $bidId;
    }

    public function setAmount(int $amount): void
    {
        $this->amount = $amount;
    }

    public function setTimestamp(string $timestamp): void
    {
        $this->timestamp = $timestamp;
    }

    public function setCollectorId(string $collectorId): void
    {
        $this->collectorId = $collectorId;
    }

    public function setItemId(string $itemId): void
    {
        $this->itemId = $itemId;
    }

   
    public function getBidId(): string
    {
        return $this->bidId;
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getTimestamp(): string
    {
        return $this->timestamp;
    }

    public function getCollectorId(): string
    {
        return $this->collectorId;
    }

    public function getItemId(): string
    {
        return $this->itemId;
    }

   
    public function place(): array
    {
        if ($this->amount < 1) {
            return $this->result(false, 'Bid amount must be a whole number greater than 0.');
        }

        try {
            $this->db->begin_transaction();

            $stmt = $this->db->prepare(
                "SELECT ItemId, InitialPrice, AuctionStartTime, AuctionEndTime, Status
                 FROM Item
                 WHERE ItemId = ?
                 FOR UPDATE"
            );
            $stmt->bind_param("s", $this->itemId);
            $stmt->execute();
            $item = $stmt->get_result()->fetch_assoc();

            if (!$item) {
                return $this->stop('Item not found.');
            }

           
            $stmt = $this->db->prepare("SELECT TypeUser FROM Users WHERE UserId = ?");
            $stmt->bind_param("s", $this->collectorId);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();

            if (!$user || $user['TypeUser'] !== 'Collector') {
                return $this->stop('Only collectors can place bids.');
            }

            
            $now = Item::now();

            if ($item['Status'] !== Item::STATUS_ACTIVE) {
                return $this->stop('This auction is not available.');
            }

            if ($now < $item['AuctionStartTime']) {
                return $this->stop('This auction has not started yet.');
            }

            if ($now >= $item['AuctionEndTime']) {
                return $this->stop('This auction has already ended.');
            }

            
            $stmt = $this->db->prepare("SELECT MAX(Amount) AS Highest FROM Bid WHERE ItemId = ?");
            $stmt->bind_param("s", $this->itemId);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();

            $currentPrice = $row['Highest'] !== null ? (int) $row['Highest'] : (int) $item['InitialPrice'];
            $minimum = $currentPrice + self::MIN_INCREMENT;

            if ($this->amount < $minimum) {
                return $this->stop('Your bid must be at least $' . $minimum . ' ($' . self::MIN_INCREMENT . ' more than the current price).');
            }

            $bidId = uniqid('B');

            $stmt = $this->db->prepare(
                "INSERT INTO Bid (BidId, Amount, TimeTamp, CollectorId, ItemId)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("sisss", $bidId, $this->amount, $now, $this->collectorId, $this->itemId);
            $stmt->execute();

            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollback();
            return $this->result(false, 'An error occurred while placing your bid.');
        }

        $this->bidId = $bidId;
        $this->timestamp = $now;

        return $this->result(true, 'Your bid of $' . $this->amount . ' was placed successfully.');
    }

    
    public function getHistory(string $itemId): array
    {
        $sql = "SELECT b.BidId, b.Amount, b.TimeTamp, u.Name AS CollectorName
                FROM Bid b
                JOIN Users u ON u.UserId = b.CollectorId
                WHERE b.ItemId = ?
                ORDER BY b.TimeTamp DESC, b.Amount DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $itemId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function countByItem(string $itemId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM Bid WHERE ItemId = ?");
        $stmt->bind_param("s", $itemId);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();

        return (int) $count;
    }

   
    public function getHighestBid(string $itemId): ?array
    {
        $sql = "SELECT b.BidId, b.Amount, b.TimeTamp, u.Name AS CollectorName
                FROM Bid b
                JOIN Users u ON u.UserId = b.CollectorId
                WHERE b.ItemId = ?
                ORDER BY b.Amount DESC, b.TimeTamp ASC
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $itemId);
        $stmt->execute();

        $bid = $stmt->get_result()->fetch_assoc();

        return $bid ?: null;
    }

  
    public function getWinner(string $itemId, string $curatorId): ?array
    {
        $now = Item::now();

        $sql = "SELECT b.BidId, b.Amount, b.TimeTamp, u.Name, u.Email, u.Phone, u.City
                FROM Bid b
                JOIN Item i ON i.ItemId = b.ItemId
                JOIN Users u ON u.UserId = b.CollectorId
                WHERE b.ItemId = ?
                  AND i.Curator_Id = ?
                  AND i.AuctionEndTime <= ?
                ORDER BY b.Amount DESC, b.TimeTamp ASC
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sss", $itemId, $curatorId, $now);
        $stmt->execute();

        $winner = $stmt->get_result()->fetch_assoc();

        return $winner ?: null;
    }

   

    private function result(bool $success, string $message): array
    {
        return ['success' => $success, 'message' => $message];
    }

  
    private function stop(string $message): array
    {
        $this->db->rollback();

        return $this->result(false, $message);
    }
}
