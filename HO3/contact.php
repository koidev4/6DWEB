<?php require 'includes/data.php'; ?>



<!DOCTYPE html>
<html>
<head>
    <title>Contact - <?= $shopName ?></title>
</head>
<body>
<?php include 'includes/header.php'; ?>
<main>
    <h2>Contact Us</h2>
    <p>Email: mimiscookies@gmail.com</p>
    <p>Phone: 0951-295-6895</p>
    <p>Address: Angeles city, Pampanga</p>

    <h3>Opening Hours</h3>
    <?php
    $openHour = 8;
    $closeHour = 18;
    $days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
    $today = date('l');

    foreach ($days as $day) {
        echo $day . ": " . $openHour . "AM - " . ($closeHour - 12) . "PM";
        if ($day == $today) {
            echo " <b>(Today)</b>";
        }
        echo "<br>";
    }
    ?>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
