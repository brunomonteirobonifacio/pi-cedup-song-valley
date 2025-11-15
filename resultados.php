<?php 
include "php/lib.php";
include "php/conexao.php";
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>
    <?php
    if (isset($_GET['pesquisa']) && $_GET['pesquisa'] != "") {
        echo $_GET['pesquisa'] . " - ";
    } else if (isset($_GET['categoria']) && $_GET['categoria'] != "") {
        $sql = "SELECT nome_categ FROM categoria_disco WHERE id_categ = " . $_GET['categoria'];
        $categoria = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_categ'];

        echo $categoria . " - ";
    }
    ?>
    Song Valley</title>
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="shortcut icon" href="img/favicon.png" type="image/png">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/slick-theme.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<!-- push menu-->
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
                <li class="active">Resultados</li>
            </ul>
            <div class="row shop-colect">
                <div class="col-md-3 col-sm-3 col-xs-12 col-left collection-sidebar" id="filter-sidebar">
                    
                    <div class="filter filter-group">
                        <h1 class="widget-blog-title">Filtrar produtos</h1>
                        <div class="filter-brand filter-inside">
                            <h3>Categorias</h3>
                            <ul class="e-filter brand-filter">
                                <?php 
                                $sql = "SELECT * FROM categoria_disco LIMIT 6";
                                $pesquisa = mysqli_query($conexao, $sql);

                                while ($resultCateg = mysqli_fetch_assoc($pesquisa)) {
                                    $sql = "SELECT COUNT(*) AS total FROM produto WHERE cod_categ = '" . $resultCateg['id_categ'] . "'";
                                    $produtosNaCateg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];
                                    
                                    if (isset($_GET['categoria']) && $_GET['categoria'] == $resultCateg['id_categ'] && isset($_GET['pesquisa']) && $_GET['pesquisa'] != "") {
                                        echo '<li class="active-filter"><a id="categ_' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . ' <span class="number">(' . $produtosNaCateg . ')</span></a></li>';
                                    } else if (isset($_GET['categoria']) && $_GET['categoria'] == $resultCateg['id_categ']) {
                                        echo '<li class="active-filter"><a id="categ_' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . ' <span class="number">(' . $produtosNaCateg . ')</span></a></li>'; 
                                    } else if (isset($_GET['pesquisa']) && $_GET['pesquisa'] != "") {
                                        echo '<li><a href="?pesquisa=' . $_GET['pesquisa'] . '&categoria=' . $resultCateg['id_categ'] . '" id="categ_' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . ' <span class="number">(' . $produtosNaCateg . ')</span></a></li>';
                                    } else {
                                        echo '<li><a href="?categoria=' . $resultCateg['id_categ'] . '" id="categ_' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . ' <span class="number">(' . $produtosNaCateg . ')</span></a></li>'; 
                                    }

                                }

                                ?>
                            </ul>
                            <?php
                            $sql = "SELECT COUNT(*) AS total FROM categoria_disco";
                            $totalCategorias = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['total'];

                            if ($totalCategorias > 6) {
                                echo '<a class="btn-showmore" id="mostrarMais" style="cursor: pointer">Mostrar mais +</a>';
                            }

                            if (isset($_GET['categoria']) && $_GET['categoria'] != "") {
                                echo '<a href="' .  (isset($_GET['pesquisa']) && $_GET['pesquisa'] != "" ? '?pesquisa=' . $_GET['pesquisa'] : 'resultados.php') . '" style="cursor: pointer">Limpar filtros</a>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-9 col-sm-12 col-xs-12 collection-list">
                    <div class="e-product">
                        <div class="pd-top">
                            <h1 class="title">
                                <?php if (isset($_GET['pesquisa']) && $_GET['pesquisa'] != "") {
                                    ?>
                                    Resultados da pesquisa para "<?php echo $_GET['pesquisa'] ?>"
                                    <?php
                                } else if (isset($_GET['categoria']) && $_GET['categoria'] != "") {
                                    ?>
                                    Resultados da pesquisa para a categoria "<?php echo $categoria ?>"
                                    <?php
                                } else {
                                    ?>
                                    Mostrando todos os produtos
                                    <?php
                                }

                                // paginacao
                                $pagina = isset($_GET['pagina']) && $_GET['pagina'] != "" ? $_GET['pagina'] : 1;

                                $sqlProd = isset($_GET['categoria']) && $_GET['categoria'] != "" ? "SELECT * FROM produto WHERE cod_categ = '" .  $_GET['categoria'] . "'" : "SELECT * FROM produto";
                                if (isset($_GET['pesquisa']) && $_GET['pesquisa'] != "") {
                                    $sqlProd .= isset($_GET['categoria']) && $_GET['categoria'] ? " AND CONCAT(artista_prod, ' - ', nome_prod) LIKE '%" . $_GET['pesquisa'] . "%'" : " WHERE CONCAT(artista_prod, ' - ', nome_prod) LIKE '%" . $_GET['pesquisa'] . "%'";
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
                        <div class="product-collection-grid product-grid">
                            <div class="row">
                                <?php
                                    $sqlProd = isset($_GET['categoria']) && $_GET['categoria'] != "" ? "SELECT * FROM produto WHERE cod_categ = '" .  $_GET['categoria'] . "'" : "SELECT * FROM produto";

                                    if (isset($_GET['pesquisa']) && $_GET['pesquisa'] != "") {
                                        $sqlProd .= isset($_GET['categoria']) && $_GET['categoria'] ? " AND CONCAT(artista_prod, ' - ', nome_prod) LIKE '%" . $_GET['pesquisa'] . "%'" : " WHERE CONCAT(artista_prod, ' - ', nome_prod) LIKE '%" . $_GET['pesquisa'] . "%'";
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
                                                            <a class="btn-icon"  >
                                                                <span class="icon-bg icon-cart" data-id="' . $idProd . '" style="cursor: pointer" onclick="adicionarAoCarrinho(this)"></span>
                                                            </a>
                                                            <a href="#" class="btn-icon">
                                                                <span class="icon-bg icon-wishlist"></span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>';
                                    }
                                ?>
                            </div>
                        </div>
                        <div class="pd-middle space-v1">
                            <ul class="pagination">
                                <?php

                                // paginacao
                                if ($pagina != 1) {
                                    echo '<li><a href="' . str_replace("pagina=$pagina", "pagina=" . ($pagina -1), $_SERVER['REQUEST_URI']) . '"><i class="ion-ios-arrow-forward" style="transform: rotate(180deg)"></i></a></li>';
                                }

                                for ($i = 1; $i <= $quantPaginas; $i++) {
                                    if ($i == $pagina) {
                                        echo '<li class="active"><a>' . $i . '</a></li>';
                                    } else {
                                        echo '<li><a href="' . str_replace("pagina=$pagina", "pagina=$i", $_SERVER['REQUEST_URI']) . '">' . $i . '</a></li>';
                                    }
                                }

                                if ($pagina < $quantPaginas) {
                                    if (isset($_GET['pagina'])) {
                                        echo '<li><a href="' . str_replace("pagina=$pagina", "pagina=" . ($pagina +1), $_SERVER['REQUEST_URI']) . '"><i class="ion-ios-arrow-forward"></i></a></li>';
                                    } else if (strpos($_SERVER['REQUEST_URI'], "?") > 0){
                                        echo '<li><a href="' . $_SERVER['REQUEST_URI'] . '&pagina=' . ($pagina +1) . '"><i class="ion-ios-arrow-forward"></i></a></li>';
                                    } else {
                                        echo '<li><a href="?pagina=' . ($pagina +1) . '"><i class="ion-ios-arrow-forward"></i></a></li>';
                                    }
                                }
                                ?>
                            </ul>
                            <div class="pd-sort">
                                <div class="filter-sort">
                                    <div class="dropdown">
                                      <button class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                            <span class="dropdown-label">Ordenação padrão</span>
                                      </button>
                                      <ul class="dropdown-menu">
                                          <li><a href="manual">Featured</a></li>   
                                          <li><a href="best-selling">Mais vendidos</a></li>
                                          <li><a href="title-ascending">Ordem alfabética, A-Z</a></li>
                                            <li><a href="title-descending">Ordem alfabétca, Z-A</a></li>
                                          <li><a href="price-descending">Preço, ordem decrescente</a></li>
                                          <li><a href="price-ascending">Preço, ordem crescente</a></li>
                                          <li><a href="created-ascending">Data, ordem crescente</a></li>
                                          <li><a href="created-descending">Data, ordem decrescente</a></li>
                                      </ul>
                                    </div>
                                </div>
                                <div class="filter-show">
                                    <div class="dropdown">
                                          <button class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                              Mostrar
                                                <span class="dropdown-label">12</span>
                                          </button>
                                          <ul class="dropdown-menu">
                                              <li><a href="#">12</a></li>   
                                              <li><a href="#">24</a></li>
                                              <li><a href="#">36</a></li>
                                                <li><a href="#">48</a></li>
                                          </ul>
                                    </div>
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
    <script src="js/bootstrap-slider.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/script.js"></script>
</body>

</html>