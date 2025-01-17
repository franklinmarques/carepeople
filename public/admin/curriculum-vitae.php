<?php require_once('header.php'); ?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>View Professionals's Curriculum Vitae</h1>
        </div>
    </section>


    <section class="content">

        <div class="row">
            <div class="col">


                <div class="box box-info">

                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped table-sm">
                            <thead class="thead-dark">
                            <tr>
                                <th scope="col">SL</th>
                                <th scope="col">Full Name</th>
                                <th scope="col">CPF</th>
                                <th scope="col">Birthday</th>
                                <th scope="col">Gender</th>
                                <th scope="col">Deficiency</th>
                                <th scope="col">Phone</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Photo</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $i = 0;
                            $sql = "SELECT a.user_id, CONCAT(a.name, ' ', a.last_name) AS full_name, a.cpf,
                                           DATE_FORMAT(a.birth_date, '%d/%m/%Y') AS birthday,
                                           (CASE a.gender WHEN 'M' THEN 'Masculino' WHEN 'F' THEN 'Feminino' END) AS gender,
                                           CONCAT_WS('\n', a.phone_number, a.cell_phone_number) AS phone,
                                           a.photo, b.email, c.name AS deficiency_name
            	                    FROM tbl_curriculum_vitae a
            	                    INNER JOIN tbl_user b ON b.id = a.user_id
            	                    LEFT JOIN tbl_deficiency c ON c.id = a.deficiency_id
            	                    ORDER BY a.name ASC, a.last_name ASC";
                            $statement = $pdo->prepare($sql);
                            $statement->execute();
                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($result as $row) {
                                $i++;
                                ?>
                                <tr>
                                    <th scope="row" class="text-right"><?php echo $i; ?></th>
                                    <td><?php echo $row['full_name']; ?></td>
                                    <td><?php echo $row['cpf']; ?></td>
                                    <td><?php echo $row['birthday']; ?></td>
                                    <td><?php echo $row['gender']; ?></td>
                                    <td><?php echo $row['deficiency_name']; ?></td>
                                    <td><?php echo $row['phone']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td><?php echo $row['photo']; ?></td>
                                    <td>
                                        <div class="btn-block">
                                            <a href="#" class="btn btn-danger btn-sm"
                                               data-href="curriculum-vitae-delete.php?id=<?php echo $row['user_id']; ?>"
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


<?php require_once('footer.php'); ?>