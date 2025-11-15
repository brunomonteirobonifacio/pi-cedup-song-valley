<?php
include "conexao.php";
include "lib.php";

$nomeCompleto = $_POST['nome_cad'];
$email = $_POST['email_cad'];
$senha = $_POST['senha_cad'];
$confirmSenha = $_POST['confirm_senha_cad'];
$cpf = $_POST['cpf_cad'];
$dataNasc = $_POST['data_nasc_cad'];

// cadastro
$sql = "INSERT INTO usuario (nome_usuario, email_usuario, senha_usuario, cpf_usuario, data_nasc) VALUE ('$nomeCompleto', '$email', md5('$senha'), '$cpf', '$dataNasc')";
mysqli_query($conexao, $sql);
session_start();

$sql = "SELECT id_usuario, nome_usuario FROM usuario WHERE email_usuario = '$email'";
$_SESSION['id_usuario'] = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['id_usuario'];


$nomeEnd = ucfirst(strtolower(trim($_POST['nome_end'])));
$codPais = $_POST['pais_end'];
$codEstado = $_POST['estado_end'];
$codCidade = $_POST['cidade_end'];
$codBairro = $_POST['bairro_end'];
$codLogradouro = $_POST['logradouro_end'];
$cepEnd = $_POST['cep_end'];
$especifBairroEnd = $_POST['especif_bairro_end'];
$especifLogradouroEnd = $_POST['especif_logradouro_end'];

adicionarEndereco($nomeEnd, $codPais, $codEstado, $codCidade, $codBairro, $codLogradouro, $cepEnd, $especifBairroEnd, $especifLogradouroEnd);

header('location: ../home.php');