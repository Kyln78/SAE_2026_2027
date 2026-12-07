<?php
require 'includes/auth.php';
require 'includes/db.php';

$titre  = 'MBC – Classement';
$page   = 'leaderboard';
$joueurs = [];
$connexion = connecter();
if ($connexion) {
    $joueurs = classement($connexion, 20);
    deconnecter($connexion);
}
include 'includes/header.php';
?>

<h1 style="font-size: 48px; text-align: center;">Classement – Jeu 1</h1>

<?php if (empty($joueurs)): ?>
    <p style="text-align: center;">Aucun temps enregistré pour le moment.</p>
<?php else: ?>
    <table class="admin-table" style="margin: 0 auto; min-width: 360px;">
        <thead>
            <tr><th>#</th><th>Joueur</th><th>Temps</th></tr>
        </thead>
        <tbody>
            <?php foreach ($joueurs as $i => $j): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($j['username']) ?></td>
                    <td><?= (int) $j['score'] ?> s</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
