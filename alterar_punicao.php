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
<!-- push menu-->

<body>
    <?php
    include "php/lib.php";
    include "php/conexao.php";
    session_start();

    if (!isset($_SESSION['idPunicao'])) {
        header('location: visualizar_punicoes.php');
        exit();
    }

    $idPunicao = $_SESSION['idPunicao'];

    ?>
    
    <div class="wrappage">
    <div class="quickview-wrapper open" id="gerenciar_punicao_modal" style="display: none">
            <div class="gerenciar-punicao quick-modal show">
                <div id="quickview-content">
                    <a href="#" class="close-btn quickview-close"></a>
                    <div class="single-product-detail">
                        <div class="row">
                            <h1 style="margin-top: 15px;">Ops...</h1>
                            <hr>
                            <span style="margin-top: 15px;">

                                <span id="mensagem_punicao"></span><br>
                            </span>
                        </div>
                        <div class="single-flex" style="margin-top: 15px;">
                            <div class="single-product-info product-info product-grid-v2 s-50"><br>
                                <div class="single-product-button-group" style="display: flex; justify-content: space-around">
                                    <a id="voltarGerenciarPunicao" class="btn-voltar-exclusao e-btn cart-qtt" style="display: flex; justify-content: center; cursor: pointer;">Ok</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
            
            <div class="myaccount">
                <ul class="breadcrumb v3">
                    <li><a href="#">Home</a></li>
                    <li class="active">Alterar punição</li>
                </ul>
                <div class="row flex pd" style="justify-content: center">
                    <div class="account-element bd-7">
                        <div class="cmt-title text-center abs">
                            <h1 class="page-title" style="padding: 0px 30px">Alterar punição</h1>
                        </div>
                        <div class="page-content">
                            <?php
                            $sql = "SELECT punicao.*, usuario.nome_usuario AS nome_punido FROM punicao INNER JOIN usuario WHERE punicao.id_punicao = $idPunicao AND punicao.cod_punido = usuario.id_usuario";
                            $result = mysqli_fetch_assoc(mysqli_query($conexao, $sql));

                            ?>
                            <form class="login-form" method="post"> 
                                <div class="form-group">
                                    <label>ID do usuário <span class="f-red">*</span></label>
                                    <input type="number" id="id_usuario" class="form-control bdr" name="id_usuario" disabled value="<?php echo $result['cod_punido'] ?>">
                                    <label>Nome do usuário <span class="f-red">*</span></label>
                                    <input type="text" id="nome_banido" class="form-control bdr" name="nome_banido" value="<?php echo $result['nome_punido'] ?>" disabled>
                                    <label>Tipo de punição <span class="f-red">*</span></label>
                                    <select name="tipo_punicao" id="tipo_punicao" class="form-control bdr">
                                        <option value="Expulsao" <?php echo $result['tipo_punicao'] == "Expulsao" ? "selected" : "" ?>>Expulsão</option>
                                        <option value="Banimento" <?php echo $result['tipo_punicao'] == "Banimento" ? "selected" : "" ?>>Banimento</option>
                                    </select><br>
                                    <label>Motivo para a punição <span class="f-red">*</span></label>
                                    <textarea name="motivo_punicao" id="motivo_punicao" cols="30" rows="10" class="form-control" style="resize: none"><?php echo $result['motivo_punicao'] ?></textarea><br>
                                    <label>Status da punição <span class="f-red">*</span></label>
                                    <select name="status_punicao" id="status_punicao" class="form-control bdr">
                                        <option value="Ativa" <?php echo $result['status_punicao'] == "Ativa" ? "selected" : "" ?>>Ativa</option>
                                        <option value="Inativa" <?php echo $result['status_punicao'] == "Inativa" ? "selected" : "" ?>>Inativa</option>
                                    </select><br>
                                    <label>Confirme com sua senha <span class="f-red">*</span></label>
                                    <input type="password" name="senha_carrasco" id="senha_carrasco" class="form-control bdr">
                                </div>
                                <div class="flex lr">
                                    <button type="button" id="atualizarPunicao" class="btn btn-submit btn-gradient">
                                        Atualizar punição
                                    </button>
                                </div>
                            </form>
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
    <!--<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>-->
</body>

</html>