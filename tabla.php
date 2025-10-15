<form action="tabla.php" method="post">
    <label for="nombre">Tabla del </label>
    <input type="text" id="tabla" name="tabla" required>
    <br>
    <input type="submit" value="Agregar">
</form>
<?php
isset($_POST['tabla']) ? $tabla = $_POST['tabla'] : $tabla = 0;
if($tabla > 0){
    echo "<h2>Tabla del $tabla</h2>";
    for($i=1; $i<=12; $i++){
        $resultado = $tabla * $i;
        echo "$tabla x $i = $resultado <br>";
    }
}
?>