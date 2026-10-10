# EasyCaptcha

Een gratis, zelf gehoste en privacyvriendelijke CAPTCHA voor PHP-formulieren. EasyCaptcha gebruikt PHP-sessies en verstuurt geen bezoekersgegevens naar externe partijen.

## Installatie

```bash
composer require surlinio/easycaptcha
```

Vereisten: PHP 8.1 of nieuwer, PHP-sessies en de GD-extensie.

## Een challenge maken

```php
<?php

session_start();
require __DIR__.'/vendor/autoload.php';

use Surlinio\EasyCaptcha\EasyCaptcha;

$captcha = new EasyCaptcha();
$challenge = $captcha->create('contact');
```

Voeg de challenge toe aan je formulier:

```php
<input type="hidden" name="captcha_id"
       value="<?= htmlspecialchars($challenge['id'], ENT_QUOTES, 'UTF-8') ?>">

<img src="/captcha-image.php?id=<?= rawurlencode($challenge['id']) ?>&amp;scope=contact"
     width="250" height="82" alt="Beveiligingscode van zes tekens">

<input name="captcha_answer" maxlength="6" autocomplete="off">
```

## Afbeeldingsendpoint

Maak `captcha-image.php` in je publieke webmap:

```php
<?php

session_start();
require dirname(__DIR__).'/vendor/autoload.php';

use Surlinio\EasyCaptcha\EasyCaptcha;

$captcha = new EasyCaptcha();
$id = (string) ($_GET['id'] ?? '');
$scope = (string) ($_GET['scope'] ?? 'default');

try {
    $png = $captcha->renderPng($id, $scope);
} catch (RuntimeException) {
    http_response_code(404);
    exit;
}

header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');
echo $png;
```

## Antwoord controleren

```php
$valid = $captcha->verify(
    (string) ($_POST['captcha_id'] ?? ''),
    (string) ($_POST['captcha_answer'] ?? ''),
    'contact',
);

if (!$valid) {
    $errors['captcha_answer'] = 'De code is onjuist of verlopen.';
}
```

Codes verlopen standaard na vijf minuten, hebben maximaal drie pogingen en worden na een geslaagde controle direct verwijderd.

## Licentie

EasyCaptcha is gratis open-sourcesoftware onder de [MIT-licentie](LICENSE).
