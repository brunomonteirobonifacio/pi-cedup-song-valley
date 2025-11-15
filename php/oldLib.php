<?php
include "conexao.php";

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
    
    $sql = "SELECT * FROM carrinho WHERE cod_usuario = $idUsuario";
    $pesquisa = mysqli_query($conexao, $sql);
    
    $sql = "SELECT COUNT(*) AS total FROM carrinho WHERE cod_usuario = '$idUsuario'";
    $qtdeTotalProd = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];
    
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
    $idProdutosPassados = [];

    while ($result = mysqli_fetch_assoc($pesquisa)) {
        if (in_array($result['cod_prod'], $idProdutosPassados)) continue;
        
        array_push($idProdutosPassados, $result['cod_prod']);
        
        $sql = "SELECT * FROM produto WHERE id_prod = '" . $result['cod_prod']  . "'";
        $resultProd = mysqli_fetch_assoc(mysqli_query($conexao, $sql));
        
        $sql = "SELECT count(*) AS total FROM carrinho WHERE cod_usuario = '$idUsuario' AND cod_prod = '" . $resultProd['id_prod'] . "'";
        $qtdeProduto = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];
        
        $sql = "SELECT * FROM imagem WHERE cod_prod = " . $resultProd['id_prod'];
        $enderecoImg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['endereco_imagem'];
        $total += $resultProd['preco_prod'] * $qtdeProduto;
        
        echo '<li class="item-cart">
                <div class="product-img-wrap">
                    <a href="#"><img src="' . $enderecoImg . '" alt="" class="img-reponsive"></a>
                </div>
                <div class="product-details">
                    <div class="inner-left">
                        <div class="product-name"><a href="produto.php?produto=' . $resultProd['id_prod'] . '">' . $resultProd['artista_prod'] . ' - ' .$resultProd['nome_prod'] . ' </a></div>
                        <div class="product-price">
                            R$' . $resultProd['preco_prod'] . ' <span>(x' . $qtdeProduto . ')</span>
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

function mostrarCarrinhoPagina() {
    include "conexao.php";
    $idUsuario = $_SESSION['id_usuario'];

    $sql = "SELECT * FROM carrinho WHERE cod_usuario = $idUsuario";
    $pesquisa = mysqli_query($conexao, $sql);

    $sql = "SELECT COUNT(*) AS total FROM carrinho WHERE cod_usuario = '$idUsuario'";
    $qtdeTotalProd = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];

    $total = 0;
    $idProdutosPassados = [];

    echo '<tbody>';
    while ($result = mysqli_fetch_assoc($pesquisa)) {
        if (in_array($result['cod_prod'], $idProdutosPassados)) continue;

        array_push($idProdutosPassados, $result['cod_prod']);

        $sql = "SELECT * FROM produto WHERE id_prod = '" . $result['cod_prod']  . "'";
        $resultProd = mysqli_fetch_assoc(mysqli_query($conexao, $sql));

        $sql = "SELECT count(*) AS total FROM carrinho WHERE cod_usuario = '$idUsuario' AND cod_prod = '" . $resultProd['id_prod'] . "'";
        $qtdeProdutoCarrinho = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];

        $sql = "SELECT * FROM imagem WHERE cod_prod = " . $resultProd['id_prod'];
        $enderecoImg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['endereco_imagem'];
        $total += $resultProd['preco_prod'] * $qtdeProdutoCarrinho;
        
        echo '<tr class="item_cart">
                  <td class="product-name flex align-center">
                      <a href="   " class="btn-del"><i class="ion-ios-close-empty"></i></a>
                      <div class="product-img">
                          <img src="' . $enderecoImg . '" alt="Futurelife">
                      </div>
                      <div class="product-info">
                          <a href="#" title="">' . $resultProd['artista_prod'] . ' - ' . $resultProd['nome_prod'] . ' </a>
                      </div>
                  </td>

                  <td class="bcart-quantity single-product-detail">
                      <div class="single-product-info">
                          <div class="e-quantity">
                            <input type="number" step="1" min="1" max="' . $resultProd['qtde_prod'] . '" name="quantity" value="' . $qtdeProdutoCarrinho . '" title="Qty" class="qty input-text js-number" size="4">
                            <div class="tc pa">
                               <a class="js-plus quantity-right-plus"><i class="fa fa-caret-up"></i></a>
                               <a class="js-minus quantity-left-minus"><i class="fa fa-caret-down"></i></a>
                            </div>
                         </div>
                      </div>
                  </td>
                  <td class="total-price">
                      <p class="price">R$' . $resultProd['preco_prod'] . '</p>
                  </td>
            tr>';
    }

    echo '';
}

