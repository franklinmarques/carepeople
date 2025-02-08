<?php

include('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

$tab = $_GET['tab'] ?? '1';

$menuLabels = [
    '1' => 'Dados do paciente',
    '2' => 'Telefones úteis',
    '3' => 'Problemas de saúde',
    '4' => 'Estado físico',
    '5' => 'Estado mental',
    '6' => 'Medicamentos',
    '7' => 'Alimentação',
    '8' => 'Cuidados especiais',
    '9' => 'Preferências',
    '10' => 'Plano de trabalho',
];

$statement = $pdo->prepare('SELECT * FROM tbl_patients WHERE id = ?');
$statement->execute([$_GET['id'] ?? null]);
$pacient = $statement->fetch(PDO::FETCH_ASSOC);
$id = $pacient['id'] ?? '';
$name = $pacient['name'] ?? '';
$age = $pacient['age'] ?? '';
$genre = $pacient['genre'] ?? '';
$street = $pacient['street'] ?? '';
$number = $pacient['number'] ?? '';
$neighborhood = $pacient['neighborhood'] ?? '';
$cityId = $pacient['city_id'] ?? '';
$stateId = $pacient['state_id'] ?? '';
$zipCode = $pacient['zip_code'] ?? '';
$phone = $pacient['phone'] ?? '';


$statement = $pdo->prepare('SELECT a.state_id, a.state_code
                                     FROM tbl_states a
                                     ORDER BY a.state_code ASC');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$states = array_column($result, 'state_code', 'state_id');


$statement = $pdo->prepare('SELECT a.city_id, a.city_name 
                                          FROM tbl_cities a
                                          INNER JOIN tbl_states b ON b.state_id = a.state_id
                                          LEFT JOIN tbl_states c ON c.state_id = b.state_id AND c.state_capital_id = a.city_id
                                          WHERE b.state_id=?
                                          ORDER BY c.state_id DESC, a.city_name ASC');
$statement->execute([$stateId]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$cities = array_column($result, 'city_name', 'city_id');

?>

<style>

    a.list-group-item.active {
        background-color: <?= '#' . $color_front_end ?>;
    }

    @media only screen and (max-width: 575px) {
        a.list-group-item {
            padding: .5rem;
        }
    }

</style>

<div class="single-blog bg-area">
    <div class="container">
        <div class="row">
            <div class="col">
                <h4 class="color-theme font-weight-bold">Cadastro<span class="d-none d-md-inline"> de acompanhado</span>
                </h4>
            </div>
            <div class="col-auto align-self-end text-right mb-2">
                <a href="<?= APP_CUIDADOR_URL ?>index.php" class="btn btn-sm btn-primary">
                    <i class="fa fa-arrow-left"></i> Lista de acompanhados
                </a>
            </div>
        </div>
        <hr class="mt-4 mb-0 mb-md-4" style="border: 1px solid <?= '#' . $color_front_end ?>;">
        <div class="row">
            <div class="col-12 col-sm-3">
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
                    <div class="list-group collapse show list-group-flush" id="list-tab" role="tablist">
                        <?php foreach ($menuLabels as $i => $label): ?>
                            <a id="id_tab_<?= $i ?>" role="tab" aria-controls="tab_<?= $i ?>"
                               class="list-group-item list-group-item-action<?= $tab === $i ? ' active' : '' ?>"
                               href="#tab_<?= $i ?>" data-toggle="list"><?= $i ?>. <?= $label ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <br>
            </div>
            <div class="col-12 col-sm-9">
                <div class="card">
                    <div class="card-body">

                        <div class="tab-content">

                            <div class="tab-pane<?= $tab === '1' ? ' active' : '' ?>" id="tab_1">
                                <form action="#" id="form_patient" class="form-horizontal" autocomplete="off">
                                    <?php $csrf->echoInputField(); ?>
                                    <input type="hidden" name="id" value="<?= $id ?>">
                                    <div class="row">
                                        <div class="col mb-3">
                                            <label for="form_patient_name">Nome</label>
                                            <input type="text" id="form_patient_name" class="form-control"
                                                   name="name" value="<?= $name ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-2 mb-3">
                                            <label for="form_patient_name">Idade</label>
                                            <input type="text" id="form_patient_name" class="form-control"
                                                   name="age" value="<?= $age ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-auto mb-3">
                                            <label for="genre">Sexo</label>
                                            <select name="genre" id="genre" class="form-control">
                                                <option value=""<?= $genre === '' ? ' selected' : '' ?>>selecione...
                                                </option>
                                                <option value="M"<?= $genre === 'M' ? ' selected' : '' ?>>Masculino
                                                </option>
                                                <option value="F"<?= $genre === 'F' ? ' selected' : '' ?>>Feminino
                                                </option>
                                            </select>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mb-3">
                                            <label for="street">Rua/Av.</label>
                                            <input type="text" id="street" name="street" class="form-control"
                                                   value="<?= $street ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col mb-3">
                                            <label for="number">Número</label>
                                            <input type="text" id="number" name="number" class="form-control"
                                                   value="<?= $number ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col mb-3">
                                            <label for="phone">Telefone/WhatsApp</label>
                                            <input type="text" id="phone" class="form-control" name="phone"
                                                   value="<?= $phone ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-auto mb-3">
                                            <label for="form_patient_state_id">Estado</label>
                                            <select id="form_patient_state_id" name="state_id"
                                                    class="form-control" onchange="search_cities_personal_data();">
                                                <option value=""<?= empty($_SESSION['user']['state_id']) ? ' selected' : '' ?>>
                                                    Estado
                                                </option>
                                                <?php foreach ($states as $id => $stateCode): ?>
                                                    <option value="<?= $id ?>"<?= $id == $stateId ? ' selected' : '' ?>><?= $stateCode ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col mb-3">
                                            <label for="form_patient_city_id">Cidade</label>
                                            <select id="form_patient_city_id" name="city_id"
                                                    class="form-control">
                                                <option value=""<?= empty($_SESSION['user']['city_id']) ? ' selected' : '' ?>>
                                                    Cidade
                                                </option>
                                                <?php foreach ($cities as $id => $cityName): ?>
                                                    <option value="<?= $id ?>"<?= $id == $cityId ? ' selected' : '' ?>><?= $cityName ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col mb-3">
                                            <label for="neighborhood">Bairro</label>
                                            <input type="text" id="neighborhood" name="neighborhood"
                                                   class="form-control" value="<?= $neighborhood ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md-4 mb-3">
                                            <label for="zip_code">CEP (somente números)</label>
                                            <input type="text" id="zip_code" name="zip_code"
                                                   class="form-control zip_code" value="<?= $zipCode ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-auto form-group text-center">
                                            <br>
                                            <button id="btn_save_patient" class="btn btn-success" type="button"
                                                    onclick="save_patient();">
                                                Salvar
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane<?= $tab === '2' ? ' active' : '' ?>" id="tab_2">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h6>Contato - Informe os dados de referência profissional</h6>
                                    </div>
                                </div>
                                <form action="#" id="form_references" class="form-horizontal" autocomplete="off">
                                    <input type="hidden" name="id" value="<?= $references['id'] ?? '' ?>"/>
                                    <div class="row">
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="form_references_contact_name">Nome para contato</label>
                                            <input type="text" id="form_references_contact_name" name="contact_name"
                                                   class="form-control"
                                                   value="<?= $references['contact_name'] ?? '' ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="form_references_phone">Telefone/WhatsApp</label>
                                            <input type="text" id="form_references_phone" name="phone"
                                                   class="form-control" value="<?= $references['phone'] ?? '' ?>"
                                                   placeholder="(DDD) 9xxxx-xxxx">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="form_references_email">E-mail</label>
                                            <input type="text" id="form_references_email" name="email"
                                                   class="form-control" value="<?= $references['email'] ?? '' ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="form_references_working_period">Período de trabalho</label>
                                            <input type="text" id="form_references_working_period"
                                                   name="working_period" class="form-control"
                                                   value="<?= $references['working_period'] ?? '' ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label for="form_references_description_of_activities_carried_out">Descrição
                                                das atividades realizadas</label>
                                            <textarea id="form_references_description_of_activities_carried_out"
                                                      name="description_of_activities_carried_out"
                                                      class="form-control"
                                                      rows="3"><?= $references['description_of_activities_carried_out'] ?? '' ?></textarea>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <hr style="border-width: .25rem;">
                                    <div class="row">
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="form_reference_contact_name_2">Nome para contato</label>
                                            <input type="text" id="form_reference_contact_name_2"
                                                   name="contact_name_2" class="form-control"
                                                   value="<?= $references['contact_name_2'] ?? '' ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="form_references_phone_2">Telefone/WhatsApp</label>
                                            <input type="text" id="form_references_phone_2" name="phone_2"
                                                   class="form-control" value="<?= $references['phone_2'] ?? '' ?>"
                                                   placeholder="(DDD) 9xxxx-xxxx">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="form_references_email_2">E-mail</label>
                                            <input type="text" id="form_references_email_2" name="email_2"
                                                   class="form-control" value="<?= $references['email_2'] ?? '' ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 col-md-6 mb-3">
                                            <label for="form_references_working_period_2">Período de
                                                trabalho</label>
                                            <input type="text" id="form_references_working_period_2"
                                                   name="working_period_2" class="form-control"
                                                   value="<?= $references['working_period_2'] ?? '' ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label for="form_references_description_of_activities_carried_out_2">Descrição
                                                das atividades realizadas</label>
                                            <textarea id="form_references_description_of_activities_carried_out_2"
                                                      name="description_of_activities_carried_out_2"
                                                      class="form-control"
                                                      rows="3"><?= $references['description_of_activities_carried_out_2'] ?? '' ?></textarea>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <hr style="border-width: .25rem;">
                                    <div class="row">
                                        <div class="col-auto form-group text-center">
                                            <button id="btn_save_references" class="btn btn-success"
                                                    type="button" onclick="save_references();">
                                                Salvar
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane<?= $tab === '3' ? ' active' : '' ?>" id="tab_3">
                                <form action="#" id="form_access_data" class="form-horizontal" autocomplete="off">
                                    <div class="row">
                                        <div class="col">
                                            <label for="form_patient_email">E-mail *</label>
                                            <input type="email" id="form_patient_email" class="form-control"
                                                   name="email" value="<?= $_SESSION['user']['email'] ?>">
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <label for="form_patient_password">Senha</label>
                                            <input type="password" id="form_patient_password" name="password"
                                                   class="form-control password_access" autocomplete="new-password"
                                                   disabled>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <label for="form_patient_confirm_password">Confirmar senha</label>
                                            <input type="password" id="form_patient_confirm_password"
                                                   name="confirm_password" class="form-control password_access"
                                                   autocomplete="new-password" disabled>
                                            <span class="help-block text-danger"></span>
                                        </div>
                                    </div>
                                    <div class="row justify-content-between">
                                        <div class="col">
                                            <br>
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="edit_password_access"
                                                           name="edit_password">
                                                    Editar senha <span class="help-block text-danger"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-auto form-group text-center">
                                            <button id="btn_save_access_data" class="btn btn-success"
                                                    type="button" onclick="save_access_data();">
                                                Salvar
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane<?= $tab === '4' ? ' active' : '' ?>" id="tab_4">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h6>Insira uma foto de apresentação</h6>
                                    </div>
                                </div>
                                <form action="#" id="form_photo_video" class="form-horizontal"
                                      enctype="multipart/form-data" autocomplete="off">
                                    <div class="row">
                                        <div class="col-12 col-md">
                                            <div class="form-group">
                                                <label for="" class="col-sm-4 control-label">Foto Existente</label>
                                                <div class="col-sm-8">
                                                    <img src="<?= BASE_URL ?>assets/uploads/no-photo1.jpg"
                                                         class="existing-photo" style="height: 80px;" alt="">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="col-sm-4 control-label">Alterar foto</label>
                                                <div class="col-sm-8">
                                                    <input type="file" name="photo" accept="image/*">
                                                    <span class="help-block text-danger"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-auto form-group text-center">
                                            <button id="btn_save_photo_video" class="btn btn-success"
                                                    type="button" onclick="save_photo_video();">
                                                Salvar
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="tab-pane<?= $tab === '5' ? ' active' : '' ?>" id="tab_5">
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row justify-content-between">
                                            <div class="col">
                                                <h6>Assinale as categorias as quais você deseja atuar (máximo
                                                    3)</h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button" class="btn btn-success"
                                                        id="btn_save_professional_services"
                                                        onclick="save_area_of_activity();">Salvar
                                                </button>
                                            </div>
                                        </div>
                                        <form id="form_professional_service" class="form" action="#" method="post"
                                              autocomplete="off">
                                            <?php /*foreach ($professionalServices as $professionalService): */ ?><!--
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                           name="service[<?php /*= $professionalService['id'] */ ?>]"
                                                           id="service_<?php /*= $professionalService['id'] */ ?>"
                                                           value="<?php /*= $professionalService['id'] */ ?>"<?php /*= $professionalService['service_id'] ? ' checked' : '' */ ?>>
                                                    <label class="form-check-label"
                                                           for="service_<?php /*= $professionalService['id'] */ ?>">
                                                        <?php /*= $professionalService['name'] */ ?>
                                                    </label>
                                                </div>
                                            --><?php /*endforeach; */ ?>
                                        </form>
                                        <br>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '6' ? ' active' : '' ?>" id="tab_6">
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row justify-content-between">
                                            <div class="col">
                                                <h6>Clique no botão <span
                                                            class="text-nowrap">"+ Especialidade"</span> e
                                                    informe a seus clientes suas especialidades ou atividades
                                                    especiais que você está apto a executar</h6>
                                            </div>
                                            <div class="col-auto">
                                                <button type="button" class="btn btn-outline-primary"
                                                        onclick="add_professional_service_provided();">
                                                        <span class="d-none d-sm-block">
                                                            <i class="fa fa-plus"></i> Especialidade</span>
                                                    <span class="d-block d-sm-none"><i
                                                                class="fa fa-plus"></i></span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="table_professional_services_provided"
                                                   class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr>
                                                    <th scope="col">Especialidades</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div id="modal_professional_service_provided" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_professional_service_provided" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <input type="hidden" name="id" value="">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label for="form_professional_service_provided_description">Serviço
                                                                prestado</label>
                                                            <textarea
                                                                    id="form_professional_service_provided_description"
                                                                    name="description" class="form-control"
                                                                    rows="3"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success"
                                                        id="btn_save_professional_service_provided"
                                                        onclick="save_specialties();">Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '7' ? ' active' : '' ?>" id="tab_7">
                                <div class="row">
                                    <div class="col">
                                        <h6>Clique no botão "+ Curso/Formação" e informe a seus clientes sua
                                            capacitação</h6>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-outline-primary"
                                                onclick="add_professional_course();">
                                                <span class="d-none d-sm-block">
                                                    <i class="fa fa-plus"></i> Curso/Formação</span>
                                            <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                        </button>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="table_professional_courses"
                                           class="table table-striped table-sm"
                                           style="width: 100%;">
                                        <thead>
                                        <tr>
                                            <th scope="col">Nome</th>
                                            <th scope="col">Ano</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Ações</th>
                                        </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <div id="modal_professional_course" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Curso/Formação</h4>
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_professional_course" class="form"
                                                      action="#" method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label for="form_professional_course_course">Curso</label>
                                                            <input type="text" class="form-control"
                                                                   id="form_professional_course_course"
                                                                   name="course">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 col-md-3">
                                                            <label for="form_professional_course_year">Ano</label>
                                                            <input type="text" class="form-control year"
                                                                   name="year" id="form_professional_course_year">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label for="form_professional_course_status">Status</label>
                                                            <select id="form_professional_course_status"
                                                                    name="status" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="Cursando">Cursando</option>
                                                                <option value="Incompleto">Incompleto</option>
                                                                <option value="Completo">Completo</option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success"
                                                        id="btn_save_professional_course"
                                                        onclick="save_professional_course();">Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '8' ? ' active' : '' ?>" id="tab_8">
                                <div class="row justify-content-between">
                                    <div class="col-12 col-md">
                                        <div class="col">
                                            <h6>Clique no botão "+ Experiência/Vivência" e informe a seus clientes,
                                                as suas experiências e vivências profissionais diferenciais</h6>
                                        </div>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-outline-primary"
                                                    onclick="add_professional_experience();">
                                                <span class="d-none d-sm-block">
                                                    <i class="fa fa-plus"></i> Experiência/Vivência</span>
                                                <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="table_professional_experiences"
                                                   class="table table-striped table-sm"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr>
                                                    <th scope="col">Experiência/vivência</th>
                                                    <th scope="col">Ações</th>
                                                </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <!--<div class="col-12 col-md">
                                            <hr class="d-block d-md-none">
                                            <div class="alert alert-primary"><strong>Selecione das opções abaixo as
                                                    habilidades específicas para cuidadores, auxiliares de enfermagem e
                                                    enfermeiros</strong></div>
                                            <br>
                                            <div class="row">
                                                <div class="col">
                                                    <h4>Experiências:</h4>
                                                </div>
                                                <div class="col-auto">
                                                    <button type="button" class="btn btn-success"
                                                            id="btn_save_professional_specialties"
                                                            onclick="save_professional_specialties();">Salvar
                                                    </button>
                                                </div>
                                            </div>
                                            <hr>
                                            <form id="form_professional_specialties" class="form" action="#"
                                                  method="post"
                                                  autocomplete="off">
                                                <?php /*foreach ($professionalSpecialties as $professionalSpecialty): */ ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                               name="specialty_id[<?php /*= $professionalSpecialty['id'] */ ?>]"
                                                               id="specialty_id_<?php /*= $professionalSpecialty['id'] */ ?>"
                                                               value="<?php /*= $professionalSpecialty['id'] */ ?>"<?php /*= $professionalSpecialty['checked'] ? ' checked' : '' */ ?>>
                                                        <label class="form-check-label"
                                                               for="specialty_id_<?php /*= $professionalSpecialty['id'] */ ?>">
                                                            <?php /*= $professionalSpecialty['description'] */ ?>
                                                        </label>
                                                    </div>
                                                <?php /*endforeach; */ ?>
                                            </form>
                                        </div>-->
                                </div>
                                <div id="modal_professional_experience" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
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
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label for="form_professional_experience_description">Experiência
                                                                (descreva aqui a sua experiência)</label>
                                                            <textarea id="form_professional_experience_description"
                                                                      name="description" rows="5"
                                                                      class="form-control"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success"
                                                        id="btn_save_professional_experience"
                                                        onclick="save_professional_experience();">Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '9' ? ' active' : '' ?>" id="tab_9">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h6>Clique no botão "+ Preferência" e informe a seus clientes suas
                                            preferências profissionais. Exemplo: cuidar de crianças, cuidar de
                                            senhoras...</h6>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-outline-primary"
                                                onclick="add_professional_preference();">
                                                <span class="d-none d-sm-block">
                                                    <i class="fa fa-plus"></i> Preferência</span>
                                            <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                        </button>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="table_professional_preferences" class="table table-striped table-sm"
                                           style="width: 100%;">
                                        <thead>
                                        <tr>
                                            <th scope="col">Preferência</th>
                                            <th scope="col">Ações</th>
                                        </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <div id="modal_professional_preference" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Preferência</h4>
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_professional_preference" class="form" action="#"
                                                      method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label for="form_professional_preference_description">Preferência
                                                                (descreva aqui a sua preferência
                                                                profissional)</label>
                                                            <textarea id="form_professional_preference_description"
                                                                      name="description" rows="5"
                                                                      class="form-control"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success"
                                                        id="btn_save_professional_preference"
                                                        onclick="save_professional_preference();">Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '10' ? ' active' : '' ?>" id="tab_10">
                                <div class="row justify-content-between">
                                    <div class="col">
                                        <h6>Clique no botão "+ Restrição" e informe a seus clientes se você tem
                                            alguma restrição em seus serviços como, por exemplo: "Não atendo a
                                            homens com mais de 70 anos"...</h6>
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-outline-primary"
                                                onclick="add_professional_restriction();">
                                                <span class="d-none d-sm-block">
                                                    <i class="fa fa-plus"></i> Restrição</span>
                                            <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                        </button>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="table_professional_restrictions" class="table table-striped table-sm"
                                           style="width: 100%;">
                                        <thead>
                                        <tr>
                                            <th scope="col">Restrição</th>
                                            <th scope="col">Ações</th>
                                        </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <div id="modal_professional_restriction" class="modal fade" tabindex="-1"
                                     role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_professional_restriction" class="form" action="#"
                                                      method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="id" value="">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label for="form_professional_restriction_description">Restrição
                                                                (descreva aqui a sua
                                                                restrição)</label>
                                                            <textarea id="form_professional_restriction_description"
                                                                      name="description" rows="5"
                                                                      class="form-control"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success"
                                                        id="btn_save_professional_restriction"
                                                        onclick="save_professional_restriction();">Salvar
                                                </button>
                                                <button type="button" class="btn btn-light" data-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '11' ? ' active' : '' ?>" id="tab_11">
                                <div class="row justify-content-between">
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-outline-primary"
                                                onclick="add_job_exchange();">
                                                <span class="d-none d-sm-block"><i
                                                            class="fa fa-plus"></i> Adicionar plantão</span>
                                            <span class="d-block d-sm-none"><i class="fa fa-plus"></i></span>
                                        </button>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="table_job_exchanges" class="table table-striped table-sm"
                                           style="width: 100%;">
                                        <thead>
                                        <tr>
                                            <th scope="col">Data de publicação</th>
                                            <th scope="col">Profissional requisitado</th>
                                            <th scope="col">UF</th>
                                            <th scope="col">Cidade</th>
                                            <th scope="col">Ações</th>
                                        </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>

                                <div id="modal_job_exchange" class="modal fade" tabindex="-1" role="dialog">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Adicionar plantão</h4>
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="form_job_exchange" class="form" action="#"
                                                      method="post" autocomplete="off">
                                                    <?php $csrf->echoInputField(); ?>
                                                    <input type="hidden" name="exchange_id" value="">
                                                    <input type="hidden" name="company_id"
                                                           value="<?= $_SESSION['user']['id'] ?? '' ?>">
                                                    <div class="row">
                                                        <div class="col-12 col-md-7">
                                                            <label for="form_job_exchange_requested_professional">Profissional
                                                                desejado *</label>
                                                            <input type="text" class="form-control"
                                                                   id="form_job_exchange_requested_professional"
                                                                   name="requested_professional"
                                                                   placeholder="Profissional desejado">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md-3">
                                                            <label for="form_job_exchange_publication_date">Data de
                                                                publicação *</label>
                                                            <input type="text" class="form-control text-center date"
                                                                   id="form_job_exchange_publication_date"
                                                                   name="publication_date" placeholder="dd/mm/aaaa">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col">
                                                            <label for="form_job_exchange_keywords">Palavras-chave
                                                                (Cuidador, enfermeiro, dentista, médico...)</label>
                                                            <textarea id="form_job_exchange_keywords" type="text"
                                                                      class="form-control tagsinput"
                                                                      data-role="tagsinput"
                                                                      name="keywords"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 col-md-7">
                                                            <label for="form_job_exchange_contractor_name">Contratante
                                                                *</label>
                                                            <input type="text" class="form-control"
                                                                   id="form_job_exchange_contractor_name"
                                                                   name="contractor_name"
                                                                   placeholder="Nome do contratante">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md-3">
                                                            <label for="form_job_exchange_contractor_type">Tipo de
                                                                contratante *</label>
                                                            <select id="form_job_exchange_contractor_type"
                                                                    name="contractor_type" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="1">Pessoa física</option>
                                                                <option value="2">Pessoa jurídica</option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md-2">
                                                            <label for="form_job_exchange_status">Status *</label>
                                                            <select id="form_job_exchange_status" name="status"
                                                                    class="form-control">
                                                                <option value="1">Aberta</option>
                                                                <option value="2">Fechada</option>
                                                                <option value="3">Proc. seletivo</option>
                                                                <option value="4">Inativa</option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 col-md-2">
                                                            <label for="form_job_exchange_state_id">Estado</label>
                                                            <select id="form_job_exchange_state_id" name="state_id"
                                                                    class="form-control"
                                                                    onchange="search_job_exchange_cities();">
                                                                <option value="">selecione...</option>
                                                                <?php foreach ($states as $stateId => $stateCode): ?>
                                                                    <option value="<?= $stateId ?>"<?= $stateId == '35' ? ' selected' : '' ?>><?= $stateCode ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md-4">
                                                            <label for="form_job_exchange_city_id">Cidade</label>
                                                            <select id="form_job_exchange_city_id" name="city_id"
                                                                    class="form-control">
                                                                <option value="">selecione...</option>
                                                                <?php foreach ($cities as $cityId => $cityName): ?>
                                                                    <option value="<?= $cityId ?>"><?= $cityName ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md-3">
                                                            <label for="form_job_exchange_workday">Jornada de
                                                                trabalho</label>
                                                            <select id="form_job_exchange_workday" name="workday"
                                                                    class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="1">Período integral</option>
                                                                <option value="2">Meio período</option>
                                                                <option value="3">Escala</option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>

                                                        <div class="col-12 col-md-3">
                                                            <label for="form_job_exchange_type_of_contract">Tipo de
                                                                contrato</label>
                                                            <select id="form_job_exchange_type_of_contract"
                                                                    name="type_of_contract" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="Autônomo">Autônomo</option>
                                                                <option value="CLT">CLT</option>
                                                                <option value="PJ">PJ</option>
                                                                <option value="MEI">MEI</option>
                                                                <option value="Temporário">Temporário</option>
                                                                <option value="Estágio">Estágio</option>
                                                                <option value="Jovem aprendiz">Jovem aprendiz
                                                                </option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 col-md-6">
                                                            <label for="form_job_exchange_work_schedule">Horário de
                                                                trabalho</label>
                                                            <input type="text" class="form-control"
                                                                   id="form_job_exchange_work_schedule"
                                                                   name="work_schedule"
                                                                   placeholder="Horário de trabalho">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label for="form_job_exchange_weekdays">Dias da
                                                                semana</label>
                                                            <input type="text" class="form-control"
                                                                   id="form_job_exchange_weekdays"
                                                                   name="weekdays"
                                                                   placeholder="Dias da semana">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 col-md-6">
                                                            <label for="form_job_exchange_contact_email">E-mail para
                                                                contato</label>
                                                            <input type="text" class="form-control"
                                                                   id="form_job_exchange_contact_email"
                                                                   name="contact_email"
                                                                   placeholder="E-mail para contato">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label for="form_job_exchange_contact_phone">Telefone
                                                                para contato</label>
                                                            <input type="text" class="form-control"
                                                                   id="form_job_exchange_contact_phone"
                                                                   name="contact_phone"
                                                                   placeholder="Telefone para contato">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col">
                                                            <label for="form_job_exchange_contact_name">Pessoas de
                                                                contato</label>
                                                            <input type="text" class="form-control"
                                                                   id="form_job_exchange_contact_name"
                                                                   name="contact_name"
                                                                   placeholder="Pessoas de contato">
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label for="form_job_exchange_description_of_activities">Descrição
                                                                das atividades</label>
                                                            <textarea type="text" class="form-control"
                                                                      id="form_job_exchange_description_of_activities"
                                                                      name="description_of_activities"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label for="form_job_exchange_required_training">Formação
                                                                requerida</label>
                                                            <textarea type="text" class="form-control"
                                                                      id="form_job_exchange_required_training"
                                                                      name="required_training"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 col-md-6">
                                                            <label for="form_job_exchange_minimum_schooling_required">Escolaridade
                                                                mínima requerida</label>
                                                            <select id="form_job_exchange_minimum_schooling_required"
                                                                    name="minimum_schooling_required"
                                                                    class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="0">Nenhuma</option>
                                                                <option value="1">Ensino fundamental completo
                                                                </option>
                                                                <option value="2">Ensino médio completo</option>
                                                                <option value="3">Ensino técnico (nível médio)
                                                                </option>
                                                                <option value="4">Ensino superior completo</option>
                                                                <option value="5">Pós-graduação completa</option>
                                                                <option value="6">Mestrado</option>
                                                                <option value="7">Doutorado</option>
                                                            </select>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                        <div class="col-12 col-md-3">
                                                            <label for="">Remuneração</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                        <span class="input-group-text"
                                                                              id="addon_salary">$</span>
                                                                </div>
                                                                <input type="text" name="salary"
                                                                       class="form-control text-right money"
                                                                       maxlength="13"
                                                                       aria-label="Pretensão salarial"
                                                                       aria-describedby="addon_salary">
                                                                <span class="help-block text-danger"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-3">
                                                            <label for="form_job_exchange_compensation_type">Tipo de
                                                                remuneração</label>
                                                            <select id="form_job_exchange_compensation_type"
                                                                    name="compensation_type" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="1">Por mês</option>
                                                                <option value="2">Por dia</option>
                                                                <option value="3">Por hora</option>
                                                                <option value="4">Por job</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label for="form_job_exchange_benefits">Benefícios</label>
                                                            <textarea type="text" class="form-control"
                                                                      id="form_job_exchange_benefits"
                                                                      name="benefits"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <label for="form_job_exchange_practical_experience_required">Experiência
                                                                prática requerida</label>
                                                            <textarea type="text" class="form-control"
                                                                      id="form_job_exchange_practical_experience_required"
                                                                      name="practical_experience_required"></textarea>
                                                            <span class="help-block text-danger"></span>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-primary"
                                                        onclick="save_job_exchange();">
                                                    Salvar plantão
                                                </button>
                                                <button type="button" class="btn btn-default" data-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane<?= $tab === '12' ? ' active' : '' ?>" id="tab_12">
                                <div class="row justify-content-between">
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-outline-primary"
                                                onclick="search_exchanges();">Procurar
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <h6 class="col">
                                        <strong>Preencha os campos abaixo e acione o botão "Procurar"</strong>
                                    </h6>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-12 col-md">
                                        <div class="row">
                                            <div class="col">
                                                <label for="office2">Sua profissão (Cuidador, enfermeiro, dentista,
                                                    médico...)</label>
                                                <input autocomplete="off" type="text" id="office2"
                                                       class="form-control" placeholder="Todas"
                                                       value="">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-auto">
                                                <label for="st2">Estado</label>
                                                <select id="st2" class="form-control"
                                                        onchange="search_cities_shifts();">
                                                    <option value=""<?= empty($_SESSION['user']['state_code']) ? ' selected' : '' ?>>
                                                        Todos
                                                    </option>
                                                    <?php foreach ($states as $stateCode): ?>
                                                        <option value="<?= $stateCode ?>"<?= $_SESSION['user']['state_code'] == $stateCode ? ' selected' : '' ?>><?= $stateCode ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                            <div class="col">
                                                <label for="ct2">Cidade</label>
                                                <select id="ct2" class="form-control">
                                                    <option value=""<?= empty($_SESSION['user']['city_name']) ? ' selected' : '' ?>>
                                                        Todas
                                                    </option>
                                                    <?php foreach ($cities as $cityName): ?>
                                                        <option value="<?= $cityName ?>"<?= $_SESSION['user']['city_name'] == $cityName ? ' selected' : '' ?>><?= $cityName ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <span class="help-block text-danger"></span>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col">
                                                <label for="lc2">Bairro</label>
                                                <input autocomplete="off" type="text" id="lc2" class="form-control"
                                                       value="" placeholder="Todos">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md d-none d-md-block">
                                        <img src="<?= BASE_URL ?>assets/uploads/Vagas1.jpg" alt="">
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

<?php include('scripts_js.php'); ?>

<script>

    function search_cities_personal_data() {
        let id = $('#form_patient [name="state_id"]').val();
        $.ajax({
            url: '<?= BASE_URL . 'User.php/searchCities' ?>',
            type: 'GET',
            data: {id: id},
            beforeSend: function () {
                $('#form_patient [name="state_id"], #form_patient [name="city_id"]').prop('disabled', true);
            },
            success: function (json) {
                $('#form_patient [name="city_id"]').html(json.cities);
            },
            complete: function () {
                $('#form_patient [name="state_id"], #form_patient [name="city_id"]').prop('disabled', false);
            }
        });
    }

    function save_patient() {
        $.ajax({
            url: '<?= APP_CUIDADOR_URL . 'Patient.php/savePatient' ?>',
            type: 'POST',
            data: $('#form_patient').serialize(),
            beforeSend: function () {
                $('#btn_save_patient').prop('disabled', true);
            },
            success: function (json) {
                if (json.status) {
                    location.href = '<?= APP_CUIDADOR_URL ?>cadastro-de-acompanhado.php?id=' + json.id + '&tab=2';
                } else {
                    $.each(json, function (key, value) {
                        let elem = '#form_patient [name="' + key + '"]';
                        if (key === 'user_id') {
                            alert(value);
                        } else {
                            $(elem).parent('.form-group').addClass('has-error');
                            $(elem + ' ~ span.help-block').text(value);
                        }
                    });
                }
            },
            complete: function () {
                $('#btn_save_patient').prop('disabled', false);
            }
        });
    }

</script>

<?php include('footer.php'); ?>
