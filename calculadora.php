<form method="post" action="calculadora.php">
    <input type="number" name="num1" placeholder="Número 1" required>
    <input type="number" name="num2" placeholder="Número 2" required>
    <select name="operacion">
        <option value="sumar">Sumar</option>
        <option value="restar">Restar</option>
        <option value="multiplicar">Multiplicar</option>
        <option value="dividir">Dividir</option>
    </select>
    <button type="submit">Calcular</button>
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operacion = $_POST['operacion'];
    $resultado = null;

    switch ($operacion) {
        case 'sumar':
            $resultado = $num1 + $num2;
            break;
        case 'restar':
            $resultado = $num1 - $num2;
            break;
        case 'multiplicar':
            $resultado = $num1 * $num2;
            break;
        case 'dividir':
            if ($num2 != 0) {
                $resultado = $num1 / $num2;
            } else {
                echo "Error: División por cero no es permitida.";
                exit;
            }
            break;
        default:
            echo "Operación no válida.";
            exit;
    }

    echo "El resultado de la operación es: " . $resultado;
}
?>