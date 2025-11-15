<?php
include "conexao.php";

$novaQuant = $_POST['novaQuant'];
$idProd = $_POST['idProd'];

$sql = "SELECT qtde_prod FROM produto WHERE id_prod = '$idProd'";
$quantProd = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['qtde_prod'];


echo $quantProd >= $novaQuant && $novaQuant > 0;