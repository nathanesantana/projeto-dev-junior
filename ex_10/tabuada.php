<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada</title>
</head>
<body>
    <h1>Tabuada</h1>
    <form method="post">
        <label for="tabuada">Indique o número da tabuada para calculo</label><br>
        <input type="number" name="num_tabuada" id="tabuada"><br>

        <label for="fimTabuada">Indique o limite da tabuada</label><br>
        <input type="number" name="fim_Tabuada" id="fimTabuada"><br><br>

        <button type="submit">Imprimir tabuada</button><br><br>
    </form>

    <div id="resolucao">
        <?
        if(!empty($_POST)){
            $tabuada = intval($_POST['num_tabuada']);
            $fim_tabuada = intval($_POST['fim_Tabuada']);

            for ($i=0; $i <= $fim_tabuada; $i++) {
                $resultado = $tabuada * $i;
                echo "$tabuada x $i = $resultado <br>";
                
            }
        } else {
            echo '';
        }
        ?>
    </div>
</body>
</html>