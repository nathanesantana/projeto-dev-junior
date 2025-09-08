<?php
$dataNascimento = intval($_POST['data_nascimento']);
$dataHoje = intval(date('Y-m-d'));
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avalição</title>
</head>
<body>
    <div>
        <h1>Avalie a sua aptidão para obter carteira de motorista</h1>
        <form method="post">
            <label for="id">Informe a sua data de nascimento</label><br>
            <input type="date" name="data_nascimento" id="id"><br><br>
            <button type="submit">Avaliar</button>
        </form>
    </div>
    <div id="resultado">
        <?
        $idadeAtual = $dataHoje - $dataNascimento;
        if ($idadeAtual < 18){?>
        <p>Você ainda não pode tirar a habilitação!</p>
        <p>Restam <? echo 18 - $idadeAtual?> ano(s) para ser possível iniciar o processo.</p>
        <?} else if ($idadeAtual == '') {?> 
            <p></p>
        <?} else {?>
            <p>Você já pode iniciar o processo para tirar a habilitação!</p>
        <?}?>
        
    </div>
</body>
</html>