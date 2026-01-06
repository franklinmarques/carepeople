<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

if (isset($_POST['form'])) {
    $params = [
            strlen($_POST['campaign_1']) ? $_POST['campaign_1'] : null,
            strlen($_POST['campaign_2']) ? $_POST['campaign_2'] : null,
            strlen($_POST['campaign_3']) ? $_POST['campaign_3'] : null,
            strlen($_POST['campaign_4']) ? $_POST['campaign_4'] : null,
            strlen($_POST['campaign_5']) ? $_POST['campaign_5'] : null,
    ];
    $statement = $pdo->prepare("SELECT * FROM tbl_marketing_campaigns WHERE id=1");
    $statement->execute();
    $count = $statement->rowCount();

    // save the database
    if ($count) {
        $statement = $pdo->prepare("UPDATE tbl_marketing_campaigns SET campaign_1=?, campaign_2=?, campaign_3=?, campaign_4=?, campaign_5=? WHERE id=1");
    } else {
        $statement = $pdo->prepare("INSERT INTO tbl_marketing_campaigns (campaign_1, campaign_2, campaign_3, campaign_4, campaign_5) VALUES (?,?,?,?,?)");
    }
    $statement->execute($params);

    $success_message = 'As campanhas de marketing foram atualizadas com sucesso.';
}

$statement = $pdo->prepare("SELECT * FROM tbl_marketing_campaigns WHERE id=1");
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);

?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Campanhas de Marketing</h1>
        </div>
    </section>

    <section class="content">

        <form class="form-horizontal" action="" method="post">
            <div class="box box-info">
                <div class="box-body">
                    <div class="form-group row">
                        <label for="editor1" class="col-sm-2 control-label text-end"><strong>Campanha 1</strong></label>
                        <div class="col-sm-9">
                            <textarea class="form-control" id="editor1" name="campaign_1"
                                      style="height: 100px;"><?= $result['campaign_1'] ?? null ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="editor2" class="col-sm-2 control-label text-end"><strong>Campanha 2</strong></label>
                        <div class="col-sm-9">
                            <textarea class="form-control" id="editor2" name="campaign_2"
                                      style="height: 100px;"><?= $result['campaign_2'] ?? null ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="editor3" class="col-sm-2 control-label text-end"><strong>Campanha 3</strong></label>
                        <div class="col-sm-9">
                            <textarea class="form-control" id="editor3" name="campaign_3"
                                      style="height: 100px;"><?= $result['campaign_3'] ?? null ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="editor4" class="col-sm-2 control-label text-end"><strong>Campanha 4</strong></label>
                        <div class="col-sm-9">
                            <textarea class="form-control" id="editor4" name="campaign_4"
                                      style="height: 100px;"><?= $result['campaign_4'] ?? null ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="editor5" class="col-sm-2 control-label text-end"><strong>Campanha 5</strong></label>
                        <div class="col-sm-9">
                            <textarea class="form-control" id="editor5" name="campaign_5"
                                      style="height: 100px;"><?= $result['campaign_5'] ?? null ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="" class="col-sm-2 control-label"></label>
                        <div class="col-sm-6">
                            <button type="submit" class="btn btn-success pull-left" name="form">Salvar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </section>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>