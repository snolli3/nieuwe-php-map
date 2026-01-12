<!DOCTYPE html>
<html>
<body>

<?php
$getal1 = 12;
$getal2 = 8;
$getal3 = 5;
$getal4 = 3;

$som = $getal1 + $getal2 + $getal3 + $getal4;
$gemiddelde = $som / 4;
$product = $getal1 * $getal2 * $getal3 * $getal4;
max($getal1, $getal2, $getal3, $getal4);
?>

<?php
echo($som);
echo($gemiddelde);
echo($product)
?>

<?php

//list($som, $gemiddelde, $product) = $lijstje;
echo "de antwoorden zijn $som, $gemiddelde en $product.\n";
?>


<ul>
    <li> <?php echo($som) ?></li>
    <li> <?php echo($gemiddelde) ?></li>
    <li> <?php echo($product) ?> </li>
</ul>

</body>
</html>
