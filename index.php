<h1>ESTA ES MI PRIMERA PAGINA WEB</h1>
<form action="index.php" method="post">
    <label for="nombre">Escribe tu nombre:</label>
    <input type="text" id="nombre" name="nombre">
    <input type="submit" value="Enviar">
</form>
<?php
$nombre = $_POST['nombre'];
$a = 10;
$b = 3;

$suma = $a + $b;
echo "<h2>Mi nombre es $nombre</h2>";
echo "la suma de $a + $b es: $suma";
?>