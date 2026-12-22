<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("customer");

$id = $_GET["id"] ?? "";
$row = null;

if (ctype_digit($id)) {
    $mydb = new mydb();
    $connobj = $mydb->openConn();
    $row = $mydb->getById($connobj, "customer", $id);
    $mydb->closeConn($connobj);
}

if (!$row) {
    header("Location: ../../View/Pages/customer_list.php");
    exit();
}
$message = flashMessage();
?>
