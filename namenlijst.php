<?php
$voornamen = array('jos' ,'pieterjanneke', 'jan', 'henk', 'piethenk', 'pietjan', 'pietjos', 'joshenk', 'henkjan', 'janjos');
var_dump($voornamen);
?>

<html> <br> <br> </html>

<?php
foreach ($voornamen as $index => $voornamen); {
    echo "nr: $index, naam: $voornamen\n <br> <br>";
    echo "strlen($voornamen) <br> <br> ";
}
?>

<html> <br> <br> </html>


