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
        // forma de fazer operadores relacionais ternario
        $n1 = $_GET['a'];
        $n2 = $_GET['b'];
        $tipo = $_GET['op'];
        echo "OS VALORES PASSADOS PELO USUARIO FORAM $n1. e $n2. com total de <br/>";
        $r = ($tipo == "s")? $n1 + $n2 : $n1 * $n2; // veja aqui operador unario onde substitui o se então
        echo "o resutado sera $r";

        
    
    ?>
</body>
</html>