<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contagem</title>
</head>
<body>
    <h1>Contagem de números</h1>
    <form method="post">
        <label for="tipo_contagem">Selecione o tipo de contagem</label><br>
        <select name="opcao_contagem" id="tipo_contagem">
            <option value="selecione">--Selecione--</option>
            <option value="progressiva">Progressiva</option>
            <option value="regressiva">Regressiva</option>
        </select><br><br>

        <label for="numero">Informe o número para ser contado</label><br>
        <input type="number" name="num" id="numero"><br><br>

        <button type="submit">Contar</button>
    </form><br><br>

    <div id="resultado">
        <?
            if(!empty($_POST)){
                $numero = intval($_POST['num']);
                $contagem = $_POST['opcao_contagem'];

                if($contagem == 'selecione'){
                    echo 'Por favor, antes de contar selecione o tipo de contagem';
                } else if ($numero == null){
                    echo 'Informe um número';
                } else if ($contagem == 'progressiva'){
                    echo "Contagem progressiva de $numero é: <br>";
                    for ($i=0; $i <= $numero; $i++) { 
                        echo "$i <br>";
                    }
                } else if ($contagem == 'regressiva'){
                    echo "Contagem regressiva de $numero é: <br>";
                    for ($i=$numero; $i >= 0; $i--) { 
                       echo "$i <br>";
                       
                    }
                }
            }
        ?>
    </div>
</body>
</html>