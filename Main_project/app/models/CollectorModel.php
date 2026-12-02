<?php

class CollectorModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // جلب القطع (مع إمكانية الفلترة بالكاتيجوري أو التاج + جلب التاجز الخاصة بكل قطعة)
    public function getFilteredItems($category = '', $tag = '')
    {
        $sql = "SELECT 
                    i.ItemId,
                    i.Title,
                    i.Description,
                    i.InitialPrice,
                    i.AuctionStartTime,
                    i.AuctionEndTime,
                    i.Status,
                    i.Image,
                    i.Category,
                    u.Name AS CuratorName,
                    COALESCE(MAX(b.Amount), i.InitialPrice) AS CurrentPrice,
                    MAX(b.Amount) AS HighestBid,
                    GROUP_CONCAT(DISTINCT t.KeyWord ORDER BY t.KeyWord ASC SEPARATOR ',') AS Tags
                FROM Item i
                JOIN Users u ON i.Curator_Id = u.UserId
                LEFT JOIN Bid b ON i.ItemId = b.ItemId
                LEFT JOIN Item_Tags it ON i.ItemId = it.ItemId
                LEFT JOIN Tag t ON it.TagId = t.TagId
                WHERE i.Status = 'Active'";

        if ($category !== '') {
            $safeCategory = mysqli_real_escape_string($this->conn, $category);
            $sql .= " AND i.Category = '$safeCategory'";
        }

        if ($tag !== '') {
            $safeTag = mysqli_real_escape_string($this->conn, $tag);
            $sql .= " AND EXISTS (
                        SELECT 1 
                        FROM Item_Tags it2 
                        JOIN Tag t2 ON it2.TagId = t2.TagId 
                        WHERE it2.ItemId = i.ItemId 
                        AND t2.KeyWord LIKE '%$safeTag%'
                      )";
        }

        $sql .= " GROUP BY i.ItemId ORDER BY i.AuctionEndTime ASC";

        $result = mysqli_query($this->conn, $sql);
        $items = [];

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $items[] = $row;
            }
        }

        return $items;
    }

    // جلب بيانات قطعة واحدة للتحقق قبل المزايدة
    public function getItemById($itemId)
    {
        $safeId = mysqli_real_escape_string($this->conn, $itemId);
        $sql = "SELECT 
                    i.*,
                    COALESCE(MAX(b.Amount), i.InitialPrice) AS CurrentPrice
                FROM Item i
                LEFT JOIN Bid b ON i.ItemId = b.ItemId
                WHERE i.ItemId = '$safeId'
                GROUP BY i.ItemId";

        $result = mysqli_query($this->conn, $sql);
        return ($result && mysqli_num_rows($result) > 0) ? mysqli_fetch_assoc($result) : null;
    }

    // إضافة مزايدة جديدة في جدول Bid
    public function insertBid($bidId, $amount, $collectorId, $itemId)
    {
        $safeBidId      = mysqli_real_escape_string($this->conn, $bidId);
        $safeAmount     = (int)$amount;
        $safeCollector  = mysqli_real_escape_string($this->conn, $collectorId);
        $safeItemId     = mysqli_real_escape_string($this->conn, $itemId);

        $sql = "INSERT INTO Bid (BidId, Amount, TimeTamp, CollectorId, ItemId)
                VALUES ('$safeBidId', $safeAmount, NOW(), '$safeCollector', '$safeItemId')";

        return mysqli_query($this->conn, $sql);
    }

    // جلب سجل المزايدات لقطعة معينة
    public function getBidsByItemId($itemId)
    {
        $safeItemId = mysqli_real_escape_string($this->conn, $itemId);
        $sql = "SELECT 
                    b.BidId,
                    b.Amount,
                    b.TimeTamp,
                    u.Name AS CollectorName
                FROM Bid b
                JOIN Users u ON b.CollectorId = u.UserId
                WHERE b.ItemId = '$safeItemId'
                ORDER BY b.TimeTamp DESC, b.Amount DESC";

        $result = mysqli_query($this->conn, $sql);
        $bids = [];

        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $bids[] = $row;
            }
        }

        return $bids;
    }
}