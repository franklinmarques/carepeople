<?php require_once('header.php'); ?>

<?php
if (isset($_POST['form1'])) {

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['facebook'], 'Facebook'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['twitter'], 'Twitter'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['linkedin'], 'LinkedIn'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['googleplus'], 'Google Plus'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['pinterest'], 'Pinterest'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['youtube'], 'YouTube'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['instagram'], 'Instagram'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['tumblr'], 'Tumblr'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['flickr'], 'Flickr'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['reddit'], 'Reddit'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['snapchat'], 'Snapchat'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['whatsapp'], 'WhatsApp'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['quora'], 'Quora'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['stumbleupon'], 'StumbleUpon'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['delicious'], 'Delicious'));

    $statement = $pdo->prepare("UPDATE tbl_social SET social_url=? WHERE social_name=?");
    $statement->execute(array($_POST['digg'], 'Digg'));

    $success_message = 'Social Media URLs are updated successfully.';

}
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Social Media</h1>
        </div>
    </section>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_social");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$facebook = '';
$twitter = '';
$linkedin = '';
$googleplus = '';
$pinterest = '';
$youtube = '';
$instagram = '';
$tumblr = '';
$flickr = '';
$reddit = '';
$snapchat = '';
$whatsapp = '';
$quora = '';
$stumbleupon = '';
$delicious = '';
$digg = '';
foreach ($result as $row) {
    if ($row['social_name'] == 'Facebook') {
        $facebook = $row['social_url'];
    }
    if ($row['social_name'] == 'Twitter') {
        $twitter = $row['social_url'];
    }
    if ($row['social_name'] == 'LinkedIn') {
        $linkedin = $row['social_url'];
    }
    if ($row['social_name'] == 'Google Plus') {
        $googleplus = $row['social_url'];
    }
    if ($row['social_name'] == 'Pinterest') {
        $pinterest = $row['social_url'];
    }
    if ($row['social_name'] == 'YouTube') {
        $youtube = $row['social_url'];
    }
    if ($row['social_name'] == 'Instagram') {
        $instagram = $row['social_url'];
    }
    if ($row['social_name'] == 'Tumblr') {
        $tumblr = $row['social_url'];
    }
    if ($row['social_name'] == 'Flickr') {
        $flickr = $row['social_url'];
    }
    if ($row['social_name'] == 'Reddit') {
        $reddit = $row['social_url'];
    }
    if ($row['social_name'] == 'Snapchat') {
        $snapchat = $row['social_url'];
    }
    if ($row['social_name'] == 'WhatsApp') {
        $whatsapp = $row['social_url'];
    }
    if ($row['social_name'] == 'Quora') {
        $quora = $row['social_url'];
    }
    if ($row['social_name'] == 'StumbleUpon') {
        $stumbleupon = $row['social_url'];
    }
    if ($row['social_name'] == 'Delicious') {
        $delicious = $row['social_url'];
    }
    if ($row['social_name'] == 'Digg') {
        $digg = $row['social_url'];
    }
}
?>

    <section class="content">
        <div class="row">
            <div class="col">
                <form class="form-horizontal" action="" method="post">
                    <div class="box box-info">
                        <div class="box-body">
                            <p style="padding-bottom: 20px;">If you do not want to show a social media in your front end
                                page, just leave the input field blank.</p>

                            <div class="form-group row">
                                <label for=""
                                       class="col-sm-2 control-label text-right"><strong>Facebook</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="facebook"
                                           value="<?php echo $facebook; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Twitter</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="twitter"
                                           value="<?php echo $twitter; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for=""
                                       class="col-sm-2 control-label text-right"><strong>LinkedIn</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="linkedin"
                                           value="<?php echo $linkedin; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Google
                                        Plus</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="googleplus"
                                           value="<?php echo $googleplus; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for=""
                                       class="col-sm-2 control-label text-right"><strong>Pinterest</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="pinterest"
                                           value="<?php echo $pinterest; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>YouTube</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="youtube"
                                           value="<?php echo $youtube; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for=""
                                       class="col-sm-2 control-label text-right"><strong>Instagram</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="instagram"
                                           value="<?php echo $instagram; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Tumblr</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="tumblr"
                                           value="<?php echo $tumblr; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Flickr</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="flickr"
                                           value="<?php echo $flickr; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Reddit</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="reddit"
                                           value="<?php echo $reddit; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for=""
                                       class="col-sm-2 control-label text-right"><strong>Snapchat</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="snapchat"
                                           value="<?php echo $snapchat; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for=""
                                       class="col-sm-2 control-label text-right"><strong>WhatsApp</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="whatsapp"
                                           value="<?php echo $whatsapp; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Quora</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="quora" value="<?php echo $quora; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for=""
                                       class="col-sm-2 control-label text-right"><strong>StumbleUpon</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="stumbleupon"
                                           value="<?php echo $stumbleupon; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for=""
                                       class="col-sm-2 control-label text-right"><strong>Delicious</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="delicious"
                                           value="<?php echo $delicious; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"><strong>Digg</strong></label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="digg" value="<?php echo $digg; ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="" class="col-sm-2 control-label text-right"></label>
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