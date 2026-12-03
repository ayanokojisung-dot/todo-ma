<?php
require __DIR__ . '/../../src/Taches.php';

header('Content-Type: application/json; charset=utf-8');
$dossier = getenv('DATA_DIR') ?: __DIR__ . '/../../data';
$taches = new Taches($dossier);

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        echo json_encode($taches->toutes(), JSON_UNESCAPED_UNICODE);
        break;
    case 'POST':
        $corps = json_decode(file_get_contents('php://input'), true);
        try {
            $nouvelle = $taches->ajouter($corps['titre'] ?? '');
            http_response_code(201);
            echo json_encode($nouvelle, JSON_UNESCAPED_UNICODE);
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo json_encode(['erreur' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
        }
        break;
    case 'DELETE':
        $ok = $taches->supprimer((int)($_GET['id'] ?? 0));
        http_response_code($ok ? 200 : 404);
        echo json_encode(['supprime' => $ok]);
        break;
    default:
        http_response_code(405);
        echo json_encode(['erreur' => 'Méthode non autorisée']);
}