// funcao mostrarMais
if (isset($_POST['mostrarMais'])) {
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

    exit();
}

// funcao mostrarMenos
if (isset($_POST['mostrarMenos'])) {

    $sql = "SELECT * FROM categoria_disco LIMIT 6";
    $pesquisa = mysqli_query($conexao, $sql);

    while ($resultCateg = mysqli_fetch_assoc($pesquisa)) {
        $sql = "SELECT COUNT(*) AS total FROM produto WHERE cod_categ = '" . $resultCateg['id_categ'] . "'";
        $produtosNaCateg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];

        echo '<li><a id="categ_' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . ' <span class="number">(' . $produtosNaCateg . ')</span></a></li>';
    }

    exit();
}

if (isset($_POST['mostrarProdutos'])) {
        $pesquisa = $_POST['pesquisa'];
        $idCateg = $_POST['categoria'];

        mostrarProdutos($pesquisa, $idCateg);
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

if (isset($_POST['sessionIdProd']) && $_POST['sessionIdProd']) {
    session_start();
    $idProd = $_POST['idProd'];
    $_SESSION['idProd'] = $idProd;

    exit();
}

if (isset($_POST['sessionIdPunicao']) && $_POST['sessionIdPunicao']) {
    session_start();
    $idPunicao = $_POST['idPunicao'];
    $_SESSION['idPunicao'] = $idPunicao;

    exit();
}

if (isset($_POST['atualizarCidade']) && $_POST['atualizarCidade']) {
    $idEstado = $_POST['idEstado'];

    $sql = "SELECT id_cidade, nome_cidade FROM cidade WHERE cod_estado = '$idEstado'";
    $pesquisa = mysqli_query($conexao, $sql);

    while ($result = mysqli_fetch_assoc($pesquisa)) {
        echo '<option value="' . $result['id_cidade'] . '">' . $result['nome_cidade'] . '</option>';
    }

    exit();
}

if (isset($_POST['atualizarBairro']) && $_POST['atualizarBairro']) {
    $idCidade = $_POST['idCidade'];

    $sql = "SELECT id_bairro, nome_bairro FROM bairro WHERE cod_cidade = '$idCidade'";
    $pesquisa = mysqli_query($conexao, $sql);

    while ($result = mysqli_fetch_assoc($pesquisa)) {
        echo '<option value="' . $result['id_bairro'] . '">' . $result['nome_bairro'] . '</option>';
    }
    echo '<option value="outro">Outro (especificar)</option>';

    exit();
}

if (isset($_POST['atualizarLogradouro']) && $_POST['atualizarLogradouro']) {
    $idBairro = $_POST['idBairro'];

    $sql = "SELECT id_lograuoro, nome_logradouro FROM logradouro WHERE cod_bairro = '$idBairro'";
    $pesquisa = mysqli_query($conexao, $sql);

    while ($result = mysqli_fetch_assoc($pesquisa)) {
        echo '<option value="' . $result['id_logradouro'] . '">' . $result['nome_logradouro'] . '</option>';
    }
    echo '<option value="outro">Outro (especificar)</option>';

    exit();
}

function logout() {
    session_start();
    session_destroy();
}

if (isset($_POST['encontrarNomeBanido']) && $_POST['encontrarNomeBanido'] == true) {
    session_start();
    $idBanido = $_POST['idBanido'];
    $nomeBanido = "";
    
    $sql = "SELECT nome_usuario FROM usuario WHERE id_usuario = $idBanido AND id_usuario != " . $_SESSION['id_usuario'];
    $pesquisa = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($pesquisa) > 0) {
        $nomeBanido = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_usuario'] ;
    }

    echo $nomeBanido;

    exit();
}

if (isset($_POST['verificaPunicao']) && $_POST['verificaPunicao'] == true) {
    $emailUsuario = $_POST['emailUsuario'];
    $tipoPunicao = "";

    $sql = "SELECT punicao.cod_punido, punicao.tipo_punicao, punicao.motivo_punicao FROM punicao INNER JOIN usuario WHERE punicao.cod_punido = usuario.id_usuario AND usuario.email_usuario = '$emailUsuario' ORDER BY punicao.data_punicao DESC";

    if (mysqli_num_rows(mysqli_query($conexao, $sql)) > 0) {
        $punicao = mysqli_fetch_assoc(mysqli_query($conexao, $sql));
    }

    echo $punicao['cod_punido'] . "/?\\";
    echo $punicao['tipo_punicao'] . "/?\\";
    echo $punicao['motivo_punicao'] . "/?\\";

    exit();
}

