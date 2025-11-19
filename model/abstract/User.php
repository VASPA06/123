<?php

namespace lab6\model\abstract;

abstract class User
{
    protected ?int $id;
    protected string $login;
    protected string $password;
    function __construct(?int $id, string $login, string $password) {
        $this->id = $id;
        $this->login = $login;
        $this->password = $password;
    }
    public function getId() : ?int {
        return $this->id;
    }
    public function getLogin() : string {
        return $this->login;
    }
    public function getPassword() : string {
        return $this->password;
    }
    abstract public function getRole() : string;
    abstract public function getFullName() : string;
}