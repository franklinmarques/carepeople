<?php require_once('header.php'); ?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>View FAQs</h1>
        </div>
        <div class="content-header-right">
            <a href="faq-add.php" class="btn btn-primary btn-sm">Add New</a>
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
                                <th scope="col" width="22%" nowrap>FAQ Title</th>
                                <th scope="col" width="56%">FAQ Content</th>
                                <th scope="col" width="22%" nowrap>FAQ Category</th>
                                <th scope="col" width="80" data-searchable="false" data-orderable="false">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $i = 0;
                            $statement = $pdo->prepare("SELECT 
	            	                           
												t1.faq_id,
												t1.faq_title,
												t1.faq_content,
												t1.faq_category_id,

												t2.faq_category_id,
												t2.faq_category_name

	            	                           	FROM tbl_faq t1
	            	                           	JOIN tbl_faq_category t2
	            	                           	ON t1.faq_category_id = t2.faq_category_id");
                            $statement->execute();
                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($result as $row) {
                                $i++;
                                ?>
                                <tr>
                                    <th scope="row" class="text-right"><?php echo $i; ?></th>
                                    <td><?php echo $row['faq_title']; ?></td>
                                    <td><?php echo $row['faq_content']; ?></td>
                                    <td><?php echo $row['faq_category_name']; ?></td>
                                    <td class="text-nowrap">
                                        <a href="faq-edit.php?id=<?php echo $row['faq_id']; ?>"
                                           class="btn btn-primary btn-sm">Edit</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="faq-delete.php?id=<?php echo $row['faq_id']; ?>"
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
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Delete Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure want to delete this item?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-danger btn-ok">Delete</a>
                </div>
            </div>
        </div>
    </div>


<?php require_once('footer.php'); ?>