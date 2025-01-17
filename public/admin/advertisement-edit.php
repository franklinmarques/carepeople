<?php require_once('header.php'); ?>

<?php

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

            if (isset($_POST['previous_photo'])) {
                unlink('../assets/uploads/' . $_POST['previous_photo']);
            }

            $statement = $pdo->prepare("UPDATE tbl_advertisement SET adv_location=?,adv_type=?, state_id=?, city_id=?, company_id=?, adv_photo=?, adv_url=?,adv_adsense_code=? WHERE adv_id=?");
            $statement->execute(array($_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], '', '', $_POST['adv_adsense_code'], $_REQUEST['id']));
        } else {
            if ($path == '') {
                // updating into the database
                $statement = $pdo->prepare("UPDATE tbl_advertisement SET adv_location=?,adv_type=?, state_id=?, city_id=?, company_id=?, adv_url=?,adv_adsense_code=? WHERE adv_id=?");
                $statement->execute(array($_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], $_POST['adv_url'], '', $_REQUEST['id']));
            } else {
                if (isset($_POST['previous_photo'])) {
                    unlink('../assets/uploads/' . $_POST['previous_photo']);
                }

                $final_name = 'ad-' . $_REQUEST['id'] . '.' . $ext;
                move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

                // updating into the database
                $statement = $pdo->prepare("UPDATE tbl_advertisement SET adv_location=?, adv_type=?, state_id=?, city_id=?, company_id=?, adv_photo=?, adv_url=?,adv_adsense_code=? WHERE adv_id=?");
                $statement->execute(array($_POST['adv_location'], $_POST['adv_type'], $_POST['state_id'], $_POST['city_id'], $_POST['company_id'], $final_name, $_POST['adv_url'], '', $_REQUEST['id']));
            }
        }

        $success_message = 'Advertisement is updated successfully.';
    }

} elseif (isset($_POST['form_delete_photo'])) {
    $previousPhoto = $_POST['previous_photo'];

    if ($previousPhoto) {
        $statement = $pdo->prepare("UPDATE tbl_advertisement SET adv_photo=null WHERE adv_id=?");
        $statement->execute([$_REQUEST['id']]);

        unlink('../assets/uploads/' . $previousPhoto);
    }

    $success_message = 'Advertisement is updated successfully.';
}
?>

