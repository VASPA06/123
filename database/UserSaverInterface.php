<?php

namespace lab6\database;

use lab6\model\abstract\User;

interface UserSaverInterface
{
    public function save(User $user);
}