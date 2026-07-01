<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php exercicio atribuição</title>
</head>
<body>
    <h1>TESTANDO PHP</h1>
    <?php 
        /* maneiera comum de se fazer */
        echo "olá, mundo";
        $preco = $_GET["p"];
        echo "O PREÇO DO PRODUTO E $preco.";
        $preco = $preco + ($preco*10/100);
        echo "<br/> O PREÇO COM MAIS 10% DE AUMENTA SERA R$: $preco.";

        /* fazendo da maneira de atribuição */
        echo "olá, mundo";
        $preco = $_GET["p"];
        echo "O PREÇO DO PRODUTO E $preco.";
        $preco += ($preco*10/100);
        echo "<br/> O PREÇO COM MAIS 10% DE AUMENTA SERA R$: $preco.";

        /* fazendo da forma que fique como moeda real */
        echo "olá, mundo";
        $preco = $_GET["p"];
        echo "O PREÇO DO PRODUTO É R$:".number_format($preco, 2);
        $preco += ($preco*10/100);
        echo "<br/> O PREÇO COM MAIS 10% DE AUMENTA SERA R$:" .number_format($preco, 2);

        
    
    ?>
</body>
</html>