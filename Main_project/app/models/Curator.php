<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/../../core/Database.php';

class Curator extends User
{
    private $db;
    private $curatorId;

    public function __construct($curatorId)
    {
        $this->curatorId = $curatorId;
        $this->db = Database::getInstance()->getConnection();
    }

    public function listMyItems($search = '')
    {
        $sql = "SELECT i.ItemId, i.Title, i.Category, i.InitialPrice, i.AuctionStartTime,
                       i.AuctionEndTime, i.Status, i.Image,
                       (SELECT COUNT(*) FROM Bid b WHERE b.ItemId = i.ItemId) AS BidCount
                FROM Item i
                WHERE i.Curator_Id = :curator AND i.Title LIKE :search
                ORDER BY i.AuctionStartTime DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':curator' => $this->curatorId, ':search' => '%' . $search . '%']);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getItem($itemId)
    {
        $stmt = $this->db->prepare("SELECT * FROM Item WHERE ItemId = :id AND Curator_Id = :curator");
        $stmt->execute([':id' => $itemId, ':curator' => $this->curatorId]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {
            return null;
        }

        $item['Tags'] = $this->getTags($itemId);
        $item['BidCount'] = $this->countBids($itemId);

        return $item;
    }

    public function createItem($data)
    {
        $itemId = uniqid('I');

        $sql = "INSERT INTO Item (ItemId, Description, Title, InitialPrice, AuctionStartTime,
                                  AuctionEndTime, Status, Image, Curator_Id, Admin_Id, Category)
                VALUES (:id, :description, :title, :price, :start, :end,
                        'Pending', :image, :curator, NULL, :category)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $itemId,
            ':description' => $data['Description'],
            ':title' => $data['Title'],
            ':price' => $data['InitialPrice'],
            ':start' => $this->formatTime($data['AuctionStartTime']),
            ':end' => $this->formatTime($data['AuctionEndTime']),
            ':image' => $data['Image'],
            ':curator' => $this->curatorId,
            ':category' => $data['Category'],
        ]);

        $this->saveTags($itemId, $data['Tags']);

        return $itemId;
    }

    public function updateItem($itemId, $data)
    {
        if (!$this->ownsItem($itemId)) {
            return false;
        }

        $sql = "UPDATE Item
                SET Title = :title, Description = :description, InitialPrice = :price,
                    AuctionStartTime = :start, AuctionEndTime = :end, Category = :category,
                    Status = 'Pending', Admin_Id = NULL";

        $params = [
            ':title' => $data['Title'],
            ':description' => $data['Description'],
            ':price' => $data['InitialPrice'],
            ':start' => $this->formatTime($data['AuctionStartTime']),
            ':end' => $this->formatTime($data['AuctionEndTime']),
            ':category' => $data['Category'],
            ':id' => $itemId,
        ];

        if (!empty($data['Image'])) {
            $sql .= ", Image = :image";
            $params[':image'] = $data['Image'];
        }

        $sql .= " WHERE ItemId = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $this->saveTags($itemId, $data['Tags']);

        return true;
    }

    public function deleteItem($itemId)
    {
        if (!$this->ownsItem($itemId)) {
            return false;
        }

        $this->db->prepare("DELETE FROM Item_Tags WHERE ItemId = :id")->execute([':id' => $itemId]);
        $this->db->prepare("DELETE FROM Item WHERE ItemId = :id")->execute([':id' => $itemId]);

        return true;
    }

    public function extendAuctionTime($itemId, $newEnd)
    {
        if (!$this->ownsItem($itemId)) {
            return false;
        }

        $stmt = $this->db->prepare("UPDATE Item SET AuctionEndTime = :end WHERE ItemId = :id");
        $stmt->execute([':end' => $this->formatTime($newEnd), ':id' => $itemId]);

        return true;
    }

    public function viewWinningBidder($itemId)
    {
        $bids = $this->getBids($itemId);

        return $bids ? $bids[0] : null;
    }

    public function getBids($itemId)
    {
        if (!$this->ownsItem($itemId)) {
            return [];
        }

        $sql = "SELECT b.Amount, b.TimeTamp, u.Name, u.Email, u.Phone, u.City
                FROM Bid b
                JOIN Users u ON u.UserId = b.CollectorId
                WHERE b.ItemId = :id
                ORDER BY b.Amount DESC, b.TimeTamp ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $itemId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function ownsItem($itemId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM Item WHERE ItemId = :id AND Curator_Id = :curator");
        $stmt->execute([':id' => $itemId, ':curator' => $this->curatorId]);

        return $stmt->fetchColumn() > 0;
    }

    private function countBids($itemId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM Bid WHERE ItemId = :id");
        $stmt->execute([':id' => $itemId]);

        return (int) $stmt->fetchColumn();
    }

    private function getTags($itemId)
    {
        $sql = "SELECT t.KeyWord
                FROM Tag t
                JOIN Item_Tags it ON it.TagId = t.TagId
                WHERE it.ItemId = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $itemId]);

        return implode(', ', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    private function saveTags($itemId, $tagsText)
    {
        $this->db->prepare("DELETE FROM Item_Tags WHERE ItemId = :id")->execute([':id' => $itemId]);

        $words = array_unique(array_filter(array_map('trim', explode(',', strtolower($tagsText)))));

        foreach ($words as $word) {
            $find = $this->db->prepare("SELECT TagId FROM Tag WHERE KeyWord = :word");
            $find->execute([':word' => $word]);
            $tagId = $find->fetchColumn();

            if (!$tagId) {
                $tagId = uniqid('T');
                $insertTag = $this->db->prepare("INSERT INTO Tag (TagId, KeyWord) VALUES (:id, :word)");
                $insertTag->execute([':id' => $tagId, ':word' => $word]);
            }

            $link = $this->db->prepare("INSERT INTO Item_Tags (TagId, ItemId) VALUES (:tag, :item)");
            $link->execute([':tag' => $tagId, ':item' => $itemId]);
        }
    }

    private function formatTime($value)
    {
        return date('Y-m-d\TH:i:s', strtotime($value));
    }
}
