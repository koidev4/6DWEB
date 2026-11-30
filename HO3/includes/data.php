<?php
$shopName = "Mimi's Cookies";

// navbar
$pages = ["index.php" => "Home", 
          "menu.php" => "Menu", 
          "contact.php" => "Contact"
          ];

// menu items / cookies
$cookies = ["Chocolate Chip", 
            "Biscoff Bliss", 
            "Smore Crunch", 
            "Cookie Monster",
            "Sweet Red Velvet",
            "Pistachoco",
            "Dubai Chewy Cookie"
            ];
$prices  = [35, 30, 40, 35, 45, 50, 120];
$stocks  = [23, 9, 14, 12, 15, 7, 20];


// static value for delivery fee
$deliveryFee = 20;

// multidimentional array for products with price and stock
$products = [
    "Chocolate Chip" => ["price" => 35, "stock" => 23],
    "Biscoff Bliss"  => ["price" => 30, "stock" => 9],
    "Smore Crunch"   => ["price" => 40, "stock" => 14],
    "Cookie Monster" => ["price" => 35, "stock" => 12],
    "Sweet Red Velvet" => ["price" => 45, "stock" => 15],
    "Pistachoco" => ["price" => 50, "stock" => 7],
    "Dubai Chewy Cookie" => ["price" => 120, "stock" => 20]
];

// global variable for tax rate
$taxRate = 12;