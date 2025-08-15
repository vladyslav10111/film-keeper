<?php
namespace FilmKeeper\Models;

use PDO;

class Movie
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    public function create(string $title, int $year, string $format, array $actors, int $userId): string
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
            INSERT INTO movies (title, year, format, user_id)
            VALUES (:title, :year, :format, :user_id)
        ");
            $stmt->execute([
                ':title' => $title,
                ':year' => $year,
                ':format' => $format,
                ':user_id' => $userId
            ]);

            $movieId = (int)$this->db->lastInsertId();

            if (!empty($actors)) {
                $actorStmt = $this->db->prepare("
                INSERT INTO actors (movie_id, name) 
                VALUES (:movie_id, :name)
            ");
                foreach ($actors as $actor) {
                    $actor = trim($actor);
                    if ($actor !== '') {
                        $actorStmt->execute([
                            ':movie_id' => $movieId,
                            ':name' => $actor
                        ]);
                    }
                }
            }

            $this->db->commit();
            return 'success';

        } catch (\PDOException $e) {
            $this->db->rollBack();
            if ($e->getCode() === '23000') {
                return 'exists';
            }
            return 'error';
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM movies WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getAll(string $order = 'ASC'): array
    {
        $order = strtoupper($order);
        if (!in_array($order, ['ASC', 'DESC'])) {
            $order = 'ASC';
        }

        $stmt = $this->db->query("SELECT * FROM movies ORDER BY title $order");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createFromFile(string $title, int $year, string $format, array $actors): string
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("INSERT INTO movies (title, year, format, user_id) VALUES (:title, :year, :format, :user_id)");
            $stmt->execute([
                ':title' => $title,
                ':year' => $year,
                ':format' => $format,
                ':user_id' => $_SESSION['user_id'] ?? 0
            ]);
            $movieId = (int)$this->db->lastInsertId();

            if (!empty($actors)) {
                $actorStmt = $this->db->prepare("INSERT INTO actors (movie_id, name) VALUES (:movie_id, :name)");
                foreach ($actors as $actor) {
                    $actor = trim($actor);
                    if ($actor !== '') {
                        $actorStmt->execute([
                            ':movie_id' => $movieId,
                            ':name' => $actor
                        ]);
                    }
                }
            }

            $this->db->commit();
            return 'success';

        } catch (\PDOException $e) {
            $this->db->rollBack();
            if ($e->getCode() === '23000') {
                return 'exists';
            }
            return 'error';
        }
    }
}