<?php
if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
} else {
    // Check the id is valid or not
    $statement = $pdo->prepare("SELECT * FROM tbl_advertisement WHERE adv_id=?");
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
            <h1>Edit Advertisement</h1>
        </div>
        <div class="content-header-right">
            <a href="advertisement.php" class="btn btn-primary btn-sm">View All</a>
        </div>
    </section>


<?php
foreach ($result as $row) {
    $adv_location = $row['adv_location'];
    $adv_type = $row['adv_type'];
    $state_id = $row['state_id'];
    $city_id = $row['city_id'];
    $company_id = $row['company_id'];
    $adv_photo = $row['adv_photo'];
    $adv_url = $row['adv_url'];
    $adv_adsense_code = $row['adv_adsense_code'];
    $adv_status = $row['adv_status'];
}

$locations = [
    'Home Page (Below What We Do)' => 'Home Page (Below What We Do)',
    'Home Page (Below Company Section)' => 'Home Page (Below Super Offers Section)',
    'Home Page (Below Category Section)' => 'Home Page (Below Vacancies by Category Section)',
    'Search Page (Top of Page)' => 'Search Page (Top of Page)',
    'Search Page (Bottom of Page)' => 'Search Page (Bottom of Page)'
];

$statement = $pdo->prepare('SELECT state_id, state_code FROM tbl_states ORDER BY state_code ASC');
$statement->execute();
$states = $statement->fetchAll();

$statement = $pdo->prepare('SELECT a.city_id, a.city_name
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                      WHERE b.state_id=?
                                      ORDER BY c.state_id DESC, a.city_name ASC');
$statement->execute([$state_id]);
$cities = $statement->fetchAll();

$statement = $pdo->prepare("SELECT id, name FROM tbl_user WHERE role = 'Company' AND state_id=? AND city_id=? ORDER BY name ASC");
$statement->execute([$state_id, $city_id]);
$companies = $statement->fetchAll();


?>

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
                                        <?php
                                        foreach ($locations as $location => $locationName) {
                                            $selected = $location === $adv_location ? ' selected' : '';
                                            echo '<option value="' . $location . '"' . $selected . '>' . $locationName . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label text-right"><strong>Type</strong></label>
                                <div class="col-sm-6" style="width:auto;">
                                    <select name="adv_type" class="form-control" onchange="funcTab4(this)">
                                        <?php
                                        if ($adv_type == 'Image Advertisement') {
                                            ?>
                                            <option value="Image Advertisement" selected>Image Advertisement</option>
                                            <option value="Adsense Code">Adsense Code</option>
                                            <?php
                                        } else {
                                            ?>
                                            <option value="Image Advertisement">Image Advertisement</option>
                                            <option value="Adsense Code" selected>Adsense Code</option>
                                            <?php
                                        }
                                        ?>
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
                                            $selected = ($state['state_id'] === $state_id ? ' selected' : '');
                                            echo '<option value="' . $state['state_id'] . '"' . $selected . '>' . $state['state_code'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <label class="col-sm-1 control-label text-right"><strong>City</strong></label>
                                <div class="col-sm-5">
                                    <select id="city_id" name="city_id" class="form-control"
                                            onchange="change_adv_companies()">
                                        <option value="">None</option>
                                        <?php
                                        foreach ($cities as $city) {
                                            $selected = ($city['city_id'] === $city_id ? ' selected' : '');
                                            echo '<option value="' . $city['city_id'] . '"' . $selected . '>' . $city['city_name'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label text-right"><strong>Advertiser
                                        Company</strong></label>
                                <div class="col-sm-6">
                                    <select id="company_id" name="company_id" class="form-control">
                                        <option value="">None</option>
                                        <?php
                                        foreach ($companies as $company) {
                                            $selected = ($company['id'] === $company_id ? ' selected' : '');
                                            echo '<option value="' . $company['id'] . '"' . $selected . '>' . $company['name'] . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <?php if ($adv_type == 'Image Advertisement'): ?>
                                <div class="form-group row mb-2">
                                    <label class="col-sm-3 control-label text-right"><strong>Existing
                                            Photo</strong></label>
                                    <div class="col-sm-5" style="padding-top:5px;">
                                        <img src="../assets/uploads/<?php echo $adv_photo; ?>" style="width:400px;">
                                        <input type="hidden" name="previous_photo" value="<?php echo $adv_photo; ?>">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col offset-3">
                                        <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                name="form_delete_photo" <?= strlen($adv_photo) > 0 ? '' : 'disabled'; ?>>
                                            Delete
                                            existing photo
                                        </button>
                                    </div>
                                </div>
                            <?php endif; ?>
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
                                    <input type="text" name="adv_url" class="form-control"
                                           value="<?php echo $adv_url; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label text-right"><strong>Adsense
                                        Code</strong></label>
                                <div class="col-sm-8">
                                        <textarea name="adv_adsense_code" class="form-control" cols="30" rows="10"
                                                  style="height:280px;"><?php echo $adv_adsense_code; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-3 control-label text-right"><strong>Status</strong></label>
                                <div class="col-sm-2">
                                    <select name="adv_status" class="form-control">
                                        <?php
                                        if ($adv_status == 'Inactive') {
                                            ?>
                                            <option value="Active">Active</option>
                                            <option value="Inactive" selected>Inactive</option>
                                            <?php
                                        } else {
                                            ?>
                                            <option value="Active" selected>Active</option>
                                            <option value="Inactive">Inactive</option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label"></label>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-success pull-left" name="form1">Update</button>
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