if (isset($_POST['excluirPunicao']) && $_POST['excluirPunicao']) {
    $idPunicao = $_POST['idPunicao'];

    $sql = "SELECT cod_punido FROM punicao WHERE id_punicao = $idPunicao";
    $codPunido = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['cod_punido'];

    $sql = "DELETE FROM punicao WHERE id_punicao = $idPunicao";
    mysqli_query($conexao, $sql);

    $sql = "UPDATE usuario SET status_usuario = 'Ativo' WHERE id_usuario = $codPunido";
    mysqli_query($conexao, $sql);

    exit();
}

if (isset($_POST['verificaAtividade']) && $_POST['verificaAtividade']) {
    $emailUsuario = $_POST['emailUsuario'];

    $sql = "SELECT status_usuario FROM usuario WHERE email_usuario = '$emailUsuario'";
    $statusUsuario = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['status_usuario'];

    echo $statusUsuario;

    exit();
}

if (isset($_POST['verificaConta']) && $_POST['verificaConta']) {
    $emailUsuario = $_POST['emailUsuario'];

    $sql = "SELECT * FROM usuario WHERE email_usuario = '$emailUsuario'";
    
    echo mysqli_num_rows(mysqli_query($conexao, $sql));

    exit();
}

if (isset($_POST['verificaSenha']) && $_POST['verificaSenha']) {
    session_start();
    $codCarrasco = $_SESSION['id_usuario'];
    $senhaCarrasco = $_POST['senha'];

    $sql = "SELECT * FROM usuario WHERE id_usuario = $codCarrasco AND senha_usuario = md5('$senhaCarrasco')";
    if (mysqli_num_rows(mysqli_query($conexao, $sql)) > 0) {
        echo true;
        exit();
    }

    // else
    echo false;
    exit();
}

if (isset($_POST['alterarPunicao']) && $_POST['alterarPunicao']) {
    session_start();
    $idPunido = $_POST['idPunido'];
    $tipoPunicao = $_POST['tipoPunicao'];
    $motivoPunicao = $_POST['motivoPunicao'];
    $statusPunicao = $_POST['statusPunicao'];
    $codUltimoAlterador = $_SESSION['id_usuario'];

    $sql = "UPDATE punicao SET cod_punido = $idPunido, cod_ultimo_alterador = $codUltimoAlterador, motivo_punicao = '$motivoPunicao', tipo_punicao = '$tipoPunicao', status_punicao = '$statusPunicao', data_ultima_alteracao = NOW() WHERE id_punicao = " . $_SESSION['idPunicao'];
    $update = mysqli_query($conexao, $sql);


    if (!$update) {
        echo false;
        exit();
    }

    $sql = "SELECT * FROM punicao WHERE id_punicao = " . $_SESSION['idPunicao'];
    $pesquisa = mysqli_query($conexao, $sql);

    if (mysqli_fetch_assoc($pesquisa)['status_punicao'] == 'Inativa') {
        $sql = "UPDATE usuario SET status_usuario = 'Ativo' WHERE id_usuario = $idPunido";
        $update = mysqli_query($conexao, $sql);

        if (!$update) {
            echo false;
            exit();
        }
    }

    echo true;
    exit();
}

if (isset($_POST['sessionIdUsuarioPunir']) && $_POST['sessionIdUsuarioPunir']) {
    session_start();
    $_SESSION['idUsuarioPunir'] = $_POST['idUsuarioPunir'];

    exit();
}

if (isset($_POST['excluirUsuario']) && $_POST['excluirUsuario']) {
    $idUsuarioExcluir = $_POST['idUsuarioExcluir'];

    $sql = "SELECT v.cod_comprador, p.cod_vendedor FROM venda AS v INNER JOIN produtos_vendidos AS pv INNER JOIN produto AS p WHERE (p.id_prod = pv.cod_prod AND pv.cod_venda = v.id_venda) AND (p.cod_vendedor = $idUsuarioExcluir OR v.cod_comprador = $idUsuarioExcluir)";
    $pesquisa = mysqli_query($conexao, $sql);

    if (!$pesquisa) {
        echo false;
        exit();
    }

    $sql = "DELETE FROM usuario WHERE id_usuario = $idUsuarioExcluir";
    $delete = mysqli_query($conexao, $sql);

    if (!$delete) {
        echo false;
        exit();
    }

    echo true;
    exit();
}
