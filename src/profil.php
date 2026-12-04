<?php
require 'includes/auth.php';
require 'includes/db.php';
require 'includes/log.php';

if (!estConnecte()){
    header('Location: Login/connexion.php');
    exit;
}

$role    = $_SESSION['role'];
$message = '';

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

if ($role === 'adminweb' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer_id'])) {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        $message = 'Requête invalide.';
    } else {
        $idASupprimer = (int) $_POST['supprimer_id'];
        $connexion = connecter();
        if ($connexion && supprimerJoueur($connexion, $idASupprimer)) {
            ecrireLog('Désinscription joueur', 'id=' . $idASupprimer);
            $message = 'Le joueur a été désinscrit.';
        } else {
            $message = 'Impossible de désinscrire ce joueur.';
        }
        deconnecter($connexion);
    }
}

$joueurs = [];
if ($role === 'adminweb') {
    $connexion = connecter();
    if ($connexion) {
        $joueurs = listerJoueurs($connexion);
        deconnecter($connexion);
    }
}

$logs = [];
if ($role === 'adminsys') {
    $logs = lireLogs(200);
    ecrireLog('Consultation du journal d\'activité');
}

$titre = 'MBC – Profil';
$page  = 'profil';
include 'includes/header.php';
?>

<h1 style="font-size: 48px; text-align: center;">Profil utilisateur</h1>

<?php if ($role === 'adminweb'): ?>
    <section class="admin admin-web">
        <div class="admin-entete">
            <span class="admin-badge">Administrateur web</span>
            <h2>Espace administrateur web</h2>
            <p>Bonjour <strong><?= e($_SESSION['identifiant']) ?></strong>, gérez ici les joueurs de la plateforme.</p>
        </div>

        <div class="admin-corps">
            <div class="admin-stats">
                <div class="admin-stat"><span><?= count($joueurs) ?></span> joueur(s) inscrit(s)</div>
            </div>

            <h3>Gestion des joueurs inscrits</h3>
            <p class="admin-aide">Vous pouvez désinscrire un joueur qui en a fait la demande.</p>

            <?php if ($message): ?>
                <p class="admin-message"><?= e($message) ?></p>
            <?php endif; ?>

            <?php if (empty($joueurs)): ?>
                <p class="admin-vide">Aucun joueur inscrit pour le moment.</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                    <tr><th>Identifiant</th><th class="admin-col-action">Action</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($joueurs as $j): ?>
                        <tr>
                            <td><?= e($j['username']) ?></td>
                            <td class="admin-col-action">
                                <form method="post" action="profil.php"
                                      onsubmit="return confirm('Désinscrire ce joueur ?');">
                                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                    <input type="hidden" name="supprimer_id" value="<?= (int) $j['id'] ?>">
                                    <button type="submit" class="btn-danger">Désinscrire</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div class="admin-pied"><a href="Login/deconnexion.php">Se déconnecter</a></div>
    </section>
<?php endif;?>

<?php if ($role === 'adminsys'): ?>
    <section class="admin admin-sys">
        <div class="admin-entete">
            <span class="admin-badge">Administrateur système</span>
            <h2>Espace administrateur système</h2>
            <p>Bonjour <strong><?= e($_SESSION['identifiant']) ?></strong>, voici l'activité de la plateforme.</p>
        </div>

        <div class="admin-corps">
            <h3>Journal d'activité de la plateforme</h3>
            <p class="admin-aide">Les 200 dernières actions enregistrées (la plus récente en premier).</p>

            <?php if (empty($logs)): ?>
                <p class="admin-vide">Le journal est vide.</p>
            <?php else: ?>
                <div class="log-console">
                    <?php foreach ($logs as $ligne):
                        $parts  = explode(' | ', $ligne, 4);
                        $action = $parts[3] ?? ($parts[2] ?? '');
                        $classe = '';
                        if (stripos($action, 'Échec') === 0)            $classe = 'log-ko';
                        elseif (stripos($action, 'Désinscription') === 0) $classe = 'log-warn';
                        elseif (stripos($action, 'Connexion') === 0 || stripos($action, 'Inscription') === 0) $classe = 'log-ok';
                        ?>
                        <div class="log-ligne <?= $classe ?>">
                            <span class="log-date"><?= e($parts[0] ?? '') ?></span>
                            <span class="log-ip"><?= e($parts[1] ?? '') ?></span>
                            <span class="log-user"><?= e($parts[2] ?? '') ?></span>
                            <span class="log-action"><?= e($parts[3] ?? '') ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="admin-pied"><a href="Login/deconnexion.php">Se déconnecter</a></div>
    </section>
<?php endif;?>

<?php if ($role !== 'adminweb' && $role !== 'adminsys'): ?>
    <h2 class ="head-card">Espace utilisateur</h2>
    <p class ="body-card">Bonjour <strong><?= e($_SESSION['identifiant']) ?></strong>, vous êtes connecté</p>
    <p class = "footer-card"><a href="Login/deconnexion.php">Se déconnecter</a></p>
<?php endif;?>
<?php include 'includes/footer.php'; ?>
