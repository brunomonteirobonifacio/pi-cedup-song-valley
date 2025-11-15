<?php
include "conexao.php";
session_start();
$idUsuario = $_SESSION['id_usuario'];
$idProd = $_POST['idProd'];
$quantProd = $_POST['quantProd'];

// verificar se o usuário já possui carrinho
$sql = "SELECT * FROM carrinho WHERE cod_usuario = '$idUsuario'";
$pesquisa = mysqli_query($conexao, $sql);

// cria um carrinho caso o usuário não possua
if (mysqli_num_rows($pesquisa) == 0) {
    $sqlCriaCarrinho = "INSERT INTO carrinho (cod_usuario) VALUES ('$idUsuario')";
    mysqli_query($conexao, $sqlCriaCarrinho);
}

// seleciona id do carrinho
$pesquisa = mysqli_query($conexao, $sql);
$idCarrinho = mysqli_fetch_assoc($pesquisa)['id_carrinho'];

// verificar disponibilidade
$sql = "SELECT pc.qtde_prodcarrinho AS qtde FROM produto_carrinho AS pc INNER JOIN carrinho AS c WHERE pc.cod_carrinho = c.id_carrinho AND pc.cod_prod = '$idProd' AND c.cod_usuario = '$idUsuario'";
$pesquisa = mysqli_query($conexao, $sql);

$quantCarrinho = mysqli_num_rows($pesquisa) != 0 || mysqli_num_rows($pesquisa) != null ? mysqli_fetch_assoc($pesquisa)['qtde'] : 0;

$sql = "SELECT qtde_prod FROM produto WHERE id_prod = '$idProd'";
$quantDisponivel = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['qtde_prod'];

if ($quantProd + $quantCarrinho > $quantDisponivel) {
    echo false;
    exit();
}

// checa se o produto não está no carrinho
$sql = "SELECT pc.* FROM produto_carrinho AS pc INNER JOIN carrinho AS c WHERE c.id_carrinho = pc.cod_carrinho AND pc.cod_prod = '$idProd' AND c.cod_usuario = '$idUsuario'";
$pesquisa = mysqli_query($conexao, $sql);

if (mysqli_num_rows($pesquisa) == 0) {
    // adiciona o produto ao carrinho
    $sql = "INSERT INTO produto_carrinho (cod_carrinho, cod_prod, qtde_prodcarrinho) VALUES ('$idCarrinho', '$idProd', '$quantProd')";
    mysqli_query($conexao, $sql);
    
    echo true;
    exit();
}

$novaQuant = (mysqli_fetch_assoc($pesquisa)['qtde_prodcarrinho']) + $quantProd;
$sql = "UPDATE produto_carrinho SET qtde_prodcarrinho = '$novaQuant' WHERE cod_carrinho = '$idCarrinho'";
mysqli_query($conexao, $sql);

$sql = "UPDATE carrinho SET data_carrinho = NOW() WHERE cod_usuario = '$idUsuario'";
mysqli_query($conexao, $sql);

echo true;