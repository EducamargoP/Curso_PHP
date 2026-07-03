<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php</title>
</head>
<body>
    

    <h1>TESTANDO PHP</h1>
    <form method="get" action="if-e-else.php">
        ano de nascimento:
        <input type="number" placeholder="4 digitos" name="ano">
        <input type="submit" value="verificar">

    </form>

    // lembrando que esse arquivo php não pode ficar junto ao html, esta pois e curso
    <?php 
       // recebe a idade e ver se ela pode votar com if e else
       
        $a = isset($_GET["ano"]) ? $_GET["ano"]:1900;
        $i = date("Y") - $a;
        echo "voce nasceu em $a e tem $i";

        if($i >= 18){
            $v = "JA PODE VOTAR";
            $d = "JA PODE TIRAR HABILITAÇÃO";
        }

        else {

            if ($i > 16 && $i < 18 && $i > 65){
                $v = "VOTO OPCIONAL";
            }

            if ($i < 16) {
                $v = "VOCE NÃO VOTA";
            }

        }

         echo "COM ESSA IDADE $a. VOCE $a e $d";
        
    
    ?>
</body>
</html>