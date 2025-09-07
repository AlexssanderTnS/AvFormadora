<?php
$nome = $_POST["nome"];
$matricula = $_POST["matricula"];
$nota1 = (float) $_POST["nota1"];
$nota2  = (float) $_POST["nota2"];


$media = ( $nota1 + $nota2 ) /2;

if($media >= 7 ) {
    $status = "Aprovado";
}
 elseif($media >= 5.9 && 6.9 ) {
    $status = "Prova Final";
}
elseif($media <= 3.9) {
    $status = "Reprovado";
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
</head>
<body>
    <h1>Resultado do aluno <?= $nome ?>  </h1>
    <h2>Matrícula:<?= $matricula ?></h2>
    <h2>Notas: <?= $nota1 . " e " .  $nota2 ?> </h2>
    <h2>Média: <?= $media?> </h2>
    <h1>Situação: <?= $status?></h1>
    <button><a href="formulario.html">Calcular novas notas</a></button>
</body>
</html>