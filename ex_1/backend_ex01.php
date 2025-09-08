<?php
$numero = $_POST["numero"];

if($numero == ''){
    echo "Volte e escolha um número";
    echo '<button><a href="ex_01.php">Voltar</a></button>';
    exit;
} else {
    $antecessor = $numero - 1;
    $sucessor=  $numero + 1;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <div id="container">
        <h1>Resultado Final</h1>
        <p>O número escolhido foi <?echo $numero?></p>
        <p>O seu antecessor é: <?echo $antecessor?></p>
        <p>O seu sucessor é: <?echo $sucessor?></p>
    </div>
    <button><a href="ex_01.php">Voltar</a></button>
</body>
</html>

