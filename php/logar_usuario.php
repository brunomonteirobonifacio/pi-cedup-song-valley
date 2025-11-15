<?php
include "conexao.php";

$email = $_POST['email_login'];
$senha = $_POST['senha_login'];

$sql = "SELECT * FROM usuario WHERE email_usuario = '$email' AND senha_usuario = md5('$senha')";
$pesquisa = mysqli_query($conexao, $sql);
$usuario = mysqli_fetch_assoc($pesquisa);

session_start();
if (mysqli_num_rows($pesquisa) == 0 || $usuario['status_usuario'] == 'Inativo') {
    echo false;
    exit();
}
    
$_SESSION['id_usuario'] = $usuario['id_usuario'];
$_SESSION['nome_usuario'] = $usuario['nome_usuario'];

// verificando tempo de punicao
$sql = "SELECT * FROM punicao WHERE cod_punido = " . $usuario['id_usuario'];
$punicaoUsuario = mysqli_fetch_assoc(mysqli_query($conexao, $sql));

if ($punicaoUsuario['tipo_punicao'] == 'Expulsao') {
    if (date_add($punicaoUsuario['data_punicao'], DateInterval::createFromDateString('1 month')) >= date('Y-m-d')) {
        $sql = "UPDATE usuario SET status_usuario = 'Ativo' WHERE id_usuario = " . $_SESSION['id_usuario'];
        mysqli_query($conexao, $sql);
        
        $sql = "UPDATE punicao SET status_punicao = 'Inativa' WHERE id_usuario = " . $_SESSION['id_usuario'];
        mysqli_query($conexao, $sql);
    }

}

$sql = "UPDATE usuario SET data_ultimo_acesso = NOW() WHERE id_usuario = '" . $_SESSION['id_usuario'] . "'";
mysqli_query($conexao, $sql);

echo true;