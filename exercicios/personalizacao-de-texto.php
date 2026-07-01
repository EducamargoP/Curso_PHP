<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>curso php</title>
</head>
<body>
    <h1>FORMULARIO PERSONALIZANDO TEXTO</h1>
    <form method="get" action="cores.php"> // nome do arquivo php
        <label for="itxt">TEXTO: </label>
        <input type="text" name="t" id="itxt"/><br>
        <label for="itam">TAMANHO</label>
        <select name="tam" id="itam">
            <option value="8pt">8</option>
            <option value="10pt">10</option>
            <option value="14pt">14</option>
            <option value="20pt">20</option>
            <option value="40pt">40</option>
        </select>
        <label for="icor">COR: </label>
        <input type="color" name="cor" id="icor"/><br>
        <input type="submit" value="Gerar"/>



    </form>
    // este php para rodar nao pode esta na mesma base do html e sim em um arquivo chamando cores.php
    <?php 
       $txt = isset ($_GET["t"]) ? $_GET["t"]: "texto generico";
       $tam = isset ($_GET["tam"]) ? $_GET["tam"] : "12pt";
       $cor = isset ($_GET["cor"]) ? $_GET["cor"] : "#000";
       echo "<span class='texto'>$txt</span>" // mudando o span com classe texto no css, podendo chamar as variaveis daqui la 
        
    
    ?>
</body>
</html>