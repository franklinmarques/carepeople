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
        $error_message .= "Course Knowledge Area Name can not be empty<br>";
    } else {
        // Duplicate Category checking
        $statement = $pdo->prepare("SELECT * FROM tbl_courses_knowledge_areas WHERE name=?");
        $statement->execute([$_POST['name']]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= "Course Knowledge Area Name already exists<br>";
        }
    }

    if ($valid == 1) {
        // saving into the database
        $statement = $pdo->prepare("INSERT INTO tbl_courses_knowledge_areas (name) VALUES (?)");
        $statement->execute([$_POST['name']]);

        $success_message = 'Course Knowledge Area is added successfully.';
    }
}
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Add Course Knowledge Area</h1>
    </div>
    <div class="content-header-right">
        <a href="course-knowledge-area.php" class="btn btn-primary btn-sm">View All</a>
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
                            <label for="name" class="col-sm-3 control-label text-right"><strong>Course Knowledge Area
                                    Name
                                    <span>*</span></strong></label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" id="name" name="name" autocomplete="off">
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
