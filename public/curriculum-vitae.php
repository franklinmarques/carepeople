<?php
require_once('header.php');


$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $search_photo = $row['search_photo'];
    $color_front_end = $row['color_front_end'];
}

$languageList = [
    'af' => 'Africâner',
    'ar' => 'Arábico',
    'az' => 'Azerbaijano',
    'bg' => 'Búlgaro',
    'bn' => 'Bengali',
    'bs' => 'Bósnio',
    'ca' => 'Catalão',
    'cs' => 'Tcheco',
    'cy' => 'Galês',
    'da' => 'Dinamarquês',
    'de' => 'Alemão',
    'el' => 'Grego',
    'en' => 'Inglês',
    'eo' => 'Esperanto',
    'es' => 'Espanhol',
    'et' => 'Estoniano',
    'eu' => 'Basco',
    'fa' => 'Persa',
    'fi' => 'Finlandês',
    'fo' => 'Faroês',
    'fr' => 'Francês',
    'gl' => 'Galego',
    'gn' => 'Guarani',
    'gu' => 'Guzerate',
    'he' => 'Hebraico',
    'hi' => 'Hindi',
    'hr' => 'Croata',
    'hu' => 'Húngaro',
    'id' => 'Indonésio',
    'is' => 'Islandês',
    'it' => 'Italiano',
    'ja' => 'Japonês',
    'ka' => 'Georgiano',
    'km' => 'Khmer',
    'ko' => 'Coreano',
    'ku' => 'Curdo',
    'la' => 'Latin',
    'lt' => 'Lituano',
    'lv' => 'Letão',
    'mk' => 'Macedônio',
    'mn' => 'Mongol',
    'ms' => 'Malaio',
    'nl' => 'Flamengo',
    'no' => 'Norueguês',
    'oc' => 'Occitano',
    'pl' => 'Polonês',
    'pt' => 'Português',
    'ro' => 'Romeno',
    'ru' => 'Russo',
    'si' => 'Cingalês',
    'sk' => 'Eslovaco',
    'sl' => 'Esloveno',
    'sq' => 'Albanês',
    'sr' => 'Sérvio',
    'sv' => 'Sueco',
    'th' => 'Tailandês',
    'tr' => 'Turco',
    'tt' => 'Tártaro',
    'ug' => 'Uigur',
    'uk' => 'Ucraniano',
    'uz' => 'Uzbeque',
    'vi' => 'Vietnamita',
    'zh' => 'Chinês',
    'cmn' => 'Mandarin'
];
sort($languageList);

$months = [
    '01' => 'Jan',
    '02' => 'Fev',
    '03' => 'Mar',
    '04' => 'Abr',
    '05' => 'Mai',
    '06' => 'Jun',
    '07' => 'Jul',
    '08' => 'Ago',
    '09' => 'Set',
    '10' => 'Out',
    '11' => 'Nov',
    '12' => 'Dez'
];
$optionMonths = '<option value="">Selecione...</option>' . "\n";
foreach ($months as $month => $monthName) {
    $optionMonths .= '<option value="' . $month . '">' . $monthName . '</option>' . "\n";
}


$statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$user = $statement->fetch(PDO::FETCH_ASSOC);

switch ($user['role']) {
    case 'Company':
        $userLabel = 'da empresa';
        $userPage = 'privacy-policy.php';
        break;
    case 'Professional':
        $userLabel = 'do profissional';
        $userPage = 'about.php';
        break;
    case 'Customer':
    case 'Purchaser':
        $userLabel = 'do comprador';
        $userPage = 'disclaimer.php';
        break;
    default:
        $userLabel = '';
        $userPage = '';
}


$statement = $pdo->prepare("SELECT * FROM tbl_curriculum_vitae WHERE user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$curriculumVitae = $statement->fetch(PDO::FETCH_ASSOC);


$completedIndexes = json_decode($curriculumVitae['completed_indexes']);
if (is_null($completedIndexes)) {
    $completedIndexes = [];
}
$activePill = 0;
for ($i = 0; $i < 8; $i++) {
    if (in_array($i + 1, $completedIndexes) == false) {
        $activePill = $i;
        break;
    }
}


$rowDeficiencies = $pdo->query('SELECT * FROM tbl_deficiency ORDER BY FIELD(id, 0, id), name ASC', PDO::FETCH_ASSOC)->fetchAll();
$deficiencies = array_column($rowDeficiencies, 'name', 'id');


$statement = $pdo->prepare("SELECT state_id, state_code FROM tbl_states ORDER BY state_code ASC");
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);
$states = array_column($result, 'state_code', 'state_id');


