<?php
namespace lab6\database;

use lab6\model\abstract\Publication;

interface PublicationSaverInterface
{
    public function savePublication(Publication $publication): bool;
}