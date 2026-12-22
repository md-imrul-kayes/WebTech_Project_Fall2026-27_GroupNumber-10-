<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("delman", true);

$q = trim($_GET["q"] ?? "");

$mydb = new mydb();
$connobj = $mydb->openConn();

if ($q === "") {
    $rows = $mydb->getAll($connobj, "delivery_man");
} else {
    $rows = $mydb->searchUsers($connobj, "delivery_man", ["fullname", "email", "phone"], $q);
}
$mydb->closeConn($connobj);

// AJAX er jonno JSON response
header("Content-Type: application/json");
echo json_encode($rows);
?>
