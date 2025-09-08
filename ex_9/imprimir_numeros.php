<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imprimir Números</title>
</head>
<body>
    <!-- exercicio com for -->
     <!-- imprimir números -->
    <h1>Imprimir Números</h1>
     <form action="" method="post">
        <label for="n1">Selecione de onde a contagem deve partir</label><br>
        <input type="number" name="numero1" id="n1"><br>

        <label for="n2">Selecione onde deve parar</label><br>
        <input type="number" name="numero2" id="n2"><br><br>

        <button type="submit">Imprimir contagem</button>
     </form><br><br>

     <div id="resolucao">
        <?
        if(!empty($_POST)){
            $inicio = intval($_POST['numero1']);
            $fim = intval($_POST['numero2']);

            echo "Os números são: <br><br>";
            for ($i=$inicio; $i <= $fim; $i++) { 
                echo "$i, ";
            }

        } else {
            echo "Selecione o valor incial e final da contagem";
        }
            

        
        ?>
     </div>
</body>
</html>