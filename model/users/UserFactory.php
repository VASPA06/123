<?php

namespace lab6\model\users;

use InvalidArgumentException;

class UserFactory
{
    public static function create(string $role, array $data)
    {
        $id = $data['id'];
        $login = $data['login'];
        $password = $data['password'];
        $fullName = $data['full_name'];
        switch ($role) {
            case 'administrator':
                return new Administrator($id, $login, $password, $fullName);
            case 'librarian':
                return new Librarian($id, $login, $password, $fullName);
            case 'reader':
                return new Reader($id, $login, $password, $fullName);
        }
        throw new InvalidArgumentException("Неизвестный тип пользователя: '$role'");
    }
}