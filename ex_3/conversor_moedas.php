<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de moedas</title>
</head>
<body>
    <h1>Conversos de Moedas</h1>
    <form method="post">
        <p>Quantos R$ você tem na carteira?</p>
        <input type="number" name="dinheiro_em_real">
        <button type="submit">Converter</button>
    </form>

    <div>
        <? 
            if(!empty($_POST)){
                $dinheiro_real = $_POST['dinheiro_em_real'];
                $cotacao_dolar = 5.50;
                $conversao = $dinheiro_real/$cotacao_dolar;

                echo "<p>Seus R$ $dinheiro_real equivalem a $$conversao</p>";
                echo "<p><strong>Cotação fixa de $$cotacao_dolar</strong></p>";
            } else {
                echo "";
            }
            
        ?>
    </div>
    
</body>
</html>