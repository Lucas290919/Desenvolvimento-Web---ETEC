<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <title>Boletim</title>
</head>
<body>
    <div class="w3-blue w3-container w3-animate-top w3-center">
        <h2>Boletim</h2>
    </div>
    <div class="w3-container w3-center">
        <div class="w3-animate-left w3-padding w3-center">
            <?php
            $boletim = array(
                array("Nome" => "Ana","Primeiro Semestre" => 7,"Segundo Semestre" => 8),
                array("Nome" => "Bia","Primeiro Semestre" => 6,"Segundo Semestre" => 5),
                array("Nome" => "Carla","Primeiro Semestre" => 8,"Segundo Semestre" => 9),
                array("Nome" => "Duda","Primeiro Semestre" => 5,"Segundo Semestre" => 6),
                array("Nome" => "Eva","Primeiro Semestre" => 9,"Segundo Semestre" => 8),
                array("Nome" => "Dya","Primeiro Semestre" => 7,"Segundo Semestre" => 6),
                array("Nome" => "Maria","Primeiro Semestre" => 8,"Segundo Semestre" => 9),
                array("Nome" => "Isa","Primeiro Semestre" => 6,"Segundo Semestre" => 5),
                array("Nome" => "Carol","Primeiro Semestre" => 5,"Segundo Semestre" => 6),
                array("Nome" => "Thaís","Primeiro Semestre" => 9,"Segundo Semestre" => 8)
            );
            echo '<table class="w3-table-all" "w3-hoverable" "w3-text-black">';
            echo '<tr class="w3-blue">';
            echo '<th class="w3-center w3-border"> Nome </th>';
            echo '<th class="w3-center w3-border"> Primero Semestre </th>';
            echo '<th class="w3-center w3-border"> Segundo Semestre </th>';
            echo '</tr>';
            foreach ($boletim as $aluno) {
                echo '<tr>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$aluno["Nome"].'</td>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$aluno["Primeiro Semestre"].'</td>';
                echo '<td class="w3-center w3-border w3-hover-blue">'.$aluno["Segundo Semestre"].'</td>';
                echo '</tr>';
            }   
            echo '</table>';
            ?>
        </div>
    </div>
</body>
</html>