<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Song Valley</title>
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="shortcut icon" href="img/favicon.png" type="image/png">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/slick-theme.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<!-- push menu-->
    <?php 
    include "php/lib.php";
    session_start();
    ?>
    <div class="wrappage">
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
        <div class="container container-240 shop-collection">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Meus produtos</li>
            </ul>
            <div class="row shop-colect">
                <div class="col-md-12 col-sm-12 col-xs-12 collection-list">
                    <div class="e-product">
                        <div class="pd-top">
                            <h1 class="title">Meus produtos</h1>
                            <h1 class="title">
                                <?php
                                if (isset($_GET['pesquisa']) && $_GET['pesquisa'] != "") {
                                    ?>
                                    Resultados da pesquisa para "<?php echo $_GET['pesquisa'] ?>"
                                    <?php
                                } else if (isset($_GET['categoria']) && $_GET['categoria'] != "") {
                                    ?>
                                    Resultados da pesquisa para a categoria "<?php echo $categoria ?>"
                                    <?php
                                }

                                // paginacao
                                $pagina = isset($_GET['pagina']) && $_GET['pagina'] != "" ? $_GET['pagina'] : 1;

                                $sqlProd = "SELECT * FROM produto WHERE cod_vendedor = " . $_SESSION['id_usuario'];
                                if (isset($_GET['pesquisa']) && $_GET['pesquisa'] != "") {
                                    $sqlProd .= " AND CONCAT(artista_prod, ' - ', nome_prod) LIKE '%" . $_GET['pesquisa'] . "%'";
                                }

                                $pesquisaProd = mysqli_query($conexao, $sqlProd);
                                $total = mysqli_num_rows($pesquisaProd);

                                $produtosPorPagina = 12;
                                $quantPaginas = ceil($total / $produtosPorPagina);
                                $inicio = ($produtosPorPagina * $pagina) - $produtosPorPagina;

                                $sqlProd .= " LIMIT $inicio, $produtosPorPagina";
                                $pesquisaProd = mysqli_query($conexao, $sqlProd);
                                $totalNaPagina = mysqli_num_rows($pesquisaProd);

                                ?>
                            </h1>
                            <div class="show-element"><span>Mostrando <?php echo $inicio +1?>–<?php echo ($inicio + $totalNaPagina)?> de <?php echo $total?> resultados</span></div>
                        </div>
                        <div class="pd-middle">
                            <div class="pd-sort">
                                <div class="filter-show">
                                    <form action="visualizar_meus_produtos.php" method="get">
                                        <input placeholder="Pesquise seu disco aqui..." type="text" id="pesquisa_meu_produto" class="form-control bdr" value="<?php echo isset($_GET['pesquisa']) ? $_GET['pesquisa'] : "" ?>" name="pesquisa" size="100">
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="product-collection-grid product-grid product-list product-grid-v2">
                            <div class="row">
                            <?php
                                    $sqlProd = "SELECT * FROM produto WHERE cod_vendedor = " . $_SESSION['id_usuario'];

                                    if (isset($_GET['pesquisa']) && $_GET['pesquisa'] != "") {
                                        $sqlProd .= " AND CONCAT(artista_prod, ' - ', nome_prod) LIKE '%" . $_GET['pesquisa'] . "%'";
                                    }
                                
                                    $pesquisaProd = mysqli_query($conexao, $sqlProd);
                                    
                                    while ($resultProd = mysqli_fetch_assoc($pesquisaProd)) {
                                        $idProd = $resultProd['id_prod'];
                                        $sqlImg = "SELECT * FROM imagem WHERE cod_prod = '$idProd'";
                                        $pesquisaImg = mysqli_query($conexao, $sqlImg);
                                        $enderecoImagem = mysqli_fetch_assoc($pesquisaImg)['endereco_imagem'];

                                        $sql = "SELECT * FROM avaliacao WHERE cod_prod = " . $resultProd['id_prod'];
                                        $qtdeAvalia = mysqli_num_rows(mysqli_query($conexao, $sql));

                                        $sql = "SELECT AVG(nota_avalia) AS media FROM avaliacao WHERE cod_prod = $idProd";
                                        $mediaAvalia = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['media'];
                                
                                        $sql = "SELECT nome_categ FROM categoria_disco WHERE id_categ = " . $resultProd['cod_categ'];
                                        $categoria = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_categ'];

                                        $sql = "SELECT nome_pt_pais FROM pais WHERE id_pais = " . $resultProd['cod_pais'];
                                        $pais = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_pt_pais'];

                                        $sql = "SELECT * FROM produto_removido WHERE cod_prod = '$idProd'";
                                        $desativado = mysqli_num_rows(mysqli_query($conexao, $sql)) != 0;
                                        ?>

                                        <div class="col-xs-6 col-sm-6 col-md-4 col-lg-4 product-item">
                                            <div class="pd-bd product-inner">
                                                <div class="product-img">
                                                    <a href="produto.php?produto=<?php echo $resultProd['id_prod'] ?>"><img src="<?php echo $enderecoImagem ?>" alt="" class="img-reponsive" height="320.98"></a>
                                                </div>
                                                <div class="product-info">
                                                    <div class="color-group"></div>
                                                    <div class="element-list element-list-left">
                                                        <ul class="desc-list">
                                                            <li>Ano de lançamento: <?php echo $resultProd['ano_lancamento_prod'] ?> </li>
                                                            <li>País de fabricação:  <?php echo $pais ?> </li>
                                                            <li>Condição do produto:  <?php echo $resultProd['cond_prod'] ?> </li>
                                                            <?php 
                                                            if ($resultProd['cond_prod'] == 'Usado') {
                                                                ?>
                                                                <li>Estado do disco:  <?php echo $resultProd['estado_disco_prod'] ?> </li>
                                                                <li>Estado da capa:  <?php echo $resultProd['estado_capa_prod'] ?> </li>
                                                                <?php
                                                            }

                                                            if ($desativado) {
                                                                ?>
                                                                <li>Produto desativado</li>
                                                                <?php
                                                            }
                                                            ?>
                                                        </ul> 
                                                    </div>
                                                    <div class="element-list element-list-middle" style="margin-left: -5vw">
                                                        <div class="product-rating bd-rating">
                                                            <?php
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
                                                        <p class="product-cate"><?php echo $categoria ?></p>
                                                        <h3 class="product-title"><a href="produto.php?produto=<?php echo $resultProd['id_prod'] ?>"><?php echo $resultProd['artista_prod'] . ' - ' . $resultProd['nome_prod'] ?></a></h3>
                                                        <div class="product-bottom">
                                                            <div class="product-price"><span>R$<?php echo sprintf("%.2f", $resultProd['preco_prod'])?></span></div>
                                                        </div>    
                                                        <div>
                                                            <h4><a class="alter-product" data-id="<?php echo $resultProd['id_prod'] ?>" style="cursor: pointer">Alterar dados de produto</a></h4>
                                                        </div>
                                                    </div>          
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>

                                
                        </div>
                        <div class="pd-middle space-v1">
                            <ul class="pagination">
                                <?php

                                // paginacao
                                if ($pagina != 1) {
                                    echo '<li><a href="' . str_replace("pagina=$pagina", "pagina=" . $pagina -1, $_SERVER['REQUEST_URI']) . '"><i class="ion-ios-arrow-forward" style="rotate(180deg)"></i></a></li>';
                                }

                                for ($i = 1; $i <= $quantPaginas; $i++) {
                                    if ($i == $pagina) {
                                        echo '<li class="active"><a>' . $i . '</a></li>';
                                    } else {
                                        echo '<li><a href="' . str_replace("pagina=$pagina", "pagina=$i", $_SERVER['REQUEST_URI']) . '">' . $i . '</a></li>';
                                    }
                                }

                                if ($pagina != $quantPaginas) {
                                    echo '<li><a href="' . str_replace("pagina=$pagina", "pagina=" . $pagina +1, $_SERVER['REQUEST_URI']) . '"><i class="ion-ios-arrow-forward"></i></a></li>';
                                }
                                ?>
                            </ul>
                        </div>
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
    <script src="js/bootstrap-slider.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/script.js"></script>
</body>

</html>