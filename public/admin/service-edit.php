<?php require_once('header.php'); ?>

<?php
if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['name'])) {
        $valid = 0;
        $error_message .= 'Name can not be empty<br>';
    }

    if (empty($_POST['short_des'])) {
        $valid = 0;
        $error_message .= 'Short Description can not be empty<br>';
    }

    if (empty($_POST['des'])) {
        $valid = 0;
        $error_message .= 'Description can not be empty<br>';
    }


    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'You must have to upload jpg, jpeg, gif or png file<br>';
        }
    }

    if ($valid == 1) {

        if ($path == '') {
            $statement = $pdo->prepare("UPDATE tbl_service SET name=?, category=?, short_des=?, des=? WHERE id=?");
            $statement->execute(array($_POST['name'], $_POST['category'], $_POST['short_des'], $_POST['des'], $_REQUEST['id']));
        } else {

            unlink('../assets/uploads/' . $_POST['current_photo']);

            $final_name = 'service-' . $_REQUEST['id'] . '.' . $ext;
            move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);

            $statement = $pdo->prepare("UPDATE tbl_service SET name=?, category=?, short_des=?, des=?, photo=? WHERE id=?");
            $statement->execute(array($_POST['name'], $_POST['category'], $_POST['short_des'], $_POST['des'], $final_name, $_REQUEST['id']));
        }

        $success_message = 'Service is updated successfully!';
    }
} elseif (isset($_POST['form_delete_photo'])) {
    $currentPhoto = $_POST['current_photo'];

    if ($currentPhoto) {
        $statement = $pdo->prepare("UPDATE tbl_service SET photo=null WHERE id=?");
        $statement->execute([$_REQUEST['id']]);

        unlink('../assets/uploads/' . $currentPhoto);
    }

    $success_message = 'Service is updated successfully!';
}
?>

<?php
if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
} else {
    // Check the id is valid or not
    $statement = $pdo->prepare("SELECT * FROM tbl_service WHERE id=?");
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
            <h1>Edit Service</h1>
        </div>
        <div class="content-header-right">
            <a href="service.php" class="btn btn-primary btn-sm">View All</a>
        </div>
    </section>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_service WHERE id=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $name = $row['name'];
    $category = $row['category'];
    $short_des = $row['short_des'];
    $des = $row['des'];
    $photo = $row['photo'];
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
                    <input type="hidden" name="current_photo" value="<?php echo $photo; ?>">
                    <div class="box box-info">
                        <div class="box-body">
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Name
                                        <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" name="name"
                                           value="<?php echo $name; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Category
                                        <span>*</span></strong></label>
                                <div class="col-sm-3">
                                    <select name="category" class="form-control">
                                        <option value="Service"<?= $category == 'Service' ? ' selected' : ''; ?>>
                                            Service
                                        </option>
                                        <option value="Product"<?= $category == 'Product' ? ' selected' : ''; ?>>
                                            Product
                                        </option>
                                        <option value="Company/Supplier"<?= $category == 'Company/Supplier' ? ' selected' : ''; ?>>
                                            Company/Supplier
                                        </option>
                                        <option value="Professional"<?= $category == 'Professional' ? ' selected' : ''; ?>>
                                            Professional
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Short Description <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="short_des"
                                              style="height:120px;"><?php echo $short_des; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Description
                                        <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="des"
                                              id="editor1"><?php echo $des; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row mb-2">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Existing Photo</strong></label>
                                <div class="col-sm-9" style="padding-top:5px">
                                    <img src="<?php echo BASE_URL; ?>assets/uploads/<?php echo $photo; ?>"
                                         alt="Slider Photo" style="width:180px;">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col offset-2">
                                    <button type="submit" class="btn btn-sm btn-danger pull-left"
                                            name="form_delete_photo" <?= strlen($photo) > 0 ? '' : 'disabled'; ?>>Delete
                                        existing photo
                                    </button>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Photo</strong></label>
                                <div class="col-sm-6" style="padding-top:5px">
                                    <input type="file" name="photo">(Only jpg, jpeg, gif and png are allowed)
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