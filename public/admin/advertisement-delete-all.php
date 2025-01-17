<?php require_once('header.php'); ?>

<?php
if ((bool)$_REQUEST) {
    header('location: logout.php');
    exit;
}
?>

<?php

// Getting photo ID to unlink from folder
$statement = $pdo->prepare('SELECT * FROM tbl_advertisement WHERE company_id IS NULL');
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    unlink('../assets/uploads/' . $row['photo']);
}

// Delete from tbl_advertisement
$statement = $pdo->prepare('DELETE FROM tbl_advertisement WHERE company_id IS NULL');
$statement->execute();

header('location: advertisement.php');
?>