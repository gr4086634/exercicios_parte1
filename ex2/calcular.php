<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $custo = $_POST["custo"];
    $distribuidor = 0;
    $imposto = 0;

    if ($custo <= 39999.99) {
        $distribuidor = 0.05;
        $imposto = 0;
    } elseif ($custo <= 69999.99) {
        $distribuidor = 0.10;
        $imposto = 0.15;
    } else {
        $distribuidor = 0.15;
        $imposto = 0.20;
    }

    $valorDistribuidor = $custo * $distribuidor;
    $valorImposto = $custo * $imposto;
    $precoConsumidor = $custo + $valorDistribuidor + $valorImposto;

    echo "<h2>Resultado</h2>";
    echo "Custo de fábrica: R$ " . number_format($custo, 2, ',', '.') . "<br>";
    echo "Acréscimo do distribuidor: R$ " . number_format($valorDistribuidor, 2, ',', '.') . "<br>";
    echo "Impostos: R$ " . number_format($valorImposto, 2, ',', '.') . "<br>";
    echo "<strong>Preço final ao consumidor: R$ " . number_format($precoConsumidor, 2, ',', '.') . "</strong>";
}
?>