<?php
const RECAPTCHA_SITE_KEY   = '6Lf6_jQuAAAAAIQRTzOJEYXcdBOJodiJrzykMYNb';
const RECAPTCHA_SECRET_KEY = '6Lf6_jQuAAAAAMaX8ByuIEFSiHMIew0b49tcAWPW';

function verifierCaptcha(?string $reponse): bool
{
    if (empty($reponse)) {
        return false;
    }

    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $donnees = http_build_query([
        'secret'   => RECAPTCHA_SECRET_KEY,
        'response' => $reponse,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
    ]);

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $donnees,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 5,
        ]);
        $resultat = curl_exec($ch);
        curl_close($ch);
    } else {
        $contexte = stream_context_create(['http' => [
            'method'  => 'POST',
            'header'  => 'Content-Type: application/x-www-form-urlencoded',
            'content' => $donnees,
            'timeout' => 5,
        ]]);
        $resultat = @file_get_contents($url, false, $contexte);
    }

    if ($resultat === false || $resultat === null) {
        return false;
    }
    $data = json_decode($resultat, true);
    return !empty($data['success']);
}
