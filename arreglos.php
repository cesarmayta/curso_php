<?php
$frutas = ["platano", "pera", "naranja", "uva"];

foreach($frutas as $f){
    echo $f . "<br>";
}

$notas = [10, 9, 8, 7, 6];
$promedio = array_sum($notas) / count($notas);
echo "El promedio es: " . $promedio;

$alumno = [
    "nombre" => "Juan",
    "edad" => 20,
    "curso" => "PHP"
];

echo "<br>El alumno " . $alumno["nombre"] . " tiene " . $alumno["edad"] . " años y está en el curso de " . $alumno["curso"];
?>