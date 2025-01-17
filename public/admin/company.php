<?php require_once('header.php'); ?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>View Companies</h1>
        </div>
        <div class="content-header-right">
            <a href="company-add.php" class="btn btn-primary btn-sm">Add New</a>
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
                                <th scope="col" data-searchable="false" data-orderable="false">Logo</th>
                                <th scope="col" width="100%">Name</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $i = 0;
                            $statement = $pdo->prepare("SELECT

														company_id,
														company_name,
														company_logo

							                           	FROM tbl_company
							                           	");
                            $statement->execute();
                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($result as $row) {
                                $i++;
                                ?>
                                <tr>
                                    <th scope="row" class="text-right"><?php echo $i; ?></th>
                                    <td>
                                        <?php
                                        if ($row['company_logo'] == '') {
                                            echo '<img src="../assets/uploads/no-photo1.jpg" alt="" style="width:180px;">';
                                        } else {
                                            echo '<img src="../assets/uploads/' . $row['company_logo'] . '" alt="' . $row['company_name'] . '" style="width:180px;">';
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo $row['company_name']; ?></td>
                                    <td class="text-nowrap">
                                        <a href="company-edit.php?id=<?php echo $row['company_id']; ?>"
                                           class="btn btn-primary btn-sm">Edit</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="company-delete.php?id=<?php echo $row['company_id']; ?>"
                                           data-toggle="modal" data-target="#confirm-delete">Delete</a>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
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
                    <h4 class="modal-title" id="myModalLabel">Delete Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure want to delete this item?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-danger btn-ok">Delete</a>
                </div>
            </div>
        </div>
    </div>


<?php require_once('footer.php'); ?>