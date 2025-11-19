<?php
namespace lab6\database\finders;

use lab6\model\books\PublicationFactory;
use mysqli;
use lab6\model\abstract\Publication;

class PublicationFinder implements PublicationFinderInterface
{
    public function __construct(private mysqli $db) {}

    public function findAll(): array
    {
        $result = $this->db->query("SELECT * FROM books ORDER BY title");
        $publications = [];
        while ($row = $result->fetch_assoc()) {
            $publicationType = $row['book_type'];
            if (!$publicationType) {
                continue;
            }

            if ($publicationType === 'book') {
                $genreStmt = $this->db->prepare(
                    "SELECT g.name FROM genres g 
                     JOIN book_genres bg ON g.id = bg.genre_id 
                     WHERE bg.book_id = ?"
                );
                $genreStmt->bind_param('i', $row['id']);
                $genreStmt->execute();
                $genresResult = $genreStmt->get_result();
                $row['genres'] = array_column($genresResult->fetch_all(MYSQLI_ASSOC), 'name');
                $genreStmt->close();
            }

            $publications[] = PublicationFactory::create($publicationType, $row);
        }
        return $publications;
    }
    public function findByCriteria(array $criteria): array
    {
        // Базовый SQL-запрос с JOIN'ами всех нужных таблиц
        $sql = "SELECT DISTINCT b.* 
                FROM books b
                LEFT JOIN book_authors ba ON b.id = ba.book_id
                LEFT JOIN authors a ON ba.author_id = a.id
                LEFT JOIN book_genres bg ON b.id = bg.book_id
                LEFT JOIN genres g ON bg.genre_id = g.id
                WHERE 1"; // WHERE 1 - трюк, чтобы легко добавлять 'AND'

        $params = [];
        $types = "";
        if (!empty($criteria['title'])) {
            $sql .= " AND b.title LIKE ?";
            $params[] = '%' . $criteria['title'] . '%';
            $types .= 's';
        }
        if (!empty($criteria['author'])) {
            $sql .= " AND a.full_name LIKE ?";
            $params[] = '%' . $criteria['author'] . '%';
            $types .= 's';
        }
        if (!empty($criteria['age_category'])) {
            $sql .= " AND b.age_category = ?";
            $params[] = $criteria['age_category'];
            $types .= 's';
        }
        if (!empty($criteria['genre'])) {
            $sql .= " AND g.name = ?";
            $params[] = $criteria['genre'];
            $types .= 's';
        }
        $stmt = $this->db->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        $publications = [];
        while ($row = $result->fetch_assoc()) {
            $publications[] = PublicationFactory::create($row['book_type'], $row);
        }
        return $publications;
    }
}