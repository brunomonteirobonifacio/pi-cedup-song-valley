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
    <link rel="stylesheet" href="css/meu-style.css">
</head>
<body>
    <!-- push menu-->
    <?php
    include "php/lib.php";
    include "php/conexao.php";
    session_start();
    
    if (!isset($_SESSION['id_usuario'])) {
        header("location: login_cadastro.php");
        exit();
    }

    $idUsuario = $_SESSION['id_usuario'];

    $sql = "SELECT nome_usuario, email_usuario, data_nasc, cpf_usuario, cod_endereco FROM usuario WHERE id_usuario = $idUsuario";
    $resultUsuario = mysqli_fetch_assoc(mysqli_query($conexao, $sql));  

    if ($resultUsuario['cod_endereco'] != null) {
        $sql = "SELECT * FROM endereco WHERE id_endereco = " . $resultUsuario['cod_endereco'];
        $endereco = mysqli_fetch_assoc(mysqli_query($conexao, $sql));
    }

    if (isset($endereco)) {
        $sql = "SELECT nome_pt_pais FROM pais WHERE id_pais = " . $endereco['cod_pais'];
        $pais = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_pt_pais'];
    }

    if (isset($_SESSION['alteracao_bem_sucedida']) && $_SESSION['alteracao_bem_sucedida']) {
        echo '<script>alert("Sua senha foi alterada com sucesso")</script>';
        unset($_SESSION['alteracao_bem_sucedida']);
    }
    ?>
    
    <div class="wrappage">
        <div class="quickview-wrapper open" id="excluir_endereco_modal" style="display: none">
            <div class="quick-modal show">
                <div id="quickview-content">
                    <a href="#" class="close-btn quickview-close"></a>
                    <div class="single-product-detail">
                        <div class="row">
                            <h1 style="margin-top: 15px;">Excluir endereço</h1>
                            <hr>
                            <span style="margin-top: 15px;">Tem certeza que deseja excluir seu endereço?</span>
                        </div>
                        <div class="single-flex" style="margin-top: 15px;">
                            <div class="single-product-info product-info product-grid-v2 s-50"><br>
                                <div class="single-product-button-group" style="display: flex; justify-content: space-around">
                                    <a href="#" id="voltarExclusao" class="btn-voltar-exclusao e-btn cart-qtt" style="display: flex; justify-content: center;">Voltar</a>
                                    <a href="php/excluir_endereco.php" class="e-btn cart-qtt btn-excluir" style="display: flex; justify-content: center">Excluir</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- desativar conta -->
        <div class="quickview-wrapper open" id="desativar_conta_modal" style="display: none">
            <div class="conta quick-modal show">
                <div id="quickview-content">
                    <a href="#" class="close-btn quickview-close"></a>
                    <div class="single-product-detail">
                        <div class="row">
                            <h1 style="margin-top: 15px;">Desativar conta</h1>
                            <hr>
                            <span style="margin-top: 15px;">Tem certeza que deseja desativar sua conta? Não será mais possível fazer login com estas informações de cadastro</span>
                        </div>
                        <div class="single-flex" style="margin-top: 15px;">
                            <div class="single-product-info product-info product-grid-v2 s-50"><br>
                                <div class="single-product-button-group" style="display: flex; justify-content: space-around">
                                    <a href="#" id="voltarDesativacao" class="btn-voltar-exclusao e-btn cart-qtt" style="display: flex; justify-content: center;">Voltar</a>
                                    <a href="php/desativar_conta.php" class="e-btn cart-qtt btn-excluir" style="display: flex; justify-content: center">Desativar conta</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php 
    if (isset($endereco)) {
        ?>
        <!-- overlay alterar endereço -->
        <div class="quickview-wrapper open" id="endereco_modal" style="display: none;">
            <div class="quick-modal add-alter-endereco show">
                <div id="quickview-content">
                    <a href="#" class="close-btn quickview-close"></a>
                    <div class="single-product-detail">
                        <form action="php/alterar_endereco.php" method="POST">
                            <div class="row">
                                <h1 style="margin-left: 0.7vw">Alterar endereço</h1>
                                <hr>
                                <div class="col-md-6 col-sm-6">
                                    <label>Nome do endereço <span class="f-red">*</span></label>
                                    <input type="text" id="nome_end" class="form-control bdr" name="nome_end" value="<?php echo $endereco['nome_endereco'] ?>" required>
                                    <label>País <span class="f-red">*</span></label>
                                    <select id="pais_end" class="form-control bdr" name="pais_end" required>
                                        <option value="1">Brasil</option>
                                    </select>
                                    <label>Estado <span class="f-red">*</span></label>
                                    <select id="estado_end" class="form-control bdr" name="estado_end" required>
                                        <?php
                                        $sql = "SELECT id_estado, nome_estado FROM estado";
                                        $pesquisa = mysqli_query($conexao, $sql);

                                        while ($result = mysqli_fetch_assoc($pesquisa)) {
                                            if ($result['id_estado'] == $endereco['cod_estado']) {
                                                ?>
                                                <option selected value="<?php echo $result['id_estado'] ?>"><?php echo $result['nome_estado'] ?></option>
                                                <?php
                                            } else {
                                                ?>
                                                <option value="<?php echo $result['id_estado'] ?>"><?php echo $result['nome_estado'] ?></option>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </select>
                                    <label>Cidade <span class="f-red">*</span></label>
                                    <select id="cidade_end" class="form-control bdr" name="cidade_end" required>
                                        <?php
                                        $sql = "SELECT id_cidade, nome_cidade FROM cidade";
                                        $pesquisa = mysqli_query($conexao, $sql);
                                    
                                        while ($result = mysqli_fetch_assoc($pesquisa)) {
                                            if ($result['id_cidade'] == $endereco['cod_cidade']) {
                                                echo '<option selected value="' . $result['id_cidade'] . '">' . $result['nome_cidade'] . '</option>';
                                            } else {
                                                echo '<option value="' . $result['id_cidade'] . '">' . $result['nome_cidade'] . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                    <label>Bairro <span class="f-red">*</span></label>
                                    <select id="bairro_end" class="form-control bdr" name="bairro_end" required>
                                        <?php
                                        $sql = "SELECT id_bairro, nome_bairro FROM bairro";
                                        $pesquisa = mysqli_query($conexao, $sql);
                                    
                                        while ($result = mysqli_fetch_assoc($pesquisa)) {
                                            if ($result['id_bairro'] == $endereco['cod_bairro']) {
                                                echo '<option selected value="' . $result['id_bairro'] . '">' . $result['nome_bairro'] . '</option>';
                                            } else {
                                                echo '<option value="' . $result['id_bairro'] . '">' . $result['nome_bairro'] . '</option>';
                                            }
                                        }
                                        ?>
                                        <option value="outro">Outro (especificar)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div id="div_especif_bairro" hidden>
                                        <label>Especificar bairro (necessário selecionar cidade correspondednte) <span class="f-red">*</span></label>
                                        <input type="text" id="especif_bairro" class="form-control bdr" name="especif_bairro_end">
                                    </div>
                                    <label>Logradouro <span class="f-red">*</span></label>
                                    <select id="logradouro_end" class="form-control bdr" name="logradouro_end" required>
                                        <?php
                                        $sql = "SELECT id_logradouro, nome_logradouro FROM logradouro";
                                        $pesquisa = mysqli_query($conexao, $sql);

                                        while ($result = mysqli_fetch_assoc($pesquisa)) {
                                            if ($result['id_logradouro'] == $endereco['cod_logradouro']) {
                                                echo '<option selected value="' . $result['id_logradouro'] . '">' . $result['nome_logradouro'] . '</option>';
                                            } else {
                                                echo '<option value="' . $result['id_logradouro'] . '">' . $result['nome_logradouro'] . '</option>';
                                            }
                                        }
                                        ?>
                                        <option value="outro">Outro (especificar)</option>
                                    </select>
                                    <div id="div_especif_logradouro" hidden>
                                        <label>Especificar logradouro (necessário selecionar bairro correspondednte) <span class="f-red">*</span></label>
                                        <input type="text" id="especif_logradouro" class="form-control bdr" name="especif_logradouro_end">
                                    </div>
                                    <label>CEP <span class="f-red">*</span></label>
                                    <input type="text" id="cep" class="form-control bdr" name="cep_end" oninput="formataCEP(this)" value="<?php echo $endereco['cep_endereco'] ?>" required>
                                    <label>Complemento <span class="f-red">*</span></label>
                                    <input type="text" id="complemento" class="form-control bdr" name="complemento_end" value="<?php echo $endereco['complemento_endereco'] ?>" required>
                                </div>
                            </div>
                            <div class="single-flex" style="margin-top: 15px;">
                                <div class="single-product-info product-info product-grid-v2 s-50">
                                    <div class="single-product-button-group">
                                        <button type="submit" class=" e-btn cart-qtt btn-gradient" style="display: flex; justify-content: center">Alterar endereço</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php

    } else {
        ?>
        <!-- overlay adicionar endereço -->
        <div class="quickview-wrapper open" id="endereco_modal" style="display: none;">
            <div class="quick-modal add-alter-endereco show">
                <div id="quickview-content">
                    <a href="#" class="close-btn quickview-close"></a>
                    <div class="single-product-detail">
                        <form action="php/adicionar_endereco.php" method="POST">
                            <div class="row">
                                <h1 style="margin-left: 0.7vw">Adicionar endereço</h1>
                                <hr>
                                <div class="col-md-6 col-sm-6">
                                    <label>Nome do endereço <span class="f-red">*</span></label>
                                    <input type="text" id="nome_end" class="form-control bdr" name="nome_end">
                                    <label>País <span class="f-red">*</span></label>
                                    <select id="pais_end" class="form-control bdr" name="pais_end" required>
                                        <option value="1">Brasil</option>
                                    </select>
                                    <label>Estado <span class="f-red">*</span></label>
                                    <select id="estado_end" class="form-control bdr" name="estado_end" required>
                                        <?php
                                        $sql = "SELECT id_estado, nome_estado FROM estado";
                                        $pesquisa = mysqli_query($conexao, $sql);

                                        while ($result = mysqli_fetch_assoc($pesquisa)) {
                                            ?>
                                            <option value="<?php echo $result['id_estado'] ?>"><?php echo $result['nome_estado'] ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                    <label>Cidade <span class="f-red">*</span></label>
                                    <select id="cidade_end" class="form-control bdr" name="cidade_end" required>
                                        <?php
                                        $sql = "SELECT id_cidade, nome_cidade FROM cidade";
                                        $pesquisa = mysqli_query($conexao, $sql);
                                    
                                        while ($result = mysqli_fetch_assoc($pesquisa)) {
                                            echo '<option value="' . $result['id_cidade'] . '">' . $result['nome_cidade'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <label>Bairro <span class="f-red">*</span></label>
                                    <select id="bairro_end" class="form-control bdr" name="bairro_end" required>
                                        <?php
                                        $sql = "SELECT id_bairro, nome_bairro FROM bairro";
                                        $pesquisa = mysqli_query($conexao, $sql);
                                    
                                        while ($result = mysqli_fetch_assoc($pesquisa)) {
                                            echo '<option value="' . $result['id_bairro'] . '">' . $result['nome_bairro'] . '</option>';
                                        }
                                        ?>
                                        <option value="outro">Outro (especificar)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div id="div_especif_bairro" hidden>
                                        <label>Especificar bairro (necessário selecionar cidade correspondednte) <span class="f-red">*</span></label>
                                        <input type="text" id="especif_bairro" class="form-control bdr" name="especif_bairro_end">
                                    </div>
                                    <label>Logradouro <span class="f-red">*</span></label>
                                    <select id="logradouro_end" class="form-control bdr" name="logradouro_end" required>
                                        <?php
                                        $sql = "SELECT id_logradouro, nome_logradouro FROM logradouro";
                                        $pesquisa = mysqli_query($conexao, $sql);

                                        while ($result = mysqli_fetch_assoc($pesquisa)) {
                                            echo '<option value="' . $result['id_logradouro'] . '">' . $result['nome_logradouro'] . '</option>';
                                        }
                                        ?>
                                        <option value="outro">Outro (especificar)</option>
                                    </select>
                                    <div id="div_especif_logradouro" hidden>
                                        <label>Especificar logradouro (necessário selecionar bairro correspondednte) <span class="f-red">*</span></label>
                                        <input type="text" id="especif_logradouro" class="form-control bdr" name="especif_logradouro_end">
                                    </div>
                                    <label>CEP <span class="f-red">*</span></label>
                                    <input type="text" id="cep" class="form-control bdr" name="cep_end" oninput="formataCEP(this)" required>
                                    <label>Complemento <span class="f-red">*</span></label>
                                    <input type="text" id="complemento" class="form-control bdr" name="complemento_end" required>
                                </div>
                            </div>
                            <div class="single-flex" style="margin-top: 15px;">
                                <div class="single-product-info product-info product-grid-v2 s-50">
                                    <div class="single-product-button-group">
                                        <button type="submit" class=" e-btn cart-qtt btn-gradient" style="display: flex; justify-content: center">Adicionar endereço</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    ?>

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
        <div class="container container-240">
            
            <div class="myaccount">
                <ul class="breadcrumb v3">
                    <li><a href="#">Home</a></li>
                    <li class="active">Minha conta</li>
                </ul>
                <div class="row flex pd">
                <div class="account-element bd-7">
                        <div class="cmt-title text-center abs">
                            <h1 class="page-title" style="padding: 0px 30px">Informações da conta</h1>
                        </div>
                        <div class="page-content">
                            <form class="login-form" method="POST" action="php/alterar_usuario.php"> 
                                  <div class="form-group">
                                        <label>Nome <span class="f-red"></span></label>
                                        <input type="text" id="name2" class="form-control bdr alterar" name="nome_cad" value="<?php echo $resultUsuario['nome_usuario'] ?>" disabled>
                                        <label>Endereço de Email <span class="f-red"></span></label>
                                        <input type="email" id="email2" class="form-control bdr alterar" name="email_cad" value="<?php echo $resultUsuario['email_usuario'] ?>" disabled>
                                        <label>CPF <span class="f-red"></span></label>
                                        <input type="text" id="cpf2" class="form-control bdr alterar" name="cpf_cad" oninput='formataCPF(document.getElementById("cpf2"))' value="<?php echo $resultUsuario['cpf_usuario'] ?>" disabled>
                                        <label>Data de Nascimento <span class="f-red"></span></label>
                                        <input type="date" id="birth_date2" class="form-control bdr alterar" name="data_nasc_cad" value="<?php echo $resultUsuario['data_nasc'] ?>" disabled>
                                        <br><p>
                                            <label>Endereço <span class="f-red"></span></label>
                                        </p>
                                        <?php
                                        if (!isset($endereco)) {
                                            ?>
                                            <input type="text" id="end_nao_cadastrado" class="form-control bdr" name="end_nao_cadastrado" value="Endereço não cadastrado" disabled>
                                            <?php
                                        } else {
                                            $sql = "SELECT nome_pt_pais FROM pais WHERE id_pais = " . $endereco['cod_pais'];
                                            $pais = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_pt_pais'];

                                            $sql = "SELECT nome_estado FROM estado WHERE id_estado = " . $endereco['cod_estado'];
                                            $estado = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_estado'];

                                            $sql = "SELECT nome_cidade FROM cidade WHERE id_cidade = " . $endereco['cod_cidade'];
                                            $cidade = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_cidade'];
                                            
                                            $sql = "SELECT nome_bairro FROM bairro WHERE id_bairro = " . $endereco['cod_bairro'];
                                            $bairro = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_bairro'];
                                            
                                            $sql = "SELECT nome_logradouro FROM logradouro WHERE id_logradouro = " . $endereco['cod_logradouro'];
                                            $logradouro = mysqli_fetch_assoc(mysqli_query($conexao, $sql))['nome_logradouro'];

                                            ?>
                                            <label><?php echo $endereco['nome_endereco'] ?> <span class="f-red"></span></label>
                                            <textarea style="resize: none" name="endereco" id="endereco" class="form-control form-note" cols="30" rows="3" disabled>CEP <?php echo $endereco['cep_endereco'] ?> - <?php echo $estado ?> - <?php echo $cidade ?> - <?php echo $bairro ?> - <?php echo $logradouro ?> - Complemento <?php echo $endereco['complemento_endereco'] ?></textarea>
                                            <?php
                                        }
                                        ?>

                                        <br><br>
                                        
                                    </div>
                                    <div class="flex lr">
                                        <button type="submit" class="alterar btn btn-submit btn-gradient" style="display: none"> Atualizar dados</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-md-4">
                                <div class="cart-total bd-7">
                                    <div class="cmt-title text-center abs">
                                        <h1 class="page-title v1">Opções da conta</h1>
                                    </div>
                                    <div class="table-responsive">
                                        <div class="co-pd">
                                            <ul class="co-pd-list">
                                                <li>
                                                    <a href="visualizar_meus_produtos.php">Visualizar meus produtos</a>
                                                </li>
                                                <hr>
                                                <li>
                                                    <a id="alterarDados" style="cursor: pointer">Alterar dados</a>
                                                </li>
                                                <hr>
                                                <li>
                                                <?php
                                                if (!isset($endereco)) {
                                                    ?>
                                                    <a id="adicionarEndereco" style="cursor: pointer">Adicionar endereço</a>
                                                    <?php
                                                } else {
                                                    ?>
                                                    <div style="display: flex; justify-content: space-between">
                                                        <a id="adicionarEndereco" style="cursor: pointer">Alterar endereço</a>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                                <hr>
                                                <li>
                                                    <a href="alterar_senha.php" style="cursor: pointer">Alterar senha</a> <br>
                                                </li>
                                                <hr>
                                                <li>
                                                    <a href="php/logout.php" style="cursor: pointer">Sair da conta</a> <br>
                                                </li>
                                                <hr>
                                                </li>
                                                <li style="margin-bottom: 15px">
                                                    <a id="desativarConta" class="texto-grave" style="cursor: pointer">Desativar conta</a> <br>
                                                </li>
                                            </ul>
                                            </div>
                                        </div>
                                    </ul>
                                </div>
                            </div>
                    <!--
                    <div class="account-element bd-7 e-left">
                        <div class="cmt-title text-center abs">
                            <h1 class="page-title v1">Login</h1>
                        </div>
                        <div class="page-content">
                            <p>Faça login para ter acesso a todas as funcionalidades</p>
                            <form class="login-form" method="post" action="php/logar_usuario.php"> 
                                    <div class="form-group">
                                        <label>Endereço de Email <span class="f-red">*</span></label>
                                        <input type="email" id="email" class="form-control bdr" name="email_login" value="">
                                        <label>Senha <span class="f-red">*</span></label>
                                        <input type="password" id="password" class="form-control bdr" name="senha_login" value="">
                                    </div>
                                  <div class="flex lr">
                                      <button type="submit" class="btn btn-submit btn-gradient">
                                          Login
                                      </button>
                                        <div class="checkbox checkbox-default">       
                                            <input id="remember" type="checkbox" value="yes" class="">
                                            <label for="remember"><span class="chk-span" tabindex="2"></span>Lembrar de mim</label>      
                                      </div>
                                  </div>
                            </form>
                            <a href="#" class="btn-lostpwd spc">Esqueceu sua senha?</a>
                        </div>
                    </div>-->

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
    
    <script src="js/bootstrap.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/slick.min.js"></script>
    <script src="js/jquery.js"></script>
    
    <script src="js/main.js"></script>
    <script src="js/script.js"></script>
    <!--
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>-->
</body>

</html>