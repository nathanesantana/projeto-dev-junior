<?php

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisador de número real</title>
</head>
<body>
    <div>
        <h1>Analisador de número real</h1>
        <p>Infome um número</p>
        <form action="resultado_analise.php" method="POST">
            <input type="number" name="numero" id="numero" step="0.0001">
            <button type="submit">Analisar</button>
        </form>

        
    </div>
</body>
</html>
