<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary" aria-label="Main Navigation">
            <div class="container">
                <a class="navbar-brand fw-bold" href="index.php">Pet Adoption Board</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="pets.php">View Pets</a></li>
                        <?php if (function_exists('isAdmin') && isAdmin()): ?>
                            <li class="nav-item"><a class="nav-link" href="addpet.php">Add a Pet</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="contact.php">Contact Admin</a></li>
                        <?php if (function_exists('isAdmin') && isAdmin()): ?>
                            <li class="nav-item"><a class="nav-link text-warning fw-bold" href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>)</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link text-warning fw-bold" href="login.php">Admin Login</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-4 flex-grow-1">
        <?= $output ?>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p class="mb-0">&copy; <?= date('Y') ?> Greenwich IT Solutions - Pet Adoption Board</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>