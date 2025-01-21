<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT id, name, designation, company, photo, comment FROM tbl_testimonial");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

?>
    <section class="content-header">
        <div class="content-header-left">
            <h1>View Testimonials</h1>
        </div>
        <div class="content-header-right">
            <a href="testimonial-add.php" class="btn btn-primary btn-sm">Add Testimonial</a>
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
                                <th scope="col" style="width: 30%;">SL</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Photo</th>
                                <th scope="col">Name</th>
                                <th scope="col">Designation</th>
                                <th scope="col">Company</th>
                                <th scope="col" style="width: 70%;">Comment</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <th scope="row" class="text-right"><?= $i + 1 ?></th>
                                    <td style="width: 130px;"><img
                                                src="<?= BASE_URL . 'assets/uploads/' . $row['photo'] ?>"
                                                alt="<?= $row['name'] ?>" style="width: 120px;"></td>
                                    <td><?= $row['name'] ?></td>
                                    <td><?= $row['designation'] ?></td>
                                    <td><?= $row['company'] ?></td>
                                    <td><?= $row['comment'] ?></td>
                                    <td class="text-nowrap">
                                        <a href="testimonial-edit.php?id=<?= $row['id'] ?>"
                                           class="btn btn-primary btn-sm">Edit</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="testimonial-delete.php?id=<?= $row['id'] ?>"
                                           data-toggle="modal" data-target="#confirm-delete">Delete</a>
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