<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['category_name'])) {
        $valid = 0;
        $error_message .= "Category Name can not be empty<br>";
    }

    if (empty($_POST['category_icon'])) {
        $valid = 0;
        $error_message .= "Category Icon can not be empty<br>";
    }

    if ($valid == 1) {
        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_job_category SET category_name=?, category_icon=? WHERE category_id=?");
        $statement->execute([$_POST['category_name'], $_POST['category_icon'], $_REQUEST['id']]);

        $success_message = 'Job Category is updated successfully.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_job_category WHERE category_id=?");
$statement->execute(array($_REQUEST['id']));
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$category_name = $row['category_name'] ?? '';
$category_icon = $row['category_icon'] ?? '';

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Edit Job Category</h1>
        </div>
        <div class="content-header-right">
            <a href="job-category.php" class="btn btn-primary btn-sm">View All</a>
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
                                <label for="category_name" class="col-sm-2 control-label text-right"><strong>Category
                                        Name
                                        <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="category_name" name="category_name"
                                           value="<?= $category_name ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Preview
                                        Icon</strong></label>
                                <div class="col-sm-4">
                                    <i class="<?= $category_icon ?>" style="font-size:30px;"></i>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="category_icon" class="col-sm-2 control-label text-right"><strong>Category
                                        Icon
                                        <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="category_icon" name="category_icon"
                                           value="<?= $category_icon ?>"> (Enter Font Awesome Icon Code
                                    here)<br>Ref: <a href="https://fontawesome.com/v4.7.0/icons/" target="_blank">https://fontawesome.com/v4.7.0/icons/</a>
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

    <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="myModalLabel">Delete Confirmation</h4>
                </div>
                <div class="modal-body">
                    Are you sure want to delete this item?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-danger btn-ok">Delete</a>
                </div>
            </div>
        </div>
    </div>

<?php require_once('footer.php'); ?>