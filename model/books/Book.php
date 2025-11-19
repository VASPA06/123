<?php
namespace lab6\model\books;

use lab6\model\abstract\Publication;

class Book extends Publication
{
    protected ?string $isbn;
    protected ?string $age_category;
    protected array $authors;
    protected array $genres;

    public function __construct(
        ?int $id,
        string $title,
        ?int $publication_year,
        ?string $isbn,
        ?string $age_category,
        array $authors = [],
        array $genres = []
    ) {
        parent::__construct($id, $title, $publication_year);
        $this->isbn = $isbn;
        $this->age_category = $age_category;
        $this->authors = $authors;
        $this->genres = $genres;
    }

    public function getType(): string { return 'book'; }
    public function getIsbn(): ?string { return $this->isbn; }
    public function getAgeCategory(): ?string { return $this->age_category; }
    public function getAuthors(): array { return $this->authors; }
    public function getGenres(): array { return $this->genres; }
}