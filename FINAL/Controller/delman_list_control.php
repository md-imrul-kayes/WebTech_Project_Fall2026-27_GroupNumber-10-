<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("delman");

$mydb = new mydb();
$connobj = $mydb->openConn();

// ---------- DELETE ----------
$selfDeleted = false;
if (isset($_POST["delete"])) {
    $id = $_POST["id"] ?? "";

    if (ctype_digit($id)) {
        $record = $mydb->getById($connobj, "delivery_man", $id);
        if ($record) {
            $mydb->deleteById($connobj, "delivery_man", $id);
            if ($id == $_SESSION["user_id"]) {
                $selfDeleted = true;
            }
            if (!empty($record["photo"])) {
                $storedPath = str_replace(["/", "\\"], DIRECTORY_SEPARATOR, $record["photo"]);
                $storedPath = preg_replace('#^(\.\.[/\\\\])+#', '', $storedPath);
                $absolutePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . ltrim($storedPath, "/\\\\");
                if (is_file($absolutePath)) {
                    unlink($absolutePath);
                }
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
    header("Location: ../../View/Pages/delman_list.php?msg=deleted");
    exit();
}

// ---------- READ (list + search + count) ----------
$q = trim($_GET["q"] ?? "");

if ($q === "") {
    $rows = $mydb->getAll($connobj, "delivery_man");
} else {
    $rows = $mydb->searchUsers($connobj, "delivery_man", ["fullname", "email", "phone"], $q);
}

$total = $mydb->countAll($connobj, "delivery_man");
$mydb->closeConn($connobj);
$message = flashMessage();
?>
