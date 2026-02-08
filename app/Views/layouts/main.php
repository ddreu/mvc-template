<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? config('app_name')) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/app.css')) ?>">
</head>
<body>
<header>
    <h1><?= htmlspecialchars(config('app_name', 'PHP MVC Starter')) ?></h1>
    <nav>
        <?php if (is_authenticated()): ?>
            <a href="<?= htmlspecialchars(url('/dashboard')) ?>">Dashboard</a>
            <form method="post" action="<?= htmlspecialchars(url('/logout')) ?>" style="display:inline">
                <button type="submit">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?= htmlspecialchars(url('/login')) ?>">Login</a>
        <?php endif; ?>
    </nav>
</header>
<main>
    <?= $content ?>
</main>
<script src="<?= htmlspecialchars(asset('js/app.js')) ?>" defer></script>
</body>
</html>
