<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("customer");

$mydb = new mydb();
$connobj = $mydb->openConn();

// ---------- DELETE ----------
$selfDeleted = false;
if (isset($_POST["delete"])) {
    $id = $_POST["id"] ?? "";

    if (ctype_digit($id)) {
        $record = $mydb->getById($connobj, "customer", $id);
        if ($record) {
            $mydb->deleteById($connobj, "customer", $id);
            if ($id == $_SESSION["user_id"]) {
                $selfDeleted = true;
            }
        }
    }
    $mydb->closeConn($connobj);
    if ($selfDeleted) {
        // nijer account delete korle logout hoye jabe
        session_destroy();
        header("Location: ../../View/Pages/home.php");
        exit();
    }
    header("Location: ../../View/Pages/customer_list.php?msg=deleted");
    exit();
}

// ---------- READ (list + search + count) ----------
$q = trim($_GET["q"] ?? "");

if ($q === "") {
    $rows = $mydb->getAll($connobj, "customer");
} else {
    $rows = $mydb->searchUsers($connobj, "customer", ["fullname", "username", "email"], $q);
}

$total = $mydb->countAll($connobj, "customer");
$mydb->closeConn($connobj);
$message = flashMessage();
?>
