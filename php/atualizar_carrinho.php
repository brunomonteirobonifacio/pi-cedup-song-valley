<?php
include "conexao.php";
include "lib.php";
session_start();

$idUsuario = $_SESSION['id_usuario'];
$todosIdProd = $_POST['idProd'];
$todosNovasQuant = $_POST['novasQuant'];

$sql = "SELECT id_carrinho FROM carrinho WHERE cod_usuario = '$idUsuario'";
$idCarrinho = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['id_carrinho'];

for ($i = 0; $i < count($todosIdProd); $i++) {
    $sql = "SELECT pc.qtde_prodcarrinho AS total FROM carrinho AS c INNER JOIN produto_carrinho AS pc WHERE c.id_carrinho = pc.cod_carrinho AND c.cod_usuario = '$idUsuario' AND pc.cod_prod = '" . $todosIdProd[$i] . "'";
    $quantAntiga = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];
    

    $sql = "UPDATE produto_carrinho SET qtde_prodcarrinho = '" . $todosNovasQuant[$i] . "' WHERE cod_prod = '" . $todosIdProd[$i] . "' AND cod_carrinho = '$idCarrinho'";
    mysqli_query($conexao, $sql);
}

$sql = "UPDATE carrinho SET data_carrinho = NOW() WHERE cod_usuario = '$idUsuario'";
mysqli_query($conexao, $sql);

$sql = "SELECT SUM(p.preco_prod) AS total FROM carrinho AS c INNER JOIN produto AS p ON c.cod_usuario = '$idUsuario' AND p.id_prod = c.cod_prod";

echo "R$" . sprintf("%.2f", mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total']);
?>