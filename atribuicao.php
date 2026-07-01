<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php</title>
</head>
<body>
    <h1>TESTANDO PHP</h1>
    <?php 
        echo "olá, mundo";

        /* formas de fazer uma atribuição */
        $a = 1;
        $b = 3;
        $c = $a + $b;

        /* aqui vem uma das atribuição */
        $c = $c + 5; 
        $c += 5;

        /* operadores de atribuição */

        /* adição */
        $a = $a + $b;
        $a += $b;

         /* subtração */
        $a = $a - $b;
        $a -= $b;

         /* multiplicação */
        $a = $a * $b;
        $a *= $b;

         /* divisão */
        $a = $a / $b;
        $a /= $b;

         /* módulo */
        $a = $a % $b;
        $a %= $b;

         /* concatenação */
        $a = $a . $b;
        $a .= $b;

        /* operadores de incremento 
        
            PRÉ-INCREMENTO $A = $A + 1 PODE SER ++$A
            PÓS-INCREMENTO $A = $A + 1  PODE SER $A++

            PRÉ-DECREMENTO $A = $A - 1 PODE SER --$A
            PÓS-DECREMENTO $A = $A - 1 PODE SER $A--
        
        
        
        */



    
    ?>
</body>
</html>