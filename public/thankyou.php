<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8" />
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank you for registering.</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/../src/Views/header.php'; ?>
<div class="thank-you">
    <div class="std-container">
        <h2>Thank you for registering!</h2>
        <p>Now you can log in.</p>
        <a class="std-button" href="login.php">Sign In</a>
    </div>
</div>


<?php require_once __DIR__ . '/../src/Views/footer.php'; ?>

</body>
</html>