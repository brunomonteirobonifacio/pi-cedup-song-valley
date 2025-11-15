<?php
include "conexao.php";
session_start();
$idUsuario = $_SESSION['id_usuario'];
$idProd = $_GET['produto'];

// achar id carrinho
$sql = "SELECT id_carrinho FROM carrinho WHERE cod_usuario = '$idUsuario'";
$idCarrinho = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['id_carrinho'];

$sql = "DELETE FROM produto_carrinho WHERE cod_carrinho = '$idCarrinho' AND cod_prod = '$idProd'";
mysqli_query($conexao, $sql);

$sql = "UPDATE carrinho SET data_carrinho = NOW() WHERE cod_usuario = '$idUsuario'";
mysqli_query($conexao, $sql);

header("location: ../carrinho.php");