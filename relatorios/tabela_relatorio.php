<?php
include "../php/conexao.php";

define('TABELAS_DATA_SUFIXO', [
    'punicao',
    'venda', 
    'avaliacao'
]);

define('TABELAS_COMPLEMENTARES', [
    'avaliacao' => [
        'campos' => "avaliacao.id_avalia, usuario.nome_usuario, CONCAT(produto.nome_prod, ' (ID: ', avaliacao.cod_prod, ')') AS nome_produto, avaliacao.nota_avalia, avaliacao.data_avalia",
        'comando' => "INNER JOIN usuario INNER JOIN produto WHERE avaliacao.cod_usuario = usuario.id_usuario AND avaliacao.cod_prod = produto.id_prod"
    ],
    'produto' => [
        'campos' => "produto.id_prod, produto.nome_prod, produto.artista_prod, produto.ano_lancamento_prod, produto.cond_prod, produto.estado_disco_prod, produto.estado_capa_prod, produto.preco_prod, produto.qtde_prod, produto.visualizacoes_prod, produto.data_cadastro, usuario.nome_usuario AS vendedor, pais.nome_pt_pais AS nome_pais, categoria_disco.nome_categ AS nome_categoria",
        'comando' => "INNER JOIN usuario INNER JOIN pais INNER JOIN categoria_disco WHERE produto.cod_vendedor = usuario.id_usuario AND produto.cod_pais = pais.id_pais AND produto.cod_categ = categoria_disco.id_categ"
    ],
    'punicao' => [
        'campos' => "punicao.id_punicao, punicao.motivo_punicao, punicao.tipo_punicao, punicao.data_punicao, punicao.status_punicao, u1.nome_usuario AS punido, u2.nome_usuario AS carrasco, u3.nome_usuario AS ultimo_alterador, punicao.data_ultima_alteracao",
        'comando' => "INNER JOIN usuario as u1 INNER JOIN usuario AS u2 INNER JOIN usuario AS u3 WHERE u1.id_usuario = punicao.cod_punido AND u2.id_usuario = punicao.cod_carrasco AND u3.id_usuario = punicao.cod_ultimo_alterador"
    ],
    'usuario' => [
        'campos' => "usuario.nome_usuario, usuario.email_usuario, usuario.cpf_usuario, usuario.data_nasc AS data_nascimento, usuario.data_cadastro, usuario.status_usuario, usuario.tipo_usuario, CONCAT(pais.nome_pt_pais, ' - ', estado.nome_estado, ' - ', cidade.nome_cidade) AS endereco_usuario",
        'comando' => "INNER JOIN endereco INNER JOIN pais INNER JOIN estado INNER JOIN cidade WHERE endereco.id_endereco = usuario.cod_endereco AND endereco.cod_pais = pais.id_pais AND endereco.cod_estado = estado.id_estado AND endereco.cod_cidade = cidade.id_cidade"
    ],
    'venda' => [
        'campos' => "venda.id_venda, venda.preco_venda, usuario.nome_usuario AS comprador",
        'comando' => "INNER JOIN usuario WHERE usuario.id_usuario = venda.cod_comprador"
    ]
]);

$tabela = $_POST['tabela_relatorio1'];

// descobrindo sufixo da tabela
$sql = "SELECT * FROM $tabela";
$result = mysqli_fetch_array(mysqli_query($conexao, $sql));

$resultAssoc = mysqli_fetch_assoc(mysqli_query($conexao, $sql));
$sufixo = explode('_', array_search($result[0], $resultAssoc))[count(explode('_', array_search($result[0], $resultAssoc))) -1];

// descobrindo nome do campo data
if (in_array($tabela, TABELAS_DATA_SUFIXO)) {
    $campoData = "data_$sufixo";
} else {
    $campoData = 'data_cadastro';
}


$dataInicial = $_POST['data_inicial'];
$dataFinal = $_POST['data_final'];

if (array_key_exists($tabela, TABELAS_COMPLEMENTARES)) {
    $sql = "SELECT " . TABELAS_COMPLEMENTARES[$tabela]['campos'] . " FROM $tabela " . TABELAS_COMPLEMENTARES[$tabela]['comando'];
} else {
    $sql = "SELECT * FROM $tabela WHERE 1";
}

if (isset($dataInicial) && $dataInicial != "") {
    $sql .= " AND $tabela.$campoData >= '$dataInicial'";
}

if (isset($dataFinal) && $dataFinal != "") {
    $sql .= " AND $tabela.$campoData <= '$dataFinal 23:59:00'";
}

$pesquisa = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Relatório</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script type="text/javascript" src="../js/jquery.js"></script>
</head>
<body>
    <div class="container" id="relatorio">
        <h3 align="center">Relatório de <?php echo explode('_', $tabela)[0]?></h3>
        <br>
        <div class="panel panel-default">
            <table align="center" style="width: 100%">
                <thead>
                    <?php
                    if ($tabela == 'venda') {
                        ?>
                        <th>
                            <h3>Produtos vendidos</h3>
                        </th>
                        <?php
                    }
                    $result = mysqli_fetch_assoc($pesquisa);

                    // definindo headers
                    foreach ($result as $index => $valor) {
                        $nomeCampo = str_replace("_", ' ', $index);
                        if (strpos($nomeCampo, $sufixo)) {
                            $nomeCampo = str_replace($sufixo, '', $nomeCampo);
                        }
                        ?>
                        <th>
                            <?php echo ucfirst($nomeCampo) ?>
                        </th>
                        <?php
                    }
                    ?>
                </thead>
                <tbody>
                    <?php

                    mysqli_data_seek($pesquisa, 0);
                    $result = mysqli_fetch_all($pesquisa);
                    foreach ($result as $linha) {
                        ?> 
                        <tr>
                            <?php
                            foreach ($linha as $valor) {
                                ?>
                                <td><?php echo $valor ?></td>
                                <?php
                            }
                            ?>
                        </tr>
                        <?php
                    }
                    ?> 
                </tbody>
            </table>
        </div>
    </div>
    <br>
    <div align="center">
        <form action="gerar_pdf.php" id="make_pdf" method="post">
            <input type="hidden" name="hidden_html" id="hidden_html">
            <input type="hidden" name="table_name" id="table_name">
            <button type="button" id="gerar_pdf" class="btn btn-success" name="gerar_pdf">Gerar PDF</button>
        </form>
    </div>
</body>
</html>

<script>
    $(document).ready(function() {
        $('#gerar_pdf').click(function() {
            $('#hidden_html').val($('#relatorio').html());
            $('#table_name').val('<?php echo $tabela ?>');
            $('#make_pdf').submit();
        });
    })
</script>