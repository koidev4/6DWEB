<?php
declare(strict_types=1);
require 'includes/data.php';
require 'includes/functions.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Menu - <?= $shopName ?></title>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main>
    <h2>Cookie Menu</h2>

    <table>
        <tr>
            <th>#</th>
            <th>Cookie</th>
            <th>Price</th>
            <th>Remarks</th>
            <th>Stock</th>
            <th>Status</th>
        </tr>
        <?php for ($i = 0; $i < count($cookies); $i++): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= $cookies[$i] ?></td>
            <td><?= formatPrice($prices[$i]) ?></td>
            <td><?= getRemark($prices[$i]) ?></td>
            <td><?= $stocks[$i] ?></td>
            <td><?= getStatus($stocks[$i]) ?></td>
        </tr>
        <?php endfor; ?>
    </table>
    
    <h2>Stock Inventory</h2>
    <table>
        <tr>
            <th>Product</th>
            <th>Stock</th>
            <th>Reorder?</th>
            <th>Total Stock Value</th>
            <th>Tax Due (<?= $taxRate ?>%)</th>
        </tr>
        <?php foreach ($products as $product_name => $data) { ?>
        <tr>
            <td><?= $product_name ?></td>
            <td><?= $data["stock"] ?></td>
            <td><?= get_reorder_message($data["stock"]) ?></td>
            <td><?= formatPrice(get_total_value($data["price"], $data["stock"])) ?></td>
            <td><?= formatPrice(get_tax_due($data["price"], $data["stock"], $taxRate)) ?></td>
        </tr>
        <?php } ?>
    </table>

    <h2>Order Receipt</h2>
    <?php
    // named arguments an d 
    showReceipt(flavor: 0, quantity: 6, deliveryFee: $deliveryFee);

    // optional parameter
    showReceipt(flavor: 2, quantity: 10);
    ?>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>