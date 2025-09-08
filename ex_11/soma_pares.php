<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soma de Pares</title>
</head>
<body>
    <h1>Soma de números pares</h1>
    <form method="post">
        <label for="numero">Indique um número:</label><br>
        <input type="number" name="num" id="numero"><br><br>

        <button type="submit">Somar números</button><br><br>
    </form>
    
    <div id="resolucao">
        <?
        if(!empty($_POST)){
            $numero = intval($_POST['num']);

            for ($i=0; $i <= $numero; $i++) {
                if($i % 2 == 0){
                    $numerosPares[] = $i;
                    $somaDePares = array_sum($numerosPares);
                }
            }
            echo "Os números pares desse intervalo são: <br>";
            for ($i_par=0; $i_par < count($numerosPares); $i_par++) { 
                
                echo "$numerosPares[$i_par] - ";
            }
            $teste[] = $somaDePares;
            $soma = end($teste);
            echo "<br><br> A soma dos números pares de 0 à $numero é: $soma";
        } else {
            echo 'Comece indicando um número';
        }
        ?>
    </div>
</body>
</html>