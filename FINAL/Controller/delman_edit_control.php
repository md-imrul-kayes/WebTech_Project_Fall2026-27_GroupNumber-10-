<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";
requireRole("delman");

$errors = array();
$passErrors = array();

$id = $_GET["id"] ?? "";
if (!ctype_digit($id)) {
    header("Location: ../../View/Pages/delman_list.php");
    exit();
}

$mydb = new mydb();
$connobj = $mydb->openConn();
$row = $mydb->getById($connobj, "delivery_man", $id);

if (!$row) {
    $mydb->closeConn($connobj);
    header("Location: ../../View/Pages/delman_list.php");
    exit();
}

// ---------- UPDATE profile ----------
if (isset($_POST["update"])) {

    $fullname = trim($_POST["fullname"] ?? "");
    $row["fullname"] = $fullname;

    $email = trim($_POST["email"] ?? "");
    $row["email"] = $email;

    $phone = trim($_POST["phone"] ?? "");
    $row["phone"] = $phone;

    $dob = $_POST["dob"] ?? "";
    $row["dob"] = $dob;

    $gender = $_POST["gender"] ?? "";
    $row["gender"] = $gender;

    $nid = trim($_POST["nid"] ?? "");
    $row["nid"] = $nid;

    $vehicle = $_POST["vehicle"] ?? "";
    $row["vehicle"] = $vehicle;

    $plate = trim($_POST["plate"] ?? "");
    $row["plate"] = $plate;

    $license = trim($_POST["license"] ?? "");
    $row["license"] = $license;

    $area = $_POST["area"] ?? "";
    $row["area"] = $area;

    $shift = $_POST["shift"] ?? "";
    $row["shift"] = $shift;

    $experience = trim($_POST["experience"] ?? "");
    $row["experience"] = $experience;

    $emergency_contact = trim($_POST["emergency_contact"] ?? "");
    $row["emergency_contact"] = $emergency_contact;

    if (empty($fullname)) {
        $errors["fullname"] = "Full name cannot be empty.";
    } elseif (!preg_match("/^[A-Za-z]+([ .'-][A-Za-z]+)*$/", $fullname)) {
        $errors["fullname"] = "Name should contain only letters.";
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

    if (empty($dob)) {
        $errors["dob"] = "Please select date of birth.";
    } else {
        $d = DateTime::createFromFormat("Y-m-d", $dob);
        $today = new DateTime();
        if (!$d || $d->format("Y-m-d") !== $dob) {
            $errors["dob"] = "Invalid date of birth.";
        } elseif ($d > $today || $d->diff($today)->y < 18) {
            $errors["dob"] = "You must be at least 18 years old.";
        }
    }

    if (empty($gender)) {
        $errors["gender"] = "Please select a gender.";
    } elseif (!in_array($gender, ["male", "female", "other"], true)) {
        $errors["gender"] = "Invalid selection.";
    }

    if (empty($nid)) {
        $errors["nid"] = "NID number cannot be empty.";
    } elseif (!preg_match("/^([0-9]{10}|[0-9]{13}|[0-9]{17})$/", $nid)) {
        $errors["nid"] = "NID must be 10, 13 or 17 digits.";
    }

    if (empty($vehicle)) {
        $errors["vehicle"] = "Please select a vehicle type.";
    } elseif (!in_array($vehicle, ["bicycle", "motorbike", "scooter"], true)) {
        $errors["vehicle"] = "Invalid selection.";
    }

    if (!empty($plate) && !preg_match("/^[A-Za-z0-9 -]{4,20}$/", $plate)) {
        $errors["plate"] = "Enter a valid plate number.";
    }

    if (!empty($license) && !preg_match("/^[A-Za-z0-9-]{5,20}$/", $license)) {
        $errors["license"] = "Enter a valid license number.";
    }

    if (empty($area)) {
        $errors["area"] = "Please select a working area.";
    } elseif (!in_array($area, ["uttara", "mirpur", "dhanmondi", "gulshan", "banani", "mohammadpur"], true)) {
        $errors["area"] = "Invalid selection.";
    }

    if (empty($shift)) {
        $errors["shift"] = "Please select an availability shift.";
    } elseif (!in_array($shift, ["morning", "evening", "fulltime"], true)) {
        $errors["shift"] = "Invalid selection.";
    }

    // "0" valid, tai empty() na
    if ($experience === "") {
        $errors["experience"] = "Experience cannot be empty.";
    } elseif (!preg_match("/^[0-9]{1,2}$/", $experience) || $experience > 30) {
        $errors["experience"] = "Experience must be between 0 and 30 years.";
    }

    if (empty($emergency_contact)) {
        $errors["emergency_contact"] = "Emergency contact number cannot be empty.";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $emergency_contact)) {
        $errors["emergency_contact"] = "Enter a valid Bangladeshi phone number.";
    }

    if (!isset($errors["emergency_contact"]) && !isset($errors["phone"]) && $emergency_contact === $phone) {
        $errors["emergency_contact"] = "Emergency contact must be different from your own number.";
    }

    // duplicate check (nijer record bade)
    if (!isset($errors["email"]) && $mydb->valueExistsExcept($connobj, "delivery_man", "email", $email, $id)) {
        $errors["email"] = "This email is already registered.";
    }

    if (count($errors) == 0) {
        $data = [
            "fullname" => $row["fullname"],
            "email" => $row["email"],
            "phone" => $row["phone"],
            "dob" => $row["dob"],
            "gender" => $row["gender"],
            "nid" => $row["nid"],
            "vehicle" => $row["vehicle"],
            "plate" => $row["plate"],
            "license" => $row["license"],
            "area" => $row["area"],
            "shift" => $row["shift"],
            "experience" => $row["experience"],
            "emergency_contact" => $row["emergency_contact"]
        ];

        if ($mydb->updateUser($connobj, "delivery_man", $id, $data)) {
            $mydb->closeConn($connobj);
            header("Location: ../../View/Pages/delman_view.php?id=" . $id . "&msg=updated");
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
        if ($mydb->changePassword($connobj, "delivery_man", $id, password_hash($newpassword, PASSWORD_DEFAULT))) {
            $mydb->closeConn($connobj);
            header("Location: ../../View/Pages/delman_view.php?id=" . $id . "&msg=passchanged");
            exit();
        }
    }
}

$mydb->closeConn($connobj);
?>
