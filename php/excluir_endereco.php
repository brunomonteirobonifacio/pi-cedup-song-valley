<?php
include "conexao.php";
session_start();
$idUsuario = $_SESSION['id_usuario'];

$sql = "SELECT cod_endereco FROM usuario WHERE id_usuario = $idUsuario";
$codEndereco = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['cod_endereco'];

$sql = "UPDATE usuario SET cod_endereco = NULL where id_usuario = $idUsuario";
mysqli_query($conexao, $sql);

$sql = "DELETE FROM endereco WHERE id_endereco = $codEndereco";
mysqli_query($conexao, $sql);

header("location: ../minha_conta copy 2.php");