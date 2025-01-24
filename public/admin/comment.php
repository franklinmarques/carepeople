<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $statement = $pdo->prepare("UPDATE tbl_comment SET code_body=? WHERE id=1");
    $statement->execute([$_POST['code_body']]);

    $success_message = 'Comment Section Code is updated successfully.';
}

$statement = $pdo->prepare("SELECT * FROM tbl_comment WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);
$code_body = $row['code_body'] ?? '';

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Facebook Comment Setup</h1>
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

                            <p style="padding-bottom: 20px;">Go to the facebook developer section (<a
                                        href="https://developers.facebook.com/docs/plugins/comments/">https://developers.facebook.com/docs/plugins/comments/</a>)
                                to get your comment codes.</p>

                            <div class="form-group row">
                                <label for="code_body" class="col-sm-2 control-label text-right"><strong>Code to use
                                        after the opening &lt;body&gt; tag</strong></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" id="code_body" name="code_body"
                                              style="height: 300px;"><?= $code_body ?></textarea>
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