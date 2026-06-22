<?php
// service/menu.php - renvoie la carte au format json
// utilise par la borne client (bloc 1)
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../noyau/Plat.php';

$rubrique = $_GET['rubrique'] ?? null;
$data = $rubrique
    ? Plat::parRubrique($rubrique)
    : Plat::lister();

echo json_encode($data, JSON_UNESCAPED_UNICODE);
