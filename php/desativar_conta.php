<?php
include "conexao.php";
include "lib.php";
session_start();
$idUsuario = $_SESSION['id_usuario'];

$sql = "UPDATE usuario SET status_usuario = 'Inativo' WHERE id_usuario = $idUsuario";
mysqli_query($conexao, $sql);

logout();
header("location: ../home.php");