<?php
namespace lab6\model\books;

use lab6\model\abstract\Publication;

class Journal extends Publication
{
    // У журнала нет специфических полей в вашей БД, поэтому конструктор простой
    public function __construct(?int $id, string $title, ?int $publication_year)
    {
        parent::__construct($id, $title, $publication_year);
    }

    public function getType(): string { return 'journal'; }
}