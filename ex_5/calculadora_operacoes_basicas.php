<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>
</head>
<body>
    <div>
        <h1>Calculo de operações básicas</h1>
        <form method="post">
            <label for="num1">Informe o primeiro número</label><br>
            <input type="number" name="numero1" id="num1" step="0.00000001"><br><br>

            <label for="num2">Informe o segundo número</label><br>
            <input type="number" name="numero2" id="num2" step="0.00000001"><br><br>

            <label for="opc">Selecione a operação desejada:</label><br>
            <select name="operacoes" id="opc">
                <option value="selecione">Selecione</option>
                <option value="soma">Soma</option>
                <option value="subtracao">Subtração</option>
                <option value="multiplicacao">Multiplicação</option>
                <option value="divisao">Divisão</option>
            </select><br><br>

            <button type="submit">Calcular</button>
        </form>     
    </div><br>

    <?
        if(!empty($_POST)){
            $numero1 = floatval($_POST['numero1']);
            $numero2 = floatval($_POST['numero2']);
            $operacao = $_POST['operacoes'];

                switch ($operacao) {
                case 'soma':
                    $resultado = $numero1 + $numero2;
                    echo  "O resultado da soma é: $resultado";
                    break;

                case 'subtracao':
                    $resultado = $numero1 - $numero2;
                    echo  "O resultado da subtração é: $resultado";
                    break;

                case 'multiplicacao':
                    $resultado = $numero1 * $numero2;
                    echo  "O resultado da multiplicação é: $resultado";
                    break;

                case 'divisao':
                    $resultado = $numero1 / $numero2;
                    echo  "O resultado da divisão é: $resultado";
                    break;

                case '':
                    echo  "";
                    break;

                default:
                    echo "A operação selecionada não existe no programa";
                    break;
                }
        
        }
    ?>
</body>
</html>