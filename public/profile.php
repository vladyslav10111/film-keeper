<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use FilmKeeper\Core\Database;
use FilmKeeper\Models\Movie;
use FilmKeeper\Controllers\MovieController;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$db = (new Database())->getConnection();
$movieModel = new Movie($db);

$controller = new MovieController($movieModel, $_SESSION['user_id']);
$controller->handleRequest();
$message = '';

$message = $controller->message;
$movies = $controller->movies;

require_once __DIR__ . '/../src/Views/view_profile.php';
