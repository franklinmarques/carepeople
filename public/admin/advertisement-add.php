<?php require_once('header.php'); ?>

<?php

$locations = [
    'Home Page (Below What We Do)' => 'Home Page (Below What We Do)',
    'Home Page (Below Company Section)' => 'Home Page (Below Super Offers Section)',
    'Home Page (Below Category Section)' => 'Home Page (Below Vacancies by Category Section)',
    'Search Page (Top of Page)' => 'Search Page (Top of Page)',
    'Search Page (Bottom of Page)' => 'Search Page (Bottom of Page)'
];


if (isset($_POST['form1'])) {
    $valid = 1;
    if ($_POST['adv_type'] == 'Image Advertisement') {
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
    } else {
        if (empty($_POST['adv_adsense_code'])) {
            $valid = 0;
            $error_message .= 'You must have to give an adsense code<br>';
        }
    }

    if (strlen($_POST['state_id']) == 0) {
        $_POST['state_id'] = null;
    }
    if (strlen($_POST['city_id']) == 0) {
        $_POST['city_id'] = null;
    }
    if (strlen($_POST['company_id']) == 0) {
        $_POST['company_id'] = null;
    }

    if ($valid == 1) {
        if ($_POST['adv_type'] == 'Adsense Code') {

            $statement = $pdo->prepare("INSERT INTO tbl_advertisement (adv_location,adv_type,state_id,city_id,company_id,adv_photo,adv_url,adv_adsense_code,adv_status) VALUES (?,?,?,?,?,?,?,?,?)");
            $statement->execute(array($_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], '', '', $_POST['adv_adsense_code'], $_POST['adv_status']));
        } else {
            if ($path == '') {
                // adding into the database
                $statement = $pdo->prepare("INSERT INTO tbl_advertisement (adv_location,adv_type,state_id,city_id,company_id,adv_url,adv_adsense_code,adv_status) VALUES (?,?,?,?,?,?,?,?,?)");
                $statement->execute(array($_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], $_POST['adv_url'], '', $_POST['adv_status']));
            } else {
                $statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_advertisement'");
                $statement->execute();
                $result = $statement->fetch();

                $final_name = 'ad-' . $result['Auto_increment'] . '.' . $ext;
                move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

                // adding into the database
                $statement = $pdo->prepare("INSERT INTO tbl_advertisement (adv_location,adv_type,state_id,city_id,company_id,adv_photo,adv_url,adv_adsense_code,adv_status) VALUES (?,?,?,?,?,?,?,?,?)");
                $statement->execute(array($_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], $final_name, $_POST['adv_url'], '', $_POST['adv_status']));
            }
        }

        $success_message = 'Advertisement is added successfully.';
    }

}

$statement = $pdo->prepare('SELECT state_id, state_code FROM tbl_states ORDER BY state_code ASC');
$statement->execute();
$states = $statement->fetchAll();

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Add Advertisement</h1>
        </div>
        <div class="content-header-right">
            <a href="advertisement.php" class="btn btn-primary btn-sm">View All</a>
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
                                <label for=""
                                       class="col-sm-3 control-label text-right"><strong>Location</strong></label>
                                <div class="col-sm-6" style="width:auto;">
                                    <select name="adv_location" class="form-control">
                                        <option value="Home Page (Below What We Do)">Home Page (Below What We Do)
                                        </option>
                                        <option value="Home Page (Below Company Section)">Home Page (Below Super Offers
                                            Section)
                                        </option>
                                        <option value="Home Page (Below Category Section)">Home Page (Below Vacancies by
                                            Category Section)
                                        </option>
                                        <option value="Search Page (Top of Page)">Search Page (Top of Page)</option>
                                        <option value="Search Page (Bottom of Page)">Search Page (Bottom of Page)
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label text-right"><strong>Type</strong></label>
                                <div class="col-sm-6" style="width:auto;">
                                    <select name="adv_type" class="form-control" onchange="funcTab4(this)">
                                        <option value="Image Advertisement">Image Advertisement</option>
                                        <option value="Adsense Code">Adsense Code</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label text-right"><strong>State</strong></label>
                                <div class="col-sm-2">
                                    <select id="state_id" name="state_id" class="form-control"
                                            onchange="change_adv_companies()">
                                        <option value="">None</option>
                                        <?php
                                        foreach ($states as $state) {
                                            echo '<option value="' . $state['state_id'] . '">' . $state['state_code'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <label class="col-sm-1 control-label text-right"><strong>City</strong></label>
                                <div class="col-sm-5">
                                    <select id="city_id" name="city_id" class="form-control"
                                            onchange="change_adv_companies()">
                                        <option value="">None</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label text-right"><strong>Advertiser
                                        Company</strong></label>
                                <div class="col-sm-6">
                                    <select id="company_id" name="company_id" class="form-control">
                                        <option value="">None</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label text-right"><strong>New Photo<br><span
                                                style="font-size:12px;font-weight:normal;">(Recommended Width: 1170 pixels and Height: any size)</span></strong></label>
                                <div class="col-sm-5" style="padding-top:5px;">
                                    <input type="file" name="photo">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label text-right"><strong>URL</strong></label>
                                <div class="col-sm-5">
                                    <input type="text" name="adv_url" class="form-control" value="">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label text-right"><strong>Adsense
                                        Code</strong></label>
                                <div class="col-sm-8">
                                        <textarea name="adv_adsense_code" class="form-control" cols="30" rows="10"
                                                  style="height:280px;"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label text-right"><strong>Status</strong></label>
                                <div class="col-sm-2">
                                    <select name="adv_status" class="form-control">
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label"></label>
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
        function change_adv_companies() {
            var state_text = $('#state_id option:selected').text();

            $.ajax({
                'url': '<?php echo BASE_URL . 'admin/Ajax.php/searchAdvCompanies'; ?>',
                'data': {
                    'uf': $('#state_id').val(),
                    'city': $('#city_id').val(),
                    'company': $('#company_id').val()
                },
                'type': 'GET',
                'dataType': 'json',
                'beforeSend': function () {
                    $('#state_id, #city_id, #company_id').prop('disabled', true).find('option:selected').text('Wait...');
                },
                'success': function (json) {
                    $('#city_id').html(json.cities);
                    $('#company_id').html(json.companies);
                },
                'complete': function () {
                    $('#state_id option:selected').text(state_text);
                    $('#state_id, #city_id, #company_id').prop('disabled', false);
                }
            });
        }
    </script>

<?php require_once('footer.php'); ?>