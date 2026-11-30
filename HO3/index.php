<?php
declare(strict_types=1);
require 'includes/data.php';
require 'includes/functions.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Home - <?= $shopName ?></title>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main>
    <h2>Welcome to <?= $shopName ?>!</h2>
    <p>Freshly baked cookies made every day.</p>
        <?php
            $hour = (int) date('G');
            $openHour = 8;
            $closeHour = 18;
        ?>

    <h3>Today's Greeting</h3>
    <?php if ($hour < 12): ?>
        <p>Good morning! Start your day with a fresh cookie.</p>
    <?php elseif ($hour < 18): ?>
        <p>Good afternoon! Time for a cookie break.</p>
    <?php else: ?>
        <p>Good evening! Treat yourself tonight.</p>
    <?php endif; ?>

    <h3>The Todays Favorites</h3>
    <ul>
        <?php for ($i = 0; $i < 2; $i++): ?>
            <li><?= $cookies[$i] ?> - <?= formatPrice($prices[$i]) ?></li>
        <?php endfor; ?>
    </ul>

    <h3>Available Today</h3>
    <ul>
        <?php for ($i = 0; $i < count($cookies); $i++): ?>
            <?php if ($stocks[$i] > 0): ?>
                <li><?= $cookies[$i] ?> - <?= getStatus($stocks[$i]) ?></li>
            <?php endif; ?>
        <?php endfor; ?>
    </ul>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>