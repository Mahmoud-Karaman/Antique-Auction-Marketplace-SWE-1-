<?php

require_once __DIR__ . '/Category.php';
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../helpers/Validator.php';

class Item
{
    public const STATUS_PENDING = 'Pending';
    public const STATUS_ACTIVE = 'Active';
    public const STATUS_SOLD = 'Sold';
    public const STATUS_REJECTED = 'Rejected';

    private const TIMEZONE = 'Africa/Cairo';

    private string $itemId = '';
    private string $title = '';
    private ?Category $category = null;
    private string $description = '';
    private string $owner = '';          
    private int $initialPrice = 0;
    private string $auctionStartTime = '';
    private string $auctionEndTime = '';
    private string $image = '';
    private string $status = self::STATUS_PENDING;
    private string $tags = '';          

    private mysqli $db;

   
    public function __construct(array $data = [])
    {
        $this->db = Database::getInstance()->getConnection();

        if (!empty($data)) {
            $this->fill($data);
        }
    }

    private function fill(array $data): void
    {
        $this->itemId = (string) ($data['ItemId'] ?? '');
        $this->title = trim((string) ($data['Title'] ?? ''));
        $this->category = Category::tryFrom((string) ($data['Category'] ?? ''));
        $this->description = trim((string) ($data['Description'] ?? ''));
        $this->owner = (string) ($data['Curator_Id'] ?? '');
        $this->auctionStartTime = (string) ($data['AuctionStartTime'] ?? '');
        $this->auctionEndTime = (string) ($data['AuctionEndTime'] ?? '');
        $this->image = (string) ($data['Image'] ?? '');
        $this->status = (string) ($data['Status'] ?? self::STATUS_PENDING);
        $this->tags = trim((string) ($data['Tags'] ?? ''));

      
        $price = (string) ($data['InitialPrice'] ?? '');
        $this->initialPrice = ctype_digit($price) ? (int) $price : 0;
    }

   
    public function setItemId(string $itemId): void
    {
        $this->itemId = $itemId;
    }

    public function setTitle(string $title): void
    {
        $this->title = trim($title);
    }

    public function setCategory(Category $category): void
    {
        $this->category = $category;
    }

    public function setDescription(string $description): void
    {
        $this->description = trim($description);
    }

    public function setOwner(string $owner): void
    {
        $this->owner = $owner;
    }

    public function setInitialPrice(int $initialPrice): void
    {
        $this->initialPrice = $initialPrice;
    }

    public function setAuctionStartTime(string $auctionStartTime): void
    {
        $this->auctionStartTime = $auctionStartTime;
    }

    public function setAuctionEndTime(string $auctionEndTime): void
    {
        $this->auctionEndTime = $auctionEndTime;
    }

    public function setImage(string $image): void
    {
        $this->image = $image;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function setTags(string $tags): void
    {
        $this->tags = trim($tags);
    }

  
    public function getItemId(): string
    {
        return $this->itemId;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getOwner(): string
    {
        return $this->owner;
    }

    public function getInitialPrice(): int
    {
        return $this->initialPrice;
    }

    public function getAuctionStartTime(): string
    {
        return $this->auctionStartTime;
    }

    public function getAuctionEndTime(): string
    {
        return $this->auctionEndTime;
    }

    public function getImage(): string
    {
        return $this->image;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTags(): string
    {
        return $this->tags;
    }

   
    public static function now(): string
    {
        return (new DateTime('now', new DateTimeZone(self::TIMEZONE)))->format('Y-m-d H:i:s');
    }

   
    public static function formatTime(string $value): ?string
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        try {
            $date = new DateTime($value, new DateTimeZone(self::TIMEZONE));
        } catch (Exception $e) {
            return null;
        }

        return $date->format('Y-m-d H:i:s');
    }

    
    public static function isOpenForBidding(array $item, ?string $now = null): bool
    {
        $now = $now ?? self::now();

        return $item['Status'] === self::STATUS_ACTIVE
            && $now >= $item['AuctionStartTime']
            && $now < $item['AuctionEndTime'];
    }

   
    public function validate(): array
    {
        $validator = new Validator();
        $validator->required('title', $this->title, 'Title is required.');
        $validator->maxLength('title', $this->title, 30, 'Title cannot exceed 30 characters.');
        $validator->required('description', $this->description, 'Description is required.');
        $validator->maxLength('description', $this->description, 500, 'Description cannot exceed 500 characters.');
        $errors = $validator->getErrors();

        if ($this->owner === '') {
            $errors['owner'] = 'The item must belong to a curator.';
        }

        if ($this->category === null) {
            $errors['category'] = 'Please choose a category.';
        }

        if ($this->initialPrice < 1 || $this->initialPrice > 2000000000) {
            $errors['price'] = 'Price must be a whole number greater than 0.';
        }

        $start = self::formatTime($this->auctionStartTime);
        $end = self::formatTime($this->auctionEndTime);

        if ($start === null) {
            $errors['start'] = 'Please choose a start time.';
        }

        if ($end === null) {
            $errors['end'] = 'Please choose an end time.';
        } elseif ($start !== null && $end <= $start) {
            $errors['end'] = 'End time must be after the start time.';
        } elseif ($end <= self::now()) {
            $errors['end'] = 'End time must be in the future.';
        }

        foreach (explode(',', $this->tags) as $tag) {
            if (strlen(trim($tag)) > 35) {
                $errors['tags'] = 'Each tag cannot exceed 35 characters.';
            }
        }

        return $errors;
    }

    
    public function create(): bool
    {
        if (!empty($this->validate())) {
            return false;
        }

        $itemId = uniqid('I');
        $status = self::STATUS_PENDING;
        $category = $this->category->value;
        $start = self::formatTime($this->auctionStartTime);
        $end = self::formatTime($this->auctionEndTime);

        try {
            $this->db->begin_transaction();

            $sql = "INSERT INTO Item (ItemId, Description, Title, InitialPrice, AuctionStartTime,
                                      AuctionEndTime, Status, Image, Curator_Id, Admin_Id, Category)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NULL, ?)";

            $stmt = $this->db->prepare($sql);
            $stmt->bind_param(
                "sssissssss",
                $itemId,
                $this->description,
                $this->title,
                $this->initialPrice,
                $start,
                $end,
                $status,
                $this->image,
                $this->owner,
                $category
            );
            $stmt->execute();

            $this->saveTags($itemId, $this->tags);

            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }

        $this->itemId = $itemId;
        $this->status = $status;
        $this->auctionStartTime = $start;
        $this->auctionEndTime = $end;

        return true;
    }

