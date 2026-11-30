<?php
const RECAPTCHA_SITE_KEY   = '6Lf6_jQuAAAAAIQRTzOJEYXcdBOJodiJrzykMYNb';
const RECAPTCHA_SECRET_KEY = '6Lf6_jQuAAAAAMaX8ByuIEFSiHMIew0b49tcAWPW';

function verifierCaptcha(?string $reponse): bool
{
    if (empty($reponse)) {
        return false;
    }

    $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'secret'   => RECAPTCHA_SECRET_KEY,
            'response' => $reponse,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 5,
    ]);
    $resultat = curl_exec($ch);
    curl_close($ch);

    if ($resultat === false) {
        return false;
    }
    $data = json_decode($resultat, true);
    return !empty($data['success']);
}
