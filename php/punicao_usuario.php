<?php
include "conexao.php";
session_start();
$idUsuario = $_SESSION['id_usuario'];

$codPunido = $_POST['id_usuario'];
$tipoPunicao = $_POST['tipo_punicao'];
$motivoPunicao = $_POST['motivo_punicao'];
$senha = $_POST['senha_carrasco'];

// verifica senha do carrasco
$sql = "SELECT * FROM usuario WHERE id_usuario = $idUsuario AND senha_usuario = md5('$senha')";

if (mysqli_num_rows(mysqli_query($conexao, $sql)) == 0) {
    echo false;
    exit();
}

// apos a terceira punicao, banimento
$sql = "SELECT * FROM punicao WHERE cod_punido = $codPunido";
$quantPunicoes = mysqli_num_rows(mysqli_query($conexao, $sql));

if ($quantPunicoes == 3) {
    $tipoPunicao = 'Banimento';
}

// cadastrando punicao
$sql = "INSERT INTO punicao (cod_punido, cod_carrasco, cod_ultimo_alterador, motivo_punicao, tipo_punicao, data_punicao) VALUE ($codPunido, $idUsuario, $idUsuario, '$motivoPunicao', '$tipoPunicao', NOW())";

mysqli_query($conexao, $sql);

$sql = "UPDATE usuario SET status_usuario = 'Inativo' WHERE id_usuario = $codPunido";
mysqli_query($conexao, $sql);

echo true;