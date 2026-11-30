<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/../../core/Database.php';

class Admin extends User
{
    private PDO $db;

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
                FROM dbo.Users
                WHERE TypeUser = :type";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':type' => 'Collector']);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}