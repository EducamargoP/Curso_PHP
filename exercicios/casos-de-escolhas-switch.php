<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php</title>
</head>
<body>
    <h1>ler dia da semana para ver se precisa ou nao ir para escola Multiplas escolhas com switch</h1>
    <form method="get" action="diasemana.php">
        dia da semana:
        <input type="number" name="ds"/>
        <input type="submit" value="analisar" min="2" max="8">

    </form>
    <?php 
       $d = isset($_GET["ds"]) ? $_GET["ds"] : 0;
       switch ($d) {
            case 2:
            case 3:
            case 4:
            case 5:
            case 6:
                echo"LEVANTA E VAI ESTUDAR";
                break;
            case 7:
            case 8:
                echo "DESCANSAR, POIS E FINAL DE SEMANA";
                break;
        
            default :
                echo "esse dia e invalido";
        }
    
    ?>
</body>
</html>