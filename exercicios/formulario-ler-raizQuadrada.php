<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php</title>
</head>
<body>
    <h1>FORMULARIO CALCULADORA</h1>


    <form  method="get" action="01valor.php"> // nome do arquivo
        valor: <input type="number" name="v"/>
        <input type="submit" value="calcular raiz"/>
    </form>


    // este php para rodar nao pode esta na mesma base do html e sim em um arquivo chamando 01valor.php
    <?php 

       $valor = $_GET ["v"];
       $rq = sqrt($valor);
       echo "RAIZ DO $valor. é: $rq";

        
    
    ?>
</body>
</html>