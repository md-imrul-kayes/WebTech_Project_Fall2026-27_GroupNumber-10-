<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
$nameError = $usernameError = $emailError = $phoneError = $genderError = "";
$addressError = $passwordError = $cpasswordError = $paymentError = $termsError = "";
$hasError = "";

if (isset($_POST["submit"])) {

    $fullname = trim($_POST["fullname"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $password = $_POST["password"] ?? "";
    $cpassword = $_POST["cpassword"] ?? "";
    $payment = $_POST["payment"] ?? "";

    if (empty($fullname)) {
        $nameError = "Full name cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^[A-Za-z]+([ .'-][A-Za-z]+)*$/", $fullname)) {
        $nameError = "Name should contain only letters.";
        $hasError = 1;
    }

    if (empty($username)) {
        $usernameError = "Username cannot be empty.";
        $hasError = 1;
    } elseif (strlen($username) < 3) {
        $usernameError = "Username must contain at least 3 characters.";
        $hasError = 1;
    }

    if (empty($email)) {
        $emailError = "Email cannot be empty.";
        $hasError = 1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Enter a valid email address.";
        $hasError = 1;
    }

    if (empty($phone)) {
        $phoneError = "Phone number cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $phoneError = "Enter a valid Bangladeshi phone number.";
        $hasError = 1;
    }

    if (empty($gender)) {
        $genderError = "Please select a gender.";
        $hasError = 1;
    } elseif (!in_array($gender, ["male", "female", "other"], true)) {
        $genderError = "Invalid gender selection.";
        $hasError = 1;
    }

    if (empty($address)) {
        $addressError = "Delivery address cannot be empty.";
        $hasError = 1;
    } elseif (strlen($address) < 10) {
        $addressError = "Address must contain at least 10 characters.";
        $hasError = 1;
    }

    if (empty($password)) {
        $passwordError = "Password cannot be empty.";
        $hasError = 1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError = 1;
    } elseif (!preg_match("/[0-9]/", $password)) {
        $passwordError = "Password must contain at least one number.";
        $hasError = 1;
    }

    if (empty($cpassword)) {
        $cpasswordError = "Please confirm your password.";
        $hasError = 1;
    } elseif ($password !== $cpassword) {
        $cpasswordError = "Passwords do not match.";
        $hasError = 1;
    }

    if (empty($payment)) {
        $paymentError = "Please select a payment method.";
        $hasError = 1;
    } elseif (!in_array($payment, ["cod", "bkash", "nagad", "card"], true)) {
        $paymentError = "Invalid payment method.";
        $hasError = 1;
    }

    if (!isset($_POST["terms"])) {
        $termsError = "Please accept the terms and condition.";
        $hasError = 1;
    }

    if (empty($hasError)) {
        $mydb = new mydb();
        $connobj = $mydb->openConn();

        if ($mydb->valueExists($connobj, "customer", "username", $username)) {
            $usernameError = "This username is already taken.";
            $hasError = 1;
        }
        if ($mydb->valueExists($connobj, "customer", "email", $email)) {
            $emailError = "This email is already registered.";
            $hasError = 1;
        }

        if (empty($hasError)) {
            $saved = $mydb->insertCustomer($connobj, "customer", $fullname, $username, $email,
                $phone, $gender, $address, $payment, password_hash($password, PASSWORD_DEFAULT));

            if ($saved) {
                $mydb->closeConn($connobj);
                header("Location: ../../View/Pages/customer_submit.php");
                exit();
            } else {
                echo $connobj->error;
            }
        }
        $mydb->closeConn($connobj);
    }
}
?>
