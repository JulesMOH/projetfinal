<?php
session_start();
require_once __DIR__ . '/../noyau/Commande.php';

if (empty($_SESSION['op_id']) || !in_array($_SESSION['op_role'] ?? '', ['admin','cuisine'], true)) {
    header('Location: connexion.php'); exit;
}

// transition d'etat (formulaire)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['vers'])) {
    $row = Commande::parId((int) $_POST['id']);
    if ($row !== null && in_array($_POST['vers'], ['lancement','pret'], true)) {
        $c = new Commande();
        $c->id = (int) $row['id'];
        $c->avancer($_POST['vers']);
    }
    header('Location: cuisine.php'); exit;
}

$liste = Commande::pourCuisine();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo - cuisine</title>
    <link rel="stylesheet" href="../static/interne.css">
</head>
<body>
    <header class="bandeau">
        <h1>Cuisine</h1>
        <nav><a href="bord.php">retour</a></nav>
    </header>
    <main class="bloc">
        <p><?= count($liste) ?> commande<?= count($liste) > 1 ? 's' : '' ?> a traiter</p>
        <table class="cadre">
            <thead><tr><th>#</th><th>N° appel</th><th>Etat</th><th>Heure</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($liste as $c): ?>
                <tr>
                    <td><?= htmlspecialchars($c['id']) ?></td>
                    <td><?= htmlspecialchars($c['numero']) ?></td>
                    <td><?= htmlspecialchars($c['etat']) ?></td>
                    <td><?= date('H:i', strtotime($c['ouverte_le'])) ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <?php if ($c['etat'] === 'arrivee'): ?>
                                <button name="vers" value="lancement">Commencer</button>
                            <?php else: ?>
                                <button name="vers" value="pret">Marquer pret</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($liste) === 0): ?>
                <tr><td colspan="5">aucune commande en cours</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
