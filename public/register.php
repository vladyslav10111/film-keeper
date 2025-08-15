<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

use FilmKeeper\Controllers\AuthController;

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $auth = new AuthController();
    $message = $auth->register($email, $password);

    if ($message === 'Registration successful!') {
        header('Location: thankyou.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/../src/Views/header.php'; ?>

<?php if ($message): ?>
    <p><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE) ?></p>
<?php endif; ?>

<section class="authorization-form">
    <div class="std-container">

        <div class="authorization-form__row">
            <h1 class="h2 authorization-form__heading">Sign <strong>Up</strong></h1>

            <form method="post" action="">
                <label class="authorization-form__label">
                    <input type="email" name="email" required placeholder="Email" autocomplete="off"/>
                </label>

                <label class="authorization-form__label">
                    <input type="password" name="password" required placeholder="Password" autocomplete="off"/>
                </label>

                <button class="std-button authorization-form__button" type="submit">Registration</button>
            </form>

            <a class="authorization-form__forgot" href="login.php">Authorization</a>

        </div>

    </div>
</section>

<?php require_once __DIR__ . '/../src/Views/footer.php'; ?>

</body>
</html>
