<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agrupamento por idade</title>
</head>
<body>
    <div>
        <h1>Agrupamento por idade</h1>
        <form method="post">
            <label for=idd>Informe a sua idade:</label><br>
            <input type="number" name="idade" id="idd"><br><br>
            <button type="submit">Avaliar</button>
        </form>
    </div><br>
    
    <div>
        <?
        if(!empty($_POST)){
            $idade = $_POST['idade'];

            switch ($idade) {
                case $idade <= 12:
                    echo 'Menor de 12 → Criança';
                    break;

                case $idade > 12 && $idade <= 17:
                    echo 'Entre 13 e 17 → Adolescente';
                    break;

                case $idade >= 12 && $idade <= 59:
                    echo 'Entre 18 e 59 → Adulto';
                    break;

                case $idade >= 60:
                    echo '60 ou mais → Idoso';
                    break;

                default:
                    echo 'Grupo prioritário não identificado';
                    break;
            }
        } else {
            echo "";
        }
        ?>
    </div>
</body>
</html>