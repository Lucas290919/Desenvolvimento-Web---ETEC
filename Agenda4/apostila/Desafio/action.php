<?php 
    function exercicio($v){
        $msg = "Esse número é: "; 
        if($v < 0) {
            $msg .= "negativo"; // Corrigindo a concatenação
        } else {
            $msg .= "positivo"; // Adicionando a condição para números positivos
        }
        return $msg;
    }
?>
