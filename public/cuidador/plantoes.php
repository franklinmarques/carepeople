<?php

include('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

$statement = $pdo->prepare('SELECT a.*, b.city_name FROM tbl_caregiver_duties a 
                                   LEFT JOIN tbl_cities b ON b.city_id = a.city_id 
                                   WHERE a.user_id = ?');
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$duties = [];
foreach ($result as $row) {
    $duties[] = [
        date('d/m/Y', strtotime($row['publication_date'])),
        $row['desired_professional'],
        $row['city_name'],
        '<button onclick="edit_duty(' . $row['id'] . ');" class="btn btn-success btn-sm" title="Editar plantão"><i class="fa fa-pencil"></i></button>
         <button onclick="delete_duty(' . $row['id'] . ');" class="btn btn-danger btn-sm" title="Excluir plantáo"><i class="fa fa-trash"></i></button>'
    ];
}


$statement = $pdo->prepare('SELECT state_id, state_code FROM tbl_states ORDER BY state_code ASC');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$states = array_column($result, 'state_code', 'state_id');

?>

    <audio id="background_music">
        <source src="<?= BASE_URL . 'assets/uploads/OrientacoesCuidador.mp3' ?>" type="audio/mpeg">
        Seu navegador não suporta o elemento de áudio.
    </audio>

    <div class="container">
        <div class="row my-4">
            <div class="col">
                <h4 class="color-theme">Plantões</h4>
            </div>
            <div class="col-auto align-self-end text-end mb-2">
                <button type="button" class="btn btn-sm btn-primary rounded-circle btnAudio" style="width: 31px;"
                        onclick="executarAudio();">
                    <i class="fa fa-volume-up text-white"></i></button>
                <a href="<?= APP_CUIDADOR_URL ?>index.php" class="btn btn-sm btn-primary">
                    <i class="fa fa-arrow-left"></i> Acompanhados
                </a>
            </div>
        </div>
        <hr class="mb-4" style="border: 1px solid <?= '#' . $color_front_end ?>;">

        <ul class="nav nav-tabs nav-fill" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button"
                   role="tab" aria-controls="home" aria-selected="true">
                    Procurar plantões
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button"
                   role="tab" aria-controls="profile" aria-selected="false">
                    Cadastrar plantões
                </a>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            <div class="tab-pane show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                1
            </div>
            <div class="tab-pane" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <div class="row my-3">
                    <div class="col text-end">
                        <button type="button" class="btn btn-sm ml-1 btn-primary d-flex float-right align-items-center"
                                onclick="add_duty()">
                            <i class="fa fa-plus"></i>&nbsp;Novo plantão
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="table_plantoes" class="table table-sm w-100">
                        <thead>
                        <tr class="bg-theme">
                            <th scope="col">Publicação</th>
                            <th scope="col">Profissional</th>
                            <th scope="col">Cidade</th>
                            <th scope="col">Ações</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <div id="modal_duty" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4>Adicionar plantão</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form_duty" class="form" action="#" method="post" autocomplete="off">
                        <?php $csrf->echoInputField(); ?>
                        <input type="hidden" name="id" id="id" value="">
                        <div class="row justify-content-center">
                            <div class="col-auto">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" id="type_default"
                                           value="Padrão" checked>
                                    <label class="form-check-label" for="type_default">Anúncio formato padrão</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="type" id="type_text"
                                           value="Texto">
                                    <label class="form-check-label" for="type_text">Anúncio formato texto</label>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col">
                                <label for="desired_professional">Profissional desejado(a)</label>
                                <input name="desired_professional" id="desired_professional" type="text"
                                       class="form-control">
                                <span class="help-block text-danger"></span>
                            </div>
                            <div class="col-3">
                                <label for="publication_date">Data de publicação</label>
                                <input name="publication_date" id="publication_date" type="text"
                                       class="form-control text-center flatpickr">
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <label for="keywords">Palavras-chave (cuidador, enfermeiro, dentista, médico,
                                    etc.)</label>
                                <input name="keywords" id="keywords" type="text" class="form-control tagsinput">
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                        <div id="form_default">
                            <div class="row">
                                <div class="col">
                                    <label for="contractor_name">Contratante</label>
                                    <input name="contractor_name" id="contractor_name" type="text" class="form-control">
                                    <span class="help-block text-danger"></span>
                                </div>
                                <div class="col-auto">
                                    <label for="contractor_type">Tipo de contratante</label>
                                    <select name="contractor_type" id="contractor_type" class="form-select">
                                        <option value="">selecione...</option>
                                    </select>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-auto">
                                    <label for="statusx">Status</label>
                                    <select name="statusx" id="statusx" class="form-select">
                                        <option value="">selecione...</option>
                                    </select>
                                    <span class="help-block text-danger"></span>
                                </div>
                                <div class="col-auto">
                                    <label for="state_id">Estado</label>
                                    <select name="state_id" id="state_id" class="form-select"
                                            onchange="search_cities();">
                                        <option value="">selecione...</option>
                                        <?php foreach ($states as $stateId => $stateCode): ?>
                                            <option value="<?= $stateId ?>"><?= $stateCode ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="help-block text-danger"></span>
                                </div>
                                <div class="col">
                                    <label for="city_id">Cidade</label>
                                    <select name="city_id" id="city_id" class="form-select">
                                        <option value="">selecione...</option>
                                    </select>
                                    <span class="help-block text-danger"></span>
                                </div>
                                <div class="col-auto">
                                    <label for="working_day">Jornada de trabalho</label>
                                    <select name="working_day" id="working_day" class="form-select">
                                        <option value="">selecione...</option>
                                    </select>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label for="email">E-mail para contato</label>
                                    <input name="email" id="email" type="text" class="form-control">
                                    <span class="help-block text-danger"></span>
                                </div>
                                <div class="col">
                                    <label for="phone">Telefone para contato</label>
                                    <input name="phone" id="phone" type="text" class="form-control">
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label for="contact_people">Pessoas de contato</label>
                                    <input name="contact_people" id="contact_people" type="text" class="form-control">
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <label for="activities">Descrição das atividades</label>
                                    <textarea id="activities" name="activities" class="form-control"
                                              rows="3"></textarea>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <label for="experiences">Experiência prática requerida</label>
                                    <textarea id="experiences" name="experiences" class="form-control"
                                              rows="3"></textarea>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                        </div>
                        <div id="form_text">
                            <div class="row">
                                <div class="col-12">
                                    <label for="text_description">Copia texto ou imagem no campo abaixo</label>
                                    <textarea id="text_description" name="text_description" class="form-control"
                                              rows="19"></textarea>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="btn_save_duty" onclick="save_duty();">
                        Salvar
                    </button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>

<?php include('scripts_js.php'); ?>

    <script>

        $('#form_duty [name="type"]').on('change', function () {
            change_type();
        });

        function change_type() {
            if ($('#type_text').is(':checked')) {
                $('#form_text').show();
                $('#form_default').hide();
            } else {
                $('#form_text').hide();
                $('#form_default').show();
            }
        }

        const fp = flatpickr('.flatpickr', {
            altFormat: 'd/m/Y',
            dateFormat: 'Y-m-d',
            altInput: true,
            static: true,
            locale: 'pt'
        });

        $('#table_plantoes').DataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: 50,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($duties) ?>,
            columnDefs: [
                {
                    className: 'text-center',
                    targets: 0
                },
                {
                    width: '80%',
                    targets: 1
                },
                {
                    className: 'text-nowrap',
                    targets: 2
                },
                {
                    width: 'auto',
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });

        function add_duty() {
            $('#form_duty')[0].reset();
            $('#id').val('');
            change_type();
            search_cities();
            $('#modal_duty .modal-header h4').text('Adicionar plantão');
            $('#modal_duty').modal('show');
        }

        function edit_duty(id, label) {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Duty.php/editDuty' ?>',
                type: 'GET',
                data: {id: id},
                beforeSend: () => {
                    $('#form_duty')[0].reset();
                    $('#id').val('');
                },
                success: function ({cities, data}) {
                    $('#city_id').html(cities);
                    fp.setDate(data.publication_date);
                    fillForm('#form_duty', data);
                    change_type();
                    $('#modal_duty .modal-header h4').text('Editar plantão');
                    $('#modal_duty').modal('show');
                },
                error: () => {
                    alert('Plantão "' + label + '"não encontrado.');
                }
            });
        }

        function search_cities() {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Duty.php/searchCities' ?>',
                type: 'GET',
                data: {state_id: $('#state_id').val()},
                beforeSend: function () {
                    $('#state_id, #city_id').prop('disabled', true);
                },
                success: function ({cities}) {
                    $('#city_id').html(cities);
                },
                complete: function () {
                    $('#state_id, #city_id').prop('disabled', false);
                }
            });
        }

        function save_duty() {
            $.ajax({
                url: '<?= APP_CUIDADOR_URL . 'Duty.php/saveDuty' ?>',
                type: 'POST',
                data: $('#form_duty').serialize(),
                beforeSend: function () {
                    $('#btn_save_duty').prop('disabled', true);
                },
                success: function (json) {
                    if (json.status) {
                        alert(json.message);
                        $('#modal_duty').modal('hide');
                        location.reload();
                    } else {
                        $.each(json, function (key, value) {
                            let elem = '#form_duty [name="' + key + '"]';
                            if (key === 'patient_id') {
                                alert(value);
                            } else {
                                $(elem).parent('.form-group').addClass('has-error');
                                $(elem + ' ~ span.help-block').text(value);
                            }
                        });
                    }
                },
                complete: function () {
                    $('#btn_save_duty').prop('disabled', false);
                }
            });
        }

        function delete_duty(id, label) {
            if (confirm('Deseja realmente excluir a atividade "' + label + '"?')) {
                $.ajax({
                    url: '<?= APP_CUIDADOR_URL . 'Duty.php/deleteDuty' ?>',
                    type: 'POST',
                    data: {id: id},
                    success: function (json) {
                        if (json.status) {
                            location.reload();
                        }
                    },
                    error: () => {
                        alert('Não foi possível excluir o plantão "' + label + '"');
                    }
                });
            }
        }

    </script>

<?php include('footer.php'); ?>