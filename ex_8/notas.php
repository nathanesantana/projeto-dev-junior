<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cálculo de Notas</title>
</head>
<body>
    <div id="container_principal">

        <h1>Cálculo de Notas</h1>
        <form action="resultado_notas.php" method="post">
            <label for="select_nota">Selecione a nota que você deseja calcular</label><br>
            <select name="nota_selecionada" id="nota_selecionada">
                <option name="selecione_nota" value="selecione">-- Selecione --</option>
                <option name="nota_N1" value="n1">Nota 1 - N1</option><br>
                <option value="n2">Nota 2 - N2</option><br>
                <option value="n3">Nota 3 - N3</option><br>
                <option value="n4">Nota 4 - N4</option>
            </select><br><br>
            <button type="submit">Calcular</button><br><br>
        </form>
    </div>

</body>
</html>