<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo de nota N4</title>
</head>
<body>
    <h1>Calculo de nota N4</h1>
    <form method="post">
        <label for="provaN4">Informe a nota da prova</label><br>
        <input type="number" name="prova_N4" id="provaN4"><br><br>

        <button type="submit">Calcular</button>
        <button><a href="http:notas.php">Voltar</a></button><br><br>
    </form>

    <div id="resultado">
        <?if(!empty($_POST)){
            $nota_provaN4 = $_POST['prova_N4'];

            if($nota_provaN4 >= 5){
                echo '<p>Parabéns você atingiu nota suficiente para passar!</p>';
            } else {
                echo '<p>Reprovado</p>';
            }
        }
        
        ?>
    </div>
</body>
</html>