<?php

namespace lab6\database;

use lab6\model\abstract\Publication;
use lab6\model\abstract\User;
use mysqli;

class UserSaver implements UserSaverInterface
{
    private mysqli $connect;
    public function __construct(mysqli $connect) {
        $this->connect = $connect;
    }

    public function save(User $user): bool
    {
        $this->connect->begin_transaction();
        $sql = "INSERT INTO users (login, password, role) VALUES(?, ?, ?)";
        $stmt = $this->connect->prepare($sql);
        if ($stmt === false) {
            $this->connect->rollback();
            return false;
        }
        $login = $user->getLogin();
        $password = $user->getPassword();
        $role = $user->getRole();
        $fullName = $user->getFullName();
        $stmt->bind_param("sss", $login, $password, $role);
        if ($stmt->execute() === false) {
            $this->connect->rollback();
            return false;
        }
        $user_id = $this->connect->insert_id;
        $stmtUserProfiles = $this->connect->prepare("INSERT INTO users_profiles (user_id, full_name) VALUES(?, ?)");
        $stmtUserProfiles->bind_param("ii", $user_id, $fullName);
        if($stmtUserProfiles->execute() === false) {
            $this->connect->rollback();
            return false;
        }
        $stmtUserProfiles->close();
        $stmt->close();
        $this->connect->commit();
        return true;
    }
}