<?php

namespace lab6\model\books;


use InvalidArgumentException;
use lab6\model\abstract\Publication;
use mysqli;

class PublicationFactory
{
    public static function create(string $type, array $data): Publication
    {
        $id = $data['id'];
        $title = $data['title'];
        $publication_year = $data['publication_year'];
        switch ($type) {
            case 'book':
                $genres = $data['genres'];
                $age_category = $data['age_category'];
                $isbn = $data['isbn'];
                return new Book($id, $title, $publication_year, $genres, $age_category, $isbn);
            case 'journal':
                $genres = $data['genres'];
                $age_category = $data['age_category'];
                $isbn = $data['isbn'];
                return new Journal($id, $title, $publication_year, $genres, $age_category, $isbn);
            case 'newspaper':
                $genres = $data['genres'];
                $age_category = $data['age_category'];
                $isbn = $data['isbn'];
                return new Newspaper($id, $title, $publication_year, $genres, $age_category, $isbn);
        }
        throw new InvalidArgumentException("Неизвестный тип публикации: '$type'");
    }
}