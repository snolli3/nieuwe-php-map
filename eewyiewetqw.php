<!DOCTYPE html>
<html>

<?php
   
    $auto1 = array("merk" => "suziki", "model" => "astra", "bouwjaar" => "1943");
    $auto2 = array("merk" => "opel", "model" => "swift", "bouwjaar" => "2003");
    print_r(array_keys($auto1));
    print_r(array_keys($auto2));

    function volledigeNaam($v) {
       return "$v[merk], $v[model]";
     }

    function isOldTimer($old) {
        if ($old["bouwjaar"] <= 2025 - 40){
            return TRUE;
            echo "U heeft vrijstelling van motorrijtuigenbelasting.";
        } else {
            return FALSE;
            echo "U betaalt de reguliere motorrijtuigenbelasting.";
        }
     }
     function samenvatting(array $sv) {
        return "$sv[merk], $sv[model], $sv[bouwjaar],";
     }

?>

<body>
    <h2> <?php echo volledigeNaam(v: $auto1) ?> </h2>
    <h2> <?php echo volledigeNaam(v: $auto2) ?> </h2>

    <p1> <?php echo isOldTimer(old: $auto1) ?> </p1>
    <br> <br>
    <p1> <?php echo isOldTimer(old: $auto2) ?> </p1>

    <p1> <?php echo samenvatting(sv: $auto1) ?> </p1>
    <br> <br>
    <p1> <?php echo samenvatting(sv: $auto2) ?> </p1>
</body>

</html>