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
                           
                               <a href="#"><img src="img/logo.png" alt="" class="img-reponsive"></a>
                           
                        </div>
                       <div class="col-lg-7 col-md-7 v-center header-search hidden-xs hidden-sm">
                            <form method="get" class="searchform ajax-search" action="resultados.php" role="search">
                                <input type="hidden" name="type" value="product">
                                <input type="text" onblur="if (this.value=='') this.value = this.defaultValue" onfocus="if (this.value==this.defaultValue) this.value = ''" name="pesquisa" class="form-control" placeholder="Pesquise seu disco favorito">
                                <div class="search-panel">
                                    <a class="dropdown-toggle" data-toggle="dropdown" href='#'>Todas categorias <span class="fa fa-caret-down"></span></a>
                                    <ul id="category" class="dropdown-menu dropdown-category">
                                        <li><a href="#">Disco</a></li>
                                        <li><a href="#">Artista</a></li>
                                        <li><a href="#">País de Fabricação</a></li>
                                        <li><a href="#">Ano de publicação</a></li>
                                    </ul>
                                </div>
                                <span class="input-group-btn">
                                          <button class="button_search" type="button"><i class="ion-ios-search-strong"></i></button>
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
                        <div class="col-lg-3 widget-verticalmenu">
                            <div class="navbar-vertical">
                                <button class="navbar-toggles navbar-drop js-vertical-menu"><span>Meus produtos</span></button>
                            </div>
                            <div class="vertical-wrapper" style="display: none;">
                                <ul class="vertical-group">
                                    <li class="vertical-item level1 mega-parent"><a href="#">Visualizar meus produtos</a></li>
                                    <li class="vertical-item level1 mega-parent"><a href="ofertar_produto.php">Ofertar produtos</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- /header -->
        <!--content-->
        <div class="container container-240">
            <div class="e-cat">
                <div class="banner">
                    <a href="#" class="image-bd effect_img2"><img src="img/o-banner.jpg" alt="" class="img-reponsive"></a>
                </div>
                <ul class="breadcrumb">
                    <li><a>Home</a></li>
                </ul>
                <div class="bestseller">
                    <div class="ecome-heading style3 spc3">
                        <h1>Produtos mais populares</h1>
                        <a href="#" class="btn-show">Shop more<i class="ion-ios-arrow-forward"></i></a>
                    </div>
                    <div class="owl-carousel owl-theme owl-cate v2 js-owl-cate">
                        
                            <?php
                            $sql = "SELECT * FROM produto ORDER BY visualizacoes_prod DESC LIMIT 12";
                            $pesquisa = mysqli_query($conexao, $sql);

                            while ($resultProd = mysqli_fetch_assoc($pesquisa)) {
                                $sql = "SELECT endereco_imagem FROM imagem WHERE cod_prod = ". $resultProd['id_prod'];
                                $enderecoImg = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['endereco_imagem'];

                                $sql = "SELECT nome_categ FROM categoria_disco WHERE id_categ = ". $resultProd['cod_categ'];
                                $categoria = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_categ'];
                                ?>
                                <div class="product-item">
                                    <div class="pd-bd product-inner">
                                        <div class="product-img">
                                            <a href="produto.php?produto=<?php echo $resultProd['id_prod'] ?>"><img src="<?php echo $enderecoImg ?>" alt="" class="img-reponsive"></a>
                                        </div>
                                        <div class="product-info">
                                            <div class="color-group">
                                            </div>
                                            <div class="element-list element-list-left">
                                            </div>
                                            <div class="element-list element-list-middle">
                                                <p class="product-cate"><?php echo $categoria ?></p>
                                                <h3 class="product-title"><a href="#"><?php echo $resultProd['nome_prod'] ?></a></h3>
                                                <div class="product-bottom">
                                                    <div class="product-price"><span>R$<?php echo $resultProd['preco_prod'] ?></span></div>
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
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="onsale">
                    <div class="ecome-heading style3 spc3">
                        <h1>On Sale Products</h1>
                        <a href="#" class="btn-show">Shop more<i class="ion-ios-arrow-forward"></i></a>
                    </div>
                    <div class="owl-carousel owl-theme owl-cate v3 js-owl-cate">
                        <div class="product-item">
                            <div class="pd-bd product-inner">
                                <div class="product-img">
                                    <a href="#"><img src="img/product/tv2.jpg" alt="" class="img-reponsive"></a>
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
                                    <a href="#"><img src="img/product/headphone3.jpg" alt="" class="img-reponsive"></a>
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
                                    <a href="#"><img src="img/product/samsungbox.jpg" alt="" class="img-reponsive"></a>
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
                                    <a href="#"><img src="img/product/smartwatch.jpg" alt="" class="img-reponsive"></a>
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
                <div class="brand">
                    <div class="ecome-heading style3 spc3">
                        <h1>Shop by brand</h1>
                        <a href="#" class="btn-show">Shop more<i class="ion-ios-arrow-forward"></i></a>
                    </div>
                    <div class="owl-carousel owl-theme owl-brand js-owl-brand">
                        <div class="brand-item">
                            <a href="#" class="hover-images"><img src="img/brand/brand.png" alt=""></a>
                        </div>
                        <div class="brand-item">
                            <a href="#" class="hover-images"><img src="img/brand/brand_2.png" alt=""></a>
                        </div>
                        <div class="brand-item">
                            <a href="#" class="hover-images"><img src="img/brand/brand_3.png" alt=""></a>
                        </div>
                        <div class="brand-item">
                            <a href="#" class="hover-images"><img src="img/brand/brand_4.png" alt=""></a>
                        </div>
                        <div class="brand-item">
                            <a href="#" class="hover-images"><img src="img/brand/brand_5.png" alt=""></a>
                        </div>
                        <div class="brand-item">
                            <a href="#" class="hover-images"><img src="img/brand/brand_7.png" alt=""></a>
                        </div>
                        <div class="brand-item">
                            <a href="#" class="hover-images"><img src="img/brand/brand_8.png" alt=""></a>
                        </div>
                    </div>
                    <div class="about-brand">
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-sm-3 col-md-4">
                                <div class="about-brand-info text-center">
                                    <div class="brand-img">
                                        <a href="#" class="hover-images"><img src="img/brand/sony_info.png" alt=""></a>
                                    </div>
                                    <div class="brand-info">
                                        <p>All the Lorem Ipsum generators on the Internet<br> tend to repeat predefined chunks as necessary, making this the first true generator on the Internetandful<br> of model sentence </p>
                                    </div>
                                    <a href="#" class="btn-gradient btn-brand">Shop this brand <i class="ion-ios-arrow-forward"></i></a>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-sm-8 col-md-8">
                                <div class="row engoc-equal-row">
                                    <div class="col-xs-6 col-sm-6 col-md-6 product-item">
                                        <div class="pd-bd product-inner v2">
                                            <div class="flex align-center">
                                                <div class="product-img">
                                                    <a href="#"><img src="img/product/tplink.jpg" alt="" class="img-reponsive"></a>
                                                </div>
                                                <div class="product-info">
                                                    <div class="color-group">
                                                    </div>
                                                    <div class="element-list element-list-left">
                                                    </div>
                                                    <div class="element-list element-list-middle">
                                                        <p class="product-cate">Audio Speakers</p>
                                                        <h3 class="product-title"><a href="#">Harman Kardon Onyx Studio </a></h3>
                                                        <div class="product-bottom v2">
                                                            <div class="product-price"><span>$1,215.00</span></div>
                                                            <div class="product-bottom-element flex">
                                                                <a href="#" class="btn-icon btn-view">
                                                                    <span class="icon-bg icon-view"></span>
                                                                </a>
                                                                <div class="color-group">
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>    
                                                    </div>         
                                                    <div class="product-button-group hidden-xs hidden-sm">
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
                                            <div class="product-button-group hidden-md hidden-lg">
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

                                    <div class="col-xs-6 col-sm-6 col-md-6 product-item">
                                        <div class="pd-bd product-inner v2">
                                            <div class="flex align-center">
                                                <div class="product-img">
                                                    <a href="#"><img src="img/product/wifi.jpg" alt="" class="img-reponsive"></a>
                                                </div>
                                                <div class="product-info">
                                                    <div class="color-group">
                                                    </div>
                                                    <div class="element-list element-list-left">
                                                    </div>
                                                    <div class="element-list element-list-middle">
                                                        <p class="product-cate">Audio Speakers</p>
                                                        <h3 class="product-title"><a href="#">Harman Kardon Onyx Studio </a></h3>
                                                        <div class="product-bottom v2">
                                                            <div class="product-price"><span>$1,215.00</span></div>
                                                            <div class="product-bottom-element flex">
                                                                <a href="#" class="btn-icon btn-view">
                                                                    <span class="icon-bg icon-view"></span>
                                                                </a>
                                                                <div class="color-group">
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>    
                                                    </div>         
                                                    <div class="product-button-group hidden-xs hidden-sm">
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

                                            <div class="product-button-group hidden-md hidden-lg">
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

                                    <div class="col-xs-6 col-sm-6 col-md-6 product-item">
                                        <div class="pd-bd product-inner v2">
                                            <div class="flex align-center">
                                                <div class="product-img">
                                                    <a href="#"><img src="img/product/phone5.jpg" alt="" class="img-reponsive"></a>
                                                </div>
                                                <div class="product-info">
                                                    <div class="color-group">
                                                    </div>
                                                    <div class="element-list element-list-left">
                                                    </div>
                                                    <div class="element-list element-list-middle">
                                                        <p class="product-cate">Audio Speakers</p>
                                                        <h3 class="product-title"><a href="#">Harman Kardon Onyx Studio </a></h3>
                                                        <div class="product-bottom v2">
                                                            <div class="product-price"><span>$1,215.00</span></div>
                                                            <div class="product-bottom-element flex">
                                                                <a href="#" class="btn-icon btn-view">
                                                                    <span class="icon-bg icon-view"></span>
                                                                </a>
                                                                <div class="color-group">
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>    
                                                    </div>         
                                                    <div class="product-button-group hidden-xs hidden-sm">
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

                                            <div class="product-button-group hidden-md hidden-lg">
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

                                    <div class="col-xs-6 col-sm-6 col-md-6 product-item">
                                        <div class="pd-bd product-inner v2">
                                            <div class="flex align-center">
                                                <div class="product-img">
                                                    <a href="#"><img src="img/product/logitech.jpg" alt="" class="img-reponsive"></a>
                                                </div>
                                                <div class="product-info">
                                                    <div class="color-group">
                                                    </div>
                                                    <div class="element-list element-list-left">
                                                    </div>
                                                    <div class="element-list element-list-middle">
                                                        <p class="product-cate">Audio Speakers</p>
                                                        <h3 class="product-title"><a href="#">Harman Kardon Onyx Studio </a></h3>
                                                        <div class="product-bottom v2">
                                                            <div class="product-price"><span>$1,215.00</span></div>
                                                            <div class="product-bottom-element flex">
                                                                <a href="#" class="btn-icon btn-view">
                                                                    <span class="icon-bg icon-view"></span>
                                                                </a>
                                                                <div class="color-group">
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>    
                                                    </div>         
                                                    <div class="product-button-group hidden-xs hidden-sm">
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

                                            <div class="product-button-group hidden-md hidden-lg">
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
                </div>
            </div>
        </div>
        <div class="e-category">
            <div class="container container-240">
                <div class="row">
                    <div class="col-xs-12 col-sm-4 col-md-4">
                        <h1 class="cate-title">Featured Products</h1>
                        <div class="cate-item">
                            <div class="product-img">
                                <a href="#"><img src="img/product/usb.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#">Epson Home Cinema 5040UB </a></h3>
                                <div class="product-price v2"><span>$780.00</span></div>
                            </div>
                        </div>

                        <div class="cate-item">
                            <div class="product-img">
                                <a href="#"><img src="img/product/macbook.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#">Epson Home Cinema 5040UB </a></h3>
                                <div class="product-price v2"><span>$780.00</span></div>
                            </div>
                        </div>

                        <div class="cate-item">
                            <div class="product-img">
                                <a href="#"><img src="img/product/flycam.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#">Epson Home Cinema 5040UB </a></h3>
                                <div class="product-price v2"><span>$780.00</span></div>
                            </div>
                        </div>

                    </div>

                    <div class="col-xs-12 col-sm-4 col-md-4">
                        <h1 class="cate-title">Top Rated Products</h1>
                        <div class="cate-item">
                            <div class="product-img">
                                <a href="#"><img src="img/product/samsung.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#">Epson Home Cinema 5040UB </a></h3>
                                <div class="product-price v2"><span>$780.00</span></div>
                            </div>
                        </div>

                        <div class="cate-item">
                            <div class="product-img">
                                <a href="#"><img src="img/product/headphone2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#">Epson Home Cinema 5040UB </a></h3>
                                <div class="product-price v2"><span>$780.00</span></div>
                            </div>
                        </div>

                        <div class="cate-item">
                            <div class="product-img">
                                <a href="#"><img src="img/product/anker.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#">Epson Home Cinema 5040UB </a></h3>
                                <div class="product-price v2"><span>$780.00</span></div>
                            </div>
                        </div>
                        
                    </div>

                    <div class="col-xs-12 col-sm-4 col-md-4">
                        <h1 class="cate-title">Top Selling Products</h1>
                        <div class="cate-item">
                            <div class="product-img">
                                <a href="#"><img src="img/product/headphone.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#">Epson Home Cinema 5040UB </a></h3>
                                <div class="product-price v2"><span>$780.00</span></div>
                            </div>
                        </div>

                        <div class="cate-item">
                            <div class="product-img">
                                <a href="#"><img src="img/product/samsung2.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#">Epson Home Cinema 5040UB </a></h3>
                                <div class="product-price v2"><span>$780.00</span></div>
                            </div>
                        </div>

                        <div class="cate-item">
                            <div class="product-img">
                                <a href="#"><img src="img/product/sound.jpg" alt="" class="img-reponsive"></a>
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#">Epson Home Cinema 5040UB </a></h3>
                                <div class="product-price v2"><span>$780.00</span></div>
                            </div>
                        </div>
                        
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
</body>

</html>