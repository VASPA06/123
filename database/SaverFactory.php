<?php

namespace lab6\database;

use mysqli;

class SaverFactory
{
    public static function createPublication(mysqli $db): PublicationSaver
    {
        return new PublicationSaver($db);
    }
    public static function createUser(mysqli $db): UserSaver {
        return new UserSaver($db);
    }

}