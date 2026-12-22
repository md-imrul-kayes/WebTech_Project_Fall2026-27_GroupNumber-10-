<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("owner", true);

$q = trim($_GET["q"] ?? "");

$mydb = new mydb();
$connobj = $mydb->openConn();

if ($q === "") {
    $rows = $mydb->getAll($connobj, "restaurant_owner");
} else {
    $rows = $mydb->searchUsers($connobj, "restaurant_owner", ["ownername", "restaurant_name", "email"], $q);
}
$mydb->closeConn($connobj);

// AJAX er jonno JSON response
header("Content-Type: application/json");
echo json_encode($rows);
?>
