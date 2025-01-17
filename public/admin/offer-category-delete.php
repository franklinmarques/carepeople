<?php require_once('header.php'); ?>

<?php
if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
} else {
    // Check the id is valid or not
    $statement = $pdo->prepare("SELECT * FROM tbl_offer_category WHERE offer_category_id=?");
    $statement->execute(array($_REQUEST['id']));
    $total = $statement->rowCount();
    if ($total == 0) {
        header('location: logout.php');
        exit;
    }
}
?>

<?php
// Delete from tbl_offer_category
$statement = $pdo->prepare("DELETE FROM tbl_offer_category WHERE offer_category_id=?");
$statement->execute(array($_REQUEST['id']));

header('location: offer-category.php');
?>