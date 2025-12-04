<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body>
    <div class="w3-container w3-half">
        <div class="w3-container w3-center w3-teal">
            <h2 class="w3-hover-blue">Calendário 2025</h2>
        </div>
        <div class="w3-centerf">
            <?php
            $meses = array(
                array("Janeiro"),
                array("Fevereiro"),
                array("Março"),
                array("Abril"),
                array("Maio"),
                array("Junho"),
                array("Julho"),
                array("Agosto"),
                array("Setembro"),
                array("Outubro"),
                array("Novembro"),
                array("Dezembro")
            );
            echo '<table class="w3-table-all w3-hoverable w3-text-black">';
            echo '<tr class="w3-teal">';
            echo '<th class="w3-center w3-border w3-hover-blue"> Meses </th>';
            echo '</tr>';
            foreach ($meses as $mes) {
                echo '<tr>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$mes[0].'</td>';
                echo '</tr>';
            }
            echo '</table>';

            ?>
        </div>
    </div>
</body>
</html>