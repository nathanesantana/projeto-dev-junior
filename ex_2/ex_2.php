<?
if($_POST['gerar'] =! ''){
    $numero = random_int(0,100);
    
} else {
    echo 'ttttttttt';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de número</title>
</head>
<body>
    <div>
        
            <h1>Gerador de números aleátorios</h1>
            <h3>Clique para gerar um número</h3>
            <p>O numero gerado foi: <?echo $numero?></p>

        <form method="post">
            <input type="submit" name="gerar">
        </form>
    </div>

</body>
</html>

