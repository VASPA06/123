<?php
namespace lab6\model\abstract;

abstract class Publication
{
    protected ?int $id;
    protected string $title;
    protected ?int $publication_year;

    public function __construct(?int $id, string $title, ?int $publication_year)
    {
        $this->id = $id;
        $this->title = $title;
        $this->publication_year = $publication_year;
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getPublicationYear(): ?int { return $this->publication_year; }

    abstract public function getType(): string;
}