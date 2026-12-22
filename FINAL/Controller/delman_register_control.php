<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";

$nameError = $emailError = $phoneError = $dobError = $genderError = $nidError = "";
$fileError = $vehicleError = $plateError = $licenseError = $areaError = $shiftError = "";
$experienceError = $emergencyError = $passwordError = $cpasswordError = $termsError = "";
$hasError = "";

if (isset($_POST["submit"])) {

    $fullname = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = $_POST["dob"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $nid = trim($_POST["nid"] ?? "");
    $vehicle = $_POST["vehicle"] ?? "";
    $plate = trim($_POST["plate"] ?? "");
    $license = trim($_POST["license"] ?? "");
    $area = $_POST["area"] ?? "";
    $shift = $_POST["shift"] ?? "";
    $experience = trim($_POST["experience"] ?? "");
    $emergency = trim($_POST["emergency"] ?? "");
    $password = $_POST["password"] ?? "";
    $cpassword = $_POST["cpassword"] ?? "";

    if (empty($fullname)) {
        $nameError = "Full name cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^[A-Za-z]+([ .'-][A-Za-z]+)*$/", $fullname)) {
        $nameError = "Name should contain only letters.";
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

    if (empty($dob)) {
        $dobError = "Please select date of birth.";
        $hasError = 1;
    } else {
        $d = DateTime::createFromFormat("Y-m-d", $dob);
        $today = new DateTime();
        if (!$d || $d->format("Y-m-d") !== $dob) {
            $dobError = "Invalid date of birth.";
            $hasError = 1;
        } elseif ($d > $today || $d->diff($today)->y < 18) {
            $dobError = "You must be at least 18 years old.";
            $hasError = 1;
        }
    }

    if (empty($gender)) {
        $genderError = "Please select a gender.";
        $hasError = 1;
    } elseif (!in_array($gender, ["male", "female", "other"], true)) {
        $genderError = "Invalid gender selection.";
        $hasError = 1;
    }

    if (empty($nid)) {
        $nidError = "NID number cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^([0-9]{10}|[0-9]{13}|[0-9]{17})$/", $nid)) {
        $nidError = "NID must be 10, 13 or 17 digits.";
        $hasError = 1;
    }

    if (empty($vehicle)) {
        $vehicleError = "Please select a vehicle type.";
        $hasError = 1;
    } elseif (!in_array($vehicle, ["bicycle", "motorbike", "scooter"], true)) {
        $vehicleError = "Invalid vehicle type.";
        $hasError = 1;
    }

    // plate ar license optional (bicycle er jonno lagbe na), dile format check hobe
    if (!empty($plate) && !preg_match("/^[A-Za-z0-9 -]{4,20}$/", $plate)) {
        $plateError = "Enter a valid plate number.";
        $hasError = 1;
    }

    if (!empty($license) && !preg_match("/^[A-Za-z0-9-]{5,20}$/", $license)) {
        $licenseError = "Enter a valid license number.";
        $hasError = 1;
    }

    if (empty($area)) {
        $areaError = "Please select a working area.";
        $hasError = 1;
    } elseif (!in_array($area, ["uttara", "mirpur", "dhanmondi", "gulshan", "banani", "mohammadpur"], true)) {
        $areaError = "Invalid area selection.";
        $hasError = 1;
    }

    if (empty($shift)) {
        $shiftError = "Please select an availability shift.";
        $hasError = 1;
    } elseif (!in_array($shift, ["morning", "evening", "fulltime"], true)) {
        $shiftError = "Invalid shift selection.";
        $hasError = 1;
    }

    // "0" valid, tai empty() na
    if ($experience === "") {
        $experienceError = "Experience cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^[0-9]{1,2}$/", $experience) || $experience > 30) {
        $experienceError = "Experience must be between 0 and 30 years.";
        $hasError = 1;
    }

    if (empty($emergency)) {
        $emergencyError = "Emergency contact number cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $emergency)) {
        $emergencyError = "Enter a valid Bangladeshi phone number.";
        $hasError = 1;
    } elseif ($emergency === $phone) {
        $emergencyError = "Emergency contact must be different from your own number.";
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

    if (!isset($_POST["terms"])) {
        $termsError = "Please accept the terms and conditions.";
        $hasError = 1;
    }

    if (empty($_FILES["photo"]["name"])) {
        $fileError = "Please upload a profile photo.";
        $hasError = 1;
    } else {
        $extension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
        if (!in_array($extension, ["jpg", "jpeg", "png", "gif"], true)) {
            $fileError = "Only jpg, jpeg, png or gif files are allowed.";
            $hasError = 1;
        }
    }

    if (empty($hasError)) {
        $mydb = new mydb();
        $connobj = $mydb->openConn();

        if ($mydb->valueExists($connobj, "delivery_man", "email", $email)) {
            $emailError = "This email is already registered.";
            $hasError = 1;
        }

        if (empty($hasError)) {
            $uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR;
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $safeFileName = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES["photo"]["name"]));
            $filename = "uploads/" . $safeFileName;
            $targetPath = $uploadDir . $safeFileName;

            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetPath)) {
                $saved = $mydb->insertDeliveryMan($connobj, "delivery_man", $fullname, $email, $phone,
                    $dob, $gender, $nid, $filename, $vehicle, $plate, $license, $area, $shift,
                    $experience, $emergency, password_hash($password, PASSWORD_DEFAULT));

                if ($saved) {
                    $mydb->closeConn($connobj);
                    header("Location: ../../View/Pages/delman_submit.php");
                    exit();
                } else {
                    echo $connobj->error;
                }
            } else {
                $fileError = "File upload failed.";
            }
        }
        $mydb->closeConn($connobj);
    }
}
?>
