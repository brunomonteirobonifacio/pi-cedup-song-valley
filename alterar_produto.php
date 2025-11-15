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
    $idProd = $_SESSION['idProd'];
    
    $sql = "SELECT * FROM produto WHERE id_prod = $idProd";
    $resultProd = mysqli_fetch_assoc(mysqli_query($conexao, $sql));

    $sql = "SELECT nome_categ FROM categoria_disco WHERE id_categ = " . $resultProd['cod_categ'];
    $categoria = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_categ'];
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
                                   <a class="hidden-xs hidden-sm" href="minha_conta.php"><img src="img/icon-user.png" alt=""></a>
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
        <div class="main-content space1">
            <div class="container container-240">
                <ul class="breadcrumb">
                    <li><a href="#">Home</a></li>
                    <li class="active">Alterar produto</li>
                </ul>
                <form name="checkout" enctype="multipart/form-data" action="php/atualizar_produto.php" method="post" class="co">
                    <div class="cart-box-container-ver2">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="co-left bd-7">
                                    <div class="cmt-title text-center abs">
                                        <h1 class="page-title" style="padding: 0px 30px">Informações do disco</h1>
                                    </div>
                                    <div class="row form-customer">
                                        <div class="form-group col-md-6">
                                            <label for="inputNomeDisco" class=" control-label">Nome do disco <span class="f-red">*</span></label>
                                            <input type="text" id="inputNomeDisco" class="form-control form-account" name="nome_prod" value="<?php echo $resultProd['nome_prod'] ?>" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="inputNomeArtista" class=" control-label">Nome do artista <span class="f-red">*</span></label>
                                            <input type="text" id="inputNOmeArtista" class="form-control form-account" name="nome_artista" value="<?php echo $resultProd['artista_prod'] ?>" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="inputAnoLanca" class=" control-label">Ano de lançamento <span class="f-red">*</span></label>
                                            <input type="text" id="inputAnoLanca" class="form-control form-account" name="ano_lanca" value="<?php echo $resultProd['ano_lancamento_prod'] ?>" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="inputPrecoProd" class=" control-label">Preço do disco <span class="f-red">*</span></label>
                                            <input type="text" id="inputPrecoProd" class="form-control form-account" name="preco_prod" value="<?php echo $resultProd['preco_prod'] ?>" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="inputCateg" class=" control-label">Categoria do disco <span class="f-red">*</span></label>
                                            <select id="inputCateg" class="form-control form-account" name="categ_prod" required>
                                                <?php
                                                $sql = "SELECT id_categ, nome_categ FROM categoria_disco";
                                                $pesquisa = mysqli_query($conexao, $sql);

                                                while ($resultCateg = mysqli_fetch_assoc($pesquisa)) {
                                                    if ($resultCateg['id_categ'] == $resultProd['cod_categ']) {
                                                        echo '<option value="' . $resultCateg['id_categ'] . '" selected="selected">' . $resultCateg['nome_categ'] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $resultCateg['id_categ'] . '">' . $resultCateg['nome_categ'] . '</option>';
                                                    }
                                                }
                                                ?>
                                                <option value="">Outro (especificar)</option>
                                            </select>
                                        </div>     
                                        <div class="form-group col-md-6" id="especifCateg" hidden>
                                            <label for="inputEspecifCateg" class=" control-label">Especificar categoria <span class="f-red">*</span></label>
                                            <input type="text" id="inputEspecifCateg" class="form-control form-account" name="nova_categ">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="inputPais" class=" control-label">País de fabricação <span class="f-red">*</span></label>
                                            <select id="inputPais" class="form-control form-account" name="pais_fabric" required>
                                                <?php
                                                $sql = "SELECT id_pais, nome_pt_pais FROM pais";
                                                $pesquisa = mysqli_query($conexao, $sql);

                                                while ($resultPais = mysqli_fetch_assoc($pesquisa)) {
                                                    if ($resultPais['id_pais'] == $resultProd['cod_pais']) {
                                                        echo '<option value="' . $resultPais['id_pais'] . '" selected>' . $resultPais['nome_pt_pais'] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $resultPais['id_pais'] . '">' . $resultPais['nome_pt_pais'] . '</option>';
                                                    }
                                                    //echo '<option value="' . $resultPais['id_pais'] . '">' . $resultPais['nome_pt_pais'] . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>                                    
                                        <div class="form-group col-md-12">
                                            <label for="inputCondicao" class=" control-label">Condição do disco <span class="f-red">*</span></label>
                                            <select id="inputCondicao" class="form-control form-account" name="cond_prod" required>
                                                <option value="Novo" <?php echo $resultProd['cond_prod'] == "Novo" ? "selected" : ""?>>Novo</option>
                                                <option value="Usado" <?php echo $resultProd['cond_prod'] == "Usado" ? "selected" : ""?>>Usado</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="inputEstadoDisco" class=" control-label">Estado do disco <span class="f-red" id="astEstadoDisco"></span></label>
                                            <select id="inputEstadoDisco" class="form-control form-account" name="estado_disco" <?php echo $resultProd['cond_prod'] != "Usado" ? "disabled" : ""?>>
                                                <option value="Excelente" <?php echo in_array($resultProd['estado_disco_prod'], ["Excelente", null, ""]) ? "selected" : ""?>>Excelente</option>
                                                <option value="Muito bom" <?php echo $resultProd['estado_disco_prod'] == "Muito bom" ? "selected" : "" ?>>Muito bom</option>
                                                <option value="Bom" <?php echo $resultProd['estado_disco_prod'] == "Bom" ? "selected" : "" ?>>Bom</option>
                                                <option value="Regular" <?php echo $resultProd['estado_disco_prod'] == "Regular" ? "selected" : "" ?>>Regular</option>
                                                <option value="Ruim" <?php echo $resultProd['estado_disco_prod'] == "Ruim" ? "selected" : "" ?>>Ruim</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="inputEstadoCapa" class=" control-label">Estado da capa <span class="f-red" id="astEstadoCapa"></span></label>
                                            <select id="inputEstadoCapa" class="form-control form-account" name="estado_capa" <?php echo $resultProd['cond_prod'] != "Usado" ? "disabled" : ""?>>
                                            <option value="Excelente" <?php echo in_array($resultProd['estado_capa_prod'], ["Excelente", null, ""]) ? "selected" : ""?>>Excelente</option>
                                                <option value="Muito bom" <?php echo $resultProd['estado_capa_prod'] == "Muito bom" ? "selected" : "" ?>>Muito bom</option>
                                                <option value="Bom" <?php echo $resultProd['estado_capa_prod'] == "Bom" ? "selected" : "" ?>>Bom</option>
                                                <option value="Regular" <?php echo $resultProd['estado_capa_prod'] == "Regular" ? "selected" : "" ?>>Regular</option>
                                                <option value="Ruim" <?php echo $resultProd['estado_capa_prod'] == "Ruim" ? "selected" : "" ?>>Ruim</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="inputQuant" class=" control-label">Quantidade do produto disponível <span class="f-red">*</span></label>
                                            <input type="number" id="inputQuant" class="form-control form-account" name="quant_prod" value="<?php echo $resultProd['qtde_prod'] ?>" required>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="inputDescricao" class=" control-label">Descrição do produto</label>
                                            <textarea name="descricao_prod" rows="8" id="descricao" class="form-control form-note" placeholder="Detalhes e informações importantes sobre o produto ofertado..."><?php echo $resultProd['descricao_prod'] ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End contact-form -->
                            <div class="col-md-4">
                                <div class="cart-total bd-7">
                                    <div class="cmt-title text-center abs">
                                        <h1 class="page-title v3">Imagens</h1>
                                    </div>
                                    <div class="table-responsive">
                                        <div class="co-pd">
                                            <p class="co-title">
                                                Insira suas imagens aqui <br>
                                            </p>
                                            <ul class="co-pd-list">
                                                (Mínimo: 1 imagem)
                                                <input type="file" name="imagens[]" id="" multiple style="margin: 15px 0px;">
                                            </ul>
                                        </div>
                                        <!--<table class="shop_table">
                                            <tbody>
                                                <tr class="cart-subtotal">
                                                    <th>Subtotal</th>
                                                    <td>$ 1.215.00</td>
                                                </tr>
                                                <tr class="cart-shipping v2">
                                                    <th>Shipping</th>
                                                    <td class="td">
                                                        <ul class="shipping">
                                                            <li>
                                                                <input type="radio" name="gender" value="Flat" id="radio1" checked="checked">
                                                                <label for="radio1">Flat rate : $ 12</label>
                                                            </li>
                                                            <li>
                                                                <input type="radio" name="gender" value="Free" id="radio2">
                                                                <label for="radio2">Free Shipping</label>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                </tr>
                                                <tr class="order-total v2">
                                                    <th>Total</th>
                                                    <td>$ 1.215.00</td>
                                                </tr>
                                            </tbody>
                                        </table>-->
                                    </div>
                                    <ul class="payment">

                                    </ul>
                                    <div class="cart-total-bottom v2">
                                        <button type="submit" class="btn-gradient btn-checkout btn-co-order">Finalizar alterações</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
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
                                        <input type="email" value="" placeholder="Enter your emaill adress" name="EMAIL" id="mail2" class="newsletter-input form-control">
                                        <button id="subscribe2" class="button_mini btn btn-gradient" type="submit">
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