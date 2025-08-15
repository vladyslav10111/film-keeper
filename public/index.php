<?php

session_start();

require __DIR__ . '/../vendor/autoload.php';

use FilmKeeper\Core\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$db = new Database();
$conn = $db->getConnection(); ?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FilmKeeper</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../src/Views/header.php'; ?>

<section class="first-screen">
    <div class="std-container">
        <h1 class="first-screen__heading">
            <strong>Build</strong> Your Ultimate Movie <strong>Collection</strong>
        </h1>

        <p class="first-screen__text">
            Easily add, search, and organize your favorite films. Keep your movie collection just the way you like it — all in one place.
        </p>

        <a href="/profile" class="first-screen__button std-button">
            Get Started
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/../src/Views/footer.php'; ?>
</body>
</html>
