<?php
// require_once __DIR__ . "/Food.php";

require_once __DIR__ . "/Dessert.php";
// require_once __DIR__ . "/Product.php";


$timarissu = new Dessert("CHOCO", 100, "dessert", 100);
$timarissu->save();
$timarissu->getAll();




// var_dump($timarissu);
// $timarissu->getAll();
// var_dump($timarissu);

// $buurger2 = new product('yoyo', '1', 'polonais');
// var_dump($buurger2);
// $buurger2->getAll();



// $buurger->getAll();

// var_dump($buurger->getAll());
// $product = new Product("dedze", 12, 'dezdzed');
// // var_dump($products = $product->getAll());
// // $product->getAll();
// $product2 = new Product("flan", 12, 'patisserie');
// $product2->save();
// $product2->getAll();
// $food = new Food('burger', 45, 300);
// $food->save();
// $food->getAll();
