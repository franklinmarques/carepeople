<?php require_once('header.php'); ?>

<?php
if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['company_name'])) {
        $valid = 0;
        $error_message .= 'Company name can not be empty<br>';
    }

    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];

    $previous_photo = $_POST['previous_photo'];

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'You must have to upload jpg, jpeg, gif or png photo<br>';
        }
    }

    if ($valid == 1) {


        // If user do not want to change the photo
        if ($path == '') {
            $statement = $pdo->prepare("UPDATE tbl_company SET company_name=? WHERE company_id=?");
            $statement->execute(array($_POST['company_name'], $_REQUEST['id']));
        }

        // If user want to change the photo
        if ($path != '') {

            unlink('../assets/uploads/' . $previous_photo);

            $final_name = 'company-' . $_REQUEST['id'] . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            $statement = $pdo->prepare("UPDATE tbl_company SET company_name=?, company_logo=? WHERE company_id=?");
            $statement->execute(array($_POST['company_name'], $final_name, $_REQUEST['id']));
        }

        $success_message = 'Company Information is updated successfully!';
    }
} elseif (isset($_POST['form_delete_photo'])) {
    $previousPhoto = $_POST['previous_photo'];

    if ($previousPhoto) {
        $statement = $pdo->prepare("UPDATE tbl_company SET company_logo=null WHERE company_id=?");
        $statement->execute([$_REQUEST['id']]);

        unlink('../assets/uploads/' . $previousPhoto);
    }

    $success_message = 'Company Information is updated successfully!';
}
?>

<?php
if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
} else {
    // Check the id is valid or not
    $statement = $pdo->prepare("SELECT * FROM tbl_company WHERE company_id=?");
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
            <h1>Edit Company</h1>
        </div>
        <div class="content-header-right">
            <a href="company.php" class="btn btn-primary btn-sm">View All</a>
        </div>
    </section>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_company WHERE company_id=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $company_name = $row['company_name'];
    $company_logo = $row['company_logo'];
}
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
                                <label for="" class="col-sm-2 control-label text-right"><strong>Company Name
                                        <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="company_name"
                                           value="<?php echo $company_name; ?>">
                                </div>
                            </div>
                            <div class="form-group row mb-2">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Existing
                                        Logo</strong></label>
                                <div class="col-sm-6" style="padding-top:6px;">
                                    <?php
                                    if ($company_logo == '') {
                                        echo 'No photo found';
                                    } else {
                                        echo '<img src="../assets/uploads/' . $company_logo . '" class="existing-photo" style="width:200px;">';
                                    }
                                    ?>
                                    <input type="hidden" name="previous_photo" value="<?php echo $company_logo; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col offset-2">
                                    <button type="submit" class="btn btn-sm btn-danger pull-left"
                                            name="form_delete_photo" <?= strlen($company_logo) > 0 ? '' : 'disabled'; ?>>
                                        Delete
                                        existing photo
                                    </button>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Change Featured
                                        Photo</strong></label>
                                <div class="col-sm-6" style="padding-top:6px;">
                                    <input type="file" name="photo">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label"></label>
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

<?php require_once('footer.php'); ?>