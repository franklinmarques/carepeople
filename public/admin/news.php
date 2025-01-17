<?php require_once('header.php'); ?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>View News</h1>
        </div>
        <div class="content-header-right">
            <a href="news-add.php" class="btn btn-primary btn-sm">Add New</a>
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
                                <th scope="col" data-searchable="false" data-orderable="false">Type</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Thumbnail</th>
                                <th scope="col" width="100%">Title</th>
                                <th scope="col">Category</th>
                                <th scope="col" data-searchable="false" data-orderable="false">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $i = 0;
                            $statement = $pdo->prepare("SELECT

														t1.news_id,
														t1.news_title,
														t1.news_content,
														t1.media_type,
														t1.photo,
														t1.video_url,
														t1.category_id,

														t2.category_id,
														t2.category_name

							                           	FROM tbl_news t1
							                           	JOIN tbl_category t2
							                           	ON t1.category_id = t2.category_id

							                           	ORDER BY t1.news_id DESC
							                           	");
                            $statement->execute();
                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($result as $row) {
                                $i++;
                                ?>
                                <tr>
                                    <th scope="row" class="text-right"><?php echo $i; ?></th>
                                    <th scope="row" class="text-center"><?php echo $row['media_type']; ?></th>
                                    <td>
                                        <?php
                                        if ($row['media_type'] === 'Video') {
                                            if (strlen($row['video_url']) > 0) {
                                                echo '<div class="embed-responsive embed-responsive-16by9">
                                                        <iframe class="embed-responsive-item" src="' . $row['video_url'] . '" allowfullscreen></iframe>
                                                      </div>';
                                            }
                                        } elseif ($row['media_type'] === 'Image') {
                                            if ($row['photo'] == '') {
                                                echo '<img src="../assets/uploads/no-photo1.jpg" alt="" style="width:180px;">';
                                            } else {
                                                echo '<img src="../assets/uploads/' . $row['photo'] . '" alt="' . $row['news_title'] . '" style="width:180px;">';
                                            }
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo $row['news_title']; ?></td>
                                    <td>
                                        <?php echo $row['category_name']; ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="news-edit.php?id=<?php echo $row['news_id']; ?>"
                                           class="btn btn-primary btn-sm">Edit</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="news-delete.php?id=<?php echo $row['news_id']; ?>"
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