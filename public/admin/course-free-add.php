<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;

    /*if (empty($_POST['type'])) {
        $valid = 0;
        $error_message .= "Tipo não pode ficar vazio<br>";
    }

    if (empty($_POST['keywords'])) {
        $valid = 0;
        $error_message .= "Palavras-chave não pode ficar vazia<br>";
    }

    if (empty($_POST['course_load'])) {
        $valid = 0;
        $error_message .= "Carga horária (horas) não pode ficar vazia<br>";
    }

    if (empty($_POST['email'])) {
        $valid = 0;
        $error_message .= "Email não pode ficar vazio<br>";
    }*/

    if ($valid == 1) {
        $data = [
            $_SESSION['user']['id'],
            $_POST['knowledge_area_id'],
            $_POST['specialization_id'],
            strlen($_POST['type']) > 0 ? $_POST['type'] : null,
            strlen($_POST['keywords']) > 0 ? $_POST['keywords'] : null,
            strlen($_POST['course_load']) > 0 ? $_POST['course_load'] : null,
            strlen($_POST['email']) > 0 ? $_POST['email'] : null,
            strlen($_POST['description']) > 0 ? $_POST['description'] : null,
            strlen($_POST['educational_institution']) > 0 ? $_POST['educational_institution'] : null,
            strlen($_POST['price']) > 0 ? $_POST['price'] : null,
            strlen($_POST['website']) > 0 ? $_POST['website'] : null,
        ];
        // saving into the database
        $statement = $pdo->prepare("INSERT INTO tbl_courses (company_id,knowledge_area_id,specialization_id,type,keywords,course_load,email,description,educational_institution,price,website) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $statement->execute($data);

        $success_message = 'Course is added successfully.';
    }
}

$statement = $pdo->prepare("SELECT * FROM tbl_courses_knowledge_areas ORDER BY name ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$coursesKnowledgeAreasList = array_column($result, 'name', 'id');

?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Add Course</h1>
    </div>
    <div class="content-header-right">
        <a href="course-free.php" class="btn btn-primary btn-sm">View All</a>
    </div>
</section>


<section class="content">

    <div class="row">
        <div class="col">

            <?php if ($error_message): ?>
                <div class="callout callout-danger">
                    <p>
                        <?= $error_message ?>
                    </p>
                </div>
            <?php endif; ?>

            <?php if ($success_message): ?>
                <div class="callout callout-success">
                    <p><?= $success_message ?></p>
                </div>
            <?php endif; ?>

            <form class="form-horizontal" action="" method="post" autocomplete="off">

                <div class="box box-info">
                    <div class="box-body">
                        <div class="form-group row">
                            <label for="knowledge_area_id" class="col-sm-3 control-label text-right">
                                <strong>Área de conhecimento</strong>
                            </label>
                            <div class="col-sm-4">
                                <select id="knowledge_area_id" name="knowledge_area_id" class="form-control"
                                        onchange="filter_course_specialization(this);">
                                    <option value="">Selecione...</option>
                                    <?php foreach ($coursesKnowledgeAreasList as $id => $name) : ?>
                                        <option value="<?= $id ?>"><?= $name ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="specialization_id" class="col-sm-3 control-label text-right">
                                <strong>Especialização/curso</strong>
                            </label>
                            <div class="col-sm-4">
                                <select id="specialization_id" name="specialization_id" class="form-control">
                                    <option value="">Selecione...</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="type" class="col-sm-3 control-label text-right">
                                <strong>Tipo</strong>
                            </label>
                            <div class="col-sm-4">
                                <select id="type" name="type" class="form-control">
                                    <option value="Presencial">Presencial</option>
                                    <option value="À distancia (EAD)">À distancia (EAD)</option>
                                    <option value="Semi-presencial">Semi-presencial</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="course_keywords" class="col-sm-3 control-label text-right">
                                <strong>Palavras-chave</strong>
                            </label>
                            <div class="col-sm-4">
                                <input id="course_keywords" type="text" name="keywords" class="form-control tagsinput">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="course_load" class="col-sm-3 control-label text-right">
                                <strong>Carga horária (horas)</strong>
                            </label>
                            <div class="col-sm-4">
                                <input type="text" id="course_load" name="course_load" class="form-control">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="email" class="col-sm-3 control-label text-right">
                                <strong>Email</strong>
                            </label>
                            <div class="col-sm-4">
                                <input type="text" id="email" name="email" class="form-control">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="description" class="col-sm-3 control-label text-right">
                                <strong>Descrição</strong>
                            </label>
                            <div class="col-sm-4">
                                <textarea id="description" name="description" class="form-control" rows="5"></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="educational_institution" class="col-sm-3 control-label text-right"><strong>Instituição
                                    de ensino</strong></label>
                            <div class="col-sm-4">
                                <input type="text" name="educational_institution" id="educational_institution"
                                       class="form-control">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="price" class="col-sm-3 control-label text-right"><strong>Preço</strong></label>
                            <div class="col-sm-4">
                                <input type="text" name="price" id="price" class="form-control">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="website"
                                   class="col-sm-3 control-label text-right"><strong>Website</strong></label>
                            <div class="col-sm-4">
                                <input type="text" name="website" id="website" class="form-control">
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

<script>
    $('.money').inputmask({
        'mask': '(.999){+|1},00',
        'positionCaretOnClick': 'radixFocus',
        'radixPoint': ',',
        '_radixDance': true,
        'numericInput': true,
        'placeholder': '0',
        'definitions': {
            '0': {
                'validator': '[0-9\uFF11-\uFF19]'
            }
        }
    });
</script>
<?php require_once('footer.php'); ?>
