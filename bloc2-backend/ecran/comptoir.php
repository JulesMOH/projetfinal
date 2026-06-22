<?php
session_start();
require_once __DIR__ . '/../noyau/Commande.php';

if (empty($_SESSION['op_id']) || !in_array($_SESSION['op_role'] ?? '', ['admin','comptoir'], true)) {
    header('Location: connexion.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $row = Commande::parId((int) $_POST['id']);
    if ($row !== null && $row['etat'] === 'pret') {
        $c = new Commande();
        $c->id = (int) $row['id'];
        $c->avancer('cloturee');
    }
    header('Location: comptoir.php'); exit;
}

$liste = Commande::pourComptoir();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo - comptoir</title>
    <link rel="stylesheet" href="../static/interne.css">
</head>
<body>
    <header class="bandeau">
        <h1>Comptoir - remise</h1>
        <nav><a href="bord.php">retour</a></nav>
    </header>
    <main class="bloc">
        <p><?= count($liste) ?> commande<?= count($liste) > 1 ? 's' : '' ?> prete<?= count($liste) > 1 ? 's' : '' ?></p>
        <ul class="liste-cmd">
            <?php foreach ($liste as $c): ?>
                <li>
                    <strong>N° appel <?= htmlspecialchars($c['numero']) ?></strong>
                    - <?= $c['formule'] === 'sur_place' ? 'sur place' : 'a emporter' ?>
                    - <?= number_format($c['total'], 2) ?> €
                    <form method="post" style="display:inline">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button>Remettre</button>
                    </form>
                </li>
            <?php endforeach; ?>
            <?php if (count($liste) === 0): ?>
                <li>rien a remettre pour le moment</li>
            <?php endif; ?>
        </ul>
    </main>
</body>
</html>
