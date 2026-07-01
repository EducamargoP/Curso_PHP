<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php Operadores A</title>
</head>
<body>
    <h1>TESTANDO PHP</h1>
    <?php 
        echo "olá, mundo";

    
        
        /* formas de operadores aritmeticos 
        
            adição  +
            subtração  - 
            multiplicação  *
            divisão /
            modulo %
        
        
        */
        /* maneiras de chamar operadores aritiméticos*/
        $n1 = 2;
        $n2 = 3;
        

        /* estruturar dos operadores */
        echo "A SOMA VALE". ($n1+$n2);
        echo "<br/> A subtração vale". ($n1-$n2);
        echo "<br/> A multiplicação vale". ($n1*$n2);
        echo "<br/> A divisão vale". ($n1/$n2);
        echo "<br/> O modulo vale". ($n1%$n2);


        /* para receber valores do usuario devemos ter esse comando */
        $n1 = $_GET["a"];
        $n2 = $_GET["b"];


    
    ?>
</body>
</html>