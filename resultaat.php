<!DOCTYPE html>
<html>

Welkom <?php echo htmlspecialchars($_POST['name']); ?> 
<?php echo htmlspecialchars($_POST['name2']); ?>. <br>
leeftijd: <?php echo (int) $_POST['age']; ?>.

<?php
if ($_POST['age'] < 18) {
    echo "je bent minderjarig";
}
if ($_POST['age'] >= 18) {
    echo "je bent meerderjarig";
}
?>

</html>