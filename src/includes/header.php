<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

$titre = $titre ?? 'MBC – Accueil';
$page  = $page ?? 'index.php';
$racine = $racine ?? '';

$role = $_SESSION['role'];
if ($role === 'adminsys') {
    $liens = [
            'index'     => ['libelle' => 'Accueil',        'url' => 'index.php'],
            'profil'    => ['libelle' => 'Profil',         'url' => 'profil.php'],
    ];
}else{
    $liens = [
            'index' => ['libelle' => 'Accueil', 'url' => 'index.php'],
            'module' => ['libelle' => 'Modules de jeu', 'url' => 'module.php'],
            'leaderboard' => ['libelle' => 'Classement', 'url' => 'leaderboard.php'],
            'profil' => ['libelle' => 'Profil', 'url' => 'profil.php'],
            'connexion' => ['libelle' => 'Connexion', 'url' => 'Login/connexion.php'],
            'incription' => ['libelle' => 'Inscription', 'url' => 'Login/inscription.php'],
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre) ?></title>
    <link rel="stylesheet" href="<?= $racine ?>CSS/style.css">
</head>
<body>

<header>
    <h1>Mystery, Brain & Challenges</h1>
    <nav>
        <ul class="menu">
            <?php foreach ($liens as $id => $infos): ?>
                <li>
                    <a href="<?= htmlspecialchars($racine . $infos['url']) ?>"
                       class="<?= ($id === $page) ? 'active' : '' ?>">
                        <?= htmlspecialchars($infos['libelle']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
