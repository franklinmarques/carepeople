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
        $error_message .= "Deficiency Name can not be empty<br>";
    }

    if (strlen($_POST['name']) > 255) {
        $valid = 0;
        $error_message .= "Deficiency Name cannot exceed 255 characters<br>";
    }

    if ($valid == 1) {
        // Saving data into the main table tbl_deficiency
        $statement = $pdo->prepare("INSERT INTO tbl_deficiency (name) VALUES (?)");
        $statement->execute([$_POST['name']]);

        $success_message = 'Deficiency is added successfully.';
    }
}
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Add Deficiency</h1>
        </div>
        <div class="content-header-right">
            <a href="deficiency.php" class="btn btn-primary btn-sm">View All</a>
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
                                <label for="name" class="col-sm-2 control-label text-right"><strong>Deficiency Name
                                        *</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="name" name="name">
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