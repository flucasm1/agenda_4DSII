<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

    <title>Agenda4 DSII</title>

</head>

<body class="w3-light-grey">
    <div class="w3-container w3-padding-32">
        <div class="w3-card-4 w3-white w3-round-large" style="max-width:500px; margin:auto;">
                <h2 class="w3-container w3-teal">Controle de Estoque</h2>
            <div class="w3-container w3-padding">

                <?php

                function Observandovalor($quantidade)
                {
                    if ($quantidade == 0)
                        echo "<p class='w3-text-red'><b>O produto está fora de estoque</b></p>";

                    elseif ($quantidade <= 10)
                        echo "<p class='w3-text-orange'><b>O produto está com estoque baixo</b></p>";

                    else
                        echo "<p class='w3-text-green'><b>O produto está com estoque normal</b></p>";
                }

                function listarestoque($produto, $quantidade)
                {
                    echo "<p><b>Produto:</b> $produto</p>";
                    echo "<p><b>Quantidade:</b> $quantidade</p>";
                }

                $nome = $_POST['txtNome'];
                $t = $_POST['txtQuantidade'];

                listarestoque($nome, $t);

                echo "<hr>";

                Observandovalor($t);

                ?>
            </div>
        </div>
    </div>
</body>
</html>