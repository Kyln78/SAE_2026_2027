<?php
const LOG_FICHIER = __DIR__ . '/../logs/activite.log';

function ecrireLog(string $action, string $detail = ''): void
{
    $dossier = dirname(LOG_FICHIER);
    if (!is_dir($dossier)) {
        @mkdir($dossier, 0750, true);
    }
    $utilisateur = $_SESSION['identifiant'] ?? 'visiteur';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '-';
    $nettoyer = fn(string $s): string => str_replace(["\r", "\n"], ' ', $s);

    $ligne = sprintf(
        "[%s] %s | %s | %s%s\n",
        date('Y-m-d H:i:s'),
        $ip,
        $nettoyer($utilisateur),
        $nettoyer($action),
        $detail !== '' ? ' | ' . $nettoyer($detail) : ''
    );
    @file_put_contents(LOG_FICHIER, $ligne, FILE_APPEND | LOCK_EX);
}

function lireLogs(int $max = 200): array
{
    if (!is_file(LOG_FICHIER)) {
        return [];
    }
    $lignes = file(LOG_FICHIER, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    return array_reverse(array_slice($lignes, -$max));
}
