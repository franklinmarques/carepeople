<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once('header.php');

//require 'phpmailer/src/Exception.php';
//require 'phpmailer/src/PHPMailer.php';
//require 'phpmailer/src/SMTP.php';

?>

<?php
// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute(array(1));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $banner = $row['banner'];
    $status = $row['status'];
}

// If a page is not active, redirect the user while direct URL press
if ($status == 'Inactive') {
    header('location: ' . BASE_URL);
    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_service ORDER BY name");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$buscaTipos = array_column($result, 'name', 'name');


$statement = $pdo->prepare("SELECT DISTINCT(name) FROM tbl_products ORDER BY name");
$statement->execute();
$companyProductsResult = $statement->fetchAll(PDO::FETCH_ASSOC);
$buscaProdutos = array_column($companyProductsResult, 'name');


?>

<style>

    .how_to_it_works_title {
        /*font-family: "Times New Roman";*/
        /*font-style: italic;*/
        font-weight: bold;
        /*font-size: 1.7rem !important;*/
        color: <?php echo '#' . $color_front_end; ?>;
    }

    .contact-area .card {
        border-width: 0;
        background-color: transparent;
    }

    #como_funciona_passos h5,
    #como_funciona_passos p,
    #como_funciona_passos ul li {
        font-weight: bold;
    }

    #como_funciona_passos ul li {
        font-size: 14px;
    }

    #busca_oportunidades label {
        margin-bottom: 0;
        color: <?php echo '#' . $color_front_end; ?>;
    }


    @media only screen and (min-width: 768px) {
        #busca_oportunidades .input-group-sm > .custom-select,
        #busca_oportunidades .input-group-sm > .form-control:not(textarea) {
            height: calc(2em + .5rem + 2px);
        }

        #busca_oportunidades .input-group-sm > .custom-select,
        #busca_oportunidades .input-group-sm > .form-control,
        #busca_oportunidades .input-group-sm > .input-group-append > .btn,
        #busca_oportunidades .input-group-sm > .input-group-append > .input-group-text,
        #busca_oportunidades .input-group-sm > .input-group-prepend > .btn,
        #busca_oportunidades .input-group-sm > .input-group-prepend > .input-group-text {
            padding: .25rem .5rem;
            font-size: .975rem;
            line-height: 2;
            /*border-radius: .2rem;*/
        }

        #busca_oportunidades .btn-group-sm > .btn,
        #busca_oportunidades .btn-sm {
            padding: .25rem .5rem;
            font-size: .975rem;
            line-height: 2;
            border-radius: .2rem;
        }

        .slider-area .container {
            max-width: 50%;
        }

        #how_to_hire_or_buy {
            font-size: 2rem !important;
        }
    }

    @media only screen and (max-width: 767px) {
        .banner-text h1 {
            font-size: 20px;
        }

        .searchbox {
            margin-top: 20px;
        }

        h4.text-info {
            font-size: 1rem !important;
        }

        #how_to_hire_or_buy {
            font-size: 1.7rem !important;
        }

        #busca_oportunidades input::-ms-input-placeholder,
        #busca_oportunidades input::-webkit-input-placeholder,
        #busca_oportunidades input::-moz-placeholder
        {
            font-size: 10px;
        }

        #busca_oportunidades input::placeholder,
        #busca_oportunidades input::-ms-input-placeholder,
        #busca_oportunidades input::-ms-input-placeholder,
        #busca_oportunidades select::placeholder,
        #busca_oportunidades select::-ms-input-placeholder,
        #busca_oportunidades select::-ms-input-placeholder {
            font-size: 0.6rem !important;
        }

        #busca_oportunidades label {
            margin-bottom: 0;
            color: #fff !important;
            font-size: .8rem;
        }
    }

    #busca_oportunidades .input-group-text,
    #busca_oportunidades .form-control {
        color: <?= '#' . $color_front_end ?>;
    }

    .slider-area .container .btn {
        border-radius: 10px !important;
        font-weight: bold;
    }

    .slider-area .container input,
    .slider-area .container select {
        border-top-right-radius: 10px !important;
        border-bottom-right-radius: 10px !important;
        font-weight: bold;
    }

    .slider-area .container span {
        border-top-left-radius: 10px !important;
        border-bottom-left-radius: 10px !important;
        width: 32px;
    }

    .slider-area .container .btn-primary {
        color: #fff;
        background-color: <?php echo '#' . $color_front_end; ?>;
        border-color: <?php echo '#' . $color_front_end; ?>;
    }

    .slider-area .container .btn-outline-primary {
        color: <?php echo '#' . $color_front_end; ?>;
        background-color: #fff;
        border-color: <?php echo '#' . $color_front_end; ?>;
    }

    .nav-tabs {
        border-bottom: 1px solid<?= '#' . $color_front_end ?>;
    }

    .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
        border-color: <?= '#' . $color_front_end ?> <?= '#' . $color_front_end ?> #fff;
    }

    .btn-primary {
        color: #fff !important;
        background-color: <?= '#' . $color_front_end ?> !important;
        border-color: <?= '#' . $color_front_end ?> !important;
    }

    .btn_inactive.btn-primary:not([disabled]):not(.disabled).active,
    .btn_inactive.btn-primary:not([disabled]):not(.disabled):active,
    .btn_inactive.btn-primary:not([disabled]):not(.disabled).hover,
    .btn_inactive.btn-primary:not([disabled]):not(.disabled):hover {
        color: #fff !important;
        background-color: <?= '#' . $color_front_end ?> !important;
        border-color: <?= '#' . $color_front_end ?> !important;
    }

    .btn_inactive.active,
    .btn_inactive:focus,
    .btn_inactive:hover,
    .btn_inactive.focus,
    .btn_inactive.hover,
    .btn_inactive.visited {
        text-decoration: none !important;
        box-shadow: unset !important;
        outline: 0 !important;
        cursor: default;
    }