$statement = $pdo->prepare("SELECT a.city_id, a.city_name 
                                      FROM tbl_cities a
                                      LEFT JOIN tbl_states b ON b.state_id = a.state_id AND b.state_capital_id = a.city_id
                                      WHERE a.state_id = ?
                                      ORDER BY b.state_id DESC, a.city_name ASC");
$statement->execute([$curriculumVitae['state_id'] ?? $_SESSION['user']['state_id'] ?? null]);
$result = $statement->fetch(PDO::FETCH_ASSOC);
if ($result) {
    $cities = array_column($result, 'city_name', 'city_id');
} else {
    $cities = [];
}


$statement = $pdo->prepare("SELECT * FROM tbl_cv_professional_experience WHERE cv_user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$professionalExperience = [];
foreach ($result as $row) {
    $professionalExperience[] = [
        $row['company_name'],
        implode('/', array_filter([$months[$row['start_month']], $row['start_year']])),
        implode('/', array_filter([$months[$row['end_month']] ?? '', $row['end_year']])),
        $row['office'],
        strlen($row['salary']) > 0 ? number_format($row['salary'], 2, ',', '.') : null,
//        $row['actual_job'] ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>',
//        $row['hide_for_companies'] ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>',
        '<button class="btn btn-info btn-sm" onclick="edit_professional_experience(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_professional_experience(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}


$statusAcademicTraining = [
    '0' => 'Cursando',
    '1' => 'Concluído',
    '-1' => 'Trancado'
];

$statement = $pdo->prepare("SELECT * FROM tbl_cv_academic_training WHERE cv_user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$academicTraining = [];
foreach ($result as $row) {
    $academicTraining[] = [
        $row['institution_name'],
        $row['course'],
        implode('/', array_filter([$months[$row['start_month']], $row['start_year']])),
        implode('/', array_filter([$months[$row['end_month']] ?? '', $row['end_year']])),
        $statusAcademicTraining[$row['status']] ?? null,
        '<button class="btn btn-info btn-sm" onclick="edit_academic_training(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_academic_training(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}


$levelLanguage = [
    '0' => 'Básico',
    '1' => 'Intermediário',
    '2' => 'Avançado',
    '3' => 'Fluente'
];

$statement = $pdo->prepare("SELECT * FROM tbl_cv_languages WHERE cv_user_id=?");
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$language = [];
foreach ($result as $row) {
    $language[] = [
        $languageList[$row['language']] ?? null,
        $levelLanguage[$row['level']] ?? null,
        '<button class="btn btn-info btn-sm" onclick="edit_language(' . $row['id'] . ')" title="Editar"><i class="fa fa-pencil"></i></button>
         <button class="btn btn-danger btn-sm excluir" onclick="delete_language(' . $row['id'] . ')" title="Excluir"><i class="fa fa-trash"></i></button>',
        $row['id']
    ];
}

?>

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/tagsinput.css">
    <style>

        .single-cv {
            border: 1px solid #ddd;
            background: #fff;
            padding: 15px;
            /*margin-top: 10px;*/
        }

        .headline {
            margin-top: -5px;
            margin-bottom: 20px;
            /*padding-bottom: 8px;*/
            font-weight: 500;
            border-bottom: 1px solid #c5c5c5;
        }

        .headline h3 {
            margin-top: 5px;
        }

        table.dataTable thead {
            background: <?php echo '#' . $color_front_end; ?>;
            color: #fff;
        }

        .table tbody i.fa {
            font-size: 15px;
        }

        .list-group-item {
            padding: .5rem 1.5rem;
            border: 0;
        }

        .list-group-item.active {
            background-color: <?php echo '#' . $color_front_end; ?>;
            border-color: <?php echo '#' . $color_front_end; ?>;
        }

        div.list-group a.active::before {
            position: absolute;
            content: '\f054';
            font-family: Fontawesome;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: #fff;
            padding: 0 8px;
        }

        div.list-group a::before {
            position: absolute;
            content: '\f054';
            font-family: Fontawesome;
            top: 12px;
            left: 0;
            font-size: 12px;
            color: <?php echo '#' . $color_front_end; ?>;
            padding: 0 8px;
        }

        .tab-pane h2 {
            margin-top: 10px;
            margin-bottom: 30px;
        }

        .headline .btn-primary, form .btn-primary, form .btn-primary:hover {
            color: #fff;
            background-color: <?php echo '#' . $color_front_end; ?>;
            border-color: <?php echo '#' . $color_front_end; ?>;
            border-radius: 8px;
        }

        .checkbox-inline input[type="checkbox"], .radio-inline input[type="radio"] {
            margin: -10px 0 0 -20px;
        }

        .form-group textarea {
            height: auto;
        }

        .btn-default {
            -webkit-transition: all 0.4s ease;
            transition: all 0.4s ease;
            border-radius: 0;
            padding: 10px 20px;
        }

        .input-group-addon:first-child {
            border-radius: 0;
        }

        .table-responsive {
            margin-top: 15px;
            padding: 5px 0 15px;
        }

    </style>


    <div class="single-blog bg-area">
        <div class="container">
            <div class="row headline">
                <div class="col-12 col-sm">
                    <h3>Cadastre seu currículo</h3>
                </div>
                <div class="col-12 col-sm text-right">
                    <?php if ($userPage): ?>
                        <a href="<?= BASE_URL . $userPage; ?>" class="btn btn-sm btn-primary">
                            <i class="fa fa-long-arrow-left"></i> Área <?= $userLabel; ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-3">
                    <div class="single-cv">
                        <div class="d-block d-md-none">
                            <div class="row justify-content-around" style="font-size: 1.5rem;">
                                <a id="btn_collapse_1" href="#list-tab" data-toggle="collapse" role="button"
                                   aria-expanded="false"
                                   aria-controls="list-tab"><i class="fa fa-caret-down"></i></a>
                                <a id="btn_collapse_2" href="#list-tab" data-toggle="collapse" role="button"
                                   aria-expanded="false"
                                   aria-controls="list-tab"><i class="fa fa-caret-up"></i></a>
                            </div>
                        </div>
                        <div class="list-group list-group-flush collapse show" id="list-tab" role="tablist">
                            <a id="id_tab_1" role="tab" aria-controls="tab_1"
                               class="list-group-item list-group-item-action active" href="#tab_1" data-toggle="list">1.
                                Identificação</a>
                            <a id="id_tab_2" role="tab" aria-controls="tab_2"
                               class="list-group-item list-group-item-action text-nowrap" href="#tab_2"
                               data-toggle="list">2.
                                Residência/Localização</a>
                            <a id="id_tab_3" role="tab" aria-controls="tab_3"
                               class="list-group-item list-group-item-action text-nowrap" href="#tab_3"
                               data-toggle="list">3.
                                Experiência profissional</a>
                            <a id="id_tab_4" role="tab" aria-controls="tab_4"
                               class="list-group-item list-group-item-action" href="#tab_4" data-toggle="list">4.
                                Formação acadêmica</a>
                            <a id="id_tab_5" role="tab" aria-controls="tab_5"
                               class="list-group-item list-group-item-action" href="#tab_5" data-toggle="list">5.
                                Idiomas</a>
                            <a id="id_tab_6" role="tab" aria-controls="tab_6"
                               class="list-group-item list-group-item-action text-nowrap" href="#tab_6"
                               data-toggle="list">6.
                                Objetivos profissionais</a>
                            <a id="id_tab_7" role="tab" aria-controls="tab_7"
                               class="list-group-item list-group-item-action" href="#tab_7" data-toggle="list">7. Redes
                                sociais</a>
                            <a id="id_tab_8" role="tab" aria-controls="tab_8"
                               class="list-group-item list-group-item-action" href="#tab_8" data-toggle="list">8.
                                Informações complementares</a>
                        </div>
                    </div>
                </div>
                <div class="col col-sm-9">
                    <div class="card">
                        <div class="card-body">

                            <div class="tab-content">

                                <div class="tab-pane show active" id="tab_1" role="tabpanel" aria-labelledby="id_tab_1">
                                    <div class="row">
                                        <h4 class="col">Identificação</h4>
                                    </div>
                                    <br>
                                    <form id="form_identification" class="form" enctype="multipart/form-data">
                                        <?php $csrf->echoInputField(); ?>
                                        <input type="hidden" name="user_id"
                                               value="<?= $curriculumVitae['user_id'] ?? $_SESSION['user']['id']; ?>">
                                        <div class="row">
                                            <div class="col-6 d-block d-md-none">
                                                <br>
                                                <button type="button" class="btn btn-primary" onclick="delete_photo();">
                                                    Excluir foto
                                                </button>
                                            </div>
                                            <div class="col-6 text-right d-block d-md-none">
                                                <?php if (file_exists('assets/uploads/' . $user['photo'])): ?>
                                                    <img src="assets/uploads/<?= $user['photo'] ?>"
                                                         class="existing-photo" style="width:140px;">
                                                <?php else: ?>
                                                    <img src="assets/uploads/no-photo.jpg" style="width:140px;">
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <label></label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="photo"
                                                           name="photo">
                                                    <label class="custom-file-label" for="photo"
                                                           data-browse="Selecionar foto"><?= ($curriculumVitae['photo'] ?? $user['photo']); ?></label>
                                                </div>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-3 d-none d-md-block">
                                                <br>
                                                <button type="button" class="btn btn-primary" onclick="delete_photo();">
                                                    Excluir foto
                                                </button>
                                            </div>
                                            <div class="col-12 col-sm-3 text-right d-none d-md-block">
                                                <?php if ($user['photo']): ?>
                                                    <img src="assets/uploads/<?= $user['photo'] ?>"
                                                         class="existing-photo" style="width:140px;">
                                                <?php else: ?>
                                                    <img src="assets/uploads/no-photo.jpg" style="width:140px;">
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm">
                                                <label for="">Nome*</label>
                                                <input type="text" class="form-control" name="name" placeholder="Nome"
                                                       value="<?= $curriculumVitae['name'] ?? ($user['name'] ?? ''); ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm">
                                                <label for="">Sobrenome*</label>
                                                <input type="text" class="form-control" name="last_name"
                                                       placeholder="Sobrenome"
                                                       value="<?= $curriculumVitae['last_name'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-md-4">
                                                <label for="">RG*</label>
                                                <input type="text" class="form-control" name="rg" placeholder="RG"
                                                       value="<?= $curriculumVitae['rg'] ?? ($user['rg'] ?? ''); ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-md-5">
                                                <label for="">CPF*</label>
                                                <input type="text" class="form-control" name="cpf"
                                                       placeholder="CPF"
                                                       value="<?= $curriculumVitae['cpf'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm">
                                                <label for="">Data de nascimento*</label>
                                                <input type="text" class="form-control text-center date"
                                                       name="birth_date"
                                                       placeholder="dd/mm/aaaa"
                                                       value="<?= !empty($curriculumVitae['birth_date']) ? date('d/m/Y', strtotime($curriculumVitae['birth_date'])) : ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm">
                                                <label for="">Sexo*</label>
                                                <select class="form-control" name="gender">
                                                    <option value="">Selecione...</option>
                                                    <option value="M"
                                                        <?= ($curriculumVitae['gender'] ?? '') === 'M' ? ' selected' : ''; ?>>
                                                        Masculino
                                                    </option>
                                                    <option value="F"
                                                        <?= ($curriculumVitae['gender'] ?? '') === 'F' ? ' selected' : ''; ?>>
                                                        Feminino
                                                    </option>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm">
                                                <label for="">Estado civil</label>
                                                <select class="form-control" name="marital_status">
                                                    <option value=""
                                                        <?= ($curriculumVitae['marital_status'] ?? '') === '' ? ' selected' : ''; ?>>
                                                        selecione...
                                                    </option>
                                                    <option value="Solteiro(a)"
                                                        <?= ($curriculumVitae['marital_status'] ?? '') === 'Solteiro(a)' ? ' selected' : ''; ?>>
                                                        Solteiro(a)
                                                    </option>
                                                    <option value="Casado(a)"
                                                        <?= ($curriculumVitae['marital_status'] ?? '') === 'Casado(a)' ? ' selected' : ''; ?>>
                                                        Casado(a)
                                                    </option>
                                                    <option value="Separado(a)"
                                                        <?= ($curriculumVitae['marital_status'] ?? '') === 'Separado(a)' ? ' selected' : ''; ?>>
                                                        Separado(a)
                                                    </option>
                                                    <option value="Divorciado(a)"
                                                        <?= ($curriculumVitae['marital_status'] ?? '') === 'Divorciado(a)' ? ' selected' : ''; ?>>
                                                        Divorciado(a)
                                                    </option>
                                                    <option value="Viúvo(a)"
                                                        <?= ($curriculumVitae['marital_status'] ?? '') === 'Viúvo(a)' ? ' selected' : ''; ?>>
                                                        Viúvo(a)
                                                    </option>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-md-5">
                                                <label for="">Deficiência</label>
                                                <select class="form-control" name="deficiency_id">
                                                    <?php
                                                    foreach ($deficiencies as $id => $name) {
                                                        $selected = $id === intval($curriculumVitae['deficiency_id'] ?? $user['deficiency_id']) ? ' selected' : '';
                                                        echo '<option value="' . $id . '"' . $selected . '>' . $name . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md">
                                                <label for="">Profissão</label>
                                                <input type="text" class="form-control" name="office"
                                                       placeholder="Profissão"
                                                       value="<?= $curriculumVitae['office']; ?>">
                                            </div>
                                        </div>

                                        <hr>
                                        <div class="row">
                                            <div class="col">
                                                <button type="button" class="btn btn-primary"
                                                        onclick="save_identification();">
                                                    Salvar alterações
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane" id="tab_2" role="tabpanel" aria-labelledby="id_tab_2">
                                    <div class="row">
                                        <h4 class="col">Residência/Localização</h4>
                                    </div>
                                    <br>
                                    <form id="form_localization" class="form" method="post">
                                        <?php $csrf->echoInputField(); ?>
                                        <input type="hidden" name="user_id"
                                               value="<?= $curriculumVitae['user_id'] ?? $_SESSION['user']['id']; ?>">
                                        <div class="row">
                                            <div class="col col-sm-2">
                                                <label for="">CEP*</label>
                                                <input type="text" class="form-control" name="zip_code"
                                                       value="<?= $curriculumVitae['zip_code'] ?? ($user['zip_code'] ?? ''); ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col col-sm-3">
                                                <br>
                                                <button id="btn_find_zip_code" type="button"
                                                        class="btn btn-primary"
                                                        onclick="find_zip_code()"><i class="fa fa-search"></i> Buscar
                                                    CEP
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <label for="">Endereço*</label>
                                                <input type="text" class="form-control" name="address"
                                                       value="<?= $curriculumVitae['address'] ?? ''; ?>"
                                                       placeholder="Logradouro (rua, avenida, travessa, etc)">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-2">
                                                <label for="">Número</label>
                                                <input type="text" class="form-control" name="number"
                                                       value="<?= $curriculumVitae['number'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <label for="">Complemento</label>
                                                <input type="text" class="form-control" name="complement"
                                                       value="<?= $curriculumVitae['complement'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <label for="">Bairro</label>
                                                <input type="text" class="form-control" name="district"
                                                       value="<?= $curriculumVitae['district'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <label for="">Cidade*</label>
                                                <input type="text" class="form-control" name="city"
                                                       value="<?= $curriculumVitae['city'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <label for="">Estado*</label>
                                                <input type="text" class="form-control" name="state"
                                                       value="<?= $curriculumVitae['state'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <label for="">País*</label>
                                                <input type="text" class="form-control" name="country"
                                                       value="<?= $curriculumVitae['country'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-4">
                                                <label for="">Telefone</label>
                                                <input type="text" class="form-control" name="phone_number"
                                                       value="<?= $curriculumVitae['phone_number'] ?? ($user['phone'] ?? ''); ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <label for="">Celular</label>
                                                <input type="text" class="form-control" name="cell_phone_number"
                                                       value="<?= $curriculumVitae['cell_phone_number'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-4 align-self-center">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                           name="whatsapp_notifications" id="whatsapp_notifications"
                                                           value="1"
                                                        <?= !empty($curriculumVitae['whatsapp_notifications']) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="whatsapp_notifications">
                                                        Notificações via WhatsApp
                                                    </label>
                                                </div>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col">
                                                <button type="button" class="btn btn-primary"
                                                        onclick="save_localization();">Salvar alterações
                                                </button>
                                            </div>
                                        </div>

                                    </form>
                                </div>

                                <div class="tab-pane" id="tab_3" role="tabpanel" aria-labelledby="id_tab_3">
                                    <div class="row justify-content-between">
                                        <h5 class="col">Experiência profissional</h5>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary"
                                                    onclick="add_professional_experience();"><i class="fa fa-plus"></i>
                                                Adicionar
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_professional_experience" class="table table-striped table-sm"
                                               width="100%">
                                            <thead>
                                            <tr>
                                                <th scope="col">Empresa</th>
                                                <th scope="col">Entrada</th>
                                                <th scope="col">Saída</th>
                                                <th scope="col">Cargo</th>
                                                <th scope="col">Salário</th>
                                                <th scope="col">Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>

                                    <div id="modal_professional_experience" class="modal fade" tabindex="-1"
                                         role="dialog">
                                        <div class="modal-dialog modal-xl" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Experiência profissional</h4>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_professional_experience" class="form" action="#"
                                                          method="post" autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="id" value="">
                                                        <input type="hidden" name="cv_user_id"
                                                               value="<?= $curriculumVitae['user_id'] ?? $_SESSION['user']['id']; ?>">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="">Empresa</label>
                                                                <input type="text" class="form-control"
                                                                       name="company_name"
                                                                       placeholder="Nome da empresa">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Último Cargo</label>
                                                                <input type="text" class="form-control" name="office"
                                                                       placeholder="Nome do último cargo">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Último Salário</label>
                                                                <div class="input-group">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text"
                                                                              id="addon_salary">$</span>
                                                                    </div>
                                                                    <input type="text" name="salary"
                                                                           class="form-control text-right money"
                                                                           maxlength="13" aria-label="Último salário"
                                                                           aria-describedby="addon_salary">
                                                                    <span class="help-block text-danger"></span>
                                                                </div>
                                                            </div>
                                                            <div class="col-12 col-sm-4 align-self-center">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox"
                                                                           value="1" id="hide_for_companies"
                                                                           name="hide_for_companies">
                                                                    <label class="form-check-label"
                                                                           for="hide_for_companies">
                                                                        Ocultar para as empresas
                                                                    </label>
                                                                    <span class="help-block text-danger"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Penúltimo Cargo</label>
                                                                <input type="text" class="form-control"
                                                                       name="penult_office"
                                                                       placeholder="Nome do penúltimo cargo">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Penúltimo Salário</label>
                                                                <div class="input-group">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text"
                                                                              id="addon_penult_salary">$</span>
                                                                    </div>
                                                                    <input type="text" name="penult_salary"
                                                                           class="form-control text-right money"
                                                                           maxlength="13" aria-label="Penúltino salário"
                                                                           aria-describedby="addon_penult_salary">
                                                                    <span class="help-block text-danger"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Antepenúltimo Cargo</label>
                                                                <input type="text" class="form-control"
                                                                       name="antepenult_office"
                                                                       placeholder="Nome do antepenúltimo cargo">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Antepenúltimo Salário</label>
                                                                <div class="input-group">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text"
                                                                              id="addon_antepenult_salary">$</span>
                                                                    </div>
                                                                    <input type="text" name="antepenult_salary"
                                                                           class="form-control text-right money"
                                                                           maxlength="13"
                                                                           aria-label="Antepenúltino salário"
                                                                           aria-describedby="addon_antepenult_salary">
                                                                    <span class="help-block text-danger"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--<div class="row">
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Hierarquia</label>
                                                                <input type="text" class="form-control"
                                                                       name="hierarchical_level">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Área</label>
                                                                <input type="text" class="form-control" name="area">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Especialização</label>
                                                                <input type="text" class="form-control"
                                                                       name="specialization">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>-->
                                                        <div class="row">
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">País</label>
                                                                <input type="text" class="form-control" name="country">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Estado</label>
                                                                <input type="text" class="form-control" name="state">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Cidade</label>
                                                                <input type="text" class="form-control" name="city">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-sm-2">
                                                                <label for="">Mês de início</label>
                                                                <select class="form-control" name="start_month">
                                                                    <?php echo $optionMonths; ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-2">
                                                                <label for="">Ano de início</label>
                                                                <input type="text" class="form-control text-center year"
                                                                       name="start_year" placeholder="aaaa">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-2">
                                                                <label for="">Mês de término</label>
                                                                <select class="form-control" name="end_month">
                                                                    <?php echo $optionMonths; ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-2">
                                                                <label for="">Ano de término</label>
                                                                <input type="text" class="form-control text-center year"
                                                                       name="end_year" placeholder="aaaa">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-4 align-self-center">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox"
                                                                           value="1" id="actual_job" name="actual_job">
                                                                    <label class="form-check-label" for="actual_job">
                                                                        Emprego atual
                                                                    </label>
                                                                    <span class="help-block text-danger"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="">Descrição das atividades
                                                                    desenvolvidas no último cargo</label>
                                                                <textarea type="text" class="form-control" rows="5"
                                                                          name="description_of_activities"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="">Descrição das atividades
                                                                    desenvolvidas no penúltimo cargo</label>
                                                                <textarea type="text" class="form-control" rows="5"
                                                                          name="description_of_activities_penult"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="">Descrição das atividades
                                                                    desenvolvidas no antipenúltimo cargo</label>
                                                                <textarea type="text" class="form-control" rows="5"
                                                                          name="description_of_activities_antipenult"></textarea>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="">Palavras-chave do ultimo cargo (Palavras
                                                                    importantes que serão utilizadas pelas empresas que
                                                                    procuram profissionais)</label>
                                                                <input type="text" class="form-control tagsinput"
                                                                       id="keywords" name="keywords">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="">Palavras-chave do penúltimo cargo
                                                                    (Palavras importantes que serão utilizadas pelas
                                                                    empresas que procuram profissionais)</label>
                                                                <input type="text" class="form-control tagsinput"
                                                                       id="keywords_penult" name="keywords_penult">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="">Palavras-chave da antipenúltimo
                                                                    cargo (Palavras importantes que serão utilizadas
                                                                    pelas empresas que procuram profissionais)</label>
                                                                <input type="text" class="form-control tagsinput"
                                                                       id="keywords_antipenult"
                                                                       name="keywords_antipenult">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary"
                                                            onclick="save_professional_experience();">
                                                        Adicionar à lista
                                                    </button>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane" id="tab_4" role="tabpanel" aria-labelledby="id_tab_4">
                                    <div class="row justify-content-between">
                                        <h4 class="col">Formação acadêmica</h4>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary" data-toggle="modal"
                                                    data-target="#modal_academic_training"><i class="fa fa-plus"></i>
                                                Adicionar
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_academic_training" class="table table-striped table-sm"
                                               width="100%">
                                            <thead>
                                            <tr>
                                                <th scope="col">Instituição</th>
                                                <th scope="col">Curso</th>
                                                <th scope="col">Início</th>
                                                <th scope="col">Término</th>
                                                <th scope="col">Cursando</th>
                                                <th scope="col">Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>

                                    <div id="modal_academic_training" class="modal fade" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Formação acadêmica</h4>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_academic_training" class="form" action="#"
                                                          method="post" autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="id" value="">
                                                        <input type="hidden" name="cv_user_id"
                                                               value="<?= $curriculumVitae['user_id'] ?? $_SESSION['user']['id']; ?>">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <label for="">Instituição</label>
                                                                <input type="text" class="form-control"
                                                                       name="institution_name"
                                                                       placeholder="Nome da instituição">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-sm-6">
                                                                <label for="">Nível</label>
                                                                <select name="level" class="form-control">
                                                                    <option value="Nenhum">Nenhum</option>
                                                                    <option value="Ensino fundamental">Ensino
                                                                        fundamental
                                                                    </option>
                                                                    <option value="Ensino médio normal">Ensino médio
                                                                        normal
                                                                    </option>
                                                                    <option value="Ensino médio técnico">Ensino médio
                                                                        técnico
                                                                    </option>
                                                                    <option value="Graduação (bacharel)">Graduação
                                                                        (bacharel)
                                                                    </option>
                                                                    <option value="Graduação (tecnólogo)">Graduação
                                                                        (tecnólogo)
                                                                    </option>
                                                                    <option value="Pós-graduação">Pós-graduação</option>
                                                                    <option value="Mestrado">Mestrado</option>
                                                                    <option value="Doutorado">Doutorado</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-6">
                                                                <label for="">Curso</label>
                                                                <input type="text" class="form-control" name="course"
                                                                       placeholder="Nome do curso">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">País</label>
                                                                <input type="text" class="form-control" name="country">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Estado</label>
                                                                <input type="text" class="form-control" name="state">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm-4">
                                                                <label for="">Cidade</label>
                                                                <input type="text" class="form-control" name="city">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 col-sm">
                                                                <label for="">Mês de início</label>
                                                                <select class="form-control" name="start_month">
                                                                    <?php echo $optionMonths; ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm">
                                                                <label for="">Ano de início</label>
                                                                <input type="text" class="form-control text-center year"
                                                                       name="start_year" placeholder="aaaa">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm">
                                                                <label for="">Mês de término</label>
                                                                <select class="form-control" name="end_month">
                                                                    <?php echo $optionMonths; ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12 col-sm">
                                                                <label for="">Ano de término</label>
                                                                <input type="text" class="form-control text-center year"
                                                                       name="end_year" placeholder="aaaa">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                            <div class="col-12">
                                                                <label for="">Status</label>
                                                                <select name="status" class="form-control">
                                                                    <option value="0">Cursando</option>
                                                                    <option value="1">Concluído</option>
                                                                    <option value="-1">Trancado</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary"
                                                            onclick="save_academic_training();">
                                                        Adicionar à lista
                                                    </button>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane" id="tab_5" role="tabpanel" aria-labelledby="id_tab_5">
                                    <div class="row justify-content-between">
                                        <h4 class="col">Idioma</h4>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary" data-toggle="modal"
                                                    data-target="#modal_language"><i class="fa fa-plus"></i> Adicionar
                                            </button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table id="table_language" class="table table-striped table-sm" width="100%">
                                            <thead>
                                            <tr>
                                                <th scope="col">Idioma</th>
                                                <th scope="col">Nível</th>
                                                <th scope="col">Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>

                                    <div id="modal_language" class="modal fade" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-sm" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Idioma</h4>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="form_language" class="form" action="#" method="post"
                                                          autocomplete="off">
                                                        <?php $csrf->echoInputField(); ?>
                                                        <input type="hidden" name="id" value="">
                                                        <input type="hidden" name="cv_user_id"
                                                               value="<?= $curriculumVitae['user_id'] ?? $_SESSION['user']['id']; ?>">
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="">Idioma</label>
                                                                <select name="language" class="form-control">
                                                                    <option value="">Selecione...</option>
                                                                    <?php
                                                                    foreach ($languageList as $code => $languageName) {
                                                                        echo '<option value="' . $code . '">' . $languageName . '</option>';
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col">
                                                                <label for="">Nível</label>
                                                                <select name="level" class="form-control">
                                                                    <option value="">Selecione...</option>
                                                                    <option value="0">Básico</option>
                                                                    <option value="1">Intermediário</option>
                                                                    <option value="2">Avançado</option>
                                                                    <option value="3">Fluente</option>
                                                                </select>
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-primary"
                                                            onclick="save_language();">
                                                        Adicionar à lista
                                                    </button>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">
                                                        Cancelar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane" id="tab_6" role="tabpanel" aria-labelledby="id_tab_6">
                                    <div class="row">
                                        <h4 class="col">Objetivos profissionais</h4>
                                    </div>
                                    <br>
                                    <form id="form_professional_goals" class="form" method="post">
                                        <?php $csrf->echoInputField(); ?>
                                        <input type="hidden" name="user_id"
                                               value="<?= $curriculumVitae['user_id'] ?? $_SESSION['user']['id']; ?>">
                                        <!--<div class="row">
                                            <div class="col-12">
                                                <label for="">Resumo das realizações</label>
                                                <textarea type="text" class="form-control" rows="5"
                                                          name="summary"><? /*= $curriculumVitae['summary'] ?? ''; */ ?></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>-->
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <label for="">Jornada de trabalho</label>
                                                <select name="workday" class="form-control">
                                                    <?php
                                                    $workday = [
                                                        '' => 'Selecione...',
                                                        '1' => 'Integral',
                                                        '2' => 'Parcial manhã',
                                                        '3' => 'Parcial tarde',
                                                        '4' => 'Parcial noite',
                                                        '5' => 'Parcial madrugada',
                                                        '6' => 'Outro'
                                                    ];
                                                    foreach ($workday as $value => $label) {
                                                        echo '<option value="' . $value . '"' . (($curriculumVitae['workday'] ?? '') == $value ? ' selected' : '') . '>' . $label . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <label for="">Tipo de contratação</label>
                                                <select name="form_of_hiring" class="form-control">
                                                    <?php
                                                    $formOfHiring = [
                                                        '' => 'Selecione...',
                                                        '1' => 'CLT',
                                                        '2' => 'PJ',
                                                        '3' => 'Estágio',
                                                        '4' => 'Trainee',
                                                        '5' => 'Cooperado',
                                                        '6' => 'Treinamento',
                                                        '7' => 'Autônomo',
                                                        '8' => 'Outro'
                                                    ];
                                                    foreach ($formOfHiring as $value => $label) {
                                                        echo '<option value="' . $value . '"' . (($curriculumVitae['form_of_hiring'] ?? '') == $value ? ' selected' : '') . '>' . $label . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <?php
                                            $hierarchicalLevel = [
                                                '' => 'Selecione...',
                                                '1' => 'Jovem aprendiz',
                                                '2' => 'Estagiário',
                                                '3' => 'Auxiliar',
                                                '4' => 'Operacional',
                                                '5' => 'Assistente',
                                                '6' => 'Trainee',
                                                '7' => 'Encarregado',
                                                '8' => 'Supervisor',
                                                '9' => 'Coordenador',
                                                '10' => 'Analista',
                                                '11' => 'Especialista',
                                                '12' => 'Consultor',
                                                '13' => 'Representante',
                                                '14' => 'Gerente',
                                                '15' => 'Administrador',
                                                '16' => 'Diretor',
                                                '17' => 'Presidente'
                                            ];
                                            ?>
                                            <div class="col-12 col-sm-6">
                                                <label for="">Hierarquia mínima</label>
                                                <select name="minimum_hierarchical_level" class="form-control">
                                                    <?php
                                                    foreach ($hierarchicalLevel as $value => $label) {
                                                        echo '<option value="' . $value . '"' . (($curriculumVitae['minimum_hierarchical_level'] ?? '') == $value ? ' selected' : '') . '>' . $label . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <label for="">Hierarquia máxima</label>
                                                <select name="maximum_hierarchical_level" class="form-control">
                                                    <?php
                                                    foreach ($hierarchicalLevel as $value => $label) {
                                                        echo '<option value="' . $value . '"' . (($curriculumVitae['maximum_hierarchical_level'] ?? '') == $value ? ' selected' : '') . '>' . $label . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-4">
                                                <label for="">Pretensão salarial mínima</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"
                                                              id="addon_minimum_wage_claim">$</span>
                                                    </div>
                                                    <input type="text" name="minimum_wage_claim"
                                                           class="form-control text-right money"
                                                           maxlength="13" aria-label="Pretensão salarial mínima"
                                                           aria-describedby="addon_minimum_wage_claim"
                                                           value="<?= !empty($curriculumVitae['minimum_wage_claim']) ? number_format($curriculumVitae['minimum_wage_claim'], 2, ',', '.') : ''; ?>">
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <label for="">Pretensão salarial máxima</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"
                                                              id="addon_maximum_wage_claim">$</span>
                                                    </div>
                                                    <input type="text" name="maximum_wage_claim"
                                                           class="form-control text-right money"
                                                           maxlength="13" aria-label="Pretensão salarial máxima"
                                                           aria-describedby="addon_maximum_wage_claim"
                                                           value="<?= !empty($curriculumVitae['maximum_wage_claim']) ? number_format($curriculumVitae['maximum_wage_claim'], 2, ',', '.') : ''; ?>">
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <!--<div class="row">
                                            <div class="col">
                                                <label for="">Competências técnicas (Matemática Financeira, Programação
                                                    Web...)</label>
                                                <textarea type="text" class="form-control tagsinput" rows="5"
                                                          id="meta_keyword"
                                                          name="meta_keyword"><? /*= $curriculumVitae['meta_keyword'] ?? ''; */ ?></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>-->
                                        <div class="row">
                                            <div class="col">
                                                <label for="">Áreas de atuação de interesse (Informática, Contabilidade,
                                                    Recursos
                                                    Humanos...)</label>
                                                <textarea type="text" class="form-control tagsinput" rows="5"
                                                          id="category_preferences"
                                                          name="category_preferences"><?= $curriculumVitae['category_preferences'] ?? ''; ?></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>

                                        <hr>
                                        <div class="row">
                                            <div class="col-12">
                                                <button type="button" class="btn btn-primary"
                                                        onclick="save_professional_goals();">
                                                    Salvar alterações
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane" id="tab_7" role="tabpanel" aria-labelledby="id_tab_7">
                                    <div class="row">
                                        <h4 class="col">Redes sociais</h4>
                                    </div>
                                    <br>
                                    <form id="form_social_media" class="form" method="post">
                                        <?php $csrf->echoInputField(); ?>
                                        <input type="hidden" name="user_id"
                                               value="<?= $curriculumVitae['user_id'] ?? $_SESSION['user']['id']; ?>">

                                        <div class="row justify-content-center">
                                            <div class="col-12">
                                                <img src="<?php echo BASE_URL; ?>assets/uploads/social_media.png">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <label for="">Linkedin</label>
                                                <input type="text" class="form-control" name="linkedin"
                                                       value="<?= $curriculumVitae['linkedin'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <label for="">Twitter</label>
                                                <input type="text" class="form-control" name="twitter"
                                                       value="<?= $curriculumVitae['twitter'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <label for="">Facebook</label>
                                                <input type="text" class="form-control" name="facebook"
                                                       value="<?= $curriculumVitae['facebook'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <label for="">Instagram</label>
                                                <input type="text" class="form-control" name="instagram"
                                                       value="<?= $curriculumVitae['instagram'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <label for="">YouTube</label>
                                                <input type="text" class="form-control" name="youtube"
                                                       value="<?= $curriculumVitae['youtube'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <label for="">Blog</label>
                                                <input type="text" class="form-control" name="blog"
                                                       value="<?= $curriculumVitae['blog'] ?? ''; ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <!--<div class="col-12 col-sm-6">
                                                <label for="">Google+</label>
                                                <input type="text" class="form-control" name="google_plus"
                                                       value="<? /*= $curriculumVitae['google_plus'] ?? ''; */ ?>">
                                                <span class="help-block text-danger"></span>
                                            </div>-->
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-12">
                                                <button type="button" class="btn btn-primary"
                                                        onclick="save_social_media();">
                                                    Salvar alterações
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="tab-pane" id="tab_8" role="tabpanel" aria-labelledby="id_tab_8">
                                    <div class="row">
                                        <h4 class="col">Informações complementares</h4>
                                    </div>
                                    <br>
                                    <form id="form_additional_information" class="form-horizontal" method="post">
                                        <?php $csrf->echoInputField(); ?>
                                        <input type="hidden" name="user_id"
                                               value="<?= $curriculumVitae['user_id'] ?? $_SESSION['user']['id']; ?>">
                                        <input type="hidden" name="full_age"
                                               value="<?php echo date('Y') - date('Y', strtotime($curriculumVitae['birth_date'])); ?>">
                                        <div class="form-group row">
                                            <div class="col">
                                                <label for="abilities">Habilidades</label>
                                                <textarea class="form-control tagsinput" rows="5" id="abilities"
                                                          name="abilities"><?= $curriculumVitae['abilities'] ?? ''; ?></textarea>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-auto col-form-label" for="">Carteira de
                                                habilitação</label>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                           id="driving_license_a" name="driving_license_a" value="1"
                                                        <?= ($curriculumVitae['driving_license_a'] ?? '') === '1' ? ' checked' : ''; ?>>
                                                    <label class="form-check-label" for="driving_license_a">A</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                           id="driving_license_b" name="driving_license_b" value="1"
                                                        <?= ($curriculumVitae['driving_license_b'] ?? '') === '1' ? ' checked' : ''; ?>>
                                                    <label class="form-check-label" for="driving_license_b">B</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                           id="driving_license_c" name="driving_license_c" value="1"
                                                        <?= ($curriculumVitae['driving_license_c'] ?? '') === '1' ? ' checked' : ''; ?>>
                                                    <label class="form-check-label" for="driving_license_c">C</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                           id="driving_license_d" name="driving_license_d" value="1"
                                                        <?= ($curriculumVitae['driving_license_d'] ?? '') === '1' ? ' checked' : ''; ?>>
                                                    <label class="form-check-label" for="driving_license_d">D</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                           id="driving_license_e" name="driving_license_e" value="1"
                                                        <?= ($curriculumVitae['driving_license_e'] ?? '') === '1' ? ' checked' : ''; ?>>
                                                    <label class="form-check-label" for="driving_license_e">E</label>
                                                </div>
                                                <span id="driving_license" class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-auto col-form-label" for="">Veículo próprio</label>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                           id="own_car" name="own_car" value="1"
                                                        <?= ($curriculumVitae['own_car'] ?? '') === '1' ? ' checked' : ''; ?>>
                                                    <label class="form-check-label" for="own_car">Carro</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                           id="own_motorcycle" name="own_motorcycle" value="1"
                                                        <?= ($curriculumVitae['own_motorcycle'] ?? '') === '1' ? ' checked' : ''; ?>>
                                                    <label class="form-check-label" for="own_motorcycle">Moto</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                           id="own_truck" name="own_truck" value="1"
                                                        <?= ($curriculumVitae['own_truck'] ?? '') === '1' ? ' checked' : ''; ?>>
                                                    <label class="form-check-label" for="own_truck">Caminhão</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox"
                                                           id="other_own_vehicle" name="other_own_vehicle" value="1"
                                                        <?= ($curriculumVitae['other_own_vehicle'] ?? '') === '1' ? ' checked' : ''; ?>>
                                                    <label class="form-check-label"
                                                           for="other_own_vehicle">Outro</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-auto col-form-label" for="">Disponibilidade para
                                                viagens</label>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio"
                                                           name="availability_for_travel" id="availability_for_travel_1"
                                                           value="1"
                                                        <?= ($curriculumVitae['availability_for_travel'] ?? '') === '1' ? ' checked' : ''; ?>>
                                                    <label class="form-check-label"
                                                           for="availability_for_travel_1">Sim</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio"
                                                           name="availability_for_travel" id="availability_for_travel_0"
                                                           value="0"
                                                        <?= ($curriculumVitae['availability_for_travel'] ?? '') === '1' ? '' : ' checked'; ?>>
                                                    <label class="form-check-label"
                                                           for="availability_for_travel_0">Não</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-auto col-form-label" for="">Disponibilidade para
                                                mudanças</label>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio"
                                                           name="availability_for_relocation"
                                                           id="availability_for_relocation_1"
                                                           value="1"
                                                        <?= ($curriculumVitae['availability_for_relocation'] ?? '') === '1' ? ' checked' : ''; ?>>
                                                    <label class="form-check-label"
                                                           for="availability_for_relocation_1">Sim</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio"
                                                           name="availability_for_relocation"
                                                           id="availability_for_relocation_0"
                                                           value="0"
                                                        <?= ($curriculumVitae['availability_for_relocation'] ?? '') === '1' ? '' : ' checked'; ?>>
                                                    <label class="form-check-label"
                                                           for="availability_for_relocation_0">Não</label>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-12">
                                                <button type="button" class="btn btn-primary"
                                                        onclick="save_additional_information();">
                                                    Salvar alterações
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<?php require_once('scripts_js.php'); ?>

    <script src="<?php echo BASE_URL; ?>js/inputmask.extensions.js"></script>
    <script src="<?php echo BASE_URL; ?>js/inputmask.date.extensions.js"></script>
    <script src="<?php echo BASE_URL; ?>js/inputmask.js"></script>
    <script src="<?php echo BASE_URL; ?>js/jquery.maskMoney.min.js"></script>
    <script src="<?php echo BASE_URL; ?>js/tagsinput.js"></script>

    <script>
        $('ul.nav-pills li:eq(' + '<?php echo $activePill; ?>' + ') a').tab('show')

        $('.tagsinput').tagsinput({
            'trimValue': true
        });

        $(document).ready(function () {
            $('#meta_keyword, #category_preferences, #abilities').tagsinput('removeAll');
            var meta_keyword = <?= json_encode(explode(',', $curriculumVitae['meta_keyword'] ?? '')); ?>;
            var category_preferences = <?= json_encode(explode(',', $curriculumVitae['category_preferences'] ?? '')); ?>;
            var abilities = <?= json_encode(explode(',', $curriculumVitae['abilities'] ?? '')); ?>;
            $.each(meta_keyword, function (index, value) {
                $('#meta_keyword').tagsinput('add', value);
            });
            $.each(category_preferences, function (index, value) {
                $('#category_preferences').tagsinput('add', value);
            });
            $.each(abilities, function (index, value) {
                $('#abilities').tagsinput('add', value);
            });
        });


        // $('.cpf').inputmask({'mask': '999.999.999-99', 'greedy': false});
        // $('.rg').inputmask({'mask': '99.999.999-9', 'greedy': false});
        // $('.zip_code').inputmask({'mask': '99999-999', 'clearIncomplete': false});
        // $('.date').inputmask({
        //     'showMaskOnHover': false,
        //     'showMaskOnFocus': false
        // });
        $('.year').inputmask({'mask': '9999', 'greedy': false});
        $(".money").maskMoney({
            'decimal': ',',
            'thousands': '.'
        });

        /*$('.money').inputmask({
            'mask': '(.999){+|1},00',
            'positionCaretOnClick': 'radixFocus',
            'radixPoint': ',',
            '_radixDance': true,
            'numericInput': true,
            'placeholder': '0',
            'definitions': {
                '0': {
                    'validator': '[0-9\uFF11-\uFF19]'
                }
            }
        });*/


        function find_zip_code() {
            var zip_code = $('#tab_2 input[name="zip_code"]').val();
            if (zip_code.length === 0) {
                $('#tab_2 form [name="zip_code"]').parent('.form-group').addClass('has-error');
                $('#tab_2 form [name="zip_code"] + span.help-block').html('O CEP é obrigatório');
                return false;
            }
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/findZipCode'; ?>',
                'data': {'zip_code': zip_code},
                'type': 'GET',
                'beforeSend': function () {
                    $('#btn_find_zip_code').html('<i class="fa fa-search"></i> Buscando...').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        $('#tab_2 form [name="zip_code"]').parent('.form-group').addClass('has-error');
                        $('#tab_2 form [name="zip_code"] + span.help-block').html(json.erro);
                    } else {
                        $('#zip_code_help').html('');
                        $.each(json, function (key, value) {
                            $('#tab_2 form [name="' + key + '"]').parent('.form-group').removeClass('has-error');
                            $('#tab_2 form [name="' + key + '"] ~ span.help-block').text('');
                            $('#tab_2 form [name="' + key + '"]').val(value);
                        });
                    }
                },
                'complete': function () {
                    $('#btn_find_zip_code').html('<i class="fa fa-search"></i> Buscar CEP').prop('disabled', false);
                }
            });
        }


        $('#table_professional_experience').dataTable({
            'info': false,
            'searching': false,
            'lengthChange': false,
            'data': <?php echo json_encode($professionalExperience); ?>,
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-center',
                    'targets': [1, 2, 3, 4]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'targets': [-1]
                }
            ]
        });


        $('#table_academic_training').dataTable({
            'info': false,
            'searching': false,
            'lengthChange': false,
            'data': <?php echo json_encode($academicTraining); ?>,
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-center',
                    'targets': [1, 2, 3, 4]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'targets': [-1]
                }
            ]
        });


        $('#table_language').dataTable({
            'info': false,
            'searching': false,
            'lengthChange': false,
            'data': <?php echo json_encode($language); ?>,
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 1]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'targets': [-1]
                }
            ]
        });


        function add_professional_experience() {
            //$('#form_professional_experience [name="office"]').val(<?//= $curriculumVitae['office'] ?? $_SESSION['user']['office'] ?? null; ?>//);
            $('#keywords, #keywords_penult, #keywords_antipenult').tagsinput('removeAll');
            $('#modal_professional_experience').modal('show');
        }


        function edit_professional_experience(id) {
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/getProfessionalExperience'; ?>',
                'data': {'id': id},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            if ($('#form_professional_experience [name="' + key + '"]').is(':checkbox') === false) {
                                $('#form_professional_experience [name="' + key + '"]').val(value);
                            } else {
                                $('#form_professional_experience [name="' + key + '"]').prop('checked', value === '1');
                            }
                            $('#form_professional_experience [name="' + key + '"] ~ span.help-block').text('');
                            $('#keywords').tagsinput('removeAll');
                            json.keywords.split(',').forEach(function (v) {
                                $('#keywords').tagsinput('add', v);
                            })
                            $('#keywords_penult').tagsinput('removeAll');
                            json.keywords_penult.split(',').forEach(function (v) {
                                $('#keywords_penult').tagsinput('add', v);
                            })
                            $('#keywords_antipenult').tagsinput('removeAll');
                            json.keywords_antipenult.split(',').forEach(function (v) {
                                $('#keywords_antipenult').tagsinput('add', v);
                            })
                        });
                        $('#modal_professional_experience').modal('show');
                    }
                }
            });
        }


        function edit_academic_training(id) {
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/getAcademicTraining'; ?>',
                'data': {'id': id},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_academic_training [name="' + key + '"]').val(value);
                            $('#form_academic_training [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_academic_training').modal('show');
                    }
                }
            });
        }


        function edit_language(id) {
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/getLanguage'; ?>',
                'data': {'id': id},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_language [name="' + key + '"]').val(value);
                            $('#form_language [name="' + key + '"] ~ span.help-block').text('');
                        });
                        $('#modal_language').modal('show');
                    }
                }
            });
        }


        function delete_photo() {
            if (confirm('Deseja excluir a foto?')) {
                $.ajax({
                    'url': '<?php echo BASE_URL . 'UserCV.php/deletePhoto'; ?>',
                    'data': {
                        'user_id': $('#form_identification [name="user_id"]').val()
                    },
                    'beforeSend': function () {
                        $('#form_identification .btn').prop('disabled', true);
                        $('#form_identification .form-group').removeClass('has-error');
                        $('#form_identification span.help-block').text('');
                    },
                    'success': function (json) {
                        if (json.status) {
                            location.reload();
                        } else {
                            $.each(json, function (key, value) {
                                $('#form_identification [name="' + key + '"]').parent('.form-group').addClass('has-error');
                                $('#form_identification [name="' + key + '"] ~ span.help-block').text(value);
                            });
                        }
                    },
                    'complete': function () {
                        $('#form_identification .btn').prop('disabled', false);
                    }
                });
            }
        }


        function save_identification() {
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/identification'; ?>',
                'data': new FormData($('#form_identification')[0]),
                'enctype': 'multipart/form-data',
                'processData': false,
                'contentType': false,
                'cache': false,
                'dataType': 'json',
                'type': 'POST',
                'beforeSend': function () {
                    $('#form_identification .form-group').removeClass('has-error');
                    $('#form_identification span.help-block').text('');
                },
                'success': function (json) {
                    if (json.status) {
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_identification [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_identification [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }

        function save_localization() {
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/localization'; ?>',
                'data': $('#form_localization').serialize(),
                'beforeSend': function () {
                    $('#form_localization .form-group').removeClass('has-error');
                    $('#form_localization span.help-block').text('');
                },
                'success': function (json) {
                    if (json.status) {
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_localization [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_localization [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_professional_experience() {
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/professionalExperience'; ?>',
                'data': $('#form_professional_experience').serialize(),
                'beforeSend': function () {
                    $('#form_professional_experience .form-group').removeClass('has-error');
                    $('#form_professional_experience span.help-block').text('');
                },
                'success': function (json) {
                    if (json.result) {
                        $('#modal_professional_experience').modal('hide');

                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professional_experience [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_professional_experience [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_academic_training() {
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/academicTraining'; ?>',
                'data': $('#form_academic_training').serialize(),
                'beforeSend': function () {
                    $('#form_academic_training .form-group').removeClass('has-error');
                    $('#form_academic_training span.help-block').text('');
                },
                'success': function (json) {
                    if (json.result) {
                        $('#modal_academic_training').modal('hide');
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_academic_training [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_academic_training [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_language() {
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/language'; ?>',
                'data': $('#form_language').serialize(),
                'beforeSend': function () {
                    $('#form_language .form-group').removeClass('has-error');
                    $('#form_language span.help-block').text('');
                },
                'success': function (json) {
                    if (json.status) {
                        $('#modal_language').modal('hide');

                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_language [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_language [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_professional_goals() {
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/professionalGoals'; ?>',
                'data': $('#form_professional_goals').serialize(),
                'beforeSend': function () {
                    $('#form_professional_goals .form-group').removeClass('has-error');
                    $('#form_professional_goals span.help-block').text('');
                },
                'success': function (json) {
                    if (json.status) {
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_professional_goals [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_professional_goals [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_social_media() {
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/socialMedia'; ?>',
                'data': $('#form_social_media').serialize(),
                'beforeSend': function () {
                    $('#form_social_media .form-group').removeClass('has-error');
                    $('#form_social_media span.help-block').text('');
                },
                'success': function (json) {
                    if (json.status) {
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_social_media [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_social_media [name="' + key + '"] ~ span.help-block').text(value);
                        });
                    }
                }
            });
        }


        function save_additional_information() {
            $.ajax({
                'url': '<?php echo BASE_URL . 'UserCV.php/additionalInformation'; ?>',
                'data': $('#form_additional_information').serialize(),
                'beforeSend': function () {
                    $('#form_additional_information .form-group').removeClass('has-error');
                    $('#form_additional_information span.help-block').text('');
                },
                'success': function (json) {
                    if (json.status) {
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            $('#form_additional_information [name="' + key + '"]').parent('.form-group').addClass('has-error');
                            $('#form_additional_information [name="' + key + '"] ~ span.help-block').text(value);
                        });
                        if (json.driving_license) {
                            $('#driving_license').text(json.driving_license);
                        }
                    }
                }
            });
        }


        function delete_professional_experience(id) {
            if (confirm('Deseja excluir a experiência profissional da lista?')) {
                $.ajax({
                    'url': '<?php echo BASE_URL . 'UserCV.php/deleteProfessionalExperience'; ?>',
                    'data': {'id': id},
                    'success': function (json) {
                        if (json.status) {
                            location.reload();
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function delete_academic_training(id) {
            if (confirm('Deseja excluir o nível acadêmico da lista?')) {
                $.ajax({
                    'url': '<?php echo BASE_URL . 'UserCV.php/deleteAcademicTraining'; ?>',
                    'data': {'id': id},
                    'success': function (json) {
                        if (json.status) {
                            location.reload();
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }


        function delete_language(id) {
            if (confirm('Deseja excluir o idioma da lista?')) {
                $.ajax({
                    'url': '<?php echo BASE_URL . 'UserCV.php/deleteLanguage'; ?>',
                    'data': {'id': id},
                    'success': function (json) {
                        if (json.status) {
                            location.reload();
                        } else if (json.erro) {
                            alert(json.erro);
                        }
                    }
                });
            }
        }

    </script>

<?php require_once('footer.php'); ?>