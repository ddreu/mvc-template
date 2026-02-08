<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Login') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/app.css')) ?>">
</head>
<body class="auth-page">
<main class="auth-wrapper">
    <h1><?= htmlspecialchars(config('app_name', 'PHP MVC Starter')) ?></h1>
    <?= $content ?>
</main>
<script src="<?= htmlspecialchars(asset('js/app.js')) ?>" defer></script>
</body>
</html>
