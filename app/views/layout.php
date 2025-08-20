<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'BookNest - Your Personal Book Collection'; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="<?php echo BASE_URL; ?>" class="logo">📚 BookNest</a>
                <ul class="nav-links">
                    <li><a href="<?php echo BASE_URL; ?>">Home</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="<?php echo BASE_URL; ?>?page=favorites">My Favorites</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=profile">Profile</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=logout">Logout</a></li>
                        <li>Welcome, <?php echo $_SESSION['username']; ?>!</li>
                    <?php else: ?>
                        <li><a href="<?php echo BASE_URL; ?>?page=login">Login</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=register">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <?php echo $content; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 BookNest - Built with PHP & Google Books API</p>
        </div>
    </footer>
</body>
</html>
