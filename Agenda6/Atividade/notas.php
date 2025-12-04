<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>notas</title>
</head>
<body class='w3-blue w3-container'>
    <!-- Exibição do nome da tabela -->
    <div class="w3-container w3-center w3-content w3-margin w3-teal">
        <h1 class="w3-center">Notas da turma</h1>
    </div>
    <!-- Formulário de pesquisa criado por Ia -->
    <div class="w3-container w3-center w3-margin w3-content">
        <form method="GET" action="notas.php">
            <input type="text" name="pesquisa" class="w3-input w3-border w3-round" placeholder="Digite um nome..." style="width: 50%; display: inline-block;">
            <button type="submit" class="w3-button w3-teal w3-round">
                <i class="fa fa-search"></i> Buscar
            </button>
        </form>
    </div>
    <!-- tabela de notas -->
    <div class="w3-container w3-margin w3-center w3-padding w3-content">
        <div class="w3-animate-left w3-center">
            <?php
            $servername = "localhost"; 
            $username = "root";
            $password = "";
            $dbname = "ag_6";
            $conexao = new mysqli($servername, $username, $password, $dbname);
            if ($conexao->connect_error) {
                die("Connection failed: " . $conexao->connect_error);
            }// Verifica se a conexão foi bem-sucedida

            $pesquisa = isset($_GET['pesquisa']) ? $_GET['pesquisa'] : '';
            if ($pesquisa != '') {
                $sql = "SELECT *, (nota1 + nota2 + nota3 + nota4) / 4 AS media 
                        FROM alunoconcluinte 
                        WHERE nome LIKE '%$pesquisa%' 
                        ORDER BY media DESC";
            } else {
                $sql = "SELECT *, (nota1 + nota2 + nota3 + nota4) / 4 AS media 
                        FROM alunoconcluinte 
                        ORDER BY media DESC";
            }
            // Verifica se o campo de pesquisa foi preenchido
            // Executa a consulta SQL

            $resultado = $conexao->query($sql);
            echo '<table class="w3-table-all w3-hoverable w3-text-black">';
            echo '<tr class="w3-teal">';
            echo '<th class="w3-center w3-border"> Código </th>';
            echo '<th class="w3-center w3-border"> Nome </th>';
            echo '<th class="w3-center w3-border"> Nota1 </th>';
            echo '<th class="w3-center w3-border"> Nota2 </th>';
            echo '<th class="w3-center w3-border"> Nota3 </th>';
            echo '<th class="w3-center w3-border"> Nota4 </th>';
            echo '</tr>';
            // Verifica se a consulta retornou resultados
            // Se sim, exibe os dados em uma tabela
            if ($resultado != null)
            foreach ($resultado as $aluno) {
                echo '<tr>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$aluno["idaluno"].'</td>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$aluno["nome"].'</td>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$aluno["nota1"].'</td>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$aluno["nota2"].'</td>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$aluno["nota3"].'</td>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$aluno["nota4"].'</td>';
                echo '</tr>';}
            // Se não houver resultados, exibe uma mensagem
            $conexao->close();
            // Fecha a conexão com o banco de dados
            // Exibe a tabela
            ?>
        </div>
    </div>
</body>
</html>