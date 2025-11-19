<?php

namespace lab6\database\finders;
use mysqli;
class FindersFactory
{
    public static function createUserFinder(mysqli $db) : UserFinder {
        return new UserFinder($db);
    }
    public static function createPublicationFinder(mysqli $db): PublicationFinder
    {
        return new PublicationFinder($db);
    }
}