<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $nota1 = $_POST["nota1"];
    $nota2 = $_POST["nota2"];

    $media = ($nota1 + $nota2) / 2;

    echo "<h2>Resultado</h2>";
    echo "O aluno $nome ficou com " . number_format($media, 1, ',', '.') . " de média.";
}
?>