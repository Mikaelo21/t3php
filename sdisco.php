<?php
$nome = $_POST["nome"];

$detalhe = $_POST["detalhe"];
$genero = $_POST["genero"];
$imagem = $_FILES["imagens"];
$img = strtolower(pathinfo($imagem["name"], PATHINFO_EXTENSION));

$img = md5(time()) . "." . $img;

move_uploaded_file($imagem["tmp_name"], "imagens/" . $img);

$linha = $nome . ";" . $detalhe . ";" . $genero . ";" . $img . "\n";
file_put_contents("banco.txt", $linha, FILE_APPEND);
header("Location: discos.php");
?>
