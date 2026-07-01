<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php COMO CRIAR UMA VARIAVEL DENTRO DE OUTRA VARIAVEL</title>
</head>
<body>
    <h1>TESTANDO PHP</h1>
    <?php 
        echo "olá, mundo";
        $x = "abc";
        $$x = "def";
        echo "O CONTEUDO DA VARIAVEL X $x";
        echo "<br/> A VARIAVEL ABC CRIADA RECEBEU O VALOR $abc"
    
    ?>
</body>
</html>