<?php require_once('header.php'); ?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>View Partners</h1>
        </div>
        <div class="content-header-right">
            <a href="partner-add.php" class="btn btn-primary btn-sm">Add Partner</a>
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
                                <th scope="col" data-searchable="false" data-orderable="false">Photo</th>
                                <th scope="col" width="25%">Name</th>
                                <th scope="col" width="25%">State</th>
                                <th scope="col" width="25%">City</th>
                                <th scope="col" width="25%">URL</th>
                                <th scope="col">Standard</th>
                                <th scope="col">Active</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $i = 0;
                            $statement = $pdo->prepare("SELECT a.id, a.name, a.url, a.photo, b.state_name, c.city_name, a.is_standard, a.is_active 
                                                                  FROM tbl_partner a
                                                                  LEFT JOIN tbl_states b ON b.state_id = a.state_id
                                                                  LEFT JOIN tbl_cities c ON c.city_id = a.city_id");
                            $statement->execute();
                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($result as $row) {
                                $i++;
                                ?>
                                <tr>
                                    <th scope="row" class="text-right"><?php echo $i; ?></th>
                                    <td style="width:130px;"><img
                                                src="<?php echo BASE_URL; ?>assets/uploads/<?php echo $row['photo']; ?>"
                                                alt="<?php echo $row['name']; ?>" style="width:120px;"></td>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['state_name']; ?></td>
                                    <td><?php echo $row['city_name']; ?></td>
                                    <td><a href="<?php echo $row['url']; ?>"
                                           target="_blank"><?php echo $row['url']; ?></a></td>
                                    <td class="text-center"><?php echo $row['is_standard'] ? '<i class="fa fa-check text-success" style="font-size: 2em;"></i>' : ''; ?></td>
                                    <td class="text-center"><?php echo $row['is_active'] ? '<i class="fa fa-check text-success" style="font-size: 2em;"></i>' : ''; ?></td>
                                    <td class="text-nowrap">
                                        <a href="partner-edit.php?id=<?php echo $row['id']; ?>"
                                           class="btn btn-primary btn-sm">Edit</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="partner-delete.php?id=<?php echo $row['id']; ?>"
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