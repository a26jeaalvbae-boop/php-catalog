<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

$products = [
    [
        "id" => 1,
        "name" => "CPU",
        "category" => "Hardware",
        "price" => 333
    ],
    [
        "id" => 2,
        "name" => "Ratoli",
        "category" => "Perifèrics",
        "price" => 422
    ],
    [
        "id" => 3,
        "name" => "Ratolí",
        "category" => "Perifèrics",
        "price" => 29
    ],
    [
    "id" => 4,
    "name" => "Webcam",
    "category" => "Perifèrics",
    "price" => 89
]

];

$category = "";

if (isset($_GET["category"])) {
    $category = $_GET["category"];
}
echo "Filtre rebut: " . htmlspecialchars($category);
?>
<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <title>Catàleg PHP</title>
</head>

<body>

    <h1>Catàleg de productes</h1>

    <?php foreach ($products as $product): ?>

        <article>

            <h2><?= htmlspecialchars($product["name"]) ?></h2>

            <p>
                Categoria:
                <?= htmlspecialchars($product["category"]) ?>
            </p>

            <p>
                Preu:
                <?= $product["price"] ?> €
            </p>

            <p>
                <?= priceLabel($product["price"]) ?>
            </p>

        </article>

        <hr>

    <?php endforeach; ?>

</body>
</html>