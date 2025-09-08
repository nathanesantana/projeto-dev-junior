<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo de nota N3</title>
</head>
<body>
    <h1>Calculo de nota N3</h1>
    <form method="post">
        <label for="provaN3">Informe a nota da prova</label><br>
        <input type="number" name="prova_N3" id="provaN3"><br><br>

        <button type="submit">Calcular</button>
        <button><a href="http:notas.php">Voltar</a></button><br><br>
    </form>

    <div id="resultado">
        <?if(!empty($_POST)){
            $nota_provaN3 = $_POST['prova_N3'];

            if($nota_provaN3 >= 5){
                echo '<p>Parabéns você atingiu nota suficiente para passar!</p>';
            } else if ($nota_provaN3 >= 3) {
                echo '<p>Infelizmente você não atingiu nota suficiente para passar.
                Será necessário realizar a N4</p>';
            } else if ($nota_provaN3 < 3) {
                echo '<p>Reprovado</p>';
            }
        }
        
        ?>
    </div>
</body>
</html>