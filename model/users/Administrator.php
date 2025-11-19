<?php
namespace lab6\model\users;
use lab6\model\abstract\User;
class Administrator extends User
{
    protected string $role;
    protected string $users_profiles;
    function __construct(int $id, string $login, string $password, string $users_profiles) {
        parent::__construct($id, $login, $password);
        $this->role = 'administrator';
        $this->users_profiles = $users_profiles;
    }
    public function getRole() : string {
        return $this->role;
    }
    public function getFullName() : string {
        return $this->users_profiles;
    }
}