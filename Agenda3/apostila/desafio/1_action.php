<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<title>fichario</title>
</head>
<body>
    <div class="w3-container w3-teal">
    <h1>
    <?php
    $nome = $_POST["nome"];
    $salario = $_POST["salario"];
    $qd = $_POST["qd"];
    
    if($salario <= 500 && $qd <= 5){
        echo "Seu salário agora é: ".$salario * 1.10;
    } elseif ($salario <= 500 && $qd > 5){
        echo "Seu salário agora é: ".$salario * 1.20;
    } elseif ($salario > 500 && <=1000 && $qd <= 5){
        echo "Seu salário agora é: ".$salario * 1.10;
    } elseif ($salario > 500 && <=1000 && $qd > 5){
        echo "Seu salário agora é: ".$salario * 1.15;
    } elseif ($salario > 1000 && <=2000 && $qd <= 5){
        echo "Seu salário agora é: ".$salario * 1.10;
    } elseif ($salario > 1000 && <=2000 && $qd > 5){
        echo "Seu salário agora é: ".$salario * 1.12;
    } elseif ($salario >2000 && $qd <= 5){
        echo "Seu salário agora é: ".$salario * 1.08;
    } elseif ($salario >2000 && $qd > 5){
        echo "Seu salário agora é: ".$salario * 1.10;
    }
    ?>

    </h1> </div>
</body>
</html>