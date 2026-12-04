<?php
require '../includes/auth.php';
require '../includes/log.php';
$racine = '../';
if (estConnecte()) {
    ecrireLog('Déconnexion');
}
deconnecterUtilisateur();
header('Location: ../index.php');
exit;
