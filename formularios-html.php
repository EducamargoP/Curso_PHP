<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php</title>
</head>
<body>
    <h1>TESTANDO PHP</h1>
    <form method="get" action="dados.php">

    <input type="text" name="v"/>

    <input type="submit" value="calcular" />





    </form>
    <?php 
       
    $valor = $_GET["v"];
    echo "digitou $valor";
        
    
    ?>
</body>
</html>