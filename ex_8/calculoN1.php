<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo de N1</title>
</head>
<body>
    <h1>Calculo de nota N1</h1>
    <form method="post">
        <label for="PN1">Informe a nota da processual N1</label><br>
        <input type="number" name="processualN1" id="PN1"><br><br>

        <label for="FN1">Informe a nota da formal N1</label><br>
        <input type="number" name="formalN1" id="FN1"><br><br>

        <button type="submit">Calcular</button>
        <button><a href="http:notas.php">Voltar</a></button><br><br>
    </form>

    <div id="resultado">
        <?
        if(!empty($_POST)){
            
            $processual = $_POST['processualN1'] * 2;
            $formal = $_POST['formalN1'] * 8;

            $media = ($processual + $formal) / 10;

            if($media >= 8){
                echo 'Sua média foi:' . $media;
                echo '<p>Parabéns você atingiu a média ideal na N1!</p>';
            } else {
                echo 'Sua média foi:' . $media;
                echo '<p>A média ideal é 8, infelizmente você não atingiu.</p>';
            }
        }
        ?>
    </div>
</body>
</html>