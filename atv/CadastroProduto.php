<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            margin: 0 auto;
            padding: 7px;
            font-family: Arial, Helvetica, sans-serif;
        }

        form {
            width: 400px;
            border: 1px solid black;
            border-radius: 5px;
            background-color: white;
        }

        legend {
            font-size: 30px;
        }

        input {
            width: 95.5%;
        }

        .submit {
            width: 100%;

        }

        body {
            background-image: url(_images/images.jpg);
        }

        label {
            font-weight: bold;
        }

        .submit:hover {
            background-color: gray;
            background-repeat: no-repeat;
            background-size: cover;
        }

        h1 {
            text-align: center;
        }

        input[type=submit] {
            width: 100%;
        }
    </style>
</head>

<body>
    <form action="CadastroProduto.php" method="post">
        <legend>Cadastro de Encomendas</legend>
        <label>Quantos serão cadastrados?<input type="number" name="numero" required></label>
        <br><br>
        <select name="empresa">Será destinado a qual empresa?
            <option value="Facchini">Facchini</option>
            <option value="Senai">Senai</option>
        </select>
        <br><br>
        <input type="submit">
    </form>
</body>

</html>

<?php
$numero = $_POST['numero'];
$empresa = $_POST['empresa'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo '<form action="CadastroTXT.php" method="post">';
    if ($empresa == 'Facchini') {
        for ($numero1 = 1; $numero1 <= $numero; $numero1++) {
            echo "<h1>PRODUTO $numero1 <br></h1>";
            echo '<legend>Produto Facchini</legend>
    <label>Produto: <input type="text" name="produto" required></label>
        <br><br>
        <label>Código do produto: <input type="number" name="codigo" required></label>
        <br><br>
        <label>Quantidade: <input type="number" name="quantidade" required></label>';
        }
    } elseif
    ($empresa == 'Senai') {
        for ($numero1 = 1; $numero1 <= $numero; $numero1++) {
            echo "<h1>PRODUTO $numero1 <br></h1>";
            echo '<legend>Produto Senai</legend>
    <label>Produto: <input type="text" name="produto" required></label>
        <br><br>
        <label>Código do produto: <input type="number" name="codigo" required></label>
        <br><br>
        <label>Quantidade: <input type="number" name="quantidade" required></label>';
        }
    }
    echo '⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀⠀';
    echo '<input type="submit"><br>
    </form>';
}
?>