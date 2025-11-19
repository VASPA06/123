<?php

namespace lab6\model\users;

use lab6\model\abstract\User;

class Reader extends User
{
    protected string $fullName;
    protected string $role;
    function __construct(?int $id, string $login, string $password, string $fullName) {
        parent::__construct($id, $login, $password);
        $this->fullName = $fullName;
        $this->role = 'reader';
    }
    public function getFullName(): string
    {
        return $this->fullName;
    }
    public function getRole() : string {
        return $this->role;
    }
}