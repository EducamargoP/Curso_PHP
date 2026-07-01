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
       // UTILIZANDO OPERADORES ternario MAIS OPERADORES LOGICOS NO CASO COMPARANDO SE E OBRIGATORIO E PASSANDO PARAMETRO &&
       $ano = $_GET['ano_nascimento'];
       $idade = 2026 - $ano;
       $v = ($idade >= 18 && $idade < 65) ? "OBRIGATORIO" : "NÃO É OBRIGADO";
       echo "SEU VOTO É: $v"
        
    
    ?>
</body>
</html>