<?php
include "conexao.php";
session_start();
$idUsuario = $_SESSION['id_usuario'];

$nome = $_POST['nome_cad'];
$email = $_POST['email_cad'];
$cpf = $_POST['cpf_cad'];
$dataNasc = $_POST['data_nasc_cad'];

$sql = "UPDATE usuario SET nome_usuario = '$nome', email_usuario = '$email', cpf_usuario = '$cpf', data_nasc = '$dataNasc' WHERE id_usuario = $idUsuario";
mysqli_query($conexao, $sql);

header("location: ../minha_conta copy 2.php");