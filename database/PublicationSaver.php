<?php
namespace lab6\database;

use lab6\model\abstract\Publication;
use lab6\model\books\Book;
use mysqli;

class PublicationSaver implements PublicationSaverInterface
{
    public function __construct(private mysqli $connect) {}

    public function savePublication(Publication $publication): bool
    {
        $this->connect->begin_transaction();

        // --- ШАГ 1: Сохранение основного издания в таблицу 'books' ---
        $sql = "INSERT INTO books (book_type, title, publication_year, isbn, age_category) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->connect->prepare($sql);
        if (!$stmt) { $this->connect->rollback(); return false; }

        $type = $publication->getType();
        $title = $publication->getTitle();
        $publication_year = $publication->getPublicationYear();

        $isbn = ($publication instanceof Book) ? $publication->getIsbn() : null;
        $age_category = ($publication instanceof Book) ? $publication->getAgeCategory() : null;

        $stmt->bind_param("ssiss", $type, $title, $publication_year, $isbn, $age_category);
        if (!$stmt->execute()) { $this->connect->rollback(); return false; }

        $book_id = $this->connect->insert_id;
        $stmt->close();
        if ($publication instanceof Book && !empty($publication->getAuthors())) {
            $authors = $publication->getAuthors();
            if (is_string($authors)) {
                $authors = array_map('trim', explode(',', $authors));
            }
            $stmtFindAuthor = $this->connect->prepare("SELECT id FROM authors WHERE full_name = ?");
            $stmtInsertAuthor = $this->connect->prepare("INSERT INTO authors (full_name) VALUES (?)");
            $stmtLinkAuthor = $this->connect->prepare("INSERT INTO book_authors (book_id, author_id) VALUES (?, ?)");

            if (!$stmtFindAuthor || !$stmtInsertAuthor || !$stmtLinkAuthor) { $this->connect->rollback(); return false; }

            foreach ($authors as $authorName) {
                if (empty($authorName)) continue;
                $stmtFindAuthor->bind_param('s', $authorName);
                $stmtFindAuthor->execute();
                $authorRow = $stmtFindAuthor->get_result()->fetch_assoc();

                $authorId = null;
                if ($authorRow) {
                    $authorId = $authorRow['id'];
                } else {
                    $stmtInsertAuthor->bind_param('s', $authorName);
                    if (!$stmtInsertAuthor->execute()) { $this->connect->rollback(); return false; }
                    $authorId = $this->connect->insert_id;
                }

                $stmtLinkAuthor->bind_param('ii', $book_id, $authorId);
                if (!$stmtLinkAuthor->execute() && $this->connect->errno !== 1062) {
                    $this->connect->rollback(); return false;
                }
            }
            $stmtFindAuthor->close(); $stmtInsertAuthor->close(); $stmtLinkAuthor->close();
        }

        // --- ШАГ 3: Обработка жанров (только для книг) ---
        if ($publication instanceof Book && !empty($publication->getGenres())) {
            $stmtFindGenre = $this->connect->prepare("SELECT id FROM genres WHERE name = ?");
            $stmtLinkGenre = $this->connect->prepare("INSERT INTO book_genres (book_id, genre_id) VALUES (?, ?)");

            if (!$stmtFindGenre || !$stmtLinkGenre) { $this->connect->rollback(); return false; }

            foreach ($publication->getGenres() as $genreName) {
                if (empty($genreName)) continue;
                $stmtFindGenre->bind_param('s', $genreName);
                $stmtFindGenre->execute();
                $genreRow = $stmtFindGenre->get_result()->fetch_assoc();

                if ($genreRow) {
                    $stmtLinkGenre->bind_param('ii', $book_id, $genreRow['id']);
                    if (!$stmtLinkGenre->execute() && $this->connect->errno !== 1062) {
                        $this->connect->rollback(); return false;
                    }
                }
            }
            $stmtFindGenre->close(); $stmtLinkGenre->close();
        }

        $this->connect->commit();
        return true;
    }
}