<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/../../src/Views/header.php'; ?>

<section class="my-account">
    <div class="std-container">
        <h1 class="h2 my-account__heading"><strong>My</strong> Movie Library</h1>

        <div class="my-account__forms">
            <div class="my-account__form">
                <h3 class="my-account__form-heading">Add Movie</h3>

                <form method="post" action="">
                    <input type="hidden" name="action" value="add">
                    <label class="my-account__label">
                        <input type="text" name="title" required placeholder="Name of the movie" autocomplete="off">
                    </label>

                    <label class="my-account__label">
                        <input type="number" name="year" min="1850" max="2025" required placeholder="Release" autocomplete="off">
                    </label>

                    <label class="my-account__label my-account__label-full">
                        <select name="format" required>
                            <option value="" disabled selected>Format</option>
                            <option value="VHS">VHS</option>
                            <option value="DVD">DVD</option>
                            <option value="Blu-ray">Blu-ray</option>
                        </select>
                    </label>

                    <label class="my-account__label my-account__label-full">
                        <textarea type="text" name="actors" placeholder="Actors (through whom)" required
                                  autocomplete="off"></textarea>
                    </label>

                    <button class="std-button" type="submit">Add</button>
                </form>
            </div>

            <svg width="1" height="400" viewBox="0 0 1 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                <line x1="0.5" y1="2.18557e-08" x2="0.499983" y2="400" stroke="#14001E"/>
            </svg>

            <div class="my-account__form">
                <h3 class="my-account__form-heading">Import movies from TXT</h3>

                <form action="" method="post" enctype="multipart/form-data">
                    <input class="file-input" type="file" name="movies_file" accept=".txt" required>
                    <button class="std-button" type="submit">Import</button>
                </form>
            </div>

        </div>
        <?php if ($message): ?>
            <p class="message"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE) ?></p>
        <?php endif; ?>

        <div class="my-account__search">
            <h3 class="my-account__search-heading">
                Search Movies
            </h3>

            <form method="get" action="">
                <label>
                    <input type="text" name="search" placeholder="Search Here..." autocomplete="off"
                           value="<?= htmlspecialchars($search ?? '') ?>">
                </label>

                <div class="my-account__search-buttons">
                    <button class="std-button" type="submit">Search</button>
                    <a class="std-button" href="profile.php">Clear</a>
                </div>
            </form>
        </div>

        <div class="my-account__movies">

            <div class="my-account__movies-header">
                <h3 class="my-account__movies-heading">
                    Your <strong>Movies</strong>
                </h3>

                <div class="my-account__movies-sorted">
                    <form method="get" action="">
                        <input type="hidden" name="sort" value="ASC">
                        <button class="std-button" type="submit">Sort A to Z</button>
                    </form>
                    <form method="get" action="">
                        <input type="hidden" name="sort" value="DESC">
                        <button class="std-button" type="submit">Sort Z to A</button>
                    </form>
                </div>
            </div>


            <div class="my-account__movies-list">
                <?php if ($movies): ?>
                    <ul>
                        <?php foreach ($movies as $movie): ?>
                            <li>
                                <strong class="movie-name"><?= htmlspecialchars($movie['title']) ?></strong>
                                <div class="movie-row">
                                    (<?= htmlspecialchars($movie['year']) ?>) - <?= htmlspecialchars($movie['format']) ?>
                                </div>

                                <?php
                                $stmtActors = $db->prepare("SELECT name FROM actors WHERE movie_id = :movie_id");
                                $stmtActors->execute([':movie_id' => $movie['id']]);
                                $actors = $stmtActors->fetchAll(PDO::FETCH_COLUMN); ?>
                                <div class="actors">
                                    <p>
                                        <?php echo $actors ? htmlspecialchars(implode(', ', $actors)) : 'No actors'; ?>
                                    </p>

                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="delete_id" value="<?= $movie['id'] ?>">
                                        <button class="std-button" type="submit" onclick="return confirm('Delete this movie?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>


                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No Movies</p>
                <?php endif; ?>
            </div>

            <a class="std-button logout-button" href="logout.php">Logout</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../../src/Views/footer.php'; ?>

</body>
</html>
