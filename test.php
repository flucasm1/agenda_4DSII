<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <title> Agenda4 DSII</title>
</head>
<body>
    <h2 class="w3-container w3-teal ">
        <?php
            function Observandovalor($quantidade)
            {
            if($quantidade == 0)
            echo "O produto está fora de estoque";
            elseif ($quantidade <= 10)
            echo "O produto está com estoque baixo";
            else
            echo "O produto está com estoque normal";
            }
            function listarestoque($produto, $quantidade)
            {
            {
                echo "Produto: $produto <br> Quantidade: $quantidade <br>";
                
                

            }
            }
            $nome = $_POST['txtNome'];
            $t = $_POST['txtQuantidade'];
            
            listarestoque($nome, $t);
            echo "<br>";
            Observandovalor($t);
        
            ?>
            </h2>
            
</body>
</html>
