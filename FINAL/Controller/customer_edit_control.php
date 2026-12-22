<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("customer");

$errors = array();
$passErrors = array();

$id = $_GET["id"] ?? "";
if (!ctype_digit($id)) {
    header("Location: ../../View/Pages/customer_list.php");
    exit();
}

$mydb = new mydb();
$connobj = $mydb->openConn();
$row = $mydb->getById($connobj, "customer", $id);

if (!$row) {
    $mydb->closeConn($connobj);
    header("Location: ../../View/Pages/customer_list.php");
    exit();
}

// ---------- UPDATE profile ----------
if (isset($_POST["update"])) {

    $fullname = trim($_POST["fullname"] ?? "");
    $row["fullname"] = $fullname;

    $username = trim($_POST["username"] ?? "");
    $row["username"] = $username;

    $email = trim($_POST["email"] ?? "");
    $row["email"] = $email;

    $phone = trim($_POST["phone"] ?? "");
    $row["phone"] = $phone;

    $gender = $_POST["gender"] ?? "";
    $row["gender"] = $gender;

    $address = trim($_POST["address"] ?? "");
    $row["address"] = $address;

    $payment_method = $_POST["payment_method"] ?? "";
    $row["payment_method"] = $payment_method;

    if (empty($fullname)) {
        $errors["fullname"] = "Full name cannot be empty.";
    } elseif (!preg_match("/^[A-Za-z]+([ .'-][A-Za-z]+)*$/", $fullname)) {
        $errors["fullname"] = "Name should contain only letters.";
    }

    if (empty($username)) {
        $errors["username"] = "Username cannot be empty.";
    } elseif (strlen($username) < 3) {
        $errors["username"] = "Username must contain at least 3 characters.";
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

    if (empty($gender)) {
        $errors["gender"] = "Please select a gender.";
    } elseif (!in_array($gender, ["male", "female", "other"], true)) {
        $errors["gender"] = "Invalid selection.";
    }

    if (empty($address)) {
        $errors["address"] = "Delivery address cannot be empty.";
    } elseif (strlen($address) < 10) {
        $errors["address"] = "Address must contain at least 10 characters.";
    }

    if (empty($payment_method)) {
        $errors["payment_method"] = "Please select a payment method.";
    } elseif (!in_array($payment_method, ["cod", "bkash", "nagad", "card"], true)) {
        $errors["payment_method"] = "Invalid selection.";
    }


    // duplicate check (nijer record bade)
    if (!isset($errors["username"]) && $mydb->valueExistsExcept($connobj, "customer", "username", $username, $id)) {
        $errors["username"] = "This username is already taken.";
    }
    if (!isset($errors["email"]) && $mydb->valueExistsExcept($connobj, "customer", "email", $email, $id)) {
        $errors["email"] = "This email is already registered.";
    }

    if (count($errors) == 0) {
        $data = [
            "fullname" => $row["fullname"],
            "username" => $row["username"],
            "email" => $row["email"],
            "phone" => $row["phone"],
            "gender" => $row["gender"],
            "address" => $row["address"],
            "payment_method" => $row["payment_method"]
        ];

        if ($mydb->updateUser($connobj, "customer", $id, $data)) {
            $mydb->closeConn($connobj);
            header("Location: ../../View/Pages/customer_view.php?id=" . $id . "&msg=updated");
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
        if ($mydb->changePassword($connobj, "customer", $id, password_hash($newpassword, PASSWORD_DEFAULT))) {
            $mydb->closeConn($connobj);
            header("Location: ../../View/Pages/customer_view.php?id=" . $id . "&msg=passchanged");
            exit();
        }
    }
}

$mydb->closeConn($connobj);
?>
