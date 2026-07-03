<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php</title>
</head>
<body>
    <h1>calculadora switch</h1>
    <form method="get" action="calculadora.php">
        numero:
        <input type="number" name="num"><br>
        <input type="submit" value="calcular">
        <fieldset><legend>operação</legend>
           <input type="radio" name="oper" id="dobro" value="1" checked/> 
           <label for="dobro">Dobro</label>
           <input type="cubo" name="oper" id="cubo" value="2"/>
           <label for="cubo">Cubo</label>
           <input type="radio" name="oper" id="raiz" value="3"/>
           <label for="raiz">Raiz Quadrada</label>
        </fieldset>

    </form>
    <?php 
        $n = isset($_GET["num"]) ? $_GET["num"] : 0;
        $o = isset($_GET["oper"]) ? $_GET["oper"] : 1;
        switch ($o) {
            case 1 :
                $r = $n * 2;
                break;
            case 2 :
                $r = $n ^ 3;
                break;
            case 3:
                $r = sqrt($n);
        }

       // echo "O RESULTADO DA OPERAÇÃO $o FOI $r";
       
        
    
    ?>
</body>
</html>