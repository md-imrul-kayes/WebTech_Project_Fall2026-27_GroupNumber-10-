<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("customer", true);

$q = trim($_GET["q"] ?? "");

$mydb = new mydb();
$connobj = $mydb->openConn();

if ($q === "") {
    $rows = $mydb->getAll($connobj, "customer");
} else {
    $rows = $mydb->searchUsers($connobj, "customer", ["fullname", "username", "email"], $q);
}
$mydb->closeConn($connobj);

// AJAX er jonno JSON response
header("Content-Type: application/json");
echo json_encode($rows);
?>
