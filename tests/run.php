<?php

declare(strict_types=1);

session_start();
require dirname(__DIR__).'/src/EasyCaptcha.php';

use Surlinio\EasyCaptcha\EasyCaptcha;

$captcha = new EasyCaptcha();
$challenge = $captcha->create('test');

if (!preg_match('/^[a-f0-9]{36}$/', $challenge['id'])) {
    throw new RuntimeException('De challenge-id heeft een onverwacht formaat.');
}

$png = $captcha->renderPng($challenge['id'], 'test');
if (!str_starts_with($png, "\x89PNG\r\n\x1a\n")) {
    throw new RuntimeException('De afbeeldingsuitvoer is geen PNG.');
}

$challenge = $captcha->create('verify');
$sessionChallenge = $_SESSION['easycaptcha_challenges'][$challenge['id']] ?? null;
$answer = is_array($sessionChallenge) ? (string) ($sessionChallenge['plain_answer'] ?? '') : '';

if ($answer === '' || !$captcha->verify($challenge['id'], $answer, 'verify')) {
    throw new RuntimeException('Een geldige code werd niet geaccepteerd.');
}

if ($captcha->verify($challenge['id'], $answer, 'verify')) {
    throw new RuntimeException('Een gebruikte code werd opnieuw geaccepteerd.');
}

echo "EasyCaptcha tests geslaagd.\n";
