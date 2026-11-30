<?php
declare(strict_types=1); 

// functions with parameters, return vaalues, and returns
function getRemark(int $price): string
{
    if ($price >= 40) {
        return "Premium";
    } elseif ($price >= 35) {
        return "Best Seller";
    }
    return "Budget Friendly";
}

function getStatus(int $stock): string
{
    if ($stock == 0) {
        return "Sold Out";
    } elseif ($stock <= 5) {
        return "Low Stock";
    }
    return "Available";
}

// default values
function formatPrice(float $amount, int $decimals = 2): string
{
    return "₱" . number_format($amount, $decimals);
}

function calculateTotal(int $price, int $quantity, int $deliveryFee = 0): int
{
    $subtotal = $price * $quantity;

    if ($quantity >= 10) {
        $discounted = (int) ($subtotal * 0.9); // 10% off for 10 or more
        return $discounted + $deliveryFee;
    }
    return $subtotal + $deliveryFee;
}

// static toys/values
function nextOrderNumber(): int
{
    static $orderNo = 1000;
    $orderNo++;
    return $orderNo;
}

// reordering
function get_reorder_message(int $stock): string
{
    return ($stock < 10) ? "Yes" : "No";
}

// total stock value 
function get_total_value(float $price, int $quantity): float
{
    return $price * $quantity;
}

// tax
function get_tax_due(float $price, int $quantity, int $taxRate = 0): float
{
    $totalValue = get_total_value($price, $quantity);
    return $totalValue * ($taxRate / 100);
}

// for receipt display
function showReceipt(int $flavor, int $quantity, int $deliveryFee = 0): void
{
    global $cookies, $prices;

    $orderNo = nextOrderNumber();
    $total = calculateTotal(price: $prices[$flavor], quantity: $quantity, deliveryFee: $deliveryFee);

    echo "<h3>Order #$orderNo</h3>";
    echo "<p>You ordered $quantity {$cookies[$flavor]}</p>";
    echo "<p>Delivery Fee: " . formatPrice($deliveryFee) . "</p>";
    echo "<p>Total: " . formatPrice($total) . "</p>";

    if ($quantity >= 10) {
        echo "<p>10% bulk discount applied!</p>";
    } elseif ($quantity >= 5) {
        echo "<p>Bulk order! You get a FREE cookie.</p>";
    }
}