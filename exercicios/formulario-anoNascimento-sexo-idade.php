<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php</title>
</head>
<body>
    <h1>TESTANDO PHP FORMULARIO ANO DE NASCIMENTO, SEXO, IDADE</h1>
    <form method="get" action="anodenascimento.php"> // nome da tag para chamar no php

        nome: <input type="text" name="nome"/><br>
        ano de nascimento: <input type="number" name="ano"><br>
        <fieldset><legend>SEXO</legend>
            <input type="radio" name="sexo" id="masc" value="homem" checked/>
            <label for="masc">Masculino</label><br>
            <input type="radio" name="sexo" id="fem" value="mulher"/>
            <label for="fem">Feminino</label>
        </fieldset>
        <input type="submit" value="Enviar"/>
    </form>

    // este php para rodar nao pode esta na mesma base do html e sim em um arquivo chamando anodenascimento.php
    <?php 
       $nome = isset($_GET["nome"]) ? $_GET["nome"]: ["não foi informado"];
       $ano = isset($_GET["ano"]) ? $_GET["ano"]: 0;
       $sexo = isset($_GET["sexo"]) ? $_GET["sexo"]: ["sem sexo"];
       $idade = date("Y") - $ano;
       echo"$nome e $sexo tem $idade anos."



        
    
    ?>
</body>
</html>