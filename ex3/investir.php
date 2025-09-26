<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valor = $_POST["valor"];
    $tipo = $_POST["tipo"];
    $taxa = 0;
    $descricao = "";

    if ($tipo == 1) {
        $taxa = 0.03;
        $descricao = "Poupança";
    } elseif ($tipo == 2) {
        $taxa = 0.04;
        $descricao = "Fundos de Renda Fixa";
    } else {
        echo "Tipo de investimento inválido!";
        exit;
    }

    $valorCorrigido = $valor + ($valor * $taxa);

    echo "<h2>Resultado</h2>";
    echo "Tipo de investimento: $descricao <br>";
    echo "Valor aplicado: R$ " . number_format($valor, 2, ',', '.') . "<br>";
    echo "Rendimento mensal (" . ($taxa*100) . "%): R$ " . number_format($valor * $taxa, 2, ',', '.') . "<br>";
    echo "<strong>Valor corrigido: R$ " . number_format($valorCorrigido, 2, ',', '.') . "</strong>";
}
?>