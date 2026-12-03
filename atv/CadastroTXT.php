<?php
$produto = $_POST['produto'];
$codigo = $_POST['codigo'];
$quantidade = $_POST['quantidade'];

$linha = date('d/m/y H:i:s') . "|" . $produto  . "|" . $codigo . "|" . $quantidade . PHP_EOL;

file_put_contents('cadastro.txt', $linha, FILE_APPEND);

header('location: CadastroProduto.php');
exit;