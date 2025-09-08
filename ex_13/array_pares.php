<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indices Positivos</title>
</head>
<body>
    <h1>Indices Positivos</h1>
    <form method="post">
        <label for="numeros">Informe dez números aleatórios (um por vez)</label><br><br>
        <input type="number" name="num" id="numeros">

        <button type="submit">Inserir</button>
    </form>

    <div id="resultado">
        <?
            if(!empty($_POST)){
                $numero = $_POST['num'];
                $numerosInseridos[] = $numero;

                if($numero == null){
                    echo 'Informe os números';
                } else if($numero){
                    for ($i=0; $i < count($numerosInseridos); $i++) { 
                        if($i < 10){
                            echo 'está faltando';
                        }
                    }
                }
            }
        ?>
    </div>
</body>
</html>