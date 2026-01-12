<!DOCTYPE>
<html>



<?php
$host = 'localhost';
$db = 'webapp_voertuigen';
$user = 'root';
$password = 'wachtwoord';

$conn = new PDO("mysql:host=$host;dbname=$db",$user);

$stmt= $conn -> prepare("SELECT * from voertuigen");
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<table border='1' cellpadding='5';>
<?php
foreach ($result as $v){
    echo "<tr>";
    foreach ($v as $k){
        echo "<th>$k</th>";
    }
    echo "</tr>"; 
    
    }
//mwflkajeaija
//blablabli ble ble blee lblblblblbl m
?>


</html>