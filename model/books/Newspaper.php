<?php

namespace lab6\model\books;
use lab6\model\abstract\Publication;
class Newspaper extends Publication
{
    protected string $publication_type;
    protected array $genres;
    protected string $age_category;
    protected string $isbn;
    function __construct($id, $title, $publication_year, $genres, $age_category, $isbn) {
        parent::__construct($id, $title, $publication_year);
        $this->publication_type = 'newspaper';
        $this->genres = $genres;
        $this->age_category = $age_category;
        $this->isbn = $isbn;
    }
    function getPublicationType() {
        return $this->publication_type;
    }
    function getGenres() {
        return $this->genres;
    }
    function getAgeCategory() {
        return $this->age_category;
    }
    function getIsbn() {
        return $this->isbn;
    }
}