<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

use FilmKeeper\Controllers\AuthController;

session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $auth = new AuthController();
    $message = $auth->login($email, $password);

    if ($message === 'Login is successful!') {
        header('Location: profile.php'); // автоматично в особистий кабінет
        exit;
    }


}

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../src/Views/header.php'; ?>

<section class="authorization-form">
    <div class="std-container">

        <div class="authorization-form__row">
            <h1 class="h2 authorization-form__heading">Sign <strong>In</strong></h1>

            <form method="post" action="">
                <label class="authorization-form__label">
                    <input type="email" name="email" required placeholder="Email" autocomplete="off"/>
                </label>

                <label class="authorization-form__label">
                    <input type="password" name="password" required placeholder="Password" autocomplete="off"/>
                </label>

                <button class="std-button authorization-form__button" type="submit">Login</button>
            </form>

            <?php if ($message): ?>
                <p><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE) ?></p>
            <?php endif; ?>

        </div>

    </div>
</section>

<?php require_once __DIR__ . '/../src/Views/footer.php'; ?>
</body>
</html>
