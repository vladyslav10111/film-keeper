<?php
namespace FilmKeeper\Controllers;

class MovieController
{
    private $movieModel;
    private $userId;
    public $message = '';
    public $movies = [];

    public function __construct($movieModel, $userId)
    {
        $this->movieModel = $movieModel;
        $this->userId = $userId;
    }

    public function handleRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_FILES['movies_file'])) {
                $this->importMovies();
            } else {
                $action = $_POST['action'] ?? '';
                if ($action === 'add') $this->addMovie();
                if ($action === 'delete') $this->deleteMovie();
            }
        }

        $this->handleMessages();
        $this->loadMovies();
    }

    private function handleMessages(): void
    {
        if (isset($_GET['added'])) {
            if ($_GET['added'] == '1') {
                $this->message = 'Movie successfully added!';
            } else {
                $this->message = 'An error occurred while adding the movie.';
            }
        }

        if (isset($_GET['deleted'])) {
            $this->message = $_GET['deleted'] == '1' ? 'The movie has been removed!' : 'Error deleting movie.';
        }

        if (isset($_GET['imported'])) {
            $this->message = $_GET['imported'] == '1' ? 'Movies successfully imported!' : 'Error importing movies.';
        }

        if (isset($_GET['imported'])) {
            if ($_GET['imported'] == '1') {
                $this->message = 'Movies successfully imported!';
            } elseif ($_GET['imported'] == '0') {
                $this->message = 'The file is empty!';
            } else {
                $this->message = 'Error importing movies.';
            }
        }
    }

    private function loadMovies(): void
    {
        global $db;

        $sortOrder = strtoupper($_GET['sort'] ?? 'ASC');
        if (!in_array($sortOrder, ['ASC', 'DESC'])) $sortOrder = 'ASC';

        $search = trim($_GET['search'] ?? '');

        if ($search) {
            $sql = "SELECT DISTINCT m.* FROM movies m
                LEFT JOIN actors a ON m.id = a.movie_id
                WHERE m.user_id = :user_id
                AND (
                    m.title LIKE :search
                    OR a.name LIKE :search
                )
                ORDER BY m.title $sortOrder";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':user_id' => $this->userId,
                ':search' => '%' . $search . '%'
            ]);

            $this->movies = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } else {
            $this->movies = $this->movieModel->getAll($sortOrder);
        }
    }

    private function addMovie(): void
    {
        $uTrim = static function ($value): string {
            $value = ($value ?? '');
            return preg_replace('/^\s+|\s+$/u', '', $value);
        };

        $title       = $uTrim($_POST['title']  ?? '');
        $year        = (int)($_POST['year']    ?? 0);
        $format      = $uTrim($_POST['format'] ?? '');
        $actorsInput = $uTrim($_POST['actors'] ?? '');

        if ($title === '' || $actorsInput === '') {
            header('Location: profile.php?added=0');
            exit;
        }

        $actorParts = preg_split('/\s*,\s*/u', $actorsInput, -1, PREG_SPLIT_NO_EMPTY);

        $actors = [];
        foreach ($actorParts as $actor) {
            $actor = $uTrim($actor);

            if (!preg_match('/^[\p{L}\s\-\.,]+$/u', $actor)) {
                header('Location: profile.php?added=0'); // некоректний формат
                exit;
            }

            if ($actor !== '') {
                $actors[] = $actor;
            }
        }

        if (count($actors) === 0) {
            header('Location: profile.php?added=0');
            exit;
        }

        $result = $this->movieModel->create($title, $year, $format, $actors, $this->userId);

        if ($result === 'success') {
            header('Location: profile.php?added=1');
        } else {
            header('Location: profile.php?added=0');
        }
        exit;
    }

    private function deleteMovie(): void
    {
        $movieId = (int)($_POST['delete_id'] ?? 0);

        if ($this->movieModel->delete($movieId)) {
            header('Location: profile.php?deleted=1');
        } else {
            header('Location: profile.php?deleted=0');
        }
        exit;
    }

    private function importMovies(): void
    {
        $fileTmpPath = $_FILES['movies_file']['tmp_name'];

        if (!file_exists($fileTmpPath)) {
            header('Location: profile.php?imported=0');
            exit;
        }

        $content = trim(file_get_contents($fileTmpPath));

        if ($content === '') {
            header('Location: profile.php?imported=0');
            exit;
        }

        $moviesBlocks = preg_split("/\R{2,}/", $content);

        foreach ($moviesBlocks as $movieBlock) {
            $lines = explode("\n", trim($movieBlock));
            $movieData = [
                'title' => '',
                'year' => 0,
                'format' => '',
                'actors' => []
            ];

            foreach ($lines as $line) {
                $line = trim($line);
                if (stripos($line, 'Title:') === 0) {
                    $movieData['title'] = trim(substr($line, 6));
                } elseif (stripos($line, 'Release Year:') === 0) {
                    $movieData['year'] = (int)trim(substr($line, 13));
                } elseif (stripos($line, 'Format:') === 0) {
                    $movieData['format'] = trim(substr($line, 7));
                } elseif (stripos($line, 'Stars:') === 0) {
                    $actorsRaw = array_filter(array_map('trim', explode(',', substr($line, 6))));
                    $validActors = [];
                    foreach ($actorsRaw as $actor) {
                        if ($actor === '') continue; // пропускаємо пусті
                        if (!preg_match('/^[\p{L}\s\-\.,]+$/u', $actor)) {
                            continue 2; // пропускаємо весь блок, якщо актор некоректний
                        }
                        $validActors[] = $actor;
                    }
                    $movieData['actors'] = $validActors;
                }
            }

            if (trim($movieData['title']) === '' || $movieData['year'] === 0 || trim($movieData['format']) === '' || count($movieData['actors']) === 0) {
                continue;
            }

            $this->movieModel->createFromFile(
                $movieData['title'],
                $movieData['year'],
                $movieData['format'],
                $movieData['actors'],
                $this->userId
            );
        }

        header('Location: profile.php?imported=1');
        exit;
    }
}
