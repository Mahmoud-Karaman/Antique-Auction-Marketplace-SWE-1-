<?php

abstract class User
{
    private string $userID;
    private string $name;
    private string $email;
    private string $password;
    private string $phone;
    private string $city;
    private string $nationalID;

    // Setters
    public function setUserID(int $userID): void
    {
        $this->userID = $userID;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function setPhone(string $phone): void
    {
        $this->phone = $phone;
    }

    public function setCity(string $city): void
    {
        $this->city = $city;
    }

    public function setNationalID(string $nationalID): void
    {
        $this->nationalID = $nationalID;
    }

    // Getters
    public function getUserID(): int
    {
        return $this->userID;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function getNationalID(): string
    {
        return $this->nationalID;
    }
}