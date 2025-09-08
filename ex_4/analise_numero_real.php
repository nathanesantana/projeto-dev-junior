
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisador de número real</title>
</head>
<body>
    <div>
        <h1>Analisador de número real</h1>
        <p>Infome um número</p>
        <form method="POST">
            <input type="number" name="numero" id="numero" step="0.0001">
            <button type="submit">Analisar</button><br><br>
        </form>

        <div id="resultado">
            <?
             if(!empty($_POST)){
                $numero = ($_POST['numero']);

                if($numero == ''){
                    echo "Informe um número para ver o resultado da analise";
                    exit;
                }
                $parte_inteira = intval($numero);
                $parte_fracionaria = $numero - intval($numero);
                echo "<p>Analisando o número $numero informado pelo usuário</p>
                <p>A parte inteira do número é: $parte_inteira</p>
                <p>A parte fracionaria do número é: $parte_fracionaria</p>";
             } else {
                echo "";
             }
            ?>
        </div>
        
    </div>
</body>
</html>
