<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';
$name = $category = $status = $short_des = $des = '';

if (isset($_POST['form1'])) {
    $valid = 1;
    $category = $_POST['category'];

    if (empty($name = $_POST['name'])) {
        $valid = 0;
        $error_message .= 'Name can not be empty<br>';
    }

    if (empty($short_des = $_POST['short_des'])) {
        $valid = 0;
        $error_message .= 'Short Description can not be empty<br>';
    }

    if (empty($des = $_POST['des'])) {
        $valid = 0;
        $error_message .= 'Description can not be empty<br>';
    }

    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];
    $ai_id = $ext = '';

    if ($path != '') {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $file_name = basename($path, '.' . $ext);
        if ($ext != 'jpg' && $ext != 'png' && $ext != 'jpeg' && $ext != 'gif' && $ext != 'JPG' && $ext != 'PNG' && $ext != 'JPEG' && $ext != 'GIF') {
            $valid = 0;
            $error_message .= 'You must have to upload jpg, jpeg, gif or png file<br>';
        }
    } else {
        $valid = 0;
        $error_message .= 'You must have to select a photo<br>';
    }

    if ($valid == 1) {

        // getting auto increment id
        $statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_service'");
        $statement->execute();
        $result = $statement->fetchAll();
        foreach ($result as $row) {
            $ai_id = $row[10];
        }


        $final_name = 'service-' . $ai_id . '.' . $ext;
        move_uploaded_file($path_tmp, '../assets/uploads/' . $final_name);


        $statement = $pdo->prepare("INSERT INTO tbl_service (name,category,status,short_des,des,photo) VALUES (?,?,?,?,?)");
        $statement->execute([$_POST['name'], $_POST['category'], $_POST['status'], $_POST['short_des'], $_POST['des'], $final_name]);

        $success_message = 'Service is added successfully!';

        unset($_POST['name']);
        unset($_POST['short_des']);
        unset($_POST['des']);
    }
}
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Add Service</h1>
        </div>
        <div class="content-header-right">
            <a href="service.php" class="btn btn-primary btn-sm">View All</a>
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

                <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                    <div class="box box-info">
                        <div class="box-body">
                            <div class="form-group row">
                                <label for="name" class="col-sm-2 control-label text-end"><strong>Name
                                        <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" id="name" name="name"
                                           value="<?= $name ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="category" class="col-sm-2 control-label text-end"><strong>Category
                                        <span>*</span></strong></label>
                                <div class="col-sm-3">
                                    <select id="category" name="category" class="form-select">
                                        <option value="Affiliate"<?= $category == 'Affiliate' ? ' selected' : ''; ?>>
                                            Affiliate
                                        </option>
                                        <option value="Product"<?= $category == 'Product' ? ' selected' : ''; ?>>
                                            Product
                                        </option>
                                        <option value="Professional"<?= $category == 'Professional' ? ' selected' : ''; ?>>
                                            Professional
                                        </option>
                                        <option value="Service"<?= $category == 'Service' ? ' selected' : ''; ?>>
                                            Service
                                        </option>
                                    </select>
                                </div>
                                <label for="status" class="col-2 col-md-auto control-label text-end"><strong>Status</strong></label>
                                <div class="col-auto">
                                    <select id="status" name="status" class="form-select">
                                        <option value="Active"<?= $status == 'Active' ? ' selected' : '' ?>>
                                            Ativo
                                        </option>
                                        <option value="Inactive"<?= $status == 'Inactive' ? ' selected' : '' ?>>
                                            Inativo
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="short_des" class="col-sm-2 control-label text-end"><strong>Short
                                        Description <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="short_des" name="short_des"
                                              style="height: 120px;"><?= $short_des ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="editor1" class="col-sm-2 control-label text-end"><strong>Description
                                        <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="des" id="editor1"><?= $des ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-end"><strong>Photo
                                        <span>*</span></strong></label>
                                <div class="col-sm-9" style="padding-top: 5px;">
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

<?php require_once('footer.php'); ?>