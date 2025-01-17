<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = $ext = '';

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
    } else {
        $valid = 0;
        $error_message .= 'You must have to select a photo<br>';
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

        // getting auto increment id
        $statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_partner'");
        $statement->execute();
        $result = $statement->fetchAll();
        $ai_id = '';
        foreach ($result as $row) {
            $ai_id = $row[10];
        }


        $final_name = 'partner-' . $ai_id . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);


        $statement = $pdo->prepare("INSERT INTO tbl_partner (name,url,type,state_id,city_id,photo,is_standard,is_active) VALUES (?,?,?,?,?,?,?)");
        $statement->execute(array($_POST['name'], $_POST['url'], $type, $stateId, $cityId, $final_name, $isStandard, $_POST['is_active'] ?? 0));

        $success_message = 'Partner is added successfully!';

        unset($_POST['name']);
        unset($_POST['url']);
    }
}

$statement = $pdo->prepare("SELECT * FROM tbl_states ORDER BY state_code ASC");
$statement->execute();
$result = $statement->fetchAll();
$states = array_column($result, 'state_code', 'state_id');
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Add Partner</h1>
        </div>
        <div class="content-header-right">
            <a href="partner.php" class="btn btn-primary btn-sm">View All</a>
        </div>
    </section>


    <section class="content">

        <div class="row">
            <div class="col">

                <?php if ($error_message): ?>
                    <div class="callout callout-danger">
                        <p>
                            <?php echo $error_message; ?>
                        </p>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="callout callout-success">
                        <p><?php echo $success_message; ?></p>
                    </div>
                <?php endif; ?>

                <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                    <div class="box box-info">
                        <div class="box-body">
                            <div class="form-group row">
                                <label for="name" class="col-sm-2 control-label text-right"><strong>Name
                                        <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" id="name" name="name"
                                           value="<?= $_POST['name'] ?? '' ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="url" class="col-sm-2 control-label text-right"><strong>URL</strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" id="url" name="url"
                                           value="<?= $_POST['url'] ?? '' ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="type" class="col-2 control-label text-right"><strong>Type</strong></label>
                                <div class="col-sm-3">
                                    <select id="type" name="type" class="form-control">
                                        <option value="">None</option>
                                        <option value="1">Parceiro</option>
                                        <option value="2">Anunciante Pág. Home</option>
                                        <option value="3">Anunciante Pág. Pesquisa</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="state_id"
                                       class="col-sm-2 control-label text-right"><strong>State</strong></label>
                                <div class="col-sm-2">
                                    <select id="state_id" name="state_id" class="form-control"
                                            onchange="change_cities();">
                                        <option value="">None</option>
                                        <?php foreach ($states as $stateId => $stateCode): ?>
                                            <option value="<?= $stateId ?>"><?= $stateCode ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <label for="city_id"
                                       class="col-1 control-label text-right"><strong>City</strong></label>
                                <div class="col-sm-4">
                                    <select id="city_id" name="city_id" class="form-control">
                                        <option value="">None</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="form-check col-auto offset-2">
                                    <input class="form-check-input" type="checkbox" value="1" name="is_standard"
                                           id="is_standard">
                                    <label class="form-check-label" for="is_standard">
                                        Standard Partner
                                    </label>
                                </div>
                                <div class="form-check col">
                                    <input class="form-check-input" type="checkbox" value="1" name="is_active"
                                           id="is_active" checked>
                                    <label class="form-check-label" for="is_active">
                                        Ativo
                                    </label>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Photo
                                        <span>*</span></strong></label>
                                <div class="col-sm-6" style="padding-top:5px">
                                    <input type="file" name="photo">(Only jpg, jpeg, gif and png are allowed)
                                </div>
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
            var state_text = $('#state_id option:selected').text();

            $.ajax({
                'url': '<?php echo BASE_URL . 'admin/Ajax.php/searchCities'; ?>',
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