<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['type'])) {
        $valid = 0;
        $error_message .= "O tipo de profissional não pode estar vazio<br>";
    } elseif (strlen($_POST['type']) > 255) {
        $valid = 0;
        $error_message .= "O tipo não pode ultrapassar 255 caracteres<br>";
    }

    if (empty($_POST['state_id'])) {
        $valid = 0;
        $error_message .= "O estado não pode estar vazio<br>";
    }

    if (empty($_POST['city_id'])) {
        $valid = 0;
        $error_message .= "A cidade não pode estar vazia<br>";
    }

    if (empty($_POST['phone'])) {
        $valid = 0;
        $error_message .= "O celular não pode estar vazio<br>";
    } elseif (strlen($_POST['phone']) > 255) {
        $valid = 0;
        $error_message .= "O celular não pode ultrapassar 255 caracteres<br>";
    }

    if (strlen($_POST['campaign']) > 255) {
        $valid = 0;
        $error_message .= "A campanha não pode ultrapassar 255 caracteres<br>";
    }

    if ($valid == 1) {

        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_bank_of_professionals SET type=?,state_id=?,city_id=?,phone=?,campaign=? WHERE id=?");
        $statement->execute([$_POST['type'], $_POST['state_id'], $_POST['city_id'], $_POST['phone'], $_POST['campaign'] ?: null, $_REQUEST['id']]);

        $success_message = 'Banco do Profissional atualizado com sucesso.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_bank_of_professionals WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$type = $row['type'] ?? '';
$state_id = $row['state_id'] ?? '';
$city_id = $row['city_id'] ?? '';
$phone = $row['phone'] ?? '';
$campaign = $row['campaign'] ?? '';

$statement = $pdo->prepare('SELECT state_id, state_name FROM tbl_states ORDER BY state_code ASC');
$statement->execute();
$result = $statement->fetchAll();
$states = array_column($result, 'state_name', 'state_id');

$statement = $pdo->prepare('SELECT b.city_id, b.city_name
                                     FROM tbl_cities b
                                     INNER JOIN tbl_states c ON c.state_id = b.state_id
                                     LEFT JOIN tbl_states d ON d.state_id = c.state_id AND c.state_capital_id = b.city_id
                                     WHERE c.state_id=?
                                     ORDER BY d.state_id DESC, b.city_name ASC');
$statement->execute([$state_id]);
$result = $statement->fetchAll();
$cities = array_column($result, 'city_name', 'city_id');

?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Editar Banco de Profissional</h1>
    </div>
    <div class="content-header-right">
        <a href="bank-of-professionals.php" class="btn btn-primary btn-sm">Ver todos</a>
    </div>
</section>

<section class="content">

    <div class="row">
        <div class="col">

            <?php if ($error_message): ?>
                <div class="callout callout-danger">
                    <p><?= $error_message ?></p>
                </div>
            <?php endif; ?>

            <?php if ($success_message): ?>
                <div class="callout callout-success">
                    <p><?= $success_message ?></p>
                </div>
            <?php endif; ?>

            <form class="form-horizontal" action="" method="post">

                <div class="box box-info">
                    <div class="box-body">
                        <div class="form-group row">
                            <label for="type"
                                   class="col-sm-3 control-label text-end"><strong>Tipo de
                                    profissional<span>*</span></strong></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="type" name="type" value="<?= $type ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="state_id"
                                   class="col-sm-3 control-label text-end"><strong>Estado<span>*</span></strong></label>
                            <div class="col-sm-8">
                                <select id="state_id" name="state_id" class="form-select" onchange="search_cities();">
                                    <option value=""<?= strlen($state_id) == 0 ? ' selected' : '' ?>>Nenhum</option>
                                    <?php foreach ($states as $stateId => $stateCode): ?>
                                        <option value="<?= $stateId ?>"<?= $stateId == $state_id ? ' selected' : '' ?>><?= $stateCode ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="city_id"
                                   class="col-sm-3 control-label text-end"><strong>Cidade<span>*</span></strong></label>
                            <div class="col-sm-8">
                                <select id="city_id" name="city_id" class="form-select">
                                    <option value=""<?= strlen($city_id) == 0 ? ' selected' : '' ?>>Nenhum</option>
                                    <?php foreach ($cities as $cityId => $cityName): ?>
                                        <option value="<?= $cityId ?>"<?= $cityId == $city_id ? ' selected' : '' ?>><?= $cityName ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="phone"
                                   class="col-sm-3 control-label text-end"><strong>Celular<span>*</span></strong></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="phone" name="phone"
                                       value="<?= $phone ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="campaign"
                                   class="col-sm-3 control-label text-end"><strong>Campanha</strong></label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="campaign" name="campaign"
                                       value="<?= $campaign ?>">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="" class="col-sm-3 control-label"></label>
                            <div class="col-sm-6">
                                <button type="submit" class="btn btn-success pull-left" name="form1">Salvar</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>

</section>

<?php require_once('scripts_js.php'); ?>

<script>

    function search_cities() {
        const state_text = $('#state_id option:selected').text();

        $.ajax({
            url: '<?= BASE_URL . 'admin/Ajax.php/searchCities' ?>',
            data: {
                uf: $('#state_id').val(),
                city: '<?= $city_id ?>'
            },
            type: 'GET',
            dataType: 'json',
            beforeSend: function () {
                $('#state_id, #city_id').prop('disabled', true).find('option:selected').text('Wait...');
            },
            success: function ({cities}) {
                $('#city_id').html(cities);
            },
            complete: function () {
                $('#state_id option:selected').text(state_text);
                $('#state_id, #city_id').prop('disabled', false);
            }
        });
    }
</script>

<?php require_once('footer.php'); ?>
