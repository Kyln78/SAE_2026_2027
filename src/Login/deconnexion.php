<?php
require '../includes/auth.php';
$racine = '../';
deconnecterUtilisateur();
header('Location: ../index.php');
exit;
