<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("owner");

$mydb = new mydb();
$connobj = $mydb->openConn();

// ---------- DELETE ----------
$selfDeleted = false;
if (isset($_POST["delete"])) {
    $id = $_POST["id"] ?? "";

    if (ctype_digit($id)) {
        $record = $mydb->getById($connobj, "restaurant_owner", $id);
        if ($record) {
            $mydb->deleteById($connobj, "restaurant_owner", $id);
            if ($id == $_SESSION["user_id"]) {
                $selfDeleted = true;
            }
            if (!empty($record["logo"])) {
                $storedPath = str_replace(["/", "\\"], DIRECTORY_SEPARATOR, $record["logo"]);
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
    header("Location: ../../View/Pages/owner_list.php?msg=deleted");
    exit();
}

// ---------- READ (list + search + count) ----------
$q = trim($_GET["q"] ?? "");

if ($q === "") {
    $rows = $mydb->getAll($connobj, "restaurant_owner");
} else {
    $rows = $mydb->searchUsers($connobj, "restaurant_owner", ["ownername", "restaurant_name", "email"], $q);
}

$total = $mydb->countAll($connobj, "restaurant_owner");
$mydb->closeConn($connobj);
$message = flashMessage();
?>
