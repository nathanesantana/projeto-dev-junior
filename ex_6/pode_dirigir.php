<?php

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
        if(!empty($_POST)){
            $dataNascimento = intval($_POST['data_nascimento']);
            $dataHoje = intval(date('Y-m-d'));

            $idadeAtual = $dataHoje - $dataNascimento;
            $idadeIdeal = 18;
            $anosQueFaltam = $idadeIdeal - $idadeAtual;

            if ($idadeAtual < 18){
                echo "<p>Você ainda não pode tirar a habilitação!</p>
                <p>Restam $anosQueFaltam ano(s) para ser possível iniciar o processo.</p>";
            } else if ($idadeAtual >= 18) {
                echo "<p>Você já pode iniciar o processo para tirar a habilitação!</p>";
            } else if ($dataNascimento == ""){
                echo "";
            } else {
                echo "";
            }
        } else {
            echo "";
        }
        ?>
        
    </div>
</body>
</html>