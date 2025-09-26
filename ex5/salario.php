<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $salarioFixo = $_POST["salario"];
    $vendas = $_POST["vendas"];

    $comissao = $vendas * 0.04;

    $salarioFinal = $salarioFixo + $comissao;

    echo "<h2>Resultado</h2>";
    echo "Salário fixo: R$ " . number_format($salarioFixo, 2, ',', '.') . "<br>";
    echo "Valor das vendas: R$ " . number_format($vendas, 2, ',', '.') . "<br>";
    echo "Comissão (4%): R$ " . number_format($comissao, 2, ',', '.') . "<br>";
    echo "<strong>Salário final: R$ " . number_format($salarioFinal, 2, ',', '.') . "</strong>";
}
?>