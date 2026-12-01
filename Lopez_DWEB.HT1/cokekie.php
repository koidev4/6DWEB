<?php 

$user = "Ron";
$greet = "Hello, " . $user . "!";


if ($user != '' && $user != ' '){
    $greet = "Welcome back, " . $user . "!";
}

$product = "Cokekies";
$cost = 10;
$subtotal = 0;
$totals = array();

for ($i = 1; $i <= 15; $i++) {
    $subtotal = $cost * $i;
    $discount = ($subtotal / 100) * ($i * 4);
    $value = $subtotal - $discount;
    $totals[$i] = $value;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baked by Dags</title>
    <link rel="stylesheet" href="/css/styles.css">

</head>
<body>
    <?php require 'includes/header.php'?>
    <h1><?php echo $greet ?></h1>
    <h2><?php echo $product ?> Discounts!</h2>

    <table class="table">
        <tr>
            <th>Packs</th>
            <th>Prices</th>
        </tr>

        <?php foreach($totals as $key => $value) { ?>
            <tr>
                <td><?= $key; echo ($key > 1) ? " packs" : " pack"; ?></td>
                <td>$<?= $value ?></td>
            </tr>
        <?php } ?>

    </table>
</body>
    <?php require 'includes/footer.php'?>
</html>

