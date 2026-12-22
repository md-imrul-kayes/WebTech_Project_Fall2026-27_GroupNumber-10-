<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("delman");

$id = $_GET["id"] ?? "";
$row = null;

if (ctype_digit($id)) {
    $mydb = new mydb();
    $connobj = $mydb->openConn();
    $row = $mydb->getById($connobj, "delivery_man", $id);
    $mydb->closeConn($connobj);
}

if (!$row) {
    header("Location: ../../View/Pages/delman_list.php");
    exit();
}
$message = flashMessage();
?>
