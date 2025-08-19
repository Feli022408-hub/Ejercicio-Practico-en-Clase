 <?php
$P1 = $_POST['P1'];
$PE1 = $_POST['PE1'];
$P2 = $_POST['P2'];
$PE2 = $_POST['PE2'];
$P3 = $_POST['P3'];
$PE3 = $_POST['PE3'];
$S = $PE1 + $PE2 + $PE3;
$D = $S*0.16;
$Sub = $S - $D;

echo "El nombre del producto 1 es: " . $P1 ."<br>";
echo "El nombre del producto 2 es: " . $P2 ."<br>";
echo "El nombre del producto 3 es: " . $P3 ."<br>";
echo "La suma de los tres productos es: " . $S ."<br>";
echo "El subtotal con el descuento del 0.16 aplicado es de: " . $Sub ."<br>";

?