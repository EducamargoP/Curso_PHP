<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php</title>
</head>
<body>
    <h1>TESTANDO PHP exercicio , monstra o ano interior ao ano atual</h1>
    <?php 
        echo "olá, mundo";

        $atual = $_GET["aa"];
        echo "ano atual é: $atual. e o ano anterior e" .--$atual;


        
    
    ?>
</body>
</html>