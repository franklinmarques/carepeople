<?php require_once('header.php'); ?>

<?php
if(isset($_POST['form1'])) {
	$valid = 1;

    if(empty($_POST['category_name'])) {
        $valid = 0;
        $error_message .= "Category Name can not be empty<br>";
    }

    if(empty($_POST['category_icon'])) {
        $valid = 0;
        $error_message .= "Category Icon can not be empty<br>";
    }

    if($valid == 1) {

   	
		// Saving data into the main table tbl_job_category
		$statement = $pdo->prepare("INSERT INTO tbl_job_category (category_name,category_icon) VALUES (?,?)");
		$statement->execute(array($_POST['category_name'],$_POST['category_icon']));
	
    	$success_message = 'Job Category is added successfully.';
    }
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Add Job Category</h1>
	</div>
	<div class="content-header-right">
		<a href="job-category.php" class="btn btn-primary btn-sm">View All</a>
	</div>
</section>


<section class="content">

	<div class="row">
		<div class="col">

			<?php if($error_message): ?>
			<div class="callout callout-danger">
			
			<p>
			<?php echo $error_message; ?>
			</p>
			</div>
			<?php endif; ?>

			<?php if($success_message): ?>
			<div class="callout callout-success">
			
			<p><?php echo $success_message; ?></p>
			</div>
			<?php endif; ?>

			<form class="form-horizontal" action="" method="post">

				<div class="box box-info">
					<div class="box-body">
						<div class="form-group row">
							<label for="" class="col-sm-2 control-label text-right"><strong>Category Name *</strong></label>
							<div class="col-sm-4">
								<input type="text" class="form-control" name="category_name">
							</div>
						</div>
						<div class="form-group row">
							<label for="" class="col-sm-2 control-label text-right"><strong>Category Icon *</strong></label>
							<div class="col-sm-4">
								<input type="text" class="form-control" name="category_icon"> (Enter Font Awesome Icon Code here)<br>Ref: <a href="https://fontawesome.com/v4.7.0/icons/" target="_blank">https://fontawesome.com/v4.7.0/icons/</a>
							</div>
						</div>
						<div class="form-group row">
							<label for="" class="col-sm-2 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success pull-left" name="form1">Submit</button>
							</div>
						</div>
					</div>
				</div>

			</form>


		</div>
	</div>

</section>

<?php require_once('footer.php'); ?>