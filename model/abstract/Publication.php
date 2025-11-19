<?php

namespace lab6\model\abstract;

abstract class Publication
{
    protected int $id;
    protected string $title;
    protected string $publication_year;
    protected array $genres;
    public function __construct($id, $title, $publication_year) {
        $this->id = $id;
        $this->title = $title;
        $this->publication_year = $publication_year;
    }
    public function getId() {
        return $this->id;
    }
    public function getTitle() {
        return $this->title;
    }
    public function getPublicationYear() {
        return $this->publication_year;
    }
}