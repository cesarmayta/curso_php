<form action="condicionales.php" method="post">
    <label for="nota">Ingrese su nota:</label>
    <input type="number" id="nota" name="nota" min="0" max="20" required>
    <input type="submit" value="Enviar">
<?php
$nota = 0;
$nota = $_REQUEST['nota'];

if($nota >= 11){
    echo "Aprobado";
}elseif($nota >= 8){
    echo "sustitutorio";
}
else{
    echo "Reprobado";
}
?>
