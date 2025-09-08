<?php
$teste = $_POST['gerar'];

if ($teste ==! ''){
    $numero = random_int(0, 100);
    echo $numero;
    exit;
} else {
    echo 'clique em gerar número primeiro';
}

?>
