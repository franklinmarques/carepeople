<?php require_once('header.php'); ?>

<section class="content-header">
    <div class="content-header-left">
        <h1>View Course Specializations</h1>
    </div>
    <div class="content-header-right">
        <a href="course-specialization-add.php" class="btn btn-primary btn-sm">Add New</a>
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
                            <th scope="col" width="50%">Knowledge Area</th>
                            <th scope="col" width="50%">Course Specialization</th>
                            <th scope="col" data-searchable="false" data-orderable="false">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $i = 0;
                        $statement = $pdo->prepare("SELECT a.*, b.name AS knowledge_area 
                                                              FROM tbl_courses_specializations a 
                                                              INNER JOIN tbl_courses_knowledge_areas b ON b.id = a.knowledge_area_id
                                                              ORDER BY a.id ASC");
                        $statement->execute();
                        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($result as $row) {
                            $i++;
                            ?>
                            <tr>
                                <th scope="row" class="text-right"><?php echo $i; ?></th>
                                <td><?php echo $row['knowledge_area']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td class="text-nowrap">
                                    <a href="course-specialization-edit.php?id=<?php echo $row['id']; ?>"
                                       class="btn btn-primary btn-sm">Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm"
                                       data-href="course-specialization-delete.php?id=<?php echo $row['id']; ?>"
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
                Be Careful! All offers data under this category will be deleted also.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a class="btn btn-danger btn-ok">Delete</a>
            </div>
        </div>
    </div>
</div>


<?php require_once('footer.php'); ?>
