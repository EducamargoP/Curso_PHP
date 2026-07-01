<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php</title>
</head>
<body>
    <h1>TESTANDO PHP eercicio referencia de variaveis</h1>
    <?php 
        echo "olá, mundo";
        $a = 3;
        $b = &$a; // veja que o & esta fazendo uma referencia , no caso agora A e B esta tendo mesmo valor.
        $b += 5;
        echo "A VARIAVEL A VALE $a";
        echo "<br/> A VARIAVEL B VALEU $b";


        
    
    ?>
</body>
</html>