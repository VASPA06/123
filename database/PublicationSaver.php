<?php

namespace lab6\database;

use lab6\model\abstract\Publication;
use lab6\model\books\Book;
use mysqli;

class PublicationSaver implements PublicationSaverInterface
{
    private mysqli $connect;

    public function __construct(mysqli $connect)
    {
        $this->connect = $connect;
    }

    public function savePublication(Publication $publication): bool
    {
        $this->connect->begin_transaction();
        $sql = "INSERT INTO books (title, publication_year, isbn, book_type, age_category) 
            VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->connect->prepare($sql);
        if ($stmt === false) {
            $this->connect->rollback();
            return false;
        }
        $isbn = $publication->getIsbn();
        $publication_type = $publication->getPublicationType();
        $title = $publication->getTitle();
        $publication_year = $publication->getPublicationYear();
        $age_category = $publication->getAgeCategory();
        $genres = $publication->getGenres();
        $stmt->bind_param("sisss", $title, $publication_year, $isbn, $publication_type, $age_category);
        if ($stmt->execute() === false) {
            $this->connect->rollback();
            return false;
        }
        $book_id = $this->connect->insert_id;
        $stmt->close();

        $stmtSelectGenre = $this->connect->prepare("SELECT id FROM genres WHERE name = ?");
        $stmtInsertLink = $this->connect->prepare("INSERT INTO book_genres (book_id, genre_id) VALUES (?, ?)");
        if ($stmtSelectGenre === false || $stmtInsertLink === false) {
            $this->connect->rollback();
            return false;
        }
        foreach ($genres as $genre) {
            $stmtSelectGenre->bind_param("s", $genre);
            if (!$stmtSelectGenre->execute()) {
                $this->connect->rollback();
                return false;
            }
            $result = $stmtSelectGenre->get_result();
            $genreRow = $result->fetch_assoc();
            if ($genreRow) {
                $genre_id = $genreRow['id'];
                $stmtInsertLink->bind_param("ii", $book_id, $genre_id);
                if ($stmtInsertLink->execute() === false) {
                    $this->connect->rollback();
                    return false;
                }
                $stmtInsertLink->execute();
            }
        }
        $stmtSelectGenre->close();
        $stmtInsertLink->close();
        $this->connect->commit();
        return true;
    }
}