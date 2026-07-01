<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php Variaveis</title>
</head>
<body>
    <div>
        <h1>TESTANDO PHP</h1>
        <?php 

            echo "olá, mundo";

            /* toda variavel em php começa com $ */
            $idade = 3;
            $salario = 1825.54;
            $nome = "eduardo";
            $casado = false;

            /* para aparecer na tela */
            echo $salario; /*ira aparecer o salario */

            /* forma que podemos utilizar para falar salario, nome tudo no texto, nao esqueça dos pontos e no final ponto e vergula */
            echo $nome. "recebe R$:". $salario. "reais";

            /* podemos fazer dessa forma tambem */
            echo "$nome recebe $salario reais"
            
        
        ?>
    </div>
</body>
</html>