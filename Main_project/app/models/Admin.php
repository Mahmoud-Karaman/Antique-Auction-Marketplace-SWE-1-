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
}