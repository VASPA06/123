<?php
namespace lab6\model\books;

use lab6\model\abstract\Publication;

class Newspaper extends Publication
{
    public function __construct(?int $id, string $title, ?int $publication_year)
    {
        parent::__construct($id, $title, $publication_year);
    }

    public function getType(): string { return 'newspaper'; }
}