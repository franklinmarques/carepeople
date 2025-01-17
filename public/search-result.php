<?php require_once('header.php'); ?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$res = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($res as $row) {
    $search_title = $row['search_title'];
    $search_photo = $row['search_photo'];
    $affiliate_id = $row['affiliate_id'];
    $how_many_result_per_page = $row['how_many_result_per_page'];
    $default_location = $row['default_location'];
}

$kw = $_REQUEST['kw'] ?? '';
$st = $_REQUEST['st'] ?? '';
$ct = $_REQUEST['ct'] ?? '';
$lc = '';
$uf = '';
$stateName = $st;
if (!(isset($_REQUEST['uf']) and isset($_REQUEST['uf']))) {
    $statement = $pdo->prepare("SELECT zip_code FROM tbl_user WHERE id=?");
    $statement->execute([$_SESSION['user']['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);

    if (!empty($result['zip_code'])) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_URL, "viacep.com.br/ws/{$result['zip_code']}/json/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSLVERSION, 3);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
        $resultCh = json_decode(curl_exec($ch));
        curl_close($ch);

        $uf = $resultCh->uf ?? null;
        $lc = $resultCh->localidade ?? null;
    } else {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://ipinfo.io/' . ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0') . '/json');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
        $ipInfo = json_decode(curl_exec($ch));
        curl_close($ch);

        $statement = $pdo->prepare("SELECT a.city_name, b.state_code, b.state_name 
                                              FROM tbl_cities a
                                              INNER JOIN tbl_states b ON b.state_id = a.state_id
                                              WHERE a.city_name=? OR b.state_name=?");
        $statement->execute([$ipInfo->city ?? null, $ipInfo->region ?? null]);
        $resultCh = $statement->fetch(PDO::FETCH_ASSOC);

        $uf = $resultCh['state_code'] ?? '';
        $lc = $resultCh['city_name'] ?? '';
        $stateName = $resultCh['state_name'] ?? $st;
    }
}

$url = [
    'kw' => $kw,
    'st' => $st,
    'ct' => $ct,
//    'lc' => $lc,
];
$uri = http_build_query(array_filter($url));

$statement = $pdo->prepare('SELECT b.state_id, a.city_id
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      WHERE b.state_code=? OR a.city_name=?');
$statement->execute([$lc, $lc]);
$locationUser = $statement->fetch();
$stateId = $locationUser['state_id'] ?? null;
$cityId = $locationUser['city_id'] ?? null;

$statement = $pdo->prepare("SELECT a.* FROM tbl_advertisement a
                                     LEFT JOIN tbl_user b ON b.id = a.company_id
                                     WHERE a.adv_location LIKE 'Search Page%'
                                           AND (((a.state_id=? OR a.city_id=?) AND b.id IS NULL) OR (b.state_id=? OR b.city_id=?) OR b.name = 'CarePeople')
                                     ORDER BY RAND()");
$statement->execute([$stateId, $cityId, $stateId, $cityId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$advs = [];
foreach ($result as $k => $row) {
    $advs[$row['adv_location']][] = [
        'type' => $row['adv_type'],
        'photo' => $row['adv_photo'],
        'url' => $row['adv_url'],
        'adsense_code' => $row['adv_adsense_code'],
    ];
}
$adv_top = $advs['Search Page (Top of Page)'] ?? [];
$adv_bottom = $advs['Search Page (Bottom of Page)'] ?? [];
//$statement = $pdo->prepare("SELECT * FROM tbl_advertisement");
//$statement->execute();
//$res = $statement->fetchAll(PDO::FETCH_ASSOC);
//foreach ($res as $row) {
//    $adv_type[] = $row['adv_type'];
//    $adv_photo[] = $row['adv_photo'];
//    $adv_url[] = $row['adv_url'];
//    $adv_adsense_code[] = $row['adv_adsense_code'];
//}
?>

<?php require_once "Careerjet_API.php"; ?>

<?php
$api = new Careerjet_API('pt_BR');

//if (!isset($_REQUEST['kw']) || !isset($_REQUEST['lc']) || !isset($_REQUEST['ct']) || !isset($_REQUEST['cp'])) {
if (!isset($_REQUEST['kw']) || !isset($_REQUEST['st'])) {
    header('location: index.php');
    exit;
}

if (!isset($_REQUEST['p'])) {
    $page = 1;
    $_REQUEST['p'] = 1;
} else {
    $page = $_REQUEST['p'];
}

$kw = $_REQUEST['kw'] ?? null;
if (!empty($_REQUEST['kw']) == false) {
    $kw_value = '';
} else {
    $kw_value = strip_tags($_REQUEST['kw']);
}

if ($_REQUEST['ct'] == '') {
    $lc_value = $default_location;
} else {
    $lc_value = strip_tags($_REQUEST['ct']);
}

if (!empty($_REQUEST['ct']) == false) {
    $ct_value = 'none';
} else {
    $ct_value = '';
    if ($_REQUEST['ct'] == 'Permanent') {
        $ct_value = 'p';
    }
    if ($_REQUEST['ct'] == 'Contract') {
        $ct_value = 'c';
    }
    if ($_REQUEST['ct'] == 'Temporary') {
        $ct_value = 't';
    }
    if ($_REQUEST['ct'] == 'Training') {
        $ct_value = 'i';
    }
    if ($_REQUEST['ct'] == 'Voluntary') {
        $ct_value = 'v';
    }
}

if (!empty($_REQUEST['cp']) == false) {
    $cp_value = 'none';
} else {
    $cp_value = '';
    if ($_REQUEST['cp'] == 'Full Time') {
        $cp_value = 'f';
    }
    if ($_REQUEST['cp'] == 'Part Time') {
        $cp_value = 'p';
    }
}

$statement = $pdo->prepare("SELECT a.office AS title, 
                                             a.description_of_activities AS description, 
                                             CONCAT('job-view.php/?', '{$_SERVER['QUERY_STRING']}', '&id=', a.vacancy_id) AS url, 
                                             a.contractor_name AS company, 
                                             CONCAT_WS(' - ', d.city_name, c.state_code) AS locations, 
                                             FORMAT(a.salary, 2, 'de_DE') AS salary,
                                             a.publication_date AS date
                                      FROM tbl_job_vacancies a
                                      INNER JOIN tbl_user b ON b.id = a.company_id
                                      LEFT JOIN tbl_states c ON c.state_id = a.state_id
                                      LEFT JOIN tbl_cities d ON d.city_id = a.city_id
                                      WHERE (a.office = ? OR a.keywords LIKE ? OR CHAR_LENGTH('{$_REQUEST['kw']}') = 0)
                                            AND (c.state_code = ? OR CHAR_LENGTH('{$_REQUEST['st']}') = 0)
                                            AND (d.city_name = ? OR CHAR_LENGTH('{$_REQUEST['ct']}') = 0)
                                      ");
$statement->execute([$_REQUEST['kw'], '%' . $_REQUEST['kw'] . '%', $_REQUEST['st'], $_REQUEST['ct']]);
$result = $statement->fetchAll(PDO::FETCH_CLASS);
//$buu = $statement->debugDumpParams();
//var_dump((bool)$result);exit;

$jobs = '';
if ($result) {
    $jobs = $result;
}

$result = $api->search(array(
    'keywords' => $kw_value,
    'location' => $st ? $lc_value . ' - ' . $st : $stateName,
    'page' => $page,
    'pagesize' => $how_many_result_per_page,
    'affid' => $affiliate_id,
    'contracttype' => $ct_value,
    'contractperiod' => $cp_value
));

if (property_exists($result, 'jobs')) {
    if ($jobs) {
        $jobs = (object)array_merge((array)$jobs, (array)$result->jobs);
    } else {
        $jobs = $result->jobs;
    }
} else {
    $jobs = '';
}

?>

<style>

    #btn_vacancies,
    #btn_area {
        color: #fff;
        font-weight: bold;
        background-color: <?php echo '#' . $color_front_end; ?>;
        border-color: <?php echo '#' . $color_front_end; ?>;
        border-radius: 8px;
    }

    #btn_vacancies:hover, #btn_vacancies:focus,
    #btn_area:hover, #btn_area:focus {
        color: #fff;
        background-color: <?php echo '#' . $color_front_end; ?>;
        border-color: <?php echo '#' . $color_front_end; ?>;
    }

    .banner-text {
        vertical-align: bottom;
        padding-bottom: 30px;
    }

    .slider-item {
        padding: 200px 0;
    }

    @media only screen and (min-width: 768px) {
        .slider-area .container {
            max-width: 70%;
        }
    }

    .slider-area form input,
    .slider-area form select {
        font-size: 0.9rem;
    }

    /*.slider-area form ::placeholder { !* Chrome, Firefox, Opera, Safari 10.1+ *!
        color: red !important;
        opacity: 1 !important; !* Firefox *!
    }

    .slider-area form :-ms-input-placeholder { !* Internet Explorer 10-11 *!
        color: red;
    }

    .slider-area form ::-ms-input-placeholder { !* Microsoft Edge *!
        color: red;
    }*/

    .slider-area .container {
        padding-top: 10px;
        padding-bottom: 10px;
    }

    .slider-area .container .slider-text h1 {
        color: #ff0;
        font-weight: bold;
        text-shadow: 0 1px 2px<?php echo '#' . $color_front_end; ?>;
    }

    .slider-area .container .btn,
    .slider-area .container select {
        border-radius: 10px !important;
        font-weight: bold;
    }

    .slider-area .container input {
        border-top-right-radius: 10px !important;
        border-bottom-right-radius: 10px !important;
        font-weight: bold;
    }

    .slider-area .container span {
        border-top-left-radius: 10px !important;
        border-bottom-left-radius: 10px !important;
        width: 32px;
    }

    .slider-area .container .slider-text h1 {
        /*color: */
    <?php //echo '#' . $color_front_end; ?> /*;*/
        color: #ff0;
        font-weight: bold;
        /*text-shadow: 0 3px 5px #00000080;*/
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

    @media only screen and (max-width: 767px) {
        #busca_oportunidades input::placeholder,
        #busca_oportunidades input::-ms-input-placeholder,
        #busca_oportunidades input::-ms-input-placeholder,
        #busca_oportunidades select::placeholder,
        #busca_oportunidades select::-ms-input-placeholder,
        #busca_oportunidades select::-ms-input-placeholder, {
            font-size: 0.6rem !important;
        }

        .slider-item .container .row {
            padding: 5px 0 6px !important;
        }

        .slider-area .container {
            padding-top: 50px;
            padding-bottom: 5px;
        }

        #btn_url_exchange {
            padding-top: 24px;
        }
    }

    .slider-area .card {
        background-color: #ffffffee;
        border-radius: 10px;
        box-shadow: 1px 2px 5px 0 rgba(0, 0, 0, 0.07), 1px 4px 11px 0 rgba(0, 0, 0, 0.3);
    }

    .search-result {
        padding: 10px 0 30px 0;
    }

    .search-result h1 {
        font-size: 16px !important;
    }

</style>

<!--<div class="banner-slider"
     style="background-image: url(<?php /*echo BASE_URL; */ ?>assets/uploads/<?php /*echo $search_photo; */ ?>)">
    <div class="bg"></div>
    <div class="bannder-table">
        <div class="banner-text">
            <div class="slider-area">
                <div class="container">
                    <button type="button" id="btn_vacancies" class="btn btn-outline-primary"
                            data-toggle="modal"
                            data-target="#modal_search_vacancies">
                        Pesquisar vagas
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>-->

<div class="search-result">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="search-title-pos">
                    <div class="left">

                        <?php if ($_REQUEST['kw'] != '' && $_REQUEST['lc'] != '' && $_REQUEST['lc'] != 'undefined'): ?>
                            <h1>
                                Segmento: <?php echo strip_tags($_REQUEST['kw']); ?><br>
                                Local: <?php echo strip_tags($_REQUEST['lc']); ?>
                            </h1>
                        <?php endif; ?>

                        <?php if ($_REQUEST['kw'] == '' && $_REQUEST['lc'] != '' && $_REQUEST['lc'] != 'undefined'): ?>
                            <h1>
                                Local.: <?php echo strip_tags($_REQUEST['lc']); ?>
                            </h1>
                        <?php endif; ?>

                        <?php if ($_REQUEST['kw'] != '' && $_REQUEST['lc'] == ''): ?>
                            <h1>
                                Segmento: <?php echo strip_tags($_REQUEST['kw']); ?>
                            </h1>
                        <?php endif; ?>

                        <?php if ($_REQUEST['kw'] == '' && $_REQUEST['lc'] == ''): ?>
                            <h1>
                                Todos os trabalhos
                            </h1>
                        <?php endif; ?>

                    </div>
                    <div class="right">
                        <br>
                        <a href="<?= BASE_URL ?>central-vagas.php<?= $uri ? '?' . $uri : '' ?>" id="btn_vacancies"
                           class="btn btn-primary"><<< Pesquisar nova vaga
                        </a>
                        <!--<h1>
                                Página: <?php /*/*echo $_REQUEST['p']; */ ?>
                            </h1>-->
                    </div>

                </div>
            </div>

            <?php
            if ($jobs == ''):
                ?>
                <div class="col-md-12" style="color: red;font-size: 18px;">
                    Desculpe! Nenhum resultado foi encontrado.
                </div>
            <?php
            else:
                ?>

                <div class="col-md-12" style="margin-bottom:25px;">
                    <div class="banner-carousel owl-carousel">
                        <?php foreach ($adv_top as $adv): ?>
                            <div class="ad-full ">
                                <?php
                                if ($adv['type'] == 'Adsense Code') {
                                    echo $adv['adsense_code'];
                                } else {
                                    if ($adv['url'] == '') {
                                        echo '<img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio">';
                                    } else {
                                        echo '<a href="http://' . $adv['url'] . '" target="_blank"><img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio"></a>';
                                    }
                                }
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-md-12">

                    <div class="grid-view">
                        <div class="row">
                            <div class="col-md-12">


                                <?php
                                foreach ($jobs as $job) {
                                    ?>
                                    <div class="item">
                                        <div class="box">
                                            <div class="left">
                                                <h2><?php echo $job->title; ?></h2>
                                                <p>
                                                    <?php echo str_replace(['  ', '   '], ['<p style="margin:0;"></p>', '<p style="margin-bottom: 5px;"></p>>'], $job->description); ?>
                                                </p>
                                                <div class="apply">
                                                    <a href="<?php echo $job->url; ?>"
                                                       target="_blank">Ver detalhes/candidatar-se</a>
                                                </div>
                                            </div>
                                            <div class="right">

                                                <?php if ($job->company != ''): ?>
                                                    <div class="part">
                                                        <span>Empresa:</span>
                                                        <?php echo $job->company; ?>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($job->locations != ''): ?>
                                                    <div class="part">
                                                        <span>Localização:</span>
                                                        <?php echo $job->locations; ?>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($job->salary != ''): ?>
                                                    <div class="part">
                                                        <span>Salário:</span>
                                                        <?php echo str_replace('per month', 'por mês', $job->salary); ?>
                                                    </div>
                                                <?php endif; ?>

                                            </div>
                                            <div class="right">


                                                <div class="part">
                                                    <span>Data de publicação:</span>
                                                    <?php echo date('d/m/Y', strtotime($job->date)); ?>
                                                    <!--												--><?php //echo substr($job->date,5,11); ?>
                                                </div>

                                                <!--<div class="part">
                                                        <span>Site publicado:</span>
                                                        <a href="https://<?php /*echo $job->site; */ ?>"
                                                           target="_blank"><?php /*echo $job->site; */ ?></a>
                                                    </div>-->


                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>

                        </div>
                    </div>

                </div>
                <div class="col-md-12">
                    <div class="banner-carousel owl-carousel">
                        <?php foreach ($adv_bottom as $adv): ?>
                            <div class="ad-full ">
                                <?php
                                if ($adv['type'] == 'Adsense Code') {
                                    echo $adv['adsense_code'];
                                } else {
                                    if ($adv['url'] == '') {
                                        echo '<img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio">';
                                    } else {
                                        echo '<a href="http://' . $adv['url'] . '" target="_blank"><img src="assets/uploads/' . $adv['photo'] . '" alt="Anúncio"></a>';
                                    }
                                }
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>


                <div class="col-md-12">
                    <div class="pagination">

                        <?php if ($_REQUEST['p'] > 1): ?>
                            <a href="search-result.php?kw=<?php echo strip_tags($_REQUEST['kw']); ?>&lc=<?php echo strip_tags($_REQUEST['lc']); ?>&ct=<?php echo $_REQUEST['ct']; ?>&cp=<?php echo $_REQUEST['cp'] ?? ''; ?>&p=<?php echo $_REQUEST['p'] - 1; ?>"
                               style="margin-right:10px;">Anterior</a>
                        <?php endif; ?>

                        <?php
                        if ($result->pages <= 10) {
                            for ($i = 1; $i <= $result->pages; $i++) {
                                ?><a
                                href="search-result.php?kw=<?php echo strip_tags($_REQUEST['kw']); ?>&lc=<?php echo strip_tags($_REQUEST['lc']); ?>&ct=<?php echo $_REQUEST['ct']; ?>&cp=<?php echo $_REQUEST['cp'] ?? ''; ?>&p=<?php echo $i; ?>"
                                style="margin-right:10px;"><?php
                                echo $i;
                                ?></a><?php
                            }
                        } else {
                            if ($_REQUEST['p'] <= 5) {

                                for ($i = 1; $i <= 5; $i++) {
                                    ?><a
                                    href="search-result.php?kw=<?php echo strip_tags($_REQUEST['kw']); ?>&lc=<?php echo strip_tags($_REQUEST['lc']); ?>&ct=<?php echo $_REQUEST['ct']; ?>&cp=<?php echo $_REQUEST['cp'] ?? ''; ?>&p=<?php echo $i; ?>"
                                    style="margin-right:10px;"><?php
                                    echo $i;
                                    ?></a><?php
                                }
                                echo ' ... ';
                                ?><a
                                href="search-result.php?kw=<?php echo strip_tags($_REQUEST['kw']); ?>&lc=<?php echo strip_tags($_REQUEST['lc']); ?>&ct=<?php echo $_REQUEST['ct']; ?>&cp=<?php echo $_REQUEST['cp'] ?? ''; ?>&p=<?php echo $result->pages; ?>"
                                style="margin-right:10px;"><?php
                                echo $result->pages;
                                ?></a><?php

                            } elseif ($_REQUEST['p'] > ($result->pages - 5)) {


                                ?><a
                                href="search-result.php?kw=<?php echo strip_tags($_REQUEST['kw']); ?>&lc=<?php echo strip_tags($_REQUEST['lc']); ?>&ct=<?php echo $_REQUEST['ct']; ?>&cp=<?php echo $_REQUEST['cp'] ?? ''; ?>&p=1"
                                style="margin-right:10px;">1</a><?php
                                echo ' ... ';

                                $start_point = $result->pages - 5;

                                for ($i = $start_point; $i <= $result->pages; $i++) {
                                    ?><a
                                    href="search-result.php?kw=<?php echo strip_tags($_REQUEST['kw']); ?>&lc=<?php echo strip_tags($_REQUEST['lc']); ?>&ct=<?php echo $_REQUEST['ct']; ?>&cp=<?php echo $_REQUEST['cp'] ?? ''; ?>&p=<?php echo $i; ?>"
                                    style="margin-right:10px;"><?php
                                    echo $i;
                                    ?></a><?php
                                }


                            } else {
                                ?><a
                                href="search-result.php?kw=<?php echo strip_tags($_REQUEST['kw']); ?>&lc=<?php echo strip_tags($_REQUEST['lc']); ?>&ct=<?php echo $_REQUEST['ct']; ?>&cp=<?php echo $_REQUEST['cp'] ?? ''; ?>&p=1"
                                style="margin-right:10px;">1</a><?php
                                echo ' ... ';

                                $start_point = $_REQUEST['p'] - 3;

                                $m = 0;
                                for ($i = $start_point; ; $i++) {
                                    $m++;
                                    if ($m > 7) {
                                        break;
                                    }
                                    ?><a
                                    href="search-result.php?kw=<?php echo strip_tags($_REQUEST['kw']); ?>&lc=<?php echo strip_tags($_REQUEST['lc']); ?>&ct=<?php echo $_REQUEST['ct']; ?>&cp=<?php echo $_REQUEST['cp'] ?? ''; ?>&p=<?php echo $i; ?>"
                                    style="margin-right:10px;"><?php
                                    echo $i;
                                    ?></a><?php
                                }

                                echo ' ... ';
                                ?><a
                                href="search-result.php?kw=<?php echo strip_tags($_REQUEST['kw']); ?>&lc=<?php echo strip_tags($_REQUEST['lc']); ?>&ct=<?php echo $_REQUEST['ct']; ?>&cp=<?php echo $_REQUEST['cp'] ?? ''; ?>&p=<?php echo $result->pages; ?>"
                                style="margin-right:10px;"><?php echo $result->pages; ?></a><?php
                            }
                        }
                        ?>

                        <?php if ($_REQUEST['p'] != $result->pages): ?>
                            <a href="search-result.php?kw=<?php echo strip_tags($_REQUEST['kw']); ?>&lc=<?php echo strip_tags($_REQUEST['lc']); ?>&ct=<?php echo $_REQUEST['ct']; ?>&cp=<?php echo $_REQUEST['cp'] ?? ''; ?>&p=<?php echo $_REQUEST['p'] + 1; ?>"
                               style="margin-right:10px;">Próxima</a>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endif; ?>


        </div>
    </div>
</div>

<?php
require_once('scripts_js.php');
?>

<script>
    function procurar_oportunidades() {
        if (<?= isset($_SESSION['user']['id']) ? 'true' : 'false'; ?>) {
            $('#busca_oportunidades').submit();
        } else {
            $('#modal_unauthorized').modal('show');
        }
    }
</script>

<?php
require_once('footer.php');
?>
