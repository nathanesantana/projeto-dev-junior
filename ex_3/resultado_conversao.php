<?
$dinheiro_real = $_POST['dinheiro_em_real'];
$cotacao_dolar = 5.50;
$conversao = $dinheiro_real/$cotacao_dolar;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Conversor de Moedas</h1>
        <p>Seus R$<?echo $dinheiro_real?> equivalem a $<?echo $conversao?></p>
        <p><strong>Cotação fixa de $ <? echo $cotacao_dolar?></strong></p>
        <button type="button"><a href="conversor_moedas.php">Voltar</a></button>
</body>
</html>