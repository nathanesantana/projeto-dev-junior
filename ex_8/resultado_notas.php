<?php
if(!empty($_POST)){
    $escolha_de_calculo = $_POST['nota_selecionada'];
  
    switch ($escolha_de_calculo) {
        case 'n1':
            header("Location: calculoN1.php");
            break;

        case 'n2':
            header("Location: calculoN2.php");
            break;
        case 'n3':
            header("Location: calculoN3.php");
            break;
        case 'n4':
            header("Location: calculoN4.php");
            break;
        default:
            header("Location: notas.php");
            break;
    }
}