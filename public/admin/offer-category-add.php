<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['offer_category_name'])) {
        $valid = 0;
        $error_message .= "Offer Category Name can not be empty<br>";
    } else {
        // Duplicate Category checking
        $statement = $pdo->prepare("SELECT * FROM tbl_offer_category WHERE offer_category_name=?");
        $statement->execute([$_POST['offer_category_name']]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= "Offer Category Name already exists<br>";
        }
    }

    if ($valid == 1) {
        // saving into the database
        $statement = $pdo->prepare("INSERT INTO tbl_offer_category (offer_category_name) VALUES (?)");
        $statement->execute([$_POST['offer_category_name']]);

        $success_message = 'Offer Category is added successfully.';
    }
}

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>Add Offer Category</h1>
        </div>
        <div class="content-header-right">
            <a href="offer-category.php" class="btn btn-primary btn-sm">View All</a>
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
                                <label for="offer_category_name" class="col-sm-3 control-label text-right"><strong>Offer
                                        Category Name <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" id="offer_category_name"
                                           name="offer_category_name" autocomplete="off">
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

<?php require_once('footer.php'); ?>