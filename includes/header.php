<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KayakShop - Kayaks Premium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/php_exam/assets/css/style.css">
</head>
<body>

<header>
    <div class="container">
        <a href="/php_exam/index.php" class="logo">KAYAKSHOP</a>
        <nav>
            <ul class="nav-menu">
                <li><a href="/php_exam/index.php" class="nav-link">Boutique</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="/php_exam/sell.php" class="nav-link">Vendre</a></li>
                    <li><a href="/php_exam/cart.php" class="nav-link">Panier</a></li>
                    <li><a href="/php_exam/account.php" class="nav-link">Compte</a></li>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="/php_exam/admin/index.php" class="nav-link">Admin</a></li>
                    <?php endif; ?>
                    <li><a href="/php_exam/logout.php" class="btn btn-outline">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="/php_exam/login.php" class="nav-link">Connexion</a></li>
                    <li><a href="/php_exam/register.php" class="btn btn-primary">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
