<?php
include "conexao.php";
require "lib.php";
session_start();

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

$sql = "INSERT INTO produto (nome_prod, artista_prod, ano_lancamento_prod, cod_pais, cond_prod, estado_disco_prod, estado_capa_prod, preco_prod, qtde_prod, cod_categ, cod_vendedor, descricao_prod) VALUES
        ('$nomeProd', '$nomeArtista', '$anoLanca', $codPais, '$condProd', '$estadoDisco', '$estadoCapa', '$precoProd', $quantProd, $codCateg, $codVendedor, '$descProd')";

echo $sql;
mysqli_query($conexao, $sql);

// selecionar id do produto
$sql = "SELECT MAX(id_prod) AS this_id FROM produto WHERE cod_vendedor = $codVendedor";
$idProd = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['this_id'];

// upload imagens
$resposta = false;
if (isset($_FILES['imagens'])) {
    while (!$resposta) {
        $resposta = enviarImagens($_FILES, $idProd);
    }
}

header("location: ../home.php");