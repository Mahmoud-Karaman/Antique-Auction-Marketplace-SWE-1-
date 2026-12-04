<?php

class UserModel
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    
    public function createUser(
        string $name,
        string $email,
        string $hashedPassword,
        string $phone,
        string $city,
        string $nationalId,
        string $typeUser,
        string $accountStatus
    ): bool {
        $userId = uniqid('usr_', true);
        $sql = "INSERT INTO Users 
                (UserId, Name, Email, ThePassword, Phone, City, NationalId, TypeUser, AccountStatus, ApprovedByAdmin)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NULL)";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssssssss",
            $userId,
            $name,
            $email,
            $hashedPassword,
            $phone,
            $city,
            $nationalId,
            $typeUser,
            $accountStatus
        );

        return $stmt->execute();
    }

   
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM Users WHERE Email = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        return $user ?: null;
    }

    
    public function existsByEmailOrNationalId(string $email, string $nationalId): bool
    {
        $sql = "SELECT UserId FROM Users WHERE Email = ? OR NationalId = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ss", $email, $nationalId);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0;
    }

  
    public function getUserById(string $userId): ?array
    {
        $sql = "SELECT * FROM Users WHERE UserId = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        return $user ?: null;
    }

   
    public function getAllUsers(): array
    {
        $sql = "SELECT UserId, Name, Email, Phone, City, NationalId, TypeUser, AccountStatus, ApprovedByAdmin
                FROM Users
                ORDER BY Name ASC";
        $result = $this->db->query($sql);

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}