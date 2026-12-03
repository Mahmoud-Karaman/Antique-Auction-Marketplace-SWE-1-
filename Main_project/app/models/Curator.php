<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/../../core/Database.php';

class Curator extends User
{
    private mysqli $db;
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
                WHERE i.Curator_Id = ? AND i.Title LIKE ?
                ORDER BY i.AuctionStartTime DESC";

        $stmt = $this->db->prepare($sql);
        $curatorId = $this->curatorId;
        $searchPattern = '%' . $search . '%';
        $stmt->bind_param('ss', $curatorId, $searchPattern);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getItem($itemId)
    {
        $stmt = $this->db->prepare("SELECT * FROM Item WHERE ItemId = ? AND Curator_Id = ?");
        $curatorId = $this->curatorId;
        $stmt->bind_param('ss', $itemId, $curatorId);
        $stmt->execute();
        $item = $stmt->get_result()->fetch_assoc();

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
                VALUES (?, ?, ?, ?, ?, ?,
                        'Pending', ?, ?, NULL, ?)";

        $stmt = $this->db->prepare($sql);
        $description = $data['Description'];
        $title = $data['Title'];
        $price = $data['InitialPrice'];
        $start = $this->formatTime($data['AuctionStartTime']);
        $end = $this->formatTime($data['AuctionEndTime']);
        $image = $data['Image'];
        $curatorId = $this->curatorId;
        $category = $data['Category'];
        $stmt->bind_param(
            'sssssssss',
            $itemId,
            $description,
            $title,
            $price,
            $start,
            $end,
            $image,
            $curatorId,
            $category
        );
        $stmt->execute();

        $this->saveTags($itemId, $data['Tags']);

        return $itemId;
    }

    public function updateItem($itemId, $data)
    {
        if (!$this->ownsItem($itemId)) {
            return false;
        }

        $title = $data['Title'];
        $description = $data['Description'];
        $price = $data['InitialPrice'];
        $start = $this->formatTime($data['AuctionStartTime']);
        $end = $this->formatTime($data['AuctionEndTime']);
        $category = $data['Category'];

        if (!empty($data['Image'])) {
            $image = $data['Image'];
            $stmt = $this->db->prepare(
                "UPDATE Item
                 SET Title = ?, Description = ?, InitialPrice = ?, AuctionStartTime = ?,
                     AuctionEndTime = ?, Category = ?, Status = 'Pending', Admin_Id = NULL,
                     Image = ?
                 WHERE ItemId = ?"
            );
            $stmt->bind_param(
                'ssssssss',
                $title,
                $description,
                $price,
                $start,
                $end,
                $category,
                $image,
                $itemId
            );
        } else {
            $stmt = $this->db->prepare(
                "UPDATE Item
                 SET Title = ?, Description = ?, InitialPrice = ?, AuctionStartTime = ?,
                     AuctionEndTime = ?, Category = ?, Status = 'Pending', Admin_Id = NULL
                 WHERE ItemId = ?"
            );
            $stmt->bind_param('sssssss', $title, $description, $price, $start, $end, $category, $itemId);
        }

        $stmt->execute();

        $this->saveTags($itemId, $data['Tags']);

        return true;
    }

    public function deleteItem($itemId)
    {
        if (!$this->ownsItem($itemId)) {
            return false;
        }

        $itemTags = $this->db->prepare("DELETE FROM Item_Tags WHERE ItemId = ?");
        $itemTags->bind_param('s', $itemId);
        $itemTags->execute();

        $item = $this->db->prepare("DELETE FROM Item WHERE ItemId = ?");
        $item->bind_param('s', $itemId);
        $item->execute();

        return true;
    }

    public function extendAuctionTime($itemId, $newEnd)
    {
        if (!$this->ownsItem($itemId)) {
            return false;
        }

        $end = $this->formatTime($newEnd);
        $stmt = $this->db->prepare("UPDATE Item SET AuctionEndTime = ? WHERE ItemId = ?");
        $stmt->bind_param('ss', $end, $itemId);
        $stmt->execute();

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
                WHERE b.ItemId = ?
                ORDER BY b.Amount DESC, b.TimeTamp ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $itemId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    private function ownsItem($itemId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM Item WHERE ItemId = ? AND Curator_Id = ?");
        $curatorId = $this->curatorId;
        $stmt->bind_param('ss', $itemId, $curatorId);
        $stmt->execute();

        return $stmt->get_result()->fetch_row()[0] > 0;
    }

    private function countBids($itemId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM Bid WHERE ItemId = ?");
        $stmt->bind_param('s', $itemId);
        $stmt->execute();

        return (int) $stmt->get_result()->fetch_row()[0];
    }

    private function getTags($itemId)
    {
        $sql = "SELECT t.KeyWord
                FROM Tag t
                JOIN Item_Tags it ON it.TagId = t.TagId
                WHERE it.ItemId = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $itemId);
        $stmt->execute();

        $tags = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        return implode(', ', array_column($tags, 'KeyWord'));
    }

    private function saveTags($itemId, $tagsText)
    {
        $deleteTags = $this->db->prepare("DELETE FROM Item_Tags WHERE ItemId = ?");
        $deleteTags->bind_param('s', $itemId);
        $deleteTags->execute();

        $words = array_unique(array_filter(array_map('trim', explode(',', strtolower($tagsText)))));

        foreach ($words as $word) {
            $find = $this->db->prepare("SELECT TagId FROM Tag WHERE KeyWord = ?");
            $find->bind_param('s', $word);
            $find->execute();
            $tag = $find->get_result()->fetch_assoc();
            $tagId = $tag['TagId'] ?? null;

            if (!$tagId) {
                $tagId = uniqid('T');
                $insertTag = $this->db->prepare("INSERT INTO Tag (TagId, KeyWord) VALUES (?, ?)");
                $insertTag->bind_param('ss', $tagId, $word);
                $insertTag->execute();
            }

            $link = $this->db->prepare("INSERT INTO Item_Tags (TagId, ItemId) VALUES (?, ?)");
            $link->bind_param('ss', $tagId, $itemId);
            $link->execute();
        }
    }

    private function formatTime($value)
    {
        return date('Y-m-d\TH:i:s', strtotime($value));
    }
}