    public function update(): bool
    {
        if (!empty($this->validate())) {
            return false;
        }

        if (!$this->isOwnedBy($this->itemId, $this->owner) || $this->hasBids($this->itemId)) {
            return false;
        }

        $category = $this->category->value;
        $start = self::formatTime($this->auctionStartTime);
        $end = self::formatTime($this->auctionEndTime);

        $sql = "UPDATE Item
                SET Title = ?, Description = ?, InitialPrice = ?, AuctionStartTime = ?,
                    AuctionEndTime = ?, Category = ?, Status = 'Pending', Admin_Id = NULL";
        $types = "ssisss";
        $params = [$this->title, $this->description, $this->initialPrice, $start, $end, $category];

        
        if ($this->image !== '') {
            $sql .= ", Image = ?";
            $types .= "s";
            $params[] = $this->image;
        }

        $sql .= " WHERE ItemId = ? AND Curator_Id = ?";
        $types .= "ss";
        $params[] = $this->itemId;
        $params[] = $this->owner;

        try {
            $this->db->begin_transaction();

            $stmt = $this->db->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();

            $this->saveTags($this->itemId, $this->tags);

            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }

        $this->status = self::STATUS_PENDING;
        $this->auctionStartTime = $start;
        $this->auctionEndTime = $end;

        return true;
    }

 
    public function delete(string $itemId, string $curatorId = ''): bool
    {
        if ($curatorId !== '') {
            if (!$this->isOwnedBy($itemId, $curatorId) || $this->hasBids($itemId)) {
                return false;
            }
        }

        try {
            $this->db->begin_transaction();

            $stmt = $this->db->prepare("DELETE FROM Item_Tags WHERE ItemId = ?");
            $stmt->bind_param("s", $itemId);
            $stmt->execute();

            $stmt = $this->db->prepare("DELETE FROM Item WHERE ItemId = ?");
            $stmt->bind_param("s", $itemId);
            $stmt->execute();
            $deleted = $stmt->affected_rows === 1;

            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }

        return $deleted;
    }



    private function baseSelect(): string
    {
        return "SELECT i.ItemId, i.Title, i.Description, i.Category, i.InitialPrice,
                       i.AuctionStartTime, i.AuctionEndTime, i.Status, i.Image,
                       i.Curator_Id, u.Name AS CuratorName,
                       COALESCE((SELECT MAX(b.Amount) FROM Bid b WHERE b.ItemId = i.ItemId),
                                i.InitialPrice) AS CurrentPrice,
                       (SELECT COUNT(*) FROM Bid b WHERE b.ItemId = i.ItemId) AS BidCount,
                       (SELECT GROUP_CONCAT(t.KeyWord ORDER BY t.KeyWord SEPARATOR ',')
                        FROM Item_Tags it
                        JOIN Tag t ON t.TagId = it.TagId
                        WHERE it.ItemId = i.ItemId) AS Tags
                FROM Item i
                JOIN Users u ON u.UserId = i.Curator_Id";
    }

  
    public function search(array $filters = []): array
    {
        $sql = $this->baseSelect() . " WHERE 1 = 1";
        $types = '';
        $params = [];

      
        $status = trim((string) ($filters['status'] ?? self::STATUS_ACTIVE));
        if ($status !== '') {
            $sql .= " AND i.Status = ?";
            $types .= 's';
            $params[] = $status;
        }

        if (empty($filters['includeEnded'])) {
            $sql .= " AND i.AuctionEndTime > ?";
            $types .= 's';
            $params[] = self::now();
        }

        $category = trim((string) ($filters['category'] ?? ''));
        if ($category !== '') {
            if (!Category::isValid($category)) {
                return [];
            }
            $sql .= " AND i.Category = ?";
            $types .= 's';
            $params[] = $category;
        }

        $curator = trim((string) ($filters['curator'] ?? ''));
        if ($curator !== '') {
            $sql .= " AND i.Curator_Id = ?";
            $types .= 's';
            $params[] = $curator;
        }

        $tag = trim((string) ($filters['tag'] ?? ''));
        if ($tag !== '') {
            $sql .= " AND EXISTS (SELECT 1
                                  FROM Item_Tags it2
                                  JOIN Tag t2 ON t2.TagId = it2.TagId
                                  WHERE it2.ItemId = i.ItemId AND t2.KeyWord LIKE ?)";
            $types .= 's';
            $params[] = '%' . $this->escapeLike($tag) . '%';
        }

