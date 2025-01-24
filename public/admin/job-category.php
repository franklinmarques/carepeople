<?php

require_once('header.php');

/**
 * @var PDO $pdo
 */

$statement = $pdo->prepare("SELECT * FROM tbl_job_category ORDER BY category_id ASC");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>View Job Categories</h1>
        </div>
        <div class="content-header-right">
            <a href="job-category-add.php" class="btn btn-primary btn-sm">Add New</a>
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
                                <th scope="col" style="width: 100%;">Category Name</th>
                                <th scope="col" data-searchable="false" data-orderable="false" nowrap>Category Icon</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($result as $i => $row): ?>
                                <tr>
                                    <th scope="row" class="text-right"><?= $i + 1 ?></th>
                                    <td><?= $row['category_name'] ?></td>
                                    <td class="text-center"><i class="<?= $row['category_icon'] ?>"
                                                               style="font-size: 20px;"></i>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="job-category-edit.php?id=<?= $row['category_id'] ?>"
                                           class="btn btn-primary btn-sm">Edit</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="job-category-delete.php?id=<?= $row['category_id'] ?>"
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