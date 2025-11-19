<?php

namespace lab6\model\users;

class UserFactory
{
    public static function create(string $role, array $data)
    {
        $id = $data['id'];
        $login = $data['login'];
        $password = $data['password'];
        $role = $data['role'];
        $fullName = $data['full_name'];
        switch ($role) {
            case 'admin':
                return new Administrator($id, $login, $password, $fullName);
            case 'librarian':
                return new Librarian($id, $login, $password, $fullName);
            case 'reader':
                return new Reader($id, $login, $password, $fullName);
        }
    }
}