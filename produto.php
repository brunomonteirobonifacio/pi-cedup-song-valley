    <?php
    include "php/lib.php";
    include "php/conexao.php";
    session_start();

    $idProd = $_GET['produto'];

    // voltar se o id nao for numerico (evitar injecao de sql)
    if (!is_numeric($idProd)) {
        header('location: home.php');
        exit();
    }

    if (isset($_SESSION['id_usuario'])) {
        $sql = "SELECT tipo_usuario FROM usuario WHERE id_usuario = " . $_SESSION['id_usuario'];
        $tipoUsuario = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['tipo_usuario'];
    }

    $sql = "SELECT artista_prod, nome_prod, visualizacoes_prod, cod_vendedor FROM produto WHERE id_prod = '$idProd'";
    $pesquisa = mysqli_query($conexao, $sql);

    // voltar se o id for invalido
    if (mysqli_num_rows($pesquisa) == 0) {
        header('location: home.php');
        exit();
    }

    $nomeProd = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['artista_prod'] . ' - ' . mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_prod'];
    $codVendedor = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['cod_vendedor'];
    $visuProd = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['visualizacoes_prod'] != null ? mysqli_fetch_assoc(mysqli_query($conexao, $sql))['visualizacoes_prod'] : 0;
    $visuProd++;

    $sql = "UPDATE produto SET visualizacoes_prod = $visuProd WHERE id_prod = '$idProd'";
    mysqli_query($conexao, $sql);

    
    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title><?php echo $nomeProd ?> - Song Valley</title>
    <link rel="stylesheet" href="css/meu-style.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="shortcut icon" href="img/favicon.png" type="image/png">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/slick-theme.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <div class="wrappage">
        <div class="quickview-wrapper" id="excluir_produto_modal" style="display: none">
            <div class="excluir-produto quick-modal">
                <div id="quickview-content">
                    <a href="#" class="close-btn quickview-close"></a>
                    <div class="single-product-detail">
                        <form action="excluir_produto.php">
                            <div class="row">
                                <h1 style="margin-top: 15px;">Excluir produto</h1>
                                <hr>
                                <label>Motivo para remoção do produto <span class="f-red">*</span></label>
                                <textarea name="motivo_exclusao_prod" id="motivo_exclusao_prod" cols="30" rows="10" class="form-control" style="resize: none"></textarea><br>
                                <label style="margin-top: 15px;">Confirme com sua senha <span class="f-red">*</span></label>
                                <input type="password" id="senha_excluir_prod" class="form-control bdr" name="senha_excluir_prod" required>
                            </div>
                            <div class="single-flex" style="margin-top: 15px;">
                                <div class="single-product-info product-info product-grid-v2 s-50"><br>
                                    <div class="single-product-button-group" style="display: flex; justify-content: space-around">
                                        <a href="#" id="voltarExclusaoProd" class="btn-voltar-exclusao e-btn cart-qtt" style="display: flex; justify-content: center;">Voltar</a>
                                        <button type="button" id="confirmaExclusaoProduto"  data-id="<?php echo $idProd ?>" class="e-btn cart-qtt btn-excluir" style="display: flex; justify-content: center">Excluir</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="quickview-wrapper open" id="erro_modal" style="display: none">
            <div class="erro quick-modal show">
                <div id="quickview-content">
                    <a href="#" class="close-btn quickview-close"></a>
                    <div class="single-product-detail">
                        <div class="row">
                            <h1 style="margin-top: 15px;" id="titulo_erro">Ops...</h1>
                            <hr>
                            <span style="margin-top: 15px;">

                                <span id="mensagem_erro"></span>
                            </span>
                        </div>
                        <div class="single-flex" style="margin-top: 15px;">
                            <div class="single-product-info product-info product-grid-v2 s-50"><br>
                                <div class="single-product-button-group" style="display: flex; justify-content: space-around">
                                    <a id="voltarErro" class="btn-voltar-exclusao e-btn cart-qtt" style="display: flex; justify-content: center; cursor: pointer;">Ok</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- push menu-->
    <header id="header" class="header-v5">
           
           <div class="header-center">
                <div class="container container-240">
                   <div class="row flex">
                        <div class="col-lg-2 col-md-2 col-sm-6 col-xs-6 v-center header-logo">
                           
                               <a href="home.php"><img src="img/logo.png" alt="" class="img-reponsive"></a>
                           
                        </div>
                       <div class="col-lg-7 col-md-7 v-center header-search hidden-xs hidden-sm">
                            <form method="get" class="searchform ajax-search" action="resultados.php" role="search">
                                <input type="hidden" name="type" value="product">
                                <input type="text" onblur="if (this.value=='') this.value = this.defaultValue" onfocus="if (this.value==this.defaultValue) this.value = ''" name="pesquisa" class="form-control" placeholder="Pesquise seu disco favorito">
                                <div class="search-panel" style="cursor: auto">
                                </div>
                                <span class="input-group-btn">
                                    <button class="button_search" type="submit"><i class="ion-ios-search-strong"></i></button>
                                </span>
                            </form>
                            <div class="tags">
                                &nbsp;
                            </div>
                        </div>
                       <div class="col-lg-3  col-md-3 col-sm-6 col-xs-6 v-center header-sub">
                            <div class="right-panel">
                               <div class="header-sub-element hidden-xs hidden-sm">
                               </div>
                               <div class="header-sub-element row">
                                    <a class="hidden-xs hidden-sm" href="minha_conta.php">
                                        <img src="img/icon-user.png" alt="">
                                        <?php
                                        if (isset($_SESSION['id_usuario'])) {
                                            echo "Olá, " . explode(' ', $_SESSION['nome_usuario'])[0] . "!";
                                        } else {
                                            echo "Fazer login";
                                        }
                                        ?>
                                    </a>
                                    <a href="#"><img src="img/icon-heart.png" alt=""></a>

                                        <?php mostrarCarrinhoPopUp() ?>


                                    <a href="#" class="hidden-md hidden-lg icon-pushmenu js-push-menu">
                                        <i class="fa fa-bars f-15"></i>
                                    </a>
                               </div>
                            </div>
                       </div>
                    </div>
                </div>
           </div>
           <div class="header-bottom hidden-xs hidden-sm">
               <div class="container container-240">
                    <div class="row flex lr2">      
                        <div class="col-lg-9 widget-left">
                            <div class="flex lr e-border">
                                <nav class="main-menu flex align-center">
                                   <div class="collapse navbar-collapse" id="myNavbar">
                                        <ul class="nav navbar-nav js-menubar">
                                            <?php mostrarCategoriasHeader() ?>
                                        </ul>
                                    </div>
                                </nav>
                            </div>
                            &nbsp;
                        </div>
                        <?php
                        if (isset($_SESSION['id_usuario'])) {
                        ?>
                            <div class="col-lg-3 widget-verticalmenu">
                                <div class="navbar-vertical">
                                    <?php
                                    $sql = "SELECT tipo_usuario FROM usuario WHERE id_usuario = " . $_SESSION['id_usuario'];
                                    $tipoUsuario = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['tipo_usuario'];
                            
                                    if ($tipoUsuario == 'Administrador') {
                                        ?>
                                        <button class="navbar-toggles navbar-drop js-vertical-menu"><span>Ações de administrador</span></button>
                                    </div>
                                    <div class="vertical-wrapper" style="display: none;">
                                        <ul class="vertical-group">
                                            <li class="vertical-item level1 mega-parent"><a href="punir_usuario.php">Punir usuário</a></li>
                                            <li class="vertical-item level1 mega-parent"><a href="visualizar_punicoes.php">Gerenciar punições</a></li>
                                            <li class="vertical-item level1 mega-parent"><a href="visualizar_usuarios.php">Gerenciar usuários</a></li>
                                            <li class="vertical-item level1 mega-parent"><a href="gerar_relatorio.php">Gerar relatórios</a></li>
                                        </ul>
                                    </div>
                                    <?php
                                    } else {
                                        ?>
                                            <button class="navbar-toggles navbar-drop js-vertical-menu"><span>Meus produtos</span></button>
                                        </div>
                                        <div class="vertical-wrapper" style="display: none;">
                                            <ul class="vertical-group">
                                                <li class="vertical-item level1 mega-parent"><a href="visualizar_meus_produtos.php">Visualizar meus produtos</a></li>
                                                <li class="vertical-item level1 mega-parent"><a href="ofertar_produto.php">Ofertar produtos</a></li>
                                            </ul>
                                        </div>
                                        <?php
                                    }
                                    ?>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </header>
        <!-- /header -->
        <!--content-->
        <div class="container container-240">
             <div class="single-product-detail product-bundle product-aff">
                <ul class="breadcrumb">
                    <li><a href="home.php">Home</a></li>
                    <li class="active">Produto</li>
                    <li class="active"><?php echo $nomeProd ?></li>
                </ul>
                <div class="row">
                    <div class="col-xs-12 col-sm-6 col-md-6">
                        
                        <div class="flex product-img-slide">
                            
                        
                            <div class="product-images">
                                <div class="main-img js-product-slider">

                                    <?php
                                    // produto
                                    $sql = "SELECT * FROM produto WHERE id_prod = '$idProd'";
                                    $pesquisa = mysqli_query($conexao, $sql);
                                    $resultProd = mysqli_fetch_assoc($pesquisa);

                                    // nome categoria
                                    $sql = "SELECT * FROM categoria_disco WHERE id_categ = '" . $resultProd['cod_categ'] . "'";
                                    $categoria = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_categ'];

                                    // vendedor
                                    $sql = "SELECT * FROM usuario WHERE id_usuario = '" . $resultProd['cod_vendedor'] . "'";
                                    $vendedor = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_usuario'];

                                    // imagens
                                    $sql = "SELECT * FROM imagem WHERE cod_prod = '$idProd'";
                                    $pesquisaImg = mysqli_query($conexao, $sql);
                                    while ($resultImg = mysqli_fetch_assoc($pesquisaImg)) {
                                        ?>
                                        <a class="hover-images effect"><img src="<?php echo $resultImg['endereco_imagem'] ?>" alt="photo" class="img-reponsive"></a>
                                        <?php
                                    }

                                    // quantidade avaliacoes
                                    $sql = "SELECT count(*) AS total FROM avaliacao WHERE cod_prod = '$idProd'";
                                    $qtdeAvalia = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];

                                    // pais
                                    $sql = "SELECT nome_pt_pais FROM pais WHERE id_pais = '" . $resultProd['cod_pais'] . "'";
                                    $pais = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_pt_pais'];
                                    ?>

                                </div>
                            </div>
                            <div class="multiple-img-list-ver2 js-click-product">

                                <?php
                                $sql = "SELECT * FROM imagem WHERE cod_prod = '$idProd'";
                                $pesquisaImg = mysqli_query($conexao, $sql);

                                // imagem com menor id
                                $sql = "SELECT MIN(id_imagem) AS menor_id FROM imagem WHERE cod_prod = '" . $resultProd['id_prod'] ."'";
                                $menorId = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['menor_id'];

                                while ($resultImg = mysqli_fetch_assoc($pesquisaImg)) {
                                    if ($resultImg['id_imagem'] == $menorId) {
                                        ?>
                                        <div class="product-col">
                                            <div class="img active" >
                                                <img src="<?php echo $resultImg['endereco_imagem'] ?>" alt="photo" class="img-reponsive">
                                            </div>
                                        </div>
                                        <?php
                                    } else {
                                        ?>
                                        <div class="product-col">
                                            <div class="img">
                                                <img src="<?php echo $resultImg['endereco_imagem'] ?>" alt="photo" class="img-reponsive">
                                            </div>
                                        </div>
                                        <?php
                                    }
                                }
                                ?>

                            </div>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-6 col-md-6">
                        <div class="single-flex">
                            <div class="single-product-info product-info product-grid-v2 s-50">
                                <p class="product-cate"> <?php echo $categoria ?></p>
                                <div class="product-rating">
                                    <?php 
                                    // media de avaliacoes
                                    $sql = "SELECT AVG(nota_avalia) AS media FROM avaliacao WHERE cod_prod = " . $_GET['produto'];
                                    $mediaAvalia = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['media'];

                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= ceil($mediaAvalia)) {
                                            echo '<span class="star star-'. $i . '"></span>';
                                        } else {
                                            echo '<span class="fa fa-star star-' . $i . '"></span>';
                                        }
                                    }
                                    ?>
                                    <div class="number-rating">(<?php echo $qtdeAvalia ?> avaliações)</div>
                                </div>
                                <h3 class="product-title"><?php echo $resultProd['artista_prod'] . ' - ' . $resultProd['nome_prod'] ?></h3>
                                <?php
                                if ($tipoUsuario == 'Administrador') {
                                    ?>
                                    <a class="delete-product texto-grave" data-id="<?php echo $result['id_punicao'] ?>" id="excluirProduto" data-id="<?php echo $resultProd['id_prod'] ?>" style="cursor: pointer">Excluir produto</a>
                                    <?php
                                }
                                ?>
                                <div class="product-price">
                                    <span>R$<?php echo $resultProd['preco_prod']?>
                                    <?php
                                    if (isset($_SESSION['id_usuario']) && ($resultProd['cod_vendedor'] == $_SESSION['id_usuario'])) {
                                        ?> <i class="fa-solid fa-pencil" style="color: #5cb85c;"></i> <?php
                                    }
                                    ?>
                                </span>
                                </div>
                                <div class="availability">
                                    <p class="product-inventory"> <label>Dispinibilidade: </label><span> <?php echo $resultProd['qtde_prod'] > 0 ? $resultProd['qtde_prod'] . ($resultProd['qtde_prod'] > 1 ? " disponíveis" : " disponível") : "Indisponível" ?></span></p>
                                </div>
                                <div class="product-brand">
                                    <p>Vendido por: <?php echo $vendedor . (isset($tipoUsuario) && $tipoUsuario == 'Administrador' ? " (ID: $codVendedor)" : "")?></p>
                                </div>
                                <div class="short-desc">
                                    <p class="product-desc"><strong>Breve descrição: </strong> <?php echo explode('.', $resultProd['descricao_prod'])[0]. '.' ?></p>
                                    <div class="product-desc">
                                        <strong>O que você precisa saber:</strong>
                                        <ul class="desc-list">
                                            <li>Ano de lançamento: <?php echo $resultProd['ano_lancamento_prod'] ?> </li>
                                            <li>País de fabricação:  <?php echo $pais ?> </li>
                                            <li>Condição do produto:  <?php echo $resultProd['cond_prod'] ?> </li>
                                            <?php if ($resultProd['cond_prod'] == 'Usado') { ?>
                                                <li>Estado do disco:  <?php echo $resultProd['estado_disco_prod'] ?> </li>
                                                <li>Estado da capa:  <?php echo $resultProd['estado_capa_prod'] ?> </li>
                                            <?php } ?>
                                        </ul> 
                                    </div>
                                </div>

                                <div class="single-product-button-group">
                                    <?php if ($resultProd['qtde_prod'] > 0) {
                                            echo '<div class="e-btn cart-qtt btn-gradient">
                                                <div class="e-quantity">
                                                  <input type="number" step="1" min="1" max="' . $resultProd['qtde_prod'] . '" name="quantity" value="1" title="Qty" class="qty input-text js-number" size="4" id="quant_' . $idProd . '"/>
                                                </div>
                                            <a href="#" class="btn-add-cart available">Adicionar<span class="icon-bg icon-cart v2"></span></a>
                                            </div';
                                        } else {
                                            echo '<div class="e-btn cart-qtt no-qtt">
                                            <a class="btn-add-cart btn-outofstock">Indisponível </a>';
                                        } ?>
                                    </div>
                                    <a href="#" class="e-btn btn-icon">
                                        <span class="icon-bg icon-wishlist"></span>
                                    </a>
                                </div>
                            </div>
                            <div class="single-product-feature s-50 hidden-xs hidden-sm">
                                <div class="bd-7">
                                    <div class="single-feature-box">
                                        <div class="single-feature-img">
                                            <img src="img/feature/credit-card2.png" alt="">
                                        </div>
                                        <div class="single-feature-info">
                                            <h3>Safe Payment</h3>
                                            <p>Pay with the world’s most payment methods.</p>
                                        </div>
                                    </div>

                                    <div class="single-feature-box">
                                        <div class="single-feature-img">
                                            <img src="img/feature/safety2.png" alt="">
                                        </div>
                                        <div class="single-feature-info">
                                            <h3>Confidence</h3>
                                            <p>Protection covers your purchase</p>
                                        </div>
                                    </div>

                                    <div class="single-feature-box">
                                        <div class="single-feature-img">
                                            <img src="img/feature/truck2.png" alt="">
                                        </div>
                                        <div class="single-feature-info">
                                            <h3>Worldwide Delivery</h3>
                                            <p>Ship to over 200 countries & regions.</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="single-product-tab bd-7">
                    <div class="cmt-title text-center abs">
                        <ul class="nav nav-tabs v3 text-center">
                            <li class="active" ><a data-toggle="pill" href="#desc">Descrição</a></li>
                            <li><a data-toggle="pill" href="#info">Faixas</a></li>
                            <li><a data-toggle="pill" href="#review">Avaliações</a></li>
                        </ul>
                    </div>
                <div class="tab-content">
                    <div id="desc" class="tab-pane fade in active">
                        <div class="entry-content active">
                            <div class="e-text">
                                <div class="entry-inside v3">
                                        <div class="row entry-middle" style="margin: 30px 0px">
                                            
                                            <div class="entry-info col-xs-12 col-sm-6 col-md-6">
                                                <h3>Descrição do produto</h3>
                                                <?php echo $resultProd['descricao_prod'] ?>
                                            </div>

                                            <div class="entry-info col-xs-12 col-sm-6 col-md-6">
                                                <h3>Especificações do produto</h3>
                                                <ul>
                                                    <li>Ano de lançamento: <?php echo $resultProd['ano_lancamento_prod'] ?> </li>
                                                    <li>País de fabricação:  <?php echo $pais ?> </li>
                                                    <li>Condição do produto:  <?php echo $resultProd['cond_prod'] ?> </li>
                                                    <?php
                                                    if ($resultProd['cond_prod'] == 'Usado') { ?>
                                                        <li>Estado do disco:  <?php echo $resultProd['estado_disco_prod'] ?> </li>
                                                        <li>Estado da capa:  <?php echo $resultProd['estado_capa_prod'] ?> </li>
                                                    <?php } ?>
                                                </ul> 
                                            </div>
                                        </div>

                                </div>
                            </div>
                            <div class="entry-button text-center abs">
                                <a href="#" class="btn-show">Mostrar mais<i class="ion-chevron-down"></i></a>
                            </div>
                        </div>
                    </div>
                    <div id="info" class="tab-pane fade in">
                        
                    </div>
                    <div id="review" class="tab-pane fade in" style="padding: 0px 120px">
                        <div class="product-collection-grid product-grid product-list product-grid-v2" style="padding: 15px">
                            <div style="margin-bottom: 30px">
                                <div class="product-rating">
                                    <span class="star star-1"></span>
                                    <span class="fa fa-star star-2"></span>
                                    <span class="fa fa-star star-3"></span>
                                    <span class="fa fa-star star-4"></span>
                                    <span class="fa fa-star star-5"></span>
                                    <progress value="50" max="100" style="margin-left: 1.5vw" class="my-progress-bar"></progress>
                                </div>
                                <div class="product-rating">
                                    <span class="star star-1"></span>
                                    <span class="star star-2"></span>
                                    <span class="fa fa-star star-3"></span>
                                    <span class="fa fa-star star-4"></span>
                                    <span class="fa fa-star star-5"></span>
                                    <progress value="50" max="100" style="margin-left: 1.4vw" class="my-progress-bar"></progress>
                                </div>
                                <div class="product-rating">
                                    <span class="star star-1"></span>
                                    <span class="star star-2"></span>
                                    <span class="star star-3"></span>
                                    <span class="fa fa-star star-4"></span>
                                    <span class="fa fa-star star-5"></span>
                                    <progress value="50" max="100" style="margin-left: 1.3vw" class="my-progress-bar"></progress>
                                </div>
                                <div class="product-rating">
                                    <span class="star star-1"></span>
                                    <span class="star star-2"></span>
                                    <span class="star star-3"></span>
                                    <span class="star star-4"></span>
                                    <span class="fa fa-star star-5"></span>
                                    <progress value="50" max="100" style="margin-left: 1.2vw" class="my-progress-bar"></progress>
                                </div>
                                <div class="product-rating">
                                    <span class="star star-1"></span>
                                    <span class="star star-2"></span>
                                    <span class="star star-3"></span>
                                    <span class="star star-4"></span>
                                    <span class="star star-5"></span>
                                    <progress value="50" max="100" style="margin-left: 1.1vw" class="my-progress-bar"></progress>
                                </div>
                            </div>
                            <?php
                            $sql = "SELECT * FROM avaliacao WHERE cod_prod = " . $_GET['produto'];
                            $pesquisa = mysqli_query($conexao, $sql);

                            $qtdeAvalia = mysqli_num_rows($pesquisa);

                            while ($result = mysqli_fetch_assoc($pesquisa)) {
                                $sql = "SELECT nome_usuario FROM usuario WHERE id_usuario = " . $result['cod_usuario'];
                                $avaliador = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_usuario'];

                                ?>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-4 product-item" >
                                        <div class="pd-bd product-inner">
                                            <div class="product-info" style="margin: 10px 20px">
                                                <div class="element-list element-list-middle">
                                                    <div class="product-rating">
                                                        
                                                        <?php
                                                        for ($i = 1; $i <= 5; $i++) {
                                                            if ($i <= $result['nota_avalia']) {
                                                                echo '<span class="star star-'. $i . '"></span>';
                                                            } else {
                                                                echo '<span class="fa fa-star star-' . $i . '"></span>';
                                                            }
                                                        }
                                                        ?>

                                                        <div class="number-rating"> <?php echo $avaliador . ' (' . date_format(date_create($result['data_avalia']), "d/m/Y") . ')' ?></div>
                                                    </div>
                                                    <br>
                                                    <h3 class="product-title"><?php echo $result['titulo_avalia'] ?>    </h3>
                                                    <p class="product-cate"><?php echo $result['conteudo_avalia'] ?></p>
                                                </div>          
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                            }
                            ?>
                            <div class="row">
                                <div class=" product-item">
                                    <div class="pd-bd product-inner">
                                        <div class="product-info" style="margin: 10px 20px">
      
                                        </div>    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            </div>
            <div class="bestseller">
                <div class="ecome-heading style5v3 spc5v3">
                    <h1>Related products</h1>
                    <a href="#" class="btn-show">Shop more<i class="ion-ios-arrow-forward"></i></a>
                </div>
                <div class="owl-carousel owl-theme owl-cate v2 js-owl-cate">
                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Audio Speakers</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Audio Speakers</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/samsung3.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Cell Phones & Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/macbook2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Audio Speakers</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/macbook2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/macbook2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="e-qa">
                <div class="cmt-title v2 text-center abs"><h1 class="oval-bd btn-gradient">Customer questions & answers</h1></div>
                <div class="row">
                    <div class="col-xs-12 col-sm-6 col-md-6">
                        <div class="qa-element">
                            <div class="qa-quest">
                                <span class="qa-icon">Q</span>
                                <h3>Does the sonos one pair up with a sonos play1 as a stereo pair ?</h3>
                            </div>
                            <div class="qa-answer">
                                <span class="qa-icon">A</span>
                                <p>As long as the players are grouped in a configuration to your liking, you can ask Alexa on the Sonos One or on an echo device to start music and playback will begin across the Sonos grouping. </p>
                            </div>
                        </div>

                        <div class="qa-element">
                            <div class="qa-quest">
                                <span class="qa-icon">Q</span>
                                <h3>It uses a dictionary of over 200 Latin words ?</h3>
                            </div>
                            <div class="qa-answer">
                                <span class="qa-icon">A</span>
                                <p>Latin words, combined with a handful of model sentence structures,to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humou</p>
                            </div>
                        </div>

                        <div class="qa-element">
                            <div class="qa-quest">
                                <span class="qa-icon">Q</span>
                                <h3>Does the sonos one pair up with a sonos play1 as a stereo pair ?</h3>
                            </div>
                            <div class="qa-answer">
                                <span class="qa-icon">A</span>
                                <p>As long as the players are grouped in a configuration to your liking, you can ask Alexa on the Sonos One or on an echo device to start music and playback will begin across the Sonos grouping.  </p>
                            </div>
                        </div>

                        <div class="qa-element">
                            <div class="qa-quest">
                                <span class="qa-icon">Q</span>
                                <h3>It uses a dictionary of over 200 Latin words ?</h3>
                            </div>
                            <div class="qa-answer">
                                <span class="qa-icon">A</span>
                                <p>Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-6 col-md-6">
                        <div class="qa-element">
                            <div class="qa-quest">
                                <span class="qa-icon">Q</span>
                                <h3>Is the quality of the "sonos one" sound the same as ?</h3>
                            </div>
                            <div class="qa-answer">
                                <span class="qa-icon">A</span>
                                <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look</p>
                            </div>
                        </div>

                        <div class="qa-element">
                            <div class="qa-quest">
                                <span class="qa-icon">Q</span>
                                <h3>Lorem Ipsum is simply dummy text of the printing and typesetting?</h3>
                            </div>
                            <div class="qa-answer">
                                <span class="qa-icon">A</span>
                                <p>If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.</p>
                            </div>
                        </div>

                        <div class="qa-element">
                            <div class="qa-quest">
                                <span class="qa-icon">Q</span>
                                <h3>Is the quality of the "sonos one" sound the same as ?</h3>
                            </div>
                            <div class="qa-answer">
                                <span class="qa-icon">A</span>
                                <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look</p>
                            </div>
                        </div>

                        <div class="qa-element">
                            <div class="qa-quest">
                                <span class="qa-icon">Q</span>
                                <h3>Lorem Ipsum is simply dummy text of the printing and typesetting?</h3>
                            </div>
                            <div class="qa-answer">
                                <span class="qa-icon">A</span>
                                <p>Search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="#" class="btn-qa">See more answered questions<i class="ion-ios-arrow-down"></i></a>
                <form class="form_newsletter" action="#" method="post">
                    <input type="text" value="" placeholder="Have a question about product ? " class="newsletter-input form-control">
                    <button id="subscribe2" class="button_mini btn btn-gradient" type="submit">
                        Submit<i class="ion-ios-arrow-forward"></i>
                    </button>
                </form>
            </div>
            <div class="bestseller single-space">
                <div class="ecome-heading style5v3 spc5v3">
                    <h1>Similar Brand</h1>
                    <a href="#" class="btn-show">Shop more<i class="ion-ios-arrow-forward"></i></a>
                </div>
                <div class="owl-carousel owl-theme owl-cate v2 js-owl-cate">
                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Audio Speakers</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Audio Speakers</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/samsung3.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Cell Phones & Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/macbook2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Audio Speakers</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/macbook2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/macbook2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="product-item">
                        <div class="pd-bd product-inner">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <div class="color-group">
                                </div>
                                <div class="element-list element-list-left">
                                </div>
                                <div class="element-list element-list-middle">
                                    <p class="product-cate">Computers &amp; Accessories</p>
                                    <h3 class="product-title"><a href="#">Cordless TrackMan Wheel</a></h3>
                                    <div class="product-bottom">
                                        <div class="product-price"><span>$1,215.00</span></div>
                                        <a href="#" class="btn-icon btn-view">
                                            <span class="icon-bg icon-view"></span>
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
                                    <a href="#" class="btn-icon">
                                        <span class="icon-bg icon-compare"></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="e-category">
            <div class="container container-240 ">
                <div class="row" style="justify-content: center; align-items: center; display: flex">
                    <div class="col-xs-12 col-sm-4 col-md-4">
                        <h1 class="cate-title">Melhor avaliados</h1>

                        <?php
                        $idMelhorAvaliados = [];
                        $sql = "SELECT cod_prod FROM avaliacao ORDER BY nota_avalia DESC LIMIT 3";
                        $pesquisa = mysqli_query($conexao, $sql);

                        while ($result = mysqli_fetch_assoc($pesquisa)) {
                            if (!in_array($result['cod_prod'], $idMelhorAvaliados)) {
                                array_push($idMelhorAvaliados, $result['cod_prod']);
                            }
                        }

                        if (count($idMelhorAvaliados) < 3) {
                            $sql = "SELECT id_prod FROM produto";
                            $pesquisa = mysqli_query($conexao, $sql);

                            while (($result = mysqli_fetch_assoc($pesquisa)) && count($idMelhorAvaliados) < 3) {
                                if (!in_array($result['id_prod'], $idMelhorAvaliados))
                                array_push($idMelhorAvaliados, $result['id_prod']);
                            }
                        }

                        $sql = "SELECT * FROM produto WHERE id_prod IN (" . join(", ", $idMelhorAvaliados) . ") ORDER BY field(id_prod, " . join(", ", $idMelhorAvaliados) . ") ";
                        $pesquisa = mysqli_query($conexao, $sql);
                        
                        while ($result = mysqli_fetch_assoc($pesquisa)) {
                            $sql = "SELECT endereco_imagem FROM imagem WHERE cod_prod = " . $result['id_prod'];
                            $enderecoImg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['endereco_imagem'];

                            ?>
                            <div class="cate-item">
                                <div class="product-img">
                                    <a href="produto.php?produto=<?php echo $result['id_prod'] ?>"><img src="<?php echo $enderecoImg ?>" alt="" class="img-reponsive"></a>
                                </div>
                                <div class="product-info">
                                    <h3 class="product-title"><a href="produto.php?produto=<?php echo $result['id_prod'] ?>"><?php echo $result['nome_prod'] ?> </a></h3>
                                    <div class="product-price v2"><span>R$<?php echo $result['preco_prod'] ?></span></div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                        
                    </div>

                    <div class="col-xs-12 col-sm-4 col-md-4">
                        <h1 class="cate-title">Mais populares</h1>
                        <?php 
                        $sql = "SELECT * FROM produto ORDER BY visualizacoes_prod DESC LIMIT 3";
                        $pesquisa = mysqli_query($conexao, $sql);

                        while ($result = mysqli_fetch_assoc($pesquisa)) {
                            $sql = "SELECT endereco_imagem FROM imagem WHERE cod_prod = " . $result['id_prod'];
                            $enderecoImg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['endereco_imagem'];

                            ?>
                            <div class="cate-item">
                                <div class="product-img">
                                    <a href="produto.php?produto=<?php echo $result['id_prod'] ?>"><img src="<?php echo $enderecoImg ?>" alt="" class="img-reponsive"></a>
                                </div>
                                <div class="product-info">
                                    <h3 class="product-title"><a href="produto.php?produto=<?php echo $result['id_prod'] ?>"><?php echo $result['nome_prod'] ?> </a></h3>
                                    <div class="product-price v2"><span>R$<?php echo $result['preco_prod'] ?></span></div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="feature">
            <div class="container container-240">
                <div class="feature-inside">
                    <div class="feature-block text-center">
                        <div class="feature-block-img"><img src="img/feature/truck.png" alt="" class="img-reponsive"></div>
                        <div class="feature-info">
                            <h3>Worldwide Delivery</h3>
                            <p>With sites in 5 languages, we ship to over 200 countries & regions.</p>
                        </div>
                    </div>

                    <div class="feature-block text-center">
                        <div class="feature-block-img"><img src="img/feature/credit-card.png" alt="" class="img-reponsive"></div>
                        <div class="feature-info">
                            <h3>Safe Payment</h3>
                            <p>Pay with the world’s most popular and secure payment methods.</p>
                        </div>
                    </div>

                    <div class="feature-block text-center">
                        <div class="feature-block-img"><img src="img/feature/safety.png" alt="" class="img-reponsive"></div>
                        <div class="feature-info">
                            <h3>Shop with Confidence</h3>
                            <p>Our Buyer Protection covers your purchase from click to delivery.</p>
                        </div>
                    </div>

                    <div class="feature-block text-center">
                        <div class="feature-block-img"><img src="img/feature/telephone.png" alt="" class="img-reponsive"></div>
                        <div class="feature-info">
                            <h3>24/7 Help Center</h3>
                            <p>Round-the-clock assistance for a smooth shopping experience.</p>
                        </div>
                    </div>
            </div>
            </div>
        </div>
        <!-- / end content -->
       <footer>
            <div class="f-top">
                <div class="container container-240">
                    <div class="row">
                        <div class="col-xs-12 col-sm-6 col-md-3 col-lg-3">
                            <div class="footer-block footer-about">
                                <div class="f-logo">
                                    <a href="#"><img src="img/logo.png" alt="" class="img-reponsive"></a>
                                </div>
                                <ul class="footer-block-content">
                                    <li class="address">
                                        <span>45 Grand Central Terminal New York,NY 1017 United State USA</span>
                                    </li>
                                    <li class="phone">
                                        <span>(+123) 456 789 - (+123) 666 888</span>
                                    </li>
                                    <li class="email">
                                        <span>Contact@yourcompany.com</span>
                                    </li>
                                    <li class="time">
                                        <span>Mon-Sat 9:00pm - 5:00pm  &nbsp;&nbsp;&nbsp;  Sun : Closed</span>
                                    </li>
                                </ul>
                                <div class="footer-social social">
                                    <h3 class="footer-block-title">Follow us</h3>
                                    <a href="#" class="fa fa-twitter"></a>
                                    <a href="#" class="fa fa-dribbble"></a>
                                    <a href="#" class="fa fa-behance"></a>
                                    <a href="#" class="fa fa-instagram"></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-3 col-lg-3">
                            <div class="footer-block">
                                <h3 class="footer-block-title">Quick menu</h3>
                                <ul class="footer-block-content">
                                    <li><a href="#">TV & Video</a></li>
                                    <li><a href="#">Home Audio & Theater</a></li>
                                    <li><a href="#">Camera, Photo & Video</a></li>
                                    <li><a href="#">Cell Phones & Accessories</a></li>
                                    <li><a href="#">Headphones</a></li>
                                    <li><a href="#">Video Games</a></li>
                                    <li><a href="#">Bluetooth & Wireless Speakers</a></li>
                                    <li><a href="#">Car Electronics</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-2 col-lg-2">
                            <div class="footer-block">
                                <h3 class="footer-block-title">Customer Service</h3>
                                <ul class="footer-block-content">
                                    <li><a href="#">My Account</a></li>
                                    <li><a href="#">Track your Order</a></li>
                                    <li><a href="#">Returns/Exchange</a></li>
                                    <li><a href="#">FAQs</a></li>
                                    <li><a href="#">Customer Service</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 col-md-4 col-lg-4">
                            <div class="footer-block">
                                <div class="footer-block-phone">
                                    <h3 class="footer-block-title">Hot Line</h3>
                                    <p class="phone-desc">Call Us toll Free</p>
                                    <p class="phone-light">(+123) 456 789 or (+123) 666 888</p>
                                </div>
                                <div class="footer-block-newsletter">
                                    <h3 class="footer-block-title">Subscription</h3>
                                    <p>Register now to get updates on promotions and coupons.</p>
                                    <form class="form_newsletter" action="#" method="post">
                                        <input type="email" value="" placeholder="Enter your emaill adress" name="EMAIL" id="mail" class="newsletter-input form-control">
                                        <button id="subscribe" class="button_mini btn btn-gradient" type="submit">
                                            Subscribe
                                        </button>
                                    </form>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="f-bottom">
                <div class="container container-240">
                    <div class="row flex lr">
                        <div class="col-xs-6 f-copyright"><span>© 2010-2018 EngoTheme. All rights reserved.</span></div>
                        <div class="col-xs-6 f-payment hidden-xs">
                            <a href="#"><img src="img/payment/mastercard.png" alt="" class="img-reponsive"></a>
                            <a href="#"><img src="img/payment/paypal.png" alt="" class="img-reponsive"></a>
                            <a href="#"><img src="img/payment/visa.png" alt="" class="img-reponsive"></a>
                            <a href="#"><img src="img/payment/american-express.png" alt="" class="img-reponsive"></a>
                            <a href="#"><img src="img/payment/western-union.png" alt="" class="img-reponsive"></a>
                            <a href="#"><img src="img/payment/jcb.png" alt="" class="img-reponsive"></a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- /footer -->
        <!-- /footer -->
    </div>
    
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/slick.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/script.js"></script>
</body>

</html>