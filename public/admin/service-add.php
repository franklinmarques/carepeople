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


        $statement = $pdo->prepare("INSERT INTO tbl_service (name,category,short_des,des,photo) VALUES (?,?,?,?,?)");
        $statement->execute(array($_POST['name'], $_POST['category'], $_POST['short_des'], $_POST['des'], $final_name));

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
                                <label for="" class="col-sm-2 control-label text-right"><strong>Name
                                        <span>*</span></strong></label>
                                <div class="col-sm-6">
                                    <input type="text" autocomplete="off" class="form-control" name="name"
                                           value="<?php if (isset($_POST['name'])) {
                                               echo $_POST['name'];
                                           } ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Category
                                        <span>*</span></strong></label>
                                <div class="col-sm-3">
                                    <select name="category" class="form-control">
                                        <option value="Service"<?= (isset($_POST['category']) and $_POST['category'] == 'Service') ? ' selected' : ''; ?>>
                                            Service
                                        </option>
                                        <option value="Product"<?= (isset($_POST['category']) and $_POST['category'] == 'Product') ? ' selected' : ''; ?>>
                                            Product
                                        </option>
                                        <option value="Company/Supplier"<?= (isset($_POST['category']) and $_POST['category'] == 'Company/Supplier') ? ' selected' : ''; ?>>
                                            Company/Supplier
                                        </option>
                                        <option value="Professional"<?= (isset($_POST['category']) and $_POST['category'] == 'Professional') ? ' selected' : ''; ?>>
                                            Professional
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Short Description <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="short_des"
                                              style="height:120px;"><?php if (isset($_POST['short_des'])) {
                                            echo $_POST['short_des'];
                                        } ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Description
                                        <span>*</span></strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="des"
                                              id="editor1"><?php if (isset($_POST['des'])) {
                                            echo $_POST['des'];
                                        } ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Photo
                                        <span>*</span></strong></label>
                                <div class="col-sm-9" style="padding-top:5px">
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