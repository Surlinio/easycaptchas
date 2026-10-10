<?php

declare(strict_types=1);

session_start();
require dirname(__DIR__).'/src/EasyCaptchas.php';

use Surlinio\EasyCaptchas\EasyCaptchas;

$captcha = new EasyCaptchas();
$challenge = $captcha->create('test');

if (!preg_match('/^[a-f0-9]{36}$/', $challenge['id'])) {
    throw new RuntimeException('The challenge ID has an unexpected format.');
}

$png = $captcha->renderPng($challenge['id'], 'test');
if (!str_starts_with($png, "\x89PNG\r\n\x1a\n")) {
    throw new RuntimeException('The image output is not a PNG.');
}

$challenge = $captcha->create('verify');
$sessionChallenge = $_SESSION['easycaptcha_challenges'][$challenge['id']] ?? null;
$answer = is_array($sessionChallenge) ? (string) ($sessionChallenge['plain_answer'] ?? '') : '';

if ($answer === '' || !$captcha->verify($challenge['id'], $answer, 'verify')) {
    throw new RuntimeException('A valid code was not accepted.');
}

if ($captcha->verify($challenge['id'], $answer, 'verify')) {
    throw new RuntimeException('A used code was accepted again.');
}

echo "EasyCaptchas tests passed.\n";
