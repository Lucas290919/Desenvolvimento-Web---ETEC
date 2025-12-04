<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <title>Fichario</title>
</head>
<body>
    <div class="w3-teal w3-container w3-center w3-animate-top">
        <h2>Tabela dos estados</h2>
    </div>
    <div class="w3-container w3-center">
        <div class="w3-half w3-animate-left w3-padding">
    <?php
    $brasil = array(
        array("Estado" => "Acre","Sigla" => "AC"),
        array("Estado" =>"Alagoas","Sigla" =>"AL"),
        array("Estado" =>"Amapá","Sigla" =>"AP"),
        array("Estado" =>"Amazonas","Sigla" =>"AM"),
        array("Estado" =>"Bahia","Sigla" =>"BA"),
        array("Estado" =>"Ceará","Sigla" =>"CE"),
        array("Estado" =>"Distrito Federal","Sigla" =>"DF"),
        array("Estado" =>"Espírito Santo","Sigla" =>"ES"),
        array("Estado" =>"Goiás","Sigla" => "GO"),
        array("Estado" =>"Maranhão","Sigla" =>"MA"),
        array("Estado" =>"Mato Grosso","Sigla" =>"MT"),
        array("Estado" =>"Mato Grosso do Sul","Sigla" =>"MS"),
        array("Estado" =>"Minas Gerais","Sigla" =>"MG"),
        array("Estado" =>"Pará","Sigla" =>"PA"),
        array("Estado" =>"Paraíba","Sigla" =>"PB"),
        array("Estado" =>"Paraná","Sigla" =>"PR"),
        array("Estado" =>"Pernambuco","Sigla" =>"PE"),
        array("Estado" =>"Piauí","Sigla" =>"PI"),
        array("Estado" =>"Rio de Janeiro","Sigla" =>"RJ"),
        array("Estado" =>"Rio Grande do Norte","Sigla" =>"RN"),
        array("Estado" =>"Rio Grande do Sul","Sigla" =>"RS"),
        array("Estado" =>"Rondônia","Sigla" =>"RO"),
        array("Estado" =>"Roraima","Sigla" =>"RR"),
        array("Estado" =>"Santa Catarina","Sigla" =>"SC"),
        array("Estado" =>"São Paulo","Sigla" =>"SP"),
        array("Estado" =>"Sergipe","Sigla" =>"SE"),
        array("Estado" =>"Tocantins","Sigla" =>"TO")
    );

        echo '<table class="w3-table-all" "w3-hoverable" "w3-text-black">';
            echo '<tr class="w3-teal">';
            echo '<th class="w3-center w3-border"> Estado </th>';
            echo '<th class="w3-center w3-border"> Sigla </th>';
            echo '</tr>';
            foreach ($brasil as $estado) {
                echo '<tr>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$estado["Estado"].'</td>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$estado["Sigla"].'</td>';
                echo '</tr>';
            }
        echo '</table>';
            ?>
            </div>
    </div>
</body>
</html>