<?php
include "conexao.php";
session_start();
$idProd = $_SESSION['idProd'];
$codVendedor = $_SESSION['id_usuario'];
$nomeProd = trim($_POST['nome_prod']);
$nomeArtista = trim($_POST['nome_artista']);
$anoLanca = trim($_POST['ano_lanca']);
$precoProd = sprintf("%.2f", trim($_POST['preco_prod']));
$codCateg = $_POST['categ_prod'];
$codPais = $_POST['pais_fabric'];
$condProd = $_POST['cond_prod'];
$estadoDisco = $_POST['cond_prod'] == "Usado" ? $_POST['estado_disco'] : "";
$estadoCapa = $_POST['cond_prod'] == "Usado" ? $_POST['estado_capa'] : "";
$quantProd = $_POST['quant_prod'];
$descProd = trim($_POST['descricao_prod']);

// adicionar nova categoria
if ($codCateg == "") {
    $novaCateg = trim($_POST['nova_categ']);
    $sql = "SELECT * FROM categoria_disco WHERE nome_categ = '$novaCateg'";

    if (mysqli_num_rows(mysqli_query($conexao, $sql)) == 0) {
        $sql = "INSERT INTO categoria_disco (nome_categ) VALUE ('$novaCateg')";
        mysqli_query($conexao, $sql);

        $sql = "SELECT id_categ FROM categoria_disco WHERE nome_categ = '$novaCateg'";
        $codCateg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['id_categ'];
    }
}

$sql = "UPDATE `produto` SET `nome_prod`='$nomeProd',`artista_prod`='$nomeArtista',`ano_lancamento_prod`='$anoLanca',`cod_pais`='$codPais',`cond_prod`='$condProd',`estado_disco_prod`='$estadoDisco',`estado_capa_prod`='$estadoCapa',`preco_prod`='$precoProd',`qtde_prod`='$quantProd',`cod_categ`='$codCateg',`descricao_prod`='$descProd' WHERE `id_prod`='$idProd'";
mysqli_query($conexao, $sql);

unset($_SESSION['idProd']);

header("location: ../visualizar_meus_produtos.php");    