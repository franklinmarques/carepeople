<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    if (empty($_POST['nome'])) {
        $valid = 0;
        $error_message .= "O nome do lead não pode estar vazio<br>";
    }

    if (empty($_POST['contato'])) {
        $valid = 0;
        $error_message .= "O contato do lead não pode estar vazio<br>";
    }

    if (empty($_POST['mensagem_inicial'])) {
        $valid = 0;
        $error_message .= "A mensagem inicial do lead não pode estar vazio<br>";
    }

    if (empty($_POST['instancia'])) {
        $valid = 0;
        $error_message .= "A instância do lead não pode estar vazio<br>";
    }

    if (empty($_POST['etapa'])) {
        $valid = 0;
        $error_message .= "O estágio/etapa do lead não pode estar vazio<br>";
    }

    if (empty($_POST['data_contato'])) {
        $valid = 0;
        $error_message .= "A data de contato do lead não pode estar vazio<br>";
    }

    if ($valid == 1) {

        // updating into the database
        $statement = $pdo->prepare("UPDATE tbl_leads SET nome=?,contato=?,mensagem_inicial=?,instancia=?,etapa=?,data_contato=? WHERE id=?");
        $statement->execute([$_POST['nome'], $_POST['contato'], $_POST['mensagem_inicial'], $_POST['instancia'], $_POST['etapa'], $_POST['data_contato'], $_REQUEST['id']]);

        $success_message = 'Lead atualizado com sucesso.';
    }
}

if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
}

// Check the id is valid or not
$statement = $pdo->prepare("SELECT * FROM tbl_leads WHERE id=?");
$statement->execute([$_REQUEST['id']]);
$total = $statement->rowCount();
$row = $statement->fetch(PDO::FETCH_ASSOC);
if ($total == 0) {
    header('location: logout.php');
    exit;
}

$nome = $row['nome'] ?? '';
$contato = $row['contato'] ?? '';
$mensagem_inicial = $row['mensagem_inicial'] ?? '';
$instancia = $row['instancia'] ?? '';
$etapa = $row['etapa'] ?? '';
$data_contato = $row['data_contato'] ?? '';

$statement = $pdo->prepare("SELECT * FROM tbl_faq_category ORDER BY faq_category_id ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Editar Lead</h1>
        </div>
        <div class="content-header-right">
            <a href="leads.php" class="btn btn-primary btn-sm">Ver todos</a>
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
                                <label for="lead_nome"
                                       class="col-sm-3 control-label text-end"><strong>Nome<span>*</span></strong></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="lead_nome" name="nome"
                                           value="<?= $nome ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="lead_contato"
                                       class="col-sm-3 control-label text-end"><strong>Contato<span>*</span></strong></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="lead_contato" name="contato"
                                           value="<?= $contato ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="editor1" class="col-sm-3 control-label text-end"><strong>Mensagem
                                        inicial</strong></label>
                                <div class="col-sm-8">
                                    <textarea class="form-control" name="mensagem_inicial"
                                              id="editor1"><?= $mensagem_inicial ?></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="lead_instancia"
                                       class="col-sm-3 control-label text-end"><strong>Instância<span>*</span></strong></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="lead_instancia" name="instancia"
                                           value="<?= $instancia ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="lead_etapa"
                                       class="col-sm-3 control-label text-end"><strong>Estágio/etapa</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="lead_etapa" name="etapa"
                                           value="<?= $etapa ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="lead_data_contato" class="col-sm-3 control-label text-end"><strong>Data de
                                        contato
                                        <span>*</span></strong></label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="lead_data_contato" name="data_contato"
                                           value="<?= $data_contato ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-3 control-label"></label>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-success pull-left" name="form1">Salvar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
        </div>

    </section>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>