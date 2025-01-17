<?php require_once('header.php'); ?>

<?php
if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['offer_category_name'])) {
        $valid = 0;
        $error_message .= "Offer Category Name can not be empty<br>";
    } else {
        // Duplicate checking
        // current name that is in the database
        $statement = $pdo->prepare("SELECT * FROM tbl_offer_category WHERE offer_category_id=?");
        $statement->execute(array($_REQUEST['id']));
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result as $row) {
            $current_offer_category_name = $row['offer_category_name'];
        }

        $statement = $pdo->prepare("SELECT * FROM tbl_offer_category WHERE offer_category_name=? and offer_category_name!=?");
        $statement->execute(array($_POST['offer_category_name'], $current_offer_category_name));
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= 'Offer Category Name already exists<br>';
        }
    }

    if ($valid == 1) {

        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_offer_category SET offer_category_name=? WHERE offer_category_id=?");
        $statement->execute(array($_POST['offer_category_name'], $_REQUEST['id']));

        $success_message = 'Offer Category is updated successfully.';
    }
}
?>

<?php
if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
} else {
    // Check the id is valid or not
    $statement = $pdo->prepare("SELECT * FROM tbl_offer_category WHERE offer_category_id=?");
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
            <h1>Edit Offer Category</h1>
        </div>
        <div class="content-header-right">
            <a href="offer-category.php" class="btn btn-primary btn-sm">View All</a>
        </div>
    </section>

<?php
foreach ($result as $row) {
    $offer_category_name = $row['offer_category_name'];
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

                <form class="form-horizontal" action="" method="post">
                    <div class="box box-info">
                        <div class="box-body">
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label text-right"><strong>Offer Category Name
                                        <span>*</span></strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="offer_category_name"
                                           value="<?php echo $offer_category_name; ?>" autocomplete="off">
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

<?php require_once('footer.php'); ?>