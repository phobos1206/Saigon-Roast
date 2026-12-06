<?php /** @var string $content  @var string $title  @var array|null $flash  @var array|null $user */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title) ?> – Saigon Roast</title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e(link_to('home')) ?>">☕ Saigon Roast</a>
    <nav aria-label="Main navigation">
        <a href="<?= e(link_to('cart')) ?>">Cart</a>
        <a href="<?= e(url('orders')) ?>">My orders</a>
        <a href="<?= e(url('orders/lookup')) ?>">Find my order</a>
    </nav>
</header>

<main class="container">
    <?php if (!empty($flash)): ?>
        <p class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></p>
    <?php endif; ?>

    <?= $content ?>
</main>

<footer class="site-footer">
    <p>Saigon Roast · Web Programming course project · Team WEB_2627302_05</p>
</footer>

<?php if (!empty($scripts)): foreach ($scripts as $script): ?>
    <script src="<?= e(asset($script)) ?>"></script>
<?php endforeach; endif; ?>
</body>
</html>
