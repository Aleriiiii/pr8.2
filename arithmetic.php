<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Математичні обчислення</title>
</head>

<body>

<h2>Результати обчислень</h2>

<?php

// отримання значень методом GET
$a = $_GET["a"];
$b = $_GET["b"];

// обчислення
$sum = $a + $b;
$mult = $a * $b;
$diff = $a - $b;

if ($b != 0) {
    $div = $a / $b;
} else {
    $div = "Ділення на нуль неможливе";
}

// вивід
echo "a = $a <br>";
echo "b = $b <br><br>";

echo "Сума: $sum <br>";
echo "Добуток: $mult <br>";
echo "Різниця: $diff <br>";
echo "Частка: $div <br>";

?>

</body>
</html>
