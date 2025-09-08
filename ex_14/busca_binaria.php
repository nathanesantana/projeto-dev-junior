<?php

function buscaBinaria($alvo){
    $lista = [1,3,5,7,9,11];
    $inicio = 0;
    $fim = count($lista) - 1;

    echo "O alvo é $alvo";

    echo '<pre>';
    echo "Lista:<br>" ;
    print_r($lista);
    echo '</pre>';

    while ($inicio <= $fim) {
        
        $centro = intdiv(($inicio + $fim),2);
        $elemento_central_lista = $lista[$centro];
       

        if($elemento_central_lista == $alvo){
            echo "Achou o elemento alvo, ele está no índice $centro da lista";
            return;
        }

        else if($elemento_central_lista < $alvo){
            $inicio = $centro + 1;
            
        }

        else if ($elemento_central_lista > $alvo){
            $fim = $centro - 1;
        }

        else if ($alvo ==! $elemento_central_lista) {
            echo "O elemento informado não está na lista";
        }
    }
    
}

buscaBinaria(5);
// [1,3,5,7,9,11]


// ELEMENTO DO CENTRO > ALVO = O FIM É ENCURTADO
// ELEMENTRO DO CENTRO < ALV0 = O INICIO É ENCURTADO
