<?php
session_start();
if (empty($_SESSION['op_id'])) { header('Location: connexion.php'); exit; }
$role = $_SESSION['op_role'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo - tableau de bord</title>
    <link rel="stylesheet" href="../static/interne.css">
</head>
<body>
    <header class="bandeau">
        <h1>Wakdo - tableau de bord</h1>
        <nav>
            <span><?= htmlspecialchars($_SESSION['op_nom']) ?> (<?= htmlspecialchars($role) ?>)</span>
            <a href="deconnexion.php">Se deconnecter</a>
        </nav>
    </header>
    <main class="bloc">
        <h2>Que veux-tu faire ?</h2>
        <ul class="liens">
            <?php if ($role === 'admin' || $role === 'cuisine'): ?>
                <li><a href="cuisine.php">Ecran cuisine</a></li>
            <?php endif; ?>
            <?php if ($role === 'admin' || $role === 'comptoir'): ?>
                <li><a href="comptoir.php">Ecran comptoir</a></li>
            <?php endif; ?>
        </ul>
    </main>
</body>
</html>
