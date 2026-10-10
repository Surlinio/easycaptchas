# EasyCaptchas

A free, self-hosted and privacy-friendly CAPTCHA solution for PHP forms. EasyCaptchas uses PHP sessions and never sends visitor data to third parties.

## Installation

```bash
composer require surlinio/easycaptchas
```

Requirements: PHP 8.1 or newer, PHP sessions and the GD extension.

## Create a challenge

```php
<?php

session_start();
require __DIR__.'/vendor/autoload.php';

use Surlinio\EasyCaptchas\EasyCaptchas;

$captcha = new EasyCaptchas();
$challenge = $captcha->create('contact');
```

Add the challenge to your form:

```php
<input type="hidden" name="captcha_id"
       value="<?= htmlspecialchars($challenge['id'], ENT_QUOTES, 'UTF-8') ?>">

<img src="/captcha-image.php?id=<?= rawurlencode($challenge['id']) ?>&amp;scope=contact"
     width="250" height="82" alt="Six-character security code">

<input name="captcha_answer" maxlength="6" autocomplete="off">
```

## Image endpoint

Create `captcha-image.php` in your public web directory:

```php
<?php

session_start();
require dirname(__DIR__).'/vendor/autoload.php';

use Surlinio\EasyCaptchas\EasyCaptchas;

$captcha = new EasyCaptchas();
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

## Verify the answer

```php
$valid = $captcha->verify(
    (string) ($_POST['captcha_id'] ?? ''),
    (string) ($_POST['captcha_answer'] ?? ''),
    'contact',
);

if (!$valid) {
    $errors['captcha_answer'] = 'The code is incorrect or has expired.';
}
```

By default, codes expire after five minutes, allow no more than three attempts and are removed immediately after successful verification.

## License

EasyCaptchas is free and open-source software released under the [MIT License](LICENSE).
