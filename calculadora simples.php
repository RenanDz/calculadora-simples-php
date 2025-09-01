<?php
// calculadora.php - Calculadora simples em PHP
$resultado = null;
$erro = null;
$valor1 = $_POST['valor1'] ?? '';
$valor2 = $_POST['valor2'] ?? '';
$operacao = $_POST['operacao'] ?? '+';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
if ($valor1 === '' || $valor2 === '') {
$erro = 'Preencha os dois valores.';
} elseif (!is_numeric($valor1) || !is_numeric($valor2)) {
$erro = 'Digite apenas números válidos.';
} else {
$a = (float) $valor1;
$b = (float) $valor2;
switch ($operacao) {
case '+':
$resultado = $a + $b;
break;
case '-':
$resultado = $a - $b;
break;
case '*':
$resultado = $a * $b;
break;
case '/':
if ($b == 0.0) {
$erro = 'Divisão por zero não é permitida.';
} else {
$resultado = $a / $b;
}
break;
default:
$erro = 'Operação inválida.';
}
}
}
?>