<header class="header<?php echo isset($_SESSION['user_id']) ? ' header-logged' : ''; ?>">
    <div class="std-container">
        <div class="header__row">
            <a href="/index.php" class="header__logo">
                <img src="/../../assets/img/FilmKeeper.svg" alt="FilmKeeper Logo" title="FilmKeeper Logo">
            </a>

            <div class="header__buttons">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="/register" class="header__button std-button mobile-none">
                        Sign Up
                    </a>

                    <a href="/login" class="header__button std-button">
                        Sign In
                    </a>
                <?php else: ?>
                    <a href="/logout.php" class="header__button std-button">
                        Logout
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>