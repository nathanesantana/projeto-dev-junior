<?php

$numero = ($_POST['numero']);

if($numero == ''){
    echo "Vonte e informe um número para ver o resultado da analise";
    echo '<button><a href="analise_numero_real.php">Voltar</a></button>';
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Analise</title>
</head>
<body>
    <div>
        <h1>Analisador de número real</h1>
        <p>Analisando o número <?echo $numero?> informado pelo usuário</p>
        <p>A parte inteira do número é: <?echo intval($numero)?></p>
        <p>A parte fracionaria do número é: <?echo $numero - intval($numero)?></p>
        <?echo '<button><a href="analise_numero_real.php">Voltar</a></button>';?>
    </div>
</body>
</html>