        $keyword = trim((string) ($filters['keyword'] ?? ''));
        if ($keyword !== '') {
            $sql .= " AND (i.Title LIKE ? OR i.Description LIKE ? OR u.Name LIKE ?)";
            $types .= 'sss';
            $like = '%' . $this->escapeLike($keyword) . '%';
            array_push($params, $like, $like, $like);
        }

        $sql .= " ORDER BY i.AuctionEndTime ASC";

        $stmt = $this->db->prepare($sql);
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    
    public function findById(string $itemId): ?array
    {
        $stmt = $this->db->prepare($this->baseSelect() . " WHERE i.ItemId = ?");
        $stmt->bind_param("s", $itemId);
        $stmt->execute();

        $item = $stmt->get_result()->fetch_assoc();

        return $item ?: null;
    }



    public function approve(string $itemId, string $adminId): bool
    {
        return $this->review($itemId, $adminId, self::STATUS_ACTIVE);
    }

    public function reject(string $itemId, string $adminId): bool
    {
        return $this->review($itemId, $adminId, self::STATUS_REJECTED);
    }


    private function review(string $itemId, string $adminId, string $newStatus): bool
    {
        $sql = "UPDATE Item
                SET Status = ?, Admin_Id = ?
                WHERE ItemId = ? AND Status = 'Pending'
                  AND EXISTS (SELECT 1 FROM Users WHERE UserId = ? AND TypeUser = 'Admin')";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssss", $newStatus, $adminId, $itemId, $adminId);
        $stmt->execute();

        return $stmt->affected_rows === 1;
    }


    public function extendEndTime(string $itemId, string $curatorId, string $newEnd): bool
    {
        $end = self::formatTime($newEnd);

        if ($end === null) {
            return false;
        }

        $now = self::now();

        $sql = "UPDATE Item
                SET AuctionEndTime = ?
                WHERE ItemId = ? AND Curator_Id = ?
                  AND AuctionEndTime > ?
                  AND ? > AuctionEndTime";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sssss", $end, $itemId, $curatorId, $now, $end);
        $stmt->execute();

        return $stmt->affected_rows === 1;
    }

   

    public function isOwnedBy(string $itemId, string $curatorId): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM Item WHERE ItemId = ? AND Curator_Id = ?");
        $stmt->bind_param("ss", $itemId, $curatorId);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();

        return $count > 0;
    }

    public function hasBids(string $itemId): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM Bid WHERE ItemId = ?");
        $stmt->bind_param("s", $itemId);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();

        return $count > 0;
    }

   
    public function loadTags(string $itemId): array
    {
        $sql = "SELECT t.KeyWord
                FROM Tag t
                JOIN Item_Tags it ON it.TagId = t.TagId
                WHERE it.ItemId = ?
                ORDER BY t.KeyWord";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $itemId);
        $stmt->execute();

        return array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'KeyWord');
    }

    private function saveTags(string $itemId, string $tagsText): void
    {
        $stmt = $this->db->prepare("DELETE FROM Item_Tags WHERE ItemId = ?");
        $stmt->bind_param("s", $itemId);
        $stmt->execute();

        $words = array_unique(array_filter(array_map('trim', explode(',', strtolower($tagsText)))));

        foreach ($words as $word) {
            $find = $this->db->prepare("SELECT TagId FROM Tag WHERE KeyWord = ?");
            $find->bind_param("s", $word);
            $find->execute();
            $row = $find->get_result()->fetch_assoc();

            if ($row) {
                $tagId = $row['TagId'];
            } else {
                $tagId = uniqid('T');
                $insertTag = $this->db->prepare("INSERT INTO Tag (TagId, KeyWord) VALUES (?, ?)");
                $insertTag->bind_param("ss", $tagId, $word);
                $insertTag->execute();
            }

            $link = $this->db->prepare("INSERT INTO Item_Tags (TagId, ItemId) VALUES (?, ?)");
            $link->bind_param("ss", $tagId, $itemId);
            $link->execute();
        }
    }

  
    private function escapeLike(string $text): string
    {
        return addcslashes($text, '%_\\');
    }
}
