<?php

class Database
{
    private static $instance = null;
    private $pdo;

    private $server = "DESKTOP-BBIQ8JN\\SQLEXPRESS";
    private $dbname = "Antique";
    private $username = "";
    private $password = "";

    private function __construct()
    {
        try {
            $dsn = "sqlsrv:Server={$this->server};Database={$this->dbname};TrustServerCertificate=1";
            $this->pdo = new PDO($dsn, $this->username, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Database Connection Failed: " . $e->getMessage());
        }
    }

    public static function getInstance()
    {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->pdo;
    }
}