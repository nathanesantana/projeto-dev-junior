<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo de N2</title>
</head>
<body>
    <h1>Calculo de nota N2</h1>
    <form method="post">
        <label for="PN2">Informe a nota da processual N2</label><br>
        <input type="number" name="processualN2" id="PN2"><br><br>

        <label for="FN2">Informe a nota da formal N2</label><br>
        <input type="number" name="formalN2" id="FN2"><br><br>

        <button type="submit">Calcular</button>
        <button><a href="http:notas.php">Voltar</a></button><br><br>
    </form>

    <div id="resultado">
        <?
        if(!empty($_POST)){
            
            $processual = $_POST['processualN2'] * 2;
            $formal = $_POST['formalN2'] * 8;
    
            $media = ($processual + $formal) / 10;

            if($media >= 8){
                echo 'Sua média foi:' . $media;
                echo '<p>Parabéns você atingiu a média ideal na N2!</p>';
            } else {
                echo 'Sua média foi:' . $media;
                echo '<p>A média ideal é 8, infelizmente você não atingiu.</p>';
            }
        }
        ?>
    </div>

    
</body>
</html>