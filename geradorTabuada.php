<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada em PHP</title>
</head>

<body>
    <h2>Gerador de tabuada</h2>

    <form method="post">
        Digite um número
        <input type="number" name="numero1" required>
        <input type="number" name="numero2" required>
        <input type="submit" value="Gerar Tabuada">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numero1 = $_POST["numero1"];
        $numero2 = $_POST["numero2"];

        echo "<h3>Tabuada do $numero1 ao $numero2</h3>";

        for ($v = $numero1; $v <= $numero2; $v++) {

        for ($i = 1; $i <= 10; $i++) {
            $resultado = $v * $i;
            echo "$v x $i = $resultado <br> ======================== <br>";
        }
        $numero1 = $numero1 + 1;
    }
    }

    ?>
</body>

</html>