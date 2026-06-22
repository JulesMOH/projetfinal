<?php
// connexion staff (cuisine / comptoir / admin)
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
require_once __DIR__ . '/../noyau/Operateur.php';

$msg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudonyme'] ?? '');
    $clair  = $_POST['mdp'] ?? '';

    $op = Operateur::authentifier($pseudo, $clair);
    if ($op !== null) {
        session_regenerate_id(true);
        $_SESSION['op_id']   = $op['id'];
        $_SESSION['op_nom']  = $op['pseudonyme'];
        $_SESSION['op_role'] = $op['role'];
        header('Location: bord.php');
        exit;
    }
    $msg = 'Identifiants incorrects.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo - acces equipe</title>
    <link rel="stylesheet" href="../static/interne.css">
</head>
<body class="page-connect">
    <main class="bloc-connect">
        <p class="enseigne">Wakdo</p>
        <h1>Acces equipe</h1>

        <?php if ($msg !== null): ?>
            <p class="msg-erreur" role="alert"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>

        <form method="post">
            <label>
                Pseudonyme
                <input type="text" name="pseudonyme" required autofocus autocomplete="username">
            </label>
            <label>
                Mot de passe
                <input type="password" name="mdp" required autocomplete="current-password">
            </label>
            <button type="submit">Entrer</button>
        </form>

        <p class="aide-demo">Demo (mdp <code>wakdo123</code>) :
            <code>admin</code>, <code>cuisine</code>, <code>comptoir</code></p>
    </main>
</body>
</html>