</style>

<hr style="margin-top: 0; border: 1px solid <?= '#' . $color_front_end ?>">

<!--<div class="banner-slider">
    <div class="bannder-table">
        <div class="banner-text">
            <h3 style="font-weight: bold; color: <? /*= '#' . $color_front_end */ ?>;">Veja como é simples e rápido contratar
                profissionais ou adquirir produtos/serviços</h3>

            <br>

            <div class="slider-area">
                <div class="container">
                    <form id="busca_oportunidades" action="<?php /*echo BASE_URL . 'contratar-cuidador.php'; */ ?>"
                          method="get">
                        <div class="row justify-content-md-center mt-0 searchbox">
                            <div class="col text-center">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="search_professional" name="category"
                                           class="custom-control-input" checked>
                                    <label class="custom-control-label" for="search_professional">Profissionais</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="search_product_service" name="category"
                                           class="custom-control-input">
                                    <label class="custom-control-label"
                                           for="search_product_service">Produtos/Serviços</label>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center searchbox">
                            <div class="col text-left">
                                <div id="select_profissional">
                                    <div class="input-group input-group-sm input-group-lg">
                                        <div class="input-group-prepend">
                                    <span class="input-group-text bg-white">
                                        <i class="fa fa-user"></i>
                                    </span>
                                        </div>
                                        <select name="kw" id="kw" class="form-control">
                                            <option value="" selected>Selecione profissional...
                                            </option>
                                            <?php /*foreach ($buscaTipos as $buscaTipo): */ ?>
                                                <option value="<? /*= $buscaTipo */ ?>"><? /*= $buscaTipo */ ?></option>
                                            <?php /*endforeach; */ ?>
                                        </select>
                                    </div>
                                </div>
                                <div id="select_produto_servico" style="display: none;">
                                    <div class="input-group input-group-sm input-group-lg">
                                        <div class="input-group-prepend">
                                    <span class="input-group-text bg-white">
                                        <i class="fa fa-briefcase"></i>
                                    </span>
                                        </div>
                                        <select name="pd" id="pd" class="form-control">
                                            <option value="" <? /*= strlen($kw) == 0 ? 'selected' : '' */ ?>>Selecione
                                                produto/serviço...
                                            </option>
                                            <?php /*foreach ($buscaProdutos as $buscaProduto): */ ?>
                                                <option value="<? /*= $buscaProduto */ ?>" <? /*= $buscaProduto === $kw ? 'selected' : '' */ ?>><? /*= $buscaProduto */ ?></option>
                                            <?php /*endforeach; */ ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto pl-0 align-self-end">
                                <button type="button" class="btn btn-sm btn-lg btn-outline-primary"
                                        onclick="procurar_oportunidades();">Encontrar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>-->

