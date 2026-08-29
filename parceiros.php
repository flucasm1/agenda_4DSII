<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <title>Parceiros do mercado</title>
</head>
<body>
    <div class="w3-container w3-teal">
        <h2>Colaboradores do mercado</h2>
        <?php
        $parceiros = ["Mercado Bom preço", "Mercado Vende bem", "Mercado Barato", "Mercado Atacado", "Mercado Popular"];
        echo "<table class='w3-table-all w3-hoverable w3-card-4 w3-margin-top'>";

        echo "<tr class='w3-teal'>";
        echo "<th>Parceiros</th>";
        echo "</tr>";

        for ($i = 0; $i < count($parceiros); $i++) {

            echo "<tr>";
            echo "<td class='w3-teal'>" . $parceiros[$i] . "</td>";
            echo "</tr>";

        }

        echo "</table>";
        
        




        ?>
</body>
</html>