<!DOCTYPE html>
<html>
    <body>
        <?php
        $voornamen = ['jos' ,'pieterjanneke', 'jan', 'henk', 'piethenk', 'pietjan', 'pietjos', 'joshenk', 'henkjan', 'JorgenNieboerisvettof', 'janjos'];
        
        $langsteNaam = "";
        $langsteNaamWaarde = 0;

        foreach ($voornamen as $index => $voornaam) {
            echo "<b>nr $index:</b> $voornaam <br>";
            if (strlen($voornaam) > $langsteNaamWaarde ){
                $langsteNaam = $voornaam;
                $langsteNaamWaarde = strlen($voornaam);
            }
        }

        echo "<br>Aantal voornamen:"; 
        echo count($voornamen);
        echo "<br>langste naam met array_reduce: ";
        echo $langstenaam;

        // gemaakt met behulp van Jörgen
        ?>
    </body>
</html>