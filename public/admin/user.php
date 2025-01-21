<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$uf = $_REQUEST['uf'] ?? null;
$lc = $_REQUEST['lc'] ?? null;
$rl = $_REQUEST['role'] ?? null;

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

$statement = $pdo->prepare("SELECT role FROM tbl_user 
                                     WHERE (state_id=? OR CHAR_LENGTH('{$uf}') = 0) AND 
                                           (city_id=? OR CHAR_LENGTH('{$lc}') = 0) 
                                     GROUP BY role ORDER BY role ASC");
$statement->execute([$uf, $lc]);
$result = $statement->fetchAll();
$roles = array_column($result, 'role', 'role');

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>View Users</h1>
        </div>
    </section>

    <section class="content">

        <div class="row">
            <div class="col">


                <div class="box box-info">
                    <form id="search_user" class="form" action="#" method="post" autocomplete="off">
                        <div class="form-group row">
                            <label class="col-sm-1 control-label text-right"><strong>State</strong></label>
                            <div class="col-sm-2">
                                <select id="state_id" class="form-control" onchange="filter_user();">
                                    <?php
                                    echo '<option value=""' . (strlen($uf) == 0 ? 'selected' : '') . '>All</option>';
                                    foreach ($states as $stateId => $stateCode) {
                                        echo '<option value="' . $stateId . '"' . ($stateId == $uf ? 'selected' : '') . '>' . $stateCode . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <label class="col-sm-1 control-label text-right"><strong>City</strong></label>
                            <div class="col-sm-4">
                                <select id="city_id" class="form-control" onchange="filter_user();">
                                    <?php
                                    echo '<option value=""' . (strlen($lc) == 0 ? 'selected' : '') . '>All</option>';
                                    foreach ($cities as $cityId => $cityName) {
                                        echo '<option value="' . $cityId . '"' . ($cityId == $lc ? 'selected' : '') . '>' . $cityName . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <label class="col-sm-1 control-label text-right"><strong>Role</strong></label>
                            <div class="col-sm-2">
                                <select id="role" class="form-control" onchange="filter_user();">
                                    <?php
                                    echo '<option value=""' . (strlen($rl) == 0 ? 'selected' : '') . '>All</option>';
                                    foreach ($roles as $role) {
                                        echo '<option value="' . $role . '"' . ($role == $rl ? 'selected' : '') . '>' . $role . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </form>

                    <hr>

                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped table-sm" width="100%">
                            <thead class="thead-dark">
                            <tr>
                                <th scope="col">SL</th>
                                <th scope="col">Função</th>
                                <th scope="col">Status</th>
                                <th scope="col">Nome</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Cidade</th>
                                <th scope="col">CPF/CNPJ</th>
                                <th scope="col">Segmento</th>
                                <th scope="col">Valor mensal</th>
                                <th scope="col">Criado em</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Acão</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $i = 0;
                            $sql = "SELECT a.*, d.city_name,
            	               IF(a.created_at > 0, DATE_FORMAT(a.created_at, '%d/%m/%Y %H:%i:%s'), NULL) AS create_date, 
            	               (CASE WHEN a.role IN ('Company', 'Customer') THEN a.cnpj
            	                     WHEN a.role IN ('Professional', 'Purchaser') THEN a.cpf 
            	                     END) AS document, 
            	               b.segment_name,
            	               FORMAT(e.total_value_per_month, 2, 'de_DE') AS total_value_per_month
            	        FROM tbl_user a
            	        LEFT JOIN tbl_segments b ON b.segment_id = a.segment_id
            	        LEFT JOIN tbl_curriculum_vitae c ON c.user_id = a.id
            	        LEFT JOIN tbl_cities d ON d.city_id = a.city_id
            	        LEFT JOIN tbl_plan_management e ON e.user_id = a.id AND e.is_active = 1 
            	        WHERE (a.state_id=? OR CHAR_LENGTH('{$uf}') = 0) AND 
                              (a.city_id=? OR CHAR_LENGTH('{$lc}') = 0) AND
                              (a.role=? OR CHAR_LENGTH('{$rl}') = 0)
            	        ORDER BY a.created_at DESC";
                            $statement = $pdo->prepare($sql);
                            $statement->execute([$uf, $lc, $rl]);
                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($result as $row) {
                                $i++;
                                ?>
                                <tr>
                                    <th scope="row" class="text-right"><?php echo $i; ?></th>
<!--                                    <td>--><?php //echo $row['role'] == 'Company' ? 'Advertiser' : $row['role']; ?><!--</td>-->
                                    <td><?php echo $row['role']; ?></td>
                                    <td><?php echo $row['status']; ?></td>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td><?php echo $row['city_name']; ?></td>
                                    <td><?php echo $row['document']; ?></td>
                                    <td><?php echo $row['segment_name']; ?></td>
                                    <td><?php echo $row['total_value_per_month']; ?></td>
                                    <td><?php echo $row['create_date']; ?></td>
                                    <td class="text-nowrap">
                                        <div class="btn-block">
                                            <a href="user-edit.php?id=<?php echo $row['id']; ?>"
                                               class="btn btn-primary btn-sm">Edit</a>
                                            <a href="user-issue-billet.php?id=<?php echo $row['id']; ?>"
                                               class="btn btn-primary btn-sm">Boleto</a>
                                            <?php if ($row['status'] == 'Active') : ?>
                                                <a href="user-edit.php?id=<?php echo $row['id']; ?>"
                                                   class="btn btn-warning btn-sm">Deactivate</a>
                                            <?php else: ?>
                                                <a href="user-edit.php?id=<?php echo $row['id']; ?>"
                                                   class="btn btn-success btn-sm">Activate</a>
                                            <?php endif; ?>
                                            <a href="#" class="btn btn-danger btn-sm"
                                               data-href="user-delete.php?id=<?php echo $row['id']; ?>"
                                               data-toggle="modal" data-target="#confirm-delete">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>


    </section>


    <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Delete Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure want to delete this item?<br>
                    Be Careful! All the news under this category will be deleted too.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-danger btn-ok">Delete</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filter_user() {
            var host = window.location.hostname;
            var path = window.location.pathname;
            var state_id = document.getElementById('state_id').value.replace(' ', '+');
            var city_id = document.getElementById('city_id').value.replace(' ', '+');
            var role = document.getElementById('role').value.replace(' ', '+');

            var q = new Array();
            var request = '';

            if (state_id.length > 0) {
                q.push('uf=' + state_id);
            }
            if (city_id.length > 0) {
                q.push('lc=' + city_id);
            }
            if (role.length > 0) {
                q.push('role=' + role);
            }
            if (q.length > 0) {
                request = '?' + q.join('&');
            }

            window.location = 'http://' + host + path + request;
        }
    </script>


<?php require_once('footer.php'); ?>