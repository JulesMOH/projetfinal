<?php
// service/commander.php - recoit une commande envoyee par la borne (POST JSON)
// on cree la commande puis ses lignes, le tout dans une transaction
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../noyau/Commande.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['erreur' => 'POST attendu']);
    exit;
}

$json = json_decode(file_get_contents('php://input'), true);

if (!is_array($json) || empty($json['numero']) || empty($json['lignes'])) {
    http_response_code(400);
    echo json_encode(['erreur' => 'donnees invalides']);
    exit;
}

$pdo = Bdd::pdo();
$pdo->beginTransaction();

try {
    $c = new Commande();
    $c->numero  = (int) $json['numero'];
    $c->formule = ($json['formule'] ?? 'sur_place') === 'emporter' ? 'emporter' : 'sur_place';
    $c->total   = (float) ($json['total'] ?? 0);
    $c->etat    = 'arrivee';
    $id = $c->garder();

    foreach ($json['lignes'] as $l) {
        Commande::poserLigne(
            $id,
            (string) ($l['nom'] ?? 'plat'),
            (float)  ($l['prix'] ?? 0),
            (int)    ($l['quantite'] ?? 1)
        );
    }

    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['erreur' => 'enregistrement impossible']);
    exit;
}

// petite estimation d'attente pour faire joli sur le ticket
$attente = random_int(4, 12);
echo json_encode(['ok' => true, 'commande_id' => $id, 'attente' => $attente]);
