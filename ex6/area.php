<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $baseMaior = $_POST["baseMaior"];
    $baseMenor = $_POST["baseMenor"];
    $altura = $_POST["altura"];

    $area = (($baseMaior + $baseMenor) * $altura) / 2;

    echo "<h2>Resultado</h2>";
    echo "Base maior: " . (int)$baseMaior . "<br>";
    echo "Base menor: " . (int)$baseMenor . "<br>";
    echo "Altura: " . (int)$altura . "<br>";
    echo "<strong>Área do trapézio: " . (int)$area . "</strong>";
}
?>