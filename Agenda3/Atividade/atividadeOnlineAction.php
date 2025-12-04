<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <title>Atividade Online</title>
</head>
<body class="w3-teal">
    <h1>PROMOÇÃO DE MÊS DE ANIVERSÁRIO! <br>
    <?php
        $nome = $_POST["nome"];
        $valor_compra = $_POST["valor_compra"];
        $forma_pagamento = $_POST["forma_pagamento"];
        $desconto10 = $valor_compra*0.90;
        $desconto8 = $valor_compra*0.92;

        echo "Valor da compra sem desconto: ".$valor_compra."<br>";
        echo "Forma de pagamento escolhida: ".$forma_pagamento."<br>";
        if($forma_pagamento == "deposito"){
            echo "Desconto de 10%"."<br>"; 
            echo "Você economizou: R$".$valor_compra*0.10."<br>"; 
            echo "Valor a pagar: R$".$desconto10."<br>"; 
        } elseif ($forma_pagamento == "boleto"){
            echo "Desconto de 08%"."<br>"; 
            echo "Você economizou: R$".$valor_compra*0.08."<br>"; 
            echo "Valor a pagar: R$".$desconto8."<br>"; 
        }
    ?>
    </h1>
</body>
</html>