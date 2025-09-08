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
// if(!empty($_POST)){
//     $escolhaDeCalculo = $_POST['nota_selecionada'];
//     $notaProcessual1 = $_POST['notaProcessual1'];
//     $notaFormal1 = $_POST['notaFormal1'];
// }
       
//         switch ($escolhaDeCalculo) {
            
//             case '':
//                 echo 'Selecione uma das opções de notas para cálculo';
//                 break;

//             case 'n1':
//                 echo '<form method="post">
//                         <label for="n1">Informe a nota da Processual</label><br>
//                         <input type="number" name="notaProcessual1" id="np1"><br>

//                         <label for="n2">Informe a nota da Formal</label><br>
//                         <input type="number" name="notaFormal1" id="nf1"><br><br>
                        
//                         <button tupe="submit">Verificar média N1</button>

//                         <form>';
                    
//                      $media_n1 = ($notaProcessual1 + $notaProcessual1)/2;
//                      if($media_n1 >= 8){
//                         echo 'Média:' . $media_n1;
//                         echo '<p>Parabéns, você atingiu a média ideal.</p><br>
//                         <p>A média ideal é 8.</p>';
//                      }
//                 break;
            
//             default:
//                 # code...
//                 break;
//         }