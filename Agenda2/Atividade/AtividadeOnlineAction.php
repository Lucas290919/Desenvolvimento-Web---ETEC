<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <title>Document</title>
</head>
<body class="w3-light-green w3-teal">
    <div class="w3-container">
        <h1>Cadastro Confirmado com Sucesso</h1>
    </div>
    <div class="w3-container  ">
        <?php
        echo "Nome: ".$_POST['txtNome']."<br>"; 
        echo "Sobrenome: ".$_POST['txtSobrenome']."<br>";
        echo "Email: ".$_POST['txtEmail']."<br>";
        echo "Formação: ".$_POST['txtFormacao']."<br>";
        echo "Descrição Último Emprego: ".$_POST['txtEmprego'];
        ?>
    </div>
</body>
</html>