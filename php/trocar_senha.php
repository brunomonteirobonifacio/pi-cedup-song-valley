<?php
include "conexao.php";
session_start();
$idUsuario = $_SESSION['id_usuario'];

$senhaAtual = $_POST['senha_atual'];
$novaSenha = $_POST['nova_senha'];
$confirmNovaSenha = $_POST['confirm_nova_senha'];

if ($novaSenha != $confirmNovaSenha) {
    $_SESSION['senha_nao_confirmada'] = true;
    header("location: ../alterar_senha.php");
    exit();
}

$sql = "SELECT * FROM usuario WHERE id_usuario = $idUsuario AND senha_usuario = md5('$senhaAtual')";
$pesquisa = mysqli_query($conexao, $sql);
$resultado = mysqli_fetch_assoc($pesquisa);

if (mysqli_num_rows($pesquisa) == 0) {
    $_SESSION['senha_atual_nao_confirmada'] = true;
    header("location: ../alterar_senha.php");
    exit();
}

if (isset($resultado) && ($resultado['senha_usuario'] == $novaSenha)) {
    $_SESSION['senha_igual_a_anterior'] = true;
    header("location: ../alterar_senha.php");
    exit();
}

if (mysqli_num_rows($pesquisa) > 0) {
    if ($resultado['senha_usuario'] == $novaSenha) {
        $_SESSION['senha_igual_a_anterior'] = true;
        header("location: ../alterar_senha.php");
        exit();
    }

    $sql = "UPDATE usuario SET senha_usuario = md5('$novaSenha') WHERE id_usuario = $idUsuario";
    mysqli_query($conexao, $sql);
    
    $_SESSION['alteracao_bem_sucedida'] = true;
    header("location: ../minha_conta.php");
}