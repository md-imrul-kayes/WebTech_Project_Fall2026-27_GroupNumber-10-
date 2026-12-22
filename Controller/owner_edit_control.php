<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("owner");

$errors = array();
$passErrors = array();

$id = $_GET["id"] ?? "";
if (!ctype_digit($id)) {
    header("Location: ../../View/Pages/owner_list.php");
    exit();
}

$mydb = new mydb();
$connobj = $mydb->openConn();
$row = $mydb->getById($connobj, "restaurant_owner", $id);

if (!$row) {
    $mydb->closeConn($connobj);
    header("Location: ../../View/Pages/owner_list.php");
    exit();
}
    $row["open_time"] = substr($row["open_time"], 0, 5);
    $row["close_time"] = substr($row["close_time"], 0, 5);

// ---------- UPDATE profile ----------
if (isset($_POST["update"])) {

    $ownername = trim($_POST["ownername"] ?? "");
    $row["ownername"] = $ownername;

    $email = trim($_POST["email"] ?? "");
    $row["email"] = $email;

    $phone = trim($_POST["phone"] ?? "");
    $row["phone"] = $phone;

    $nid = trim($_POST["nid"] ?? "");
    $row["nid"] = $nid;

    $restaurant_name = trim($_POST["restaurant_name"] ?? "");
    $row["restaurant_name"] = $restaurant_name;

    $cuisine = $_POST["cuisine"] ?? "";
    $row["cuisine"] = $cuisine;

    $services = $_POST["services"] ?? array();
    if (!is_array($services)) {
        $services = array();
    }
    $row["services"] = implode(",", $services);

    $area = $_POST["area"] ?? "";
    $row["area"] = $area;

    $open_time = $_POST["open_time"] ?? "";
    $row["open_time"] = $open_time;

    $close_time = $_POST["close_time"] ?? "";
    $row["close_time"] = $close_time;

    $min_order = trim($_POST["min_order"] ?? "");
    $row["min_order"] = $min_order;

    $payout_method = $_POST["payout_method"] ?? "";
    $row["payout_method"] = $payout_method;

    if (empty($ownername)) {
        $errors["ownername"] = "Owner name cannot be empty.";
    } elseif (!preg_match("/^[A-Za-z]+([ .'-][A-Za-z]+)*$/", $ownername)) {
        $errors["ownername"] = "Name should contain only letters.";
    }

    if (empty($email)) {
        $errors["email"] = "Email cannot be empty.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email address.";
    }

    if (empty($phone)) {
        $errors["phone"] = "Phone number cannot be empty.";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors["phone"] = "Enter a valid Bangladeshi phone number.";
    }

    if (empty($nid)) {
        $errors["nid"] = "NID number cannot be empty.";
    } elseif (!preg_match("/^([0-9]{10}|[0-9]{13}|[0-9]{17})$/", $nid)) {
        $errors["nid"] = "NID must be 10, 13 or 17 digits.";
    }

    if (empty($restaurant_name)) {
        $errors["restaurant_name"] = "Restaurant name cannot be empty.";
    } elseif (!preg_match("/^[A-Za-z0-9][A-Za-z0-9 &.'-]{1,59}$/", $restaurant_name)) {
        $errors["restaurant_name"] = "Enter a valid restaurant name (2-60 characters).";
    }

    if (empty($cuisine)) {
        $errors["cuisine"] = "Please select a cuisine type.";
    } elseif (!in_array($cuisine, ["bangla", "fastfood", "chinese", "italian", "indian", "dessert"], true)) {
        $errors["cuisine"] = "Invalid selection.";
    }

    if (empty($services)) {
        $errors["services"] = "Please select at least one service.";
    } else {
        foreach ($services as $item) {
            if (!in_array($item, ["delivery", "pickup", "dinein"], true)) {
                $errors["services"] = "Invalid service selected.";
                break;
            }
        }
    }

    if (empty($area)) {
        $errors["area"] = "Please select an area.";
    } elseif (!in_array($area, ["uttara", "mirpur", "dhanmondi", "gulshan", "banani", "mohammadpur"], true)) {
        $errors["area"] = "Invalid selection.";
    }

    if (empty($open_time)) {
        $errors["open_time"] = "Please select opening time.";
    } elseif (!preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $open_time)) {
        $errors["open_time"] = "Invalid opening time.";
    }

    if (empty($close_time)) {
        $errors["close_time"] = "Please select closing time.";
    } elseif (!preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $close_time)) {
        $errors["close_time"] = "Invalid closing time.";
    }

    // "0" valid, tai empty() na
    if ($min_order === "") {
        $errors["min_order"] = "Minimum order amount cannot be empty.";
    } elseif (!preg_match("/^[0-9]{1,7}$/", $min_order)) {
        $errors["min_order"] = "Enter a valid amount (0 or more).";
    }

    if (empty($payout_method)) {
        $errors["payout_method"] = "Please select a payout method.";
    } elseif (!in_array($payout_method, ["bkash", "nagad", "cash"], true)) {
        $errors["payout_method"] = "Invalid selection.";
    }

    if (!isset($errors["close_time"]) && !isset($errors["open_time"]) && $close_time === $open_time) {
        $errors["close_time"] = "Closing time must be different from opening time.";
    }

    // duplicate check (nijer record bade)
    if (!isset($errors["email"]) && $mydb->valueExistsExcept($connobj, "restaurant_owner", "email", $email, $id)) {
        $errors["email"] = "This email is already registered.";
    }

    if (count($errors) == 0) {
        $data = [
            "ownername" => $row["ownername"],
            "email" => $row["email"],
            "phone" => $row["phone"],
            "nid" => $row["nid"],
            "restaurant_name" => $row["restaurant_name"],
            "cuisine" => $row["cuisine"],
            "services" => $row["services"],
            "area" => $row["area"],
            "open_time" => $row["open_time"],
            "close_time" => $row["close_time"],
            "min_order" => $row["min_order"],
            "payout_method" => $row["payout_method"]
        ];

        if ($mydb->updateUser($connobj, "restaurant_owner", $id, $data)) {
            $mydb->closeConn($connobj);
            header("Location: ../../View/Pages/owner_view.php?id=" . $id . "&msg=updated");
            exit();
        } else {
            echo $connobj->error;
        }
    }
}

// ---------- UPDATE password ----------
if (isset($_POST["changepass"])) {
    $newpassword = $_POST["newpassword"] ?? "";
    $cnewpassword = $_POST["cnewpassword"] ?? "";

    if (empty($newpassword)) {
        $passErrors["newpassword"] = "Password cannot be empty.";
    } elseif (strlen($newpassword) < 6) {
        $passErrors["newpassword"] = "Password must contain at least 6 characters.";
    } elseif (!preg_match("/[0-9]/", $newpassword)) {
        $passErrors["newpassword"] = "Password must contain at least one number.";
    }

    if (empty($cnewpassword)) {
        $passErrors["cnewpassword"] = "Please confirm your password.";
    } elseif ($newpassword !== $cnewpassword) {
        $passErrors["cnewpassword"] = "Passwords do not match.";
    }

    if (count($passErrors) == 0) {
        if ($mydb->changePassword($connobj, "restaurant_owner", $id, password_hash($newpassword, PASSWORD_DEFAULT))) {
            $mydb->closeConn($connobj);
            header("Location: ../../View/Pages/owner_view.php?id=" . $id . "&msg=passchanged");
            exit();
        }
    }
}

$mydb->closeConn($connobj);
?>