<div class="contact-area">
    <div class="container text-center">
        <h3 class="how_to_it_works_title">O que é CarePeople?</h3>
        <h4 class="text-info" style="font-weight: bold;">Carepeople é uma central de profissionais e empresas da área de
            cuidados pessoais e saúde!</h4>
        <br>
        <h3 class="how_to_it_works_title">O que Fazemos?</h3>
        <h4 class="text-info" style="font-weight: bold;">Agrupamos em um só local e aproximamos quem quer contratar de quem 
        quer ser contratado, quem quer vender de quem quer comprar, de uma forma simples e rápida.</h4>

        <div class="card center-block" style="color: <?= '#' . ($color_front_end ?? 000) ?>">
            <!--<h5 class="text-center text-danger" style="font-weight: bold; margin-bottom: 2rem;"> Nosso objetivo é
                aproximar compradores ou contratantes de profissionais e vendedores!</h5>
            <h4 id="how_to_hire_or_buy" class="text-center text-danger" style="font-weight: bold;">Veja
                abaixo como contratar ou comprar utilizando a CarePeople</h4>-->

            <!--<ul class="nav nav-tabs nav-justified my-4" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="professional-tab" data-toggle="tab" href="#professional" role="tab"
                       aria-controls="home" aria-selected="true"><h5><strong>Passos para contratar um cuidador</strong>
                        </h5></a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="company-tab" data-toggle="tab" href="#company" role="tab"
                       aria-controls="company" aria-selected="false"><h5><strong>Passos para comprar um produto ou
                                serviço</strong></h5></a>
                </li>
            </ul>-->

            <!--            <div class="tab-content" id="myTabContent">-->
            <hr style="border: 1px solid <?= '#' . ($color_front_end ?? 000) ?>;">
            <!-- <h4 id="how_to_hire_or_buy" class="text-center" style="font-weight: bold;">Passos para utilizar a CarePeople</h4> -->

            <img src="assets/uploads/Passos.jpg" alt="Passos" title="Passos para utilizar a CarePeople">
            <div class="row mt-2">
                <div class="col-12 col-sm-3 mt-2 mb-3">
                    <!-- <h4 style="font-weight: bold">Passo 1</h4> -->
                    <div class="card">
                        <?php if (isset($_SESSION['user'])): ?>
                            <button type="button" class="btn btn-primary btn-block font-weight-bold btn_inactive">Crie
                                uma conta gratuita
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-primary btn-block font-weight-bold"
                                    data-dismiss="modal" data-toggle="modal" data-target="#modal_register">Crie uma
                                conta gratuita
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-12 col-sm-3 mt-2 mb-3">
                    <!-- <h4 style="font-weight: bold">Passo 2</h4> -->
                    <div class="card">
                        <?php if (isset($_SESSION['user'])): ?>
                            <button type="button" class="btn btn-primary btn-block font-weight-bold btn_inactive">Faça
                                login
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-primary btn-block font-weight-bold"
                                    data-dismiss="modal" data-toggle="modal" data-target="#modal_login">Faça login
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-12 col-sm-6 mt-2 mb-3">
                    <!-- <h4 style="font-weight: bold">Passo 3</h4> -->
                    <div class="card">
                        <?php if (isset($_SESSION['user'])): ?>
                            <button type="button" class="btn btn-primary btn-block font-weight-bold btn_inactive">Selecione 
                                o que deseja (contratar, comprar, divulgar)
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn btn-primary btn-block font-weight-bold"
                                    data-dismiss="modal" data-toggle="modal" data-target="#modal_login">Selecione o que deseja (contratar, comprar, divulgar)
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!--<div class="tab-pane fade show active" id="professional" role="tabpanel"
                 aria-labelledby="professional-tab">

                <div id="como_funciona_passos">
                    <div class="card">
                        <div class="card-body px-0">
                            <h5 class="card-title">Passo 1: Crie uma conta na CarePeople</h5>
                            <p class="card-text">Criar uma conta na CarePeople é muito simples e rápido: basta
                                clicar no link <a
                                        href="javascript::void(0);" data-toggle="modal"
                                        data-target="#modal_register">
                                    "<u style="font-weight: bold;" class="text-primary">Cadastrar grátis</u>"
                                </a> no canto superior direito da tela e preencher os dados solicitados.
                            </p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body px-0">
                            <h5 class="card-title">Passo 2: Faça login na plataforma utilizando o usuário e senha
                                criados!</h5>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body px-0">
                            <h5 class="card-title">Passo 3: Como contratar um profissional ou comprar um
                                produto?</h5>
                            <?php /*if (isset($_SESSION['user'])): */ ?>
                            <p class="card-text">Para encontrar profissionais ou produtos utilize o item <a
                                        href="<?php /*echo BASE_URL; */ ?>contratar-cuidador.php">"<u
                                            style="font-weight: bold;" class="text-primary">Quero contratar/comprar</u>"</a>.
                                <?php /*else: */ ?>
                            <p class="card-text">Para encontrar profissionais ou produtos utilize o item <a role="link"
                                                                                                            style="cursor: pointer;"
                                                                                                            data-toggle="modal"
                                                                                                            data-target="#modal_unauthorized">"<u
                                            style="font-weight: bold;" class="text-primary">Quero contratar/comprar</u>"</a>.
                                <?php /*endif; */ ?>
                            </p>
                            <ul style="list-style: circle; margin-left: 12px;">
                                <li>Selecione uma das opções "Contratar profissionais" ou "Comprar produtos" e;</li>
                                <li>Selecione o tipo de profissional ou produto desejado;</li>
                                <li>Selecione o estado e cidade desejada e acione o botão "Procurar".</li>
                            </ul>
                            <br>
                            <p>
                                Após acionar o botão "Procurar", a plataforma lhe apresentará os "Profissionais" ou
                                os "Fornecedores" disponíveis na cidade que você selecionou.
                            </p>
                            <p>
                                Você pode acionar o botão "Ver Detalhes" das opções apresentadas,escolher a que mais
                                lhe agrada, entrar em contato e negociar diretamente.
                            </p>
                            <p>Viu como é fácil, simples e rápido encontrar ou profissional ou um fornecedor???</p>
                        </div>
                    </div>
                </div>

            </div>-->

            <!--<div class="tab-pane fade" id="company" role="tabpanel" aria-labelledby="company-tab">

            </div>-->

            <!--            </div>-->
        </div>

    </div>
</div>

<?php
require_once('scripts_js.php');
?>

<script>
    $('#search_professional').on('change', function () {
        $('#select_profissional').show();
        $('#select_produto_servico').hide();
        $('#busca_oportunidades').prop('action', '<?php echo BASE_URL . 'contratar-cuidador.php'; ?>');
    });

    $('#search_product_service').on('change', function () {
        $('#select_produto_servico').show();
        $('#select_profissional').hide();
        $('#busca_oportunidades').prop('action', '<?php echo BASE_URL . 'encontrar-produto-servico.php'; ?>');
    });
</script>

<?php
require_once('footer.php');
?>
