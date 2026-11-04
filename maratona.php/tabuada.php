<?php
$n = (int) readline("Digite um número: ");

for ($i = 1; $i <= 10; $i++) {
    echo $n . " x " . $i . " = " . ($n * $i) . PHP_EOL;
}
?>