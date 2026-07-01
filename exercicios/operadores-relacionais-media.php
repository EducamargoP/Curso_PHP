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
        // calculando a media do aluno com operador ternario

        $prova = $_GET['media'];
        $trabalho = $_GET['trabalho'];
        $m = ($prova + $trabalho) / 2;

        $s = ($m > 6) ? "Aprovado":"Reprovado";
        echo "aluno foi: $s";

        
    
    ?>
</body>
</html>