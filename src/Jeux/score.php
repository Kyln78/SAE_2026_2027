<?php
require '../includes/auth.php';
require '../includes/db.php';
require '../includes/log.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['statut' => 'erreur']);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'debut') {
    $_SESSION['jeu1_debut'] = microtime(true);
    echo json_encode(['statut' => 'ok']);
    exit;
}

if ($action === 'fin') {
    if (!estConnecte()) {
        echo json_encode(['statut' => 'non_connecte']);
        exit;
    }
    $debut = $_SESSION['jeu1_debut'] ?? null;
    unset($_SESSION['jeu1_debut']);
    if ($debut === null) {
        echo json_encode(['statut' => 'erreur']);
        exit;
    }
    $temps = max(1, (int) round(microtime(true) - $debut));

    $connexion = connecter();
    if (!$connexion) {
        echo json_encode(['statut' => 'erreur']);
        exit;
    }
    $record = enregistrerTemps($connexion, (int) $_SESSION['user_id'], $temps);
    $res = mysqli_query($connexion, 'SELECT score FROM utilisateurs WHERE id = ' . (int) $_SESSION['user_id']);
    $score = $res ? (int) (mysqli_fetch_assoc($res)['score'] ?? $temps) : $temps;
    deconnecter($connexion);

    ecrireLog('Fin de partie Jeu 1', 'temps=' . $temps . 's');
    echo json_encode(['statut' => 'ok', 'temps' => $temps, 'record' => $record, 'score' => $score]);
    exit;
}

http_response_code(400);
echo json_encode(['statut' => 'erreur']);
