<!DOCTYPE html>
<html>
<body> 

<h2>
<?php

$temperatuur = 14;

if ( $temperatuur < 0) {
    echo "Het is ijskoud.";
} elseif ($temperatuur < 10 ) {
    echo "het is fris buiten.";
} elseif ($temperatuur < 20 ) {
    echo "aangenaam weer.";
} elseif ( $temperatuur > 20 ) {
    echo "het is warm vandaag";
} elseif ( $temperatuur > 25 ) {
    echo "zorg dat je genoeg drinkt";
}

?>
</h2>










</body>
</html>