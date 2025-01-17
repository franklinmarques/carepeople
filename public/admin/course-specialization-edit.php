<?php require_once('header.php'); ?>

<?php
if (isset($_POST['form1'])) {
    $valid = 1;
    $error_message = '';

    if (empty($_POST['knowledge_area_id'])) {
        $valid = 0;
        $error_message .= "Course Knowledge Area can not be empty<br>";
    }

    if (empty($_POST['name'])) {
        $valid = 0;
        $error_message .= "Course Specialization Name can not be empty<br>";
    } else {
        // Duplicate checking
        // current name that is in the database
        $statement = $pdo->prepare("SELECT * FROM tbl_courses_specializations WHERE id=?");
        $statement->execute([$_REQUEST['id']]);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $current_name = null;
        foreach ($result as $row) {
            $current_name = $row['name'];
        }

        $statement = $pdo->prepare("SELECT * FROM tbl_courses_specializations WHERE knowledge_area_id=? AND name=? AND name!=?");
        $statement->execute([$_POST['knowledge_area_id'], $_POST['name'], $current_name]);
        $total = $statement->rowCount();
        if ($total) {
            $valid = 0;
            $error_message .= 'Course Specialization Name already exists<br>';
        }
    }

    if ($valid == 1) {

        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_courses_specializations SET knowledge_area_id=?,name=? WHERE id=?");
        $statement->execute([$_POST['knowledge_area_id'], $_POST['name'], $_REQUEST['id']]);

        $success_message = 'Course Specialization is updated successfully.';
    }
}
?>

<?php
if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
} else {
    // Check the id is valid or not
    $statement = $pdo->prepare("SELECT * FROM tbl_courses_specializations WHERE id=?");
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
        <h1>Edit Course Specialization</h1>
    </div>
    <div class="content-header-right">
        <a href="course-specialization.php" class="btn btn-primary btn-sm">View All</a>
    </div>
</section>

<?php
$knowledge_area_id = '';
$name = '';
foreach ($result as $row) {
    $knowledge_area_id = $row['knowledge_area_id'];
    $name = $row['name'];
}

$statement = $pdo->prepare("SELECT * FROM tbl_courses_knowledge_areas ORDER BY name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesKnowledgeAreasList = ['' => 'None'] + array_column($result, 'name', 'id');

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
                            <label for="" class="col-sm-3 control-label text-right"><strong>Course Knowledge Area <span>*</span></strong></label>
                            <div class="col-sm-4">
                                <select name="knowledge_area_id" class="form-control">
                                    <?php
                                    foreach ($coursesKnowledgeAreasList as $knowledgeAreaId => $knowledgeAreaName) {
                                        $selected = $knowledge_area_id == $knowledgeAreaId ? ' selected=""' : '';
                                        echo '<option value="' . $knowledgeAreaId . '"' . $selected . '>' . $knowledgeAreaName . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="" class="col-sm-3 control-label text-right"><strong>Course Specialization Name
                                    <span>*</span></strong></label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" name="name" value="<?php echo $name; ?>"
                                       autocomplete="off">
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
