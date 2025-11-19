<?php
// Файл: model/books/PublicationFactory.php

namespace lab6\model\books;

use lab6\model\abstract\Publication;
use InvalidArgumentException;

class PublicationFactory
{
    public static function create(string $type, array $data): Publication
    {
        $id = $data['id'] ?? null;
        $title = $data['title'] ?? '';
        $publication_year = $data['publication_year'] ?? null;

        switch ($type) {
            case 'book':
                $isbn = $data['isbn'] ?? null;
                $age_category = $data['age_category'] ?? null;
                $genres = $data['genres'] ?? []; // Жанры уже приходят как массив из формы

                // === ГЛАВНОЕ ИСПРАВЛЕНИЕ ===
                $authors = $data['authors'] ?? ''; // Получаем авторов как строку

                // Если строка не пустая, превращаем ее в массив, разделяя по запятым
                if (is_string($authors) && !empty($authors)) {
                    // array_map('trim', ...) убирает лишние пробелы у каждого имени
                    $authors = array_map('trim', explode(',', $authors));
                } else {
                    $authors = []; // Если ничего не пришло, это пустой массив
                }

                return new Book($id, $title, $publication_year, $isbn, $age_category, $authors, $genres);

            case 'journal':
                return new Journal($id, $title, $publication_year, $data['issue_number'] ?? null);

            case 'newspaper':
                return new Newspaper($id, $title, $publication_year, $data['issue_date'] ?? null);
        }

        throw new InvalidArgumentException("Неизвестный тип публикации: '$type'");
    }
}