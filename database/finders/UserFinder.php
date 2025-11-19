<?php

namespace lab6\database\finders;

use lab6\model\abstract\User;
use lab6\model\users\UserFactory;
use UserFinderInterface;
use mysqli;

class UserFinder implements UserFinderInterface
{
    private mysqli $connect;

    public function __construct(mysqli $connect)
    {
        $this->connect = $connect;
    }

    public function findById(int $id): User
    {
        $stmt = $this->connect->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $userData = $result->fetch_assoc();
        $stmt_users_profiles = $this->connect->prepare("SELECT full_name FROM users_profiles WHERE user_id = ?");
        $stmt_users_profiles->bind_param("i", $userData['id']);
        $stmt_users_profiles->execute();
        $result_users_profiles = $stmt_users_profiles->get_result();
        $fullName = $result_users_profiles->fetch_row();
        $fullName = $fullName[0];
        $stmt->close();
        $stmt_users_profiles->close();
        $fullUserData = [
            'id' => $userData['id'],
            'login' => $userData['login'],
            'password' => $userData['password'],
            'role' => $userData['role'],
            'full_name' => $fullName
        ];
        return UserFactory::create($fullUserData['role'], $fullUserData);
    }

    public function findByLogin(string $login): User
    {
        $stmt = $this->connect->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();
        $userData = $result->fetch_assoc();
        $stmt_users_profiles = $this->connect->prepare("SELECT full_name FROM users_profiles WHERE user_id = ?");
        $stmt_users_profiles->bind_param("i", $userData['id']);
        $stmt_users_profiles->execute();
        $result_users_profiles = $stmt_users_profiles->get_result();
        $fullName = $result_users_profiles->fetch_row();
        $fullName = $fullName[0];
        $stmt->close();
        $stmt_users_profiles->close();
        $fullUserData = [
            'id' => $userData['id'],
            'login' => $userData['login'],
            'password' => $userData['password'],
            'role' => $userData['role'],
            'full_name' => $fullName
        ];
        return UserFactory::create($fullUserData['role'], $fullUserData);
    }
}