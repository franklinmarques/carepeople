<?php

use PhpOffice\PhpSpreadsheet\IOFactory;

require_once('header.php');

/**
 * @var PDO $pdo
 */

$success_message = $info_message = $error_message = '';

if (isset($_POST['form1'])) {
    $valid = 1;
    if (empty($inputFileName = ($_FILES['file']['tmp_name'] ?? null))) {
        $valid = 0;
        $error_message .= 'O arquivo de entrada não pode estar vazio<br>';
    }

    if ($valid == 1) {
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
        $spreadsheet = IOFactory::load($inputFileName);
        $sheet_count = $spreadsheet->getSheetCount();
        $professionals = [];
        for ($i = 0; $i < $sheet_count; $i++) {
            $sheet = $spreadsheet->getSheet($i);
            foreach ($sheet->getRowIterator() as $k => $row) {
                $cellInterator = $row->getCellIterator();
                $cellInterator->setIterateOnlyExistingCells(false);

                //Linha
                foreach ($cellInterator as $cell) {
                    if (!is_null($cell)) {
                        $value = $cell->getCalculatedValue();
                        if (!is_null($value) and strlen(trim($value)) > 0) {
                            $professionals[$k][] = str_replace(' ', '', trim($value));
                        }
                    }
                }
            }
        }

        $strLocales = implode(',', array_unique(array_map(function ($professionals) {
            return "'$professionals[1]=$professionals[2]'";
        }, $professionals)));

        $statement = $pdo->prepare("SELECT a.state_id, a.state_name, a.state_code, b.city_id, b.city_name 
                                    FROM tbl_states a 
                                    INNER JOIN tbl_cities b ON b.state_id = a.state_id
                                    WHERE CONCAT(a.state_name, '=', b.city_name) IN ($strLocales) OR
                                          CONCAT(a.state_code, '=', b.city_name) IN ($strLocales)");
        $statement->execute();
        $result = $statement->fetchAll();
        $locales = [];
        foreach ($result as $row) {
            $locales[$row['state_name'] . '=' . $row['city_name']] = $row;
            $locales[$row['state_code'] . '=' . $row['city_name']] = $row;
        }

        foreach ($professionals as $k => $professional) {
            $localeKey = ($professional[1] . '=' . $professional[2]);
            if (array_key_exists($localeKey, $locales)) {
                $professionals[$k][1] = $locales[$localeKey]['state_id'];
                $professionals[$k][2] = $locales[$localeKey]['city_id'];
            }
            $professionals[$k][0] = str_replace(' ', '', trim($professional[0]));
        }

        $statement = $pdo->prepare("SELECT type, state_id, city_id, phone FROM tbl_bank_of_professionals");
        $statement->execute();
        $existingProfessionals = $statement->fetchAll(PDO::FETCH_NUM);

        $professionals = array_filter($professionals, function ($professional) use ($existingProfessionals) {
            return !in_array($professional, $existingProfessionals);
        });

        if ($professionals) {
            $sql = "INSERT INTO tbl_bank_of_professionals (type, state_id, city_id, phone, created_at, updated_at) VALUES (?,?,?,?,NOW(),NOW())";
            try {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare($sql);
                foreach ($professionals as $professional) {
                    $stmt->execute($professional);
                }
                $pdo->commit();
                $success_message = count($professionals) . ' Profissionais adicionados com sucesso!';
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error_message = $e->getMessage();
            }
        } else {
            $info_message = 'Todos os profissionais já foram adicionados';
        }
    }
}

$tp = $_REQUEST['tp'] ?? '';
$uf = $_REQUEST['uf'] ?? '';
$lc = $_REQUEST['lc'] ?? '';

$statement = $pdo->prepare('SELECT DISTINCT(type) FROM tbl_bank_of_professionals ORDER BY type ASC');
$statement->execute();
$result = $statement->fetchAll();
$types = array_column($result, 'type');

$statement = $pdo->prepare('SELECT b.state_id, b.state_code FROM tbl_user a 
                                     INNER JOIN tbl_states b ON b.state_id = a.state_id 
                                     ORDER BY b.state_code ASC');
$statement->execute();
$result = $statement->fetchAll();
$states = array_column($result, 'state_code', 'state_id');

$statement = $pdo->prepare('SELECT b.city_id, b.city_name
                                     FROM tbl_user a
                                     INNER JOIN tbl_cities b ON b.city_id = a.city_id
                                     INNER JOIN tbl_states c ON c.state_id = b.state_id
                                     LEFT JOIN tbl_states d ON d.state_id = c.state_id AND c.state_capital_id = b.city_id
                                     WHERE c.state_id=?
                                     ORDER BY d.state_id DESC, b.city_name ASC');
$statement->execute([$uf]);
$result = $statement->fetchAll();
$cities = array_column($result, 'city_name', 'city_id');

$statement = $pdo->prepare("SELECT a.id, a.type, a.phone, a.campaign, b.state_name, c.city_name 
                                  FROM tbl_bank_of_professionals a
                                  LEFT JOIN tbl_states b ON b.state_id = a.state_id
                                  LEFT JOIN tbl_cities c ON c.city_id = a.city_id
                                  WHERE (a.type=? OR CHAR_LENGTH('$tp') = 0) AND 
                                        (a.state_id=? OR CHAR_LENGTH('$uf') = 0) AND 
                                        (a.city_id=? OR CHAR_LENGTH('$lc') = 0) ");
$statement->execute([$tp, $uf, $lc]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Banco de Profissionais</h1>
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

            <?php if ($info_message): ?>
                <div class="callout callout-info">
                    <p><?= $info_message ?></p>
                </div>
            <?php endif; ?>

            <?php if ($success_message): ?>
                <div class="callout callout-success">
                    <p><?= $success_message ?></p>
                </div>
            <?php endif; ?>

            <div class="box box-info">

                <div class="box-body">
                    <form class="form-horizontal" action="#" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col col-md-8 offset-2">
                                <label for="file_xlsx" class="control-label">Importar profissionais via planilha
                                    .xlsx</label>
                                <div class="input-group mb-3">
                                    <input type="file" name="file" class="form-control" placeholder="Arquivo .xlsx"
                                           aria-label="Arquivo .xlsx" aria-describedby="form1" id="file_xlsx"
                                           accept=".xlsx">
                                    <button class="btn btn-sm btn-success" type="submit" id="form1" name="form1">
                                        Importar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <form id="search_professional" class="form" action="#" method="post" autocomplete="off">
                        <div class="form-group row align-items-center">
                            <label for="type" class="col-sm-1 control-label text-end"><strong>Tipo</strong></label>
                            <div class="col-sm-3">
                                <select id="type" class="form-select" onchange="filter_professionals();">
                                    <option value=""<?= strlen($tp) == 0 ? ' selected' : '' ?>>Todos</option>
                                    <?php foreach ($types as $type): ?>
                                        <option value="<?= $type ?>"<?= $type == $tp ? ' selected' : '' ?>><?= $type ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <label for="state_id"
                                   class="col-sm-auto control-label text-end"><strong>Estado</strong></label>
                            <div class="col-sm-2">
                                <select id="state_id" class="form-select" onchange="filter_professionals();">
                                    <option value=""<?= strlen($uf) == 0 ? ' selected' : '' ?>>Todos</option>
                                    <?php foreach ($states as $stateId => $stateCode): ?>
                                        <option value="<?= $stateId ?>"<?= $stateId == $uf ? ' selected' : '' ?>><?= $stateCode ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <label for="city_id"
                                   class="col-sm-auto control-label text-end"><strong>Cidade</strong></label>
                            <div class="col-sm-4">
                                <select id="city_id" class="form-select" onchange="filter_professionals();">
                                    <option value=""<?= strlen($lc) == 0 ? ' selected' : '' ?>>Todas</option>
                                    <?php foreach ($cities as $cityId => $cityName): ?>
                                        <option value="<?= $cityId ?>"<?= $cityId == $lc ? ' selected' : '' ?>><?= $cityName ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <hr>

                <div class="box-body table-responsive">
                    <table id="example1" class="table table-bordered table-striped table-sm">
                        <thead class="thead-dark">
                        <tr>
                            <th scope="col">Tipo de profissional</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Cidade</th>
                            <th scope="col">Celular</th>
                            <th scope="col">Campanha</th>
                            <th scope="col" data-searchable="false" data-orderable="false">Ações</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($result as $i => $row): ?>
                            <tr>
                                <td><?= $row['type'] ?></td>
                                <td><?= $row['state_name'] ?></td>
                                <td><?= $row['city_name'] ?></td>
                                <td><?= $row['phone'] ?></td>
                                <td><?= $row['campaign'] ?></td>
                                <td class="text-nowrap">
                                    <a href="bank-of-professionals-edit.php?id=<?= $row['id'] ?>"
                                       class="btn btn-primary btn-sm">Editar</a>
                                    <a href="#" class="btn btn-danger btn-sm"
                                       data-href="bank-of-professionals-delete.php?id=<?= $row['id'] ?>"
                                       data-bs-toggle="modal"
                                       data-bs-target="#confirm-delete">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</section>

<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">Confirmação de Exclusão</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Tem certeza de que deseja excluir este item?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancelar</button>
                <a class="btn btn-danger btn-ok">Excluir</a>
            </div>
        </div>
    </div>
</div>

<?php require_once('scripts_js.php'); ?>

<script>
    function filter_professionals() {
        const type = document.getElementById('type')['value'];
        const state_id = document.getElementById('state_id')['value'];
        const city_id = document.getElementById('city_id')['value'];

        const q = [];
        let request = '';

        if (type.length > 0) {
            q.push('tp=' + type);
        }
        if (state_id.length > 0) {
            q.push('uf=' + state_id);
        }
        if (city_id.length > 0) {
            q.push('lc=' + city_id);
        }
        if (q.length > 0) {
            request = '?' + q.join('&').replace('_', '+');
        }

        window.location = window.location.origin + window.location.pathname + request;
    }
</script>

<?php require_once('footer.php'); ?>
