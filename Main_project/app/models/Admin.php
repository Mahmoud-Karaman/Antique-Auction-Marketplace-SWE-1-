<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/../../core/Database.php';

class Admin extends User
{
    private mysqli $db;

    public function __construct(
        string $userID = '',
        string $name = '',
        string $email = '',
        string $password = '',
        string $phone = '',
        string $city = '',
        string $nationalID = ''
    ) {
        if ($userID !== '') {
            $this->setUserID($userID);
            $this->setName($name);
            $this->setEmail($email);
            $this->setPassword($password);
            $this->setPhone($phone);
            $this->setCity($city);
            $this->setNationalID($nationalID);
        }

        $this->db = Database::getInstance()->getConnection();
    }

    public function listAllCollectors(): array
    {
        $sql = "SELECT UserId, Name, Email, Phone, City, NationalId
                FROM Users
                WHERE TypeUser = ?";

        $stmt = $this->db->prepare($sql);
        $type = 'Collector';
        $stmt->bind_param("s", $type);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function listPendingCurators(): array
    {
        $sql = "SELECT UserId, Name, Email, Phone, City, NationalId
                FROM Users
                WHERE TypeUser = ? AND AccountStatus = ?";

        $stmt = $this->db->prepare($sql);
        $type = 'Curator';
        $status = 'Pending';
        $stmt->bind_param("ss", $type, $status);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function listPendingItems(): array
    {
        $sql = "SELECT i.ItemId, i.Title, i.Category, i.InitialPrice,
                       i.AuctionStartTime, i.AuctionEndTime, i.Image, u.Name AS CuratorName
                FROM Item i
                JOIN Users u ON u.UserId = i.Curator_Id
                WHERE i.Status = ? AND u.TypeUser = ? AND u.AccountStatus = ?
                ORDER BY i.AuctionStartTime ASC";

        $stmt = $this->db->prepare($sql);
        $status = 'Pending';
        $type = 'Curator';
        $accountStatus = 'Active';
        $stmt->bind_param("sss", $status, $type, $accountStatus);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function listApprovedItems(): array
    {
        $sql = "SELECT i.ItemId, i.Title, i.InitialPrice,
                       i.AuctionStartTime, i.AuctionEndTime, u.Name AS CuratorName
                FROM Item i
                JOIN Users u ON u.UserId = i.Curator_Id
                WHERE i.Status = ? AND u.TypeUser = ? AND u.AccountStatus = ?
                ORDER BY i.AuctionStartTime ASC";

        $stmt = $this->db->prepare($sql);
        $status = 'Active';
        $type = 'Curator';
        $accountStatus = 'Active';
        $stmt->bind_param("sss", $status, $type, $accountStatus);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getDashboardStats(): array
    {
        $sql = "SELECT
                    (SELECT COUNT(*)
                     FROM Users
                     WHERE TypeUser = 'Curator' AND AccountStatus = 'Pending') AS PendingCurators,
                    (SELECT COUNT(*)
                     FROM Item i
                     JOIN Users u ON u.UserId = i.Curator_Id
                     WHERE i.Status = 'Pending'
                       AND u.TypeUser = 'Curator') AS PendingItems,
                    (SELECT COUNT(*)
                     FROM Item i
                     JOIN Users u ON u.UserId = i.Curator_Id
                     WHERE i.Status = 'Active'
                       AND i.AuctionEndTime > NOW()
                       AND u.TypeUser = 'Curator') AS LiveAuctions,
                    (SELECT COUNT(*) FROM Users) AS TotalUsers";

        $result = $this->db->query($sql);
        $counts = $result->fetch_assoc();

        $curatorSql = "SELECT UserId, Name, Email
                       FROM Users
                       WHERE TypeUser = ? AND AccountStatus = ?
                       ORDER BY UserId DESC
                       LIMIT 3";
        $curatorStmt = $this->db->prepare($curatorSql);
        $type = 'Curator';
        $pending = 'Pending';
        $curatorStmt->bind_param("ss", $type, $pending);
        $curatorStmt->execute();
        $latestPendingCurators = $curatorStmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $itemSql = "SELECT i.ItemId, i.Title, u.Name AS CuratorName
                    FROM Item i
                    JOIN Users u ON u.UserId = i.Curator_Id
                    WHERE i.Status = ?
                      AND u.TypeUser = ?
                    ORDER BY i.ItemId DESC
                    LIMIT 3";
        $itemStmt = $this->db->prepare($itemSql);
        $pendingItemStatus = 'Pending';
        $itemStmt->bind_param("ss", $pendingItemStatus, $type);
        $itemStmt->execute();
        $latestPendingItems = $itemStmt->get_result()->fetch_all(MYSQLI_ASSOC);

        return [
            'pendingCurators' => (int) $counts['PendingCurators'],
            'pendingItems' => (int) $counts['PendingItems'],
            'liveAuctions' => (int) $counts['LiveAuctions'],
            'totalUsers' => (int) $counts['TotalUsers'],
            'latestPendingCurators' => $latestPendingCurators,
            'latestPendingItems' => $latestPendingItems,
        ];
    }
}