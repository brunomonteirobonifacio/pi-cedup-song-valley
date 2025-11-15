<?php
include "conexao.php";
session_start();
$idUsuario = $_SESSION['id_usuario'];

$sql = "SELECT cod_endereco FROM usuario WHERE id_usuario = $idUsuario";
$codEndereco = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['cod_endereco'];

$nomeEnd = ucfirst(strtolower(trim($_POST['nome_end'])));
$codPais = $_POST['pais_end'];
$codEstado = $_POST['estado_end'];
$codCidade = $_POST['cidade_end'];
$codBairro = $_POST['bairro_end'];
$codLogradouro = $_POST['logradouro_end'];
$cepEnd = $_POST['cep_end'];
$complementoEnd = ucfirst(strtolower(trim($_POST['complemento_end'])));

if ($codBairro == "outro") {
    // verifica se o bairro já está registrado
    $especifBairroEnd = ucwords(strtolower(trim($_POST['especif_bairro_end'])));
    $sql = "SELECT id_bairro FROM bairro WHERE nome_bairro = '$especifBairroEnd'";
    $pesquisa = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($pesquisa) > 0) {
        $codBairro = mysqli_fetch_assoc($pesquisa)['id_bairro'];
    } else {
        // registrando bairro no banco
        $sql = "INSERT INTO bairro (nome_bairro, cod_cidade) VALUE ('$especifBairroEnd', $codCidade)";
        mysqli_query($conexao, $sql);

        // selecionando o bairro
        $sql = "SELECT id_bairro FROM bairro WHERE nome_bairro = '$especifBairroEnd'";
        $codBairro = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['id_bairro'];
    }
}

if ($codLogradouro == "outro") {
    // verifica se o logradouro já está registrado
    $especifLogradouroEnd = ucwords(strtolower(trim($_POST['especif_logradouro_end'])));
    $sql = "SELECT id_logradouro FROM logradouro WHERE nome_logradouro = '$especifLogradouroEnd'";
    $pesquisa = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($pesquisa) > 0) {
        $codLogradouro = mysqli_fetch_assoc($pesquisa)['id_logradouro'];
    } else {
        // registrando logradouro no banco
        $sql = "INSERT INTO logradouro (nome_logradouro, cod_bairro) VALUE ('$especifLogradouroEnd', $codBairro)";
        mysqli_query($conexao, $sql);

        // selecionando o logradouro
        $sql = "SELECT id_logradouro FROM logradouro WHERE nome_logradouro = '$especifLogradouroEnd'";
        $codLogradouro = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['id_logradouro'];
    }
}

$sql = "UPDATE endereco SET nome_endereco = '$nomeEnd', cod_pais = $codPais, cod_estado = $codEstado, cod_cidade = $codCidade, cod_bairro = $codBairro, cod_logradouro = $codLogradouro, cep_endereco = '$cepEnd', complemento_endereco = '$complementoEnd' WHERE id_endereco = $codEndereco";
mysqli_query($conexao, $sql);

header("location: ../minha_conta copy 2.php");