<?php

$username = "Ron";
$pagbati = "Hello, " . $username . "!";

$offer = array('Cokekies', 6, 0.63, 0.55);
$reg_price = $offer[1] * $offer[2];
$offer_price = $offer[1] * $offer[3];
$saving = $reg_price - $offer_price;

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baked by Dags</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php require 'includes/header.php'?>
    <h1><?php echo $pagbati ?></h1>
    <h2>Welcome to Baked by Dags! where the Cookie you'll never forget lies.</h2>
    <p>Try our Deal, Limited time only. Buy <?= $offer[1] ?> pieces of <?= $offer[0] ?> for $ <?= $offer_price ?></p>
    <div class="button"><p>Save $<?= $saving ?></p></div>
    <p>from the Regular price of <?= $reg_price ?></p>
    

</body>
    <?php require 'includes/footer.php'?>
</html>