<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['name'])) {
        $valid = 0;
        $error_message .= 'Name can not be empty<br>';
    }

    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif') {
            $valid = 0;
            $error_message .= 'You must have to upload jpg, jpeg, gif or png file<br>';
        }
    }

    if ($valid == 1) {
        $type = $_POST['type'];
        if (strlen($type ?? '') == 0) {
            $type = null;
        }

        $stateId = $_POST['state_id'];
        if (strlen($stateId ?? '') == 0) {
            $stateId = null;
        }

        $cityId = $_POST['city_id'];
        if (strlen($cityId ?? '') == 0) {
            $cityId = null;
        }

        $isStandard = $_POST['is_standard'] ?? null;

        if ($path == '') {
            $statement = $pdo->prepare("UPDATE tbl_partner SET name=?, url=?, type=?, state_id=?, city_id=?, is_standard=?, is_active=? WHERE id=?");
            $statement->execute(array($_POST['name'], $_POST['url'], $type, $stateId, $cityId, $isStandard, $_POST['is_active'] ?? 0, $_REQUEST['id']));
        } else {
            if (is_file('../assets/uploads/' . $_POST['current_photo'])) {
                unlink('../assets/uploads/' . $_POST['current_photo']);
            }

            $final_name = 'partner-' . $_REQUEST['id'] . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            $statement = $pdo->prepare("UPDATE tbl_partner SET name=?, url=?, type=?, state_id=?, city_id=?, photo=?, is_standard=?, is_active=? WHERE id=?");
            $statement->execute(array($_POST['name'], $_POST['url'], $type, $stateId, $cityId, $final_name, $isStandard, $_POST['is_active'] ?? 0, $_REQUEST['id']));
        }

        $success_message = 'Partner is updated successfully!';
    }

//    header('Location: ' . $_SERVER['HTTP_REFERER']);
} elseif (isset($_POST['form_delete_photo'])) {
    $currentPhoto = $_POST['current_photo'];

    if ($currentPhoto) {
        $statement = $pdo->prepare("UPDATE tbl_partner SET photo=null WHERE id=?");
        $statement->execute([$_REQUEST['id']]);

        if (is_file('../assets/uploads/' . $currentPhoto)) {
            unlink('../assets/uploads/' . $currentPhoto);
        }
    }

    $success_message = 'Partner is updated successfully!';

//    header('Location: ' . $_SERVER['HTTP_REFERER']);
}

?>

<?php
if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
} else {
    // Check the id is valid or not
    $statement = $pdo->prepare("SELECT * FROM tbl_partner WHERE id=?");
    $statement->execute(array($_REQUEST['id']));
    $total = $statement->rowCount();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    if ($total == 0) {
        header('location: logout.php');
        exit;
    }
}
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Edit Partner</h1>
        </div>
        <div class="content-header-right">
            <a href="partner.php" class="btn btn-primary btn-sm">View All</a>
        </div>
    </section>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_partner WHERE id=?");
$statement->execute(array($_REQUEST['id']));
$row = $statement->fetch(PDO::FETCH_ASSOC);
$name = $row['name'] ?? null;
$url = $row['url'] ?? null;
$type = $row['type'] ?? null;
$stateId = $row['state_id'] ?? null;
$cityId = $row['city_id'] ?? null;
$photo = $row['photo'] ?? null;
$isStandard = $row['is_standard'] ?? null;
$types = ['1' => 'Parceiro', '2' => 'Anunciante Pág. Home', '3' => 'Anunciante Pág. Pesquisa'];
$isActive = $row['is_active'] ?? null;

$statement = $pdo->prepare("SELECT * FROM tbl_states ORDER BY state_code ASC");
$statement->execute();
$states = $statement->fetchAll();

$statement = $pdo->prepare("SELECT a.city_id, a.city_name
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                      WHERE b.state_id=?
                                      ORDER BY c.state_id DESC, a.city_name ASC");
$statement->execute([$stateId]);
$cities = $statement->fetchAll();
?>

    <section class="content">

        <div class="row">
            <div class="col">

                <?php if ($error_message): ?>
                    <div class="callout callout-danger">
                        <p>
                            <?= $error_message; ?>
                        </p>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="callout callout-success">
                        <p><?= $success_message; ?></p>
                    </div>
                <?php endif; ?>

                <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="current_photo" value="<?= $photo; ?>">
                    <div class="box box-info">
                        <div class="box-body">
                            <div class="form-group row">
                                <label for="name" class="col-sm-2 control-label text-right"><strong>Name
                                        <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" id="name" name="name"
                                           value="<?= $name; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="url" class="col-sm-2 control-label text-right"><strong>URL</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" id="url" name="url"
                                           value="<?= $url; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="type" class="col-2 control-label text-right"><strong>Type</strong></label>
                                <div class="col-sm-3">
                                    <select id="type" name="type" class="form-control">
                                        <?php
                                        echo '<option value=""' . ($cityId === '' ? ' selected' : '') . '>None</option>';
                                        foreach ($types as $typeValue => $typeName) {
                                            $selected = $typeValue == $type ? ' selected' : '';
                                            echo '<option value="' . $typeValue . '"' . $selected . '>' . $typeName . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="state_id"
                                       class="col-sm-2 control-label text-right"><strong>State</strong></label>
                                <div class="col-sm-2">
                                    <select id="state_id" name="state_id" class="form-control"
                                            onchange="change_cities();">
                                        <?php
                                        echo '<option value=""' . ($stateId === '' ? ' selected' : '') . '>None</option>';
                                        foreach ($states as $row) {
                                            $selected = $row['state_id'] == $stateId ? ' selected' : '';
                                            echo '<option value="' . $row['state_id'] . '"' . $selected . '>' . $row['state_code'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <label for="city_id"
                                       class="col-1 control-label text-right"><strong>City</strong></label>
                                <div class="col-sm-4">
                                    <select id="city_id" name="city_id" class="form-control">
                                        <?php
                                        echo '<option value=""' . ($cityId === '' ? ' selected' : '') . '>None</option>';
                                        foreach ($cities as $row) {
                                            $selected = $row['city_id'] == $cityId ? ' selected' : '';
                                            echo '<option value="' . $row['city_id'] . '"' . $selected . '>' . $row['city_name'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="form-check col-auto offset-2">
                                    <input class="form-check-input" type="checkbox" value="1" name="is_standard"
                                           id="is_standard" <?= strlen($isStandard ?? '') > 0 ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="is_standard">
                                        Standard Partner
                                    </label>
                                </div>
                                <div class="form-check col">
                                    <input class="form-check-input" type="checkbox" value="1" name="is_active"
                                           id="is_active"<?= $isActive ? ' checked' : '' ?>>
                                    <label class="form-check-label" for="is_active">
                                        Ativo
                                    </label>
                                </div>
                            </div>
                            <div class="form-group row mb-2">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Existing Photo</strong></label>
                                <div class="col-sm-7" style="padding-top:5px">
                                    <img id="current_photo"
                                         src="<?= BASE_URL ?>assets/uploads/<?= $photo ?>"
                                         alt="Slider Photo" style="width:180px;">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col offset-2">
                                    <button type="submit" class="btn btn-sm btn-danger pull-left"
                                            name="form_delete_photo" <?= strlen($photo ?? '') > 0 ? '' : 'disabled' ?>>
                                        Delete
                                        existing photo
                                    </button>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Photo</strong></label>
                                <div class="col-sm-6" style="padding-top:5px">
                                    <input type="file" name="photo">(Only jpg, jpeg, gif and png are allowed)
                                </div>
                                <!--<div class="col-sm-6" style="padding-top:5px">
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="photo" name="photo">(Only
                                            jpg, jpeg, gif and png are allowed)
                                            <label class="custom-file-label" for="photo"
                                                   data-browse="Select photo"></label>
                                        </div>
                                        <div class="input-group-append">
                                            <button id="delete_photo" class="btn btn-sm btn-secondary delete_file"
                                                    type="button"><i class="fa fa-times"></i></button>
                                        </div>
                                    </div>
                                </div>-->
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label"></label>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-success pull-left" name="form1">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </section>


    <script>

        function change_cities() {
            const state_text = $('#state_id option:selected').text();

            $.ajax({
                'url': '<?= BASE_URL . 'admin/Ajax.php/searchCities' ?>',
                'data': {
                    'uf': $('#state_id').val(),
                    'city': $('#city_id').val()
                },
                'type': 'GET',
                'dataType': 'json',
                'beforeSend': function () {
                    $('#state_id, #city_id').prop('disabled', true).find('option:selected').text('Wait...');
                },
                'success': function (json) {
                    $('#city_id').html(json.cities);
                },
                'complete': function () {
                    $('#state_id option:selected').text(state_text);
                    $('#state_id, #city_id').prop('disabled', false);
                }
            });
        }
    </script>

<?php require_once('footer.php'); ?>