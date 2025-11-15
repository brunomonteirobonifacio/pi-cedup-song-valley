<?php
include "conexao.php";

function adicionarEndereco($nomeEnd, $codPais, $codEstado, $codCidade, $codBairro, $codLogradouro, $cepEnd, $especifBairroEnd, $especifLogradouroEnd) {
    include "conexao.php";
    session_start();

    if (isset($_SESSION['id_usuario']) && $_SESSION['id_usuario']) {    
        $idUsuario = $_SESSION['id_usuario'];
    }

    if ($codBairro == "outro") {
        // verifica se o bairro já está registrado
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

    $sql = "INSERT INTO `endereco`(`nome_endereco`, `cod_pais`, `cod_estado`, `cod_cidade`, `cod_bairro`, `cod_logradouro`, `cep_endereco`) VALUES ('$nomeEnd', $codPais, $codEstado, $codCidade, $codBairro, $codLogradouro, '$cepEnd')";
    mysqli_query($conexao, $sql);

    // selecionando o endereco
    $sql = "SELECT id_endereco FROM endereco WHERE nome_endereco = '$nomeEnd' AND cod_pais = $codPais AND cod_estado = $codEstado AND cod_cidade = $codCidade AND cod_bairro = $codBairro AND cod_logradouro = $codLogradouro AND cep_endereco = '$cepEnd' AND complemento_endereco = '$complementoEnd' ORDER BY id_endereco DESC";
    $idEndereco = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['id_endereco'];

    if (isset($idUsuario) && $idUsuario) {
        // adicionando chave endereco na conta
        $sql = "UPDATE usuario SET cod_endereco = '$idEndereco' WHERE id_usuario = $idUsuario";
        mysqli_query($conexao, $sql);
    }
}

function mostrarProdutos($nomeProd = null, $idCateg = null) {
    include "conexao.php";
    $sqlProd = isset($idCateg) ? "SELECT * FROM produto WHERE cod_categ = '$idCateg'" : "SELECT * FROM produto";

    if (isset($nomeProd)) {
        $sqlProd .= isset($idCateg) ? " AND nome_prod LIKE '%$nomeProd%'" : " WHERE nome_prod LIKE '%$nomeProd%'";
    }

    $pesquisaProd = mysqli_query($conexao, $sqlProd);
    
    while ($resultProd = mysqli_fetch_assoc($pesquisaProd)) {
        $idProd = $resultProd['id_prod'];
        $sqlImg = "SELECT * FROM imagem WHERE cod_prod = '$idProd'";
        $pesquisaImg = mysqli_query($conexao, $sqlImg);
        $enderecoImagem = mysqli_fetch_assoc($pesquisaImg)['endereco_imagem'];

        $categoria = isset($resultProd['cod_categ']) ? mysqli_fetch_assoc(mysqli_query($conexao, "SELECT nome_categ FROM categoria_disco WHERE id_categ = '". $resultProd['cod_categ'] ."'"))['nome_categ'] : "";

        echo '<div class="col-xs-6 col-sm-6 col-md-4 col-lg-4 product-item">
                <div class="pd-bd product-inner">
                    <div class="product-img">
                        <a href="produto.php?produto=' .  $idProd . '"><img src="' . $enderecoImagem . '" alt="" class="img-reponsive"></a>
                    </div>
                    <div class="product-info">
                        <div class="color-group"></div>
                        <div class="element-list element-list-middle">
                            <p class="product-cate">' . $categoria . '</p>
                            <h3 class="product-title"><a href="produto.php?produto=' .  $idProd . '">' . $resultProd['artista_prod'] . ' - ' . $resultProd['nome_prod'] . '</a></h3>
                            <div class="product-bottom">
                                <div class="product-price"><span> R$' . $resultProd['preco_prod'] .'</span></div>
                                <a href="#" class="btn-icon btn-view">
                                    <span class="icon-bg icon-view"></span>
                                </a>
                            </div>
                            <div class="product-bottom-group">
                                <a href="#" class="btn-icon">
                                    <span class="icon-bg icon-cart"></span>
                                </a>
                                <a href="#" class="btn-icon">
                                    <span class="icon-bg icon-wishlist"></span>
                                </a>
                            </div>
                        </div>
                        <div class="product-button-group">
                            <a href="#" class="btn-icon">
                                <span class="icon-bg icon-cart"></span>
                            </a>
                            <a href="#" class="btn-icon">
                                <span class="icon-bg icon-wishlist"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>';
    }
}

function pesquisarPorTabela($nomeTabela) {
    include "conexao.php";

    $sql = "SELECT * FROM $nomeTabela";
    return mysqli_query($conexao, $sql);
}


function mostrarCarrinhoPopUp() {
    include "conexao.php";
    
    echo '<div class="cart">
    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" id="label5">
    <img src="img/icon-cart.png" alt="">';

    if (!isset($_SESSION['id_usuario'])) {
        echo '</a>
            <div class="dropdown-menu dropdown-cart">
                &nbsp;
                <div class="product-details">
                    <div class="inner-left">
                        <div class="product-name"><a href="login_cadastro.php">Faça login para ter acesso ao carrinho</a></div>
                    </div>
                </div>
            </div>';
        return;
    }
    $idUsuario = $_SESSION['id_usuario'];
    
    $sql = "SELECT pc.* FROM carrinho AS c INNER JOIN produto_carrinho AS pc WHERE c.id_carrinho = pc.cod_carrinho AND c.cod_usuario = '$idUsuario'";
    $pesquisa = mysqli_query($conexao, $sql);
    
    // quantidade de produtos
    $sql = "SELECT pc.qtde_prodcarrinho AS qtde_prod FROM produto_carrinho AS pc INNER JOIN carrinho as c WHERE pc.cod_carrinho = c.id_carrinho AND c.cod_usuario = '$idUsuario'";
    $pesquisaQtde = mysqli_query($conexao, $sql);
    
    $qtdeTotalProd = 0;
    while ($resultQtde = mysqli_fetch_assoc($pesquisaQtde)) {
        $qtdeTotalProd += $resultQtde['qtde_prod'];
    }
    
    echo '<span class="count cart-count">' . $qtdeTotalProd . '</span>
        </a>
        <div class="dropdown-menu dropdown-cart">';

    if ($qtdeTotalProd == 0) {
        echo '&nbsp;
            <div class="product-details">
                <div class="inner-left">
                    <div class="product-name">Seu carrinho ainda está vazio :(</div>
                </div>
            </div>
        </div>';
        return;
    }

    echo '<ul class="mini-products-list">';

    $total = 0;

    while ($result = mysqli_fetch_assoc($pesquisa)) {
        $sql = "SELECT * FROM produto WHERE id_prod = '" . $result['cod_prod']  . "'";
        $resultProd = mysqli_fetch_assoc(mysqli_query($conexao, $sql));
        
        $sql = "SELECT * FROM imagem WHERE cod_prod = " . $resultProd['id_prod'];
        $enderecoImg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['endereco_imagem'];
        $total += $resultProd['preco_prod'] * $result['qtde_prodcarrinho'];
        
        echo '<li class="item-cart">
                <div class="product-img-wrap">
                    <a href="#"><img src="' . $enderecoImg . '" alt="" class="img-reponsive"></a>
                </div>
                <div class="product-details">
                    <div class="inner-left">
                        <div class="product-name"><a href="produto.php?produto=' . $resultProd['id_prod'] . '">' . $resultProd['artista_prod'] . ' - ' .$resultProd['nome_prod'] . ' </a></div>
                        <div class="product-price">
                            R$' . $resultProd['preco_prod'] . ' <span>(x' . $result['qtde_prodcarrinho'] . ')</span>
                        </div>
                    </div>
                </div>
            </li>';
    }
    
    echo '</ul>
        <div class="bottom-cart">
            <div class="cart-price">
                <span>Subtotal</span>
                <span class="price-total">R$' .  sprintf("%.2f", $total) . '</span>
            </div>
            <div class="button-cart">
                <a href="carrinho.php" class="cart-btn btn-viewcart">Visualizar carrinho</a>
                <a href="#" class="cart-btn e-checkout btn-gradient">Finalizar compra</a>
            </div>
        </div>
        </div>
        </div>
        </div>
        <a href="#" class="hidden-md hidden-lg icon-pushmenu js-push-menu">
            <i class="fa fa-bars f-15"></i>
        </a>';
     
}
    
function mostrarCategoriasHeader() {
    include "conexao.php";
    
    // achando 5 categorias mais populares
    $sql = "SELECT DISTINCT categoria_disco.* FROM categoria_disco INNER JOIN produto WHERE produto.cod_categ = categoria_disco.id_categ";
    $pesquisaCateg = mysqli_query($conexao, $sql);
    
    for ($i = 1; ($resultCateg = mysqli_fetch_assoc($pesquisaCateg)) && ($i <= 9); $i++) {
        echo '<li class="level1 hassub"><a href="resultados.php?categoria=' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . '</a>
        </li>';
    }
}

function enviarImagens($files, $idProd) {
    include "conexao.php";

    if ($files['imagens']['name'][0] == "") {
        return false;
    }
    
    $pasta = "img/produtos/$idProd";
    if (!is_dir("../$pasta")) {
        mkdir("../$pasta");
    }
    
    $nomes = $files['imagens']['name'];
    $nomesTmp = $files['imagens']['tmp_name'];

    $arrayArquivos = array_combine($nomesTmp, $nomes);

    foreach ($arrayArquivos as $pastaTmp => $nomeImagem) {
        move_uploaded_file($pastaTmp, '../'.$pasta.'/'.$nomeImagem);

        $sql = "INSERT INTO imagem (endereco_imagem, cod_prod) VALUES (CONCAT('$pasta', '/', '$nomeImagem'), $idProd)";
        mysqli_query($conexao, $sql);
    }

    return true;
}

$ajaxFunctions = [

    'mostrarMais' => function() {
        include "conexao.php";

        $sql = "SELECT COUNT(*) AS total FROM categoria_disco";
        $linhasCateg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];

        $sql = "SELECT * FROM categoria_disco LIMIT $linhasCateg OFFSET 6";
        $pesquisa = mysqli_query($conexao, $sql);

        while ($resultCateg = mysqli_fetch_assoc($pesquisa)) {
            $sql = "SELECT COUNT(*) AS total FROM produto WHERE cod_categ = '" . $resultCateg['id_categ'] . "'";
            $produtosNaCateg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];

            if (isset($_POST['categoria']) && $_POST['categoria'] == $resultCateg['id_categ'] && isset($_POST['pesquisa']) && $_POST['pesquisa'] != "") {
                echo '<li class="active-filter"><a id="categ_' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . ' <span class="number">(' . $produtosNaCateg . ')</span></a></li>';
            } else if (isset($_POST['categoria']) && $_POST['categoria'] == $resultCateg['id_categ']) {
                echo '<li class="active-filter"><a id="categ_' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . ' <span class="number">(' . $produtosNaCateg . ')</span></a></li>'; 
            } else if (isset($_POST['pesquisa']) && $_POST['pesquisa'] != "") {
                echo '<li><a href="?pesquisa=' . $_POST['pesquisa'] . '&categoria=' . $resultCateg['id_categ'] . '" id="categ_' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . ' <span class="number">(' . $produtosNaCateg . ')</span></a></li>';
            } else {
                echo '<li><a href="?categoria=' . $resultCateg['id_categ'] . '" id="categ_' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . ' <span class="number">(' . $produtosNaCateg . ')</span></a></li>'; 

            }
        }
    },

    'mostrarMenos' => function() {
        include "conexao.php";

        $sql = "SELECT * FROM categoria_disco LIMIT 6";
        $pesquisa = mysqli_query($conexao, $sql);
    
        while ($resultCateg = mysqli_fetch_assoc($pesquisa)) {
            $sql = "SELECT COUNT(*) AS total FROM produto WHERE cod_categ = '" . $resultCateg['id_categ'] . "'";
            $produtosNaCateg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];
    
            echo '<li><a id="categ_' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . ' <span class="number">(' . $produtosNaCateg . ')</span></a></li>';
        }
    },

    'mostrarProdutos' => function() {
        $pesquisa = $_POST['pesquisa'];
        $idCateg = $_POST['categoria'];

        mostrarProdutos($pesquisa, $idCateg);
    },

    'sessionIdProd' => function() {
        session_start();
        $idProd = $_POST['idProd'];
        $_SESSION['idProd'] = $idProd;
    },

    'sessionIdPunicao' => function() {
        session_start();
        $idPunicao = $_POST['idPunicao'];
        $_SESSION['idPunicao'] = $idPunicao;
    },

    'atualizarCidade' => function() {
        include "conexao.php";

        $idEstado = $_POST['idEstado'];
        $cidadeSelecionada =  $_POST['cidadeSelecionada'];

        $sql = "SELECT id_cidade, nome_cidade FROM cidade WHERE cod_estado = '$idEstado'";
        $pesquisa = mysqli_query($conexao, $sql);
    
        while ($result = mysqli_fetch_assoc($pesquisa)) {
            echo '<option value="' . $result['id_cidade'] . '" ' . ($result['id_cidade'] == $cidadeSelecionada ? 'selected' : '') . '>' . $result['nome_cidade'] . '</option>';
        }
    },

    'atualizarBairro' => function() {
        include "conexao.php";

        $idCidade = $_POST['idCidade'];
        $bairroSelecionado = $_POST['bairroSelecionado'];

        $sql = "SELECT id_bairro, nome_bairro FROM bairro WHERE cod_cidade = '$idCidade'";
        $pesquisa = mysqli_query($conexao, $sql);
    
        while ($result = mysqli_fetch_assoc($pesquisa)) {
            echo '<option value="' . $result['id_bairro'] . '" ' . ($result['id_bairro'] == $bairroSelecionado ? 'selected' : '') . '>' . $result['nome_bairro'] . '</option>';
        }
        echo '<option value="outro">Outro (especificar)</option>';
    },

    'atualizarLogradouro' => function() {
        include "conexao.php";

        $idBairro = $_POST['idBairro'];
        $logradouroSelecionado = $_POST['logradouroSelecionado'];

        $sql = "SELECT id_logradouro, nome_logradouro FROM logradouro WHERE cod_bairro = '$idBairro'";
        $pesquisa = mysqli_query($conexao, $sql);
    
        while ($result = mysqli_fetch_assoc($pesquisa)) {
            echo '<option value="' . $result['id_logradouro'] . '" ' . ($logradouroSelecionado == $result['id_logradouro'] ? 'selected' : '') . '>' . $result['nome_logradouro'] . '</option>';
        }
        echo '<option value="outro">Outro (especificar)</option>';
    },

    'encontrarNomeBanido' => function() {
        include "conexao.php";
        session_start();
        $idBanido = $_POST['idBanido'];
        $nomeBanido = "";
        
        $sql = "SELECT nome_usuario FROM usuario WHERE id_usuario = '$idBanido' AND id_usuario != '" . $_SESSION['id_usuario'] . "'";
        $pesquisa = mysqli_query($conexao, $sql);
    
        if (mysqli_num_rows($pesquisa) > 0) {
            $nomeBanido = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_usuario'] ;
        }
    
        echo $nomeBanido;
    },

    'verificaPunicao' => function() {
        include "conexao.php";

        $emailUsuario = $_POST['emailUsuario'];
        $tipoPunicao = "";
    
        $sql = "SELECT punicao.cod_punido, punicao.tipo_punicao, punicao.motivo_punicao FROM punicao INNER JOIN usuario WHERE punicao.cod_punido = usuario.id_usuario AND usuario.email_usuario = '$emailUsuario' ORDER BY punicao.data_punicao DESC";
    
        if (mysqli_num_rows(mysqli_query($conexao, $sql)) > 0) {
            $punicao = mysqli_fetch_assoc(mysqli_query($conexao, $sql));
        }
    
        echo $punicao['cod_punido'] . "/?\\";
        echo $punicao['tipo_punicao'] . "/?\\";
        echo $punicao['motivo_punicao'] . "/?\\";
    },

    'excluirPunicao' => function() {
        include "conexao.php";

        $idPunicao = $_POST['idPunicao'];

        $sql = "SELECT cod_punido FROM punicao WHERE id_punicao = $idPunicao";
        $codPunido = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['cod_punido'];
    
        $sql = "DELETE FROM punicao WHERE id_punicao = $idPunicao";
        mysqli_query($conexao, $sql);
    
        $sql = "UPDATE usuario SET status_usuario = 'Ativo' WHERE id_usuario = '$codPunido'";
        mysqli_query($conexao, $sql);
    },

    'verificaAtividade' => function() {
        include "conexao.php";

        $emailUsuario = $_POST['emailUsuario'];

        $sql = "SELECT status_usuario FROM usuario WHERE email_usuario = '$emailUsuario'";
        $statusUsuario = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['status_usuario'];
    
        echo $statusUsuario;
    },

    'verificaConta' => function() {
        include "conexao.php";

        $emailUsuario = $_POST['emailUsuario'];

        $sql = "SELECT * FROM usuario WHERE email_usuario = '$emailUsuario'";
        
        echo mysqli_num_rows(mysqli_query($conexao, $sql));
    },

    'verificaSenha' => function() {
        include "conexao.php";
        session_start();

        $codCarrasco = $_SESSION['id_usuario'];
        $senhaCarrasco = $_POST['senha'];
    
        $sql = "SELECT * FROM usuario WHERE id_usuario = '$codCarrasco' AND senha_usuario = md5('$senhaCarrasco')";

        if (mysqli_num_rows(mysqli_query($conexao, $sql)) > 0) {
            echo true;
            return;
        }
    
        echo false;
    },

    'verificaCpf' => function() {
        include "conexao.php";

        $cpfUsuario = $_POST['cpfUsuario'];

        $sql = "SELECT * FROM usuario WHERE cpf_usuario = '$cpfUsuario'";
        if (mysqli_num_rows(mysqli_query($conexao, $sql)) > 0) {
            echo true;
            return;
        }

        echo false;
    },
    'verificaTelefone' => function() {
        include "conexao.php";

        $foneUsuario = $_POST['foneUsuario'];

        $sql = "SELECT * FROM usuario WHERE cpf_usuario = '$foneUsuario'";
        if (mysqli_num_rows(mysqli_query($conexao, $sql)) > 0) {
            echo true;
            return;
        }

        echo false;
    },


    'unsetIdPunicao' => function() {
        session_start();
        echo $_SESSION['idPunicao'];
        unset($_SESSION['idPunicao']);
        
    },

    'alterarPunicao' => function() {
        include "conexao.php";
        session_start();

        $idPunido = $_POST['idPunido'];
        $tipoPunicao = $_POST['tipoPunicao'];
        $motivoPunicao = $_POST['motivoPunicao'];
        $statusPunicao = $_POST['statusPunicao'];
        $codUltimoAlterador = $_SESSION['id_usuario'];

        $sql = "UPDATE punicao SET cod_punido = '$idPunido', cod_ultimo_alterador = $codUltimoAlterador, motivo_punicao = '$motivoPunicao', tipo_punicao = '$tipoPunicao', status_punicao = '$statusPunicao', data_ultima_alteracao = NOW() WHERE id_punicao = '" . $_SESSION['idPunicao'] . "'";
        $update = mysqli_query($conexao, $sql);

        if (!$update) {
            echo false;
            return;
        }

        $sql = "SELECT * FROM punicao WHERE id_punicao = " . $_SESSION['idPunicao'];
        $pesquisa = mysqli_query($conexao, $sql);

        if (mysqli_fetch_assoc($pesquisa)['status_punicao'] == 'Inativa') {
            $sql = "UPDATE usuario SET status_usuario = 'Ativo' WHERE id_usuario = '$idPunido'";
            $update = mysqli_query($conexao, $sql);

            if (!$update) {
                echo false;
                return;
            }
        }

        echo true;
    },

    'sessionIdUsuarioPunir' => function() {
        session_start();
        $_SESSION['idUsuarioPunir'] = $_POST['idUsuarioPunir'];
    },

    'excluirUsuario' => function() {
        include "conexao.php";

        $idUsuarioExcluir = $_POST['idUsuarioExcluir'];

        $sql = "SELECT * FROM venda WHERE cod_comprador = '$idUsuarioExcluir'";
        $pesquisa = mysqli_query($conexao, $sql);
    
        if (!$pesquisa) {
            echo false;
            return;
        }

        $sql = "SELECT * FROM produto WHERE cod_vendedor = '$idUsuarioExcluir'";
        $pesquisa = mysqli_query($conexao, $sql);
    
        if (!$pesquisa) {
            echo false;
            return;
        }
        
        $sql = "SELECT * FROM venda WHERE cod_comprador = '$idUsuarioExcluir'";
        $pesquisa = mysqli_query($conexao, $sql);
    
        if (!$pesquisa) {
            echo false;
            return;
        }
        
        $sql = "DELETE FROM usuario WHERE id_usuario = '$idUsuarioExcluir'";
        $delete = mysqli_query($conexao, $sql);
    
        if (!$delete) {
            echo false;
            return;
        }
    
        echo true;
    },

    'excluirProduto' => function() {
        include "conexao.php";
        session_start();

        $idProd = $_POST['idProd'];
        $idUsuario = $_SESSION['id_usuario'];
        $motivo = $_POST['motivo'];

        echo $motivo;
        echo $idUsuario;
        return;

        $sql = "DELETE FROM carrinho WHERE cod_prod = '$idProd'";
        $pesquisa = mysqli_query($conexao, $sql);
        
        if (!$pesquisa) {
            echo false;
            return;
        }
        
        $sql = "DELETE FROM lista_desejos WHERE cod_prod = '$idProd'";
        $pesquisa = mysqli_query($conexao, $sql);
        
        if (!$pesquisa) {
            echo false;
            return;
        }
        
        $sql = "INSERT INTO `produto_removido`(`nome_removido`, `artista_removido`, `ano_lancamento_removido`, `cod_pais`, `cond_removido`, `estado_disco_removido`, `estado_capa_removido`, `preco_removido`, `qtde_removido`, `cod_categ`, `cod_vendedor`, `descricao_removido`, `data_cadastro`, `cod_prod`) SELECT `nome_prod`, `artista_prod`, `ano_lancamento_prod`, `cod_pais`, `cond_prod`, `estado_disco_prod`, `estado_capa_prod`, `preco_prod`, `qtde_prod`, `cod_categ`, `cod_vendedor`, `descricao_prod`, `data_cadastro`, `id_prod` FROM `produto` WHERE `id_prod` = '$idProd'";
        $pesquisa = mysqli_query($conexao, $sql);

        if (!$pesquisa) {
            echo false;
            return;
        }
        
        $sql = "SELECT * FROM produto_vendido WHERE cod_prod = '$idProd'";
        $pesquisa = mysqli_query($conexao, $sql);

        if (!$pesquisa) {
            echo false;
            return;
        }
        
        if (mysqli_num_rows($pesquisa) > 0) {
            $sql = "UPDATE produto SET status_prod = 'Inativo' WHERE id_prod = '$idProd'";
            $pesquisa = mysqli_query($conexao, $sql);

            if (!$pesquisa) {
                echo false;
                return;
            }
            
            $sql = "INSERT INTO produto_removido (cod_prod, motivo_removido) VALUE ('$idProd', '$motivo')";
            
            echo 'Desativado';
            return;
        }
        

        $sql = "UPDATE produto_removido SET cod_carrasco = '$idUsuario', motivo_removido = '$motivo' WHERE cod_prod = '$idProd'";
        $pesquisa = mysqli_query($conexao, $sql);

        if (!$pesquisa) {
            echo false;
            return;
        }


        $sql = "DELETE FROM produto WHERE id_prod = '$idProd'";
        mysqli_query($conexao, $sql);

        if ($pesquisa) {
            echo false;
            return;
        }

        echo 'Excluido';
    }
];


if (isset($_POST['function']) && array_key_exists($_POST['function'], $ajaxFunctions)) {
    $ajaxFunctions[$_POST['function']]();
}