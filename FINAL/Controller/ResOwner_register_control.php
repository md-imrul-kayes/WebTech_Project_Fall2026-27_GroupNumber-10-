<?php
require_once __DIR__ . "/../Model/db.php";
require_once __DIR__ . "/helpers.php";

$nameError = $emailError = $phoneError = $nidError = $restnameError = "";
$cuisineError = $servicesError = $areaError = $opentimeError = $closetimeError = "";
$mindeliveryError = $fileError = $paymethodError = $passwordError = $cpasswordError = "";
$hasError = "";

if (isset($_POST["submit"])) {

    $ownername = trim($_POST["ownername"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $nid = trim($_POST["nid"] ?? "");
    $restname = trim($_POST["restname"] ?? "");
    $cuisine = $_POST["cuisine"] ?? "";
    $services = $_POST["services"] ?? array();
    $area = $_POST["area"] ?? "";
    $opentime = $_POST["opentime"] ?? "";
    $closetime = $_POST["closetime"] ?? "";
    $mindelivery = trim($_POST["mindelivery"] ?? "");
    $paymethod = $_POST["paymethod"] ?? "";
    $password = $_POST["password"] ?? "";
    $cpassword = $_POST["cpassword"] ?? "";

    if (empty($ownername)) {
        $nameError = "Owner name cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^[A-Za-z]+([ .'-][A-Za-z]+)*$/", $ownername)) {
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

    if (empty($nid)) {
        $nidError = "NID number cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^([0-9]{10}|[0-9]{13}|[0-9]{17})$/", $nid)) {
        $nidError = "NID must be 10, 13 or 17 digits.";
        $hasError = 1;
    }

    if (empty($restname)) {
        $restnameError = "Restaurant name cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^[A-Za-z0-9][A-Za-z0-9 &.'-]{1,59}$/", $restname)) {
        $restnameError = "Enter a valid restaurant name (2-60 characters).";
        $hasError = 1;
    }

    if (empty($cuisine)) {
        $cuisineError = "Please select a cuisine type.";
        $hasError = 1;
    } elseif (!in_array($cuisine, ["bangla", "fastfood", "chinese", "italian", "indian", "dessert"], true)) {
        $cuisineError = "Invalid cuisine type.";
        $hasError = 1;
    }

    if (empty($services) || !is_array($services)) {
        $servicesError = "Please select at least one service.";
        $hasError = 1;
    } else {
        foreach ($services as $s) {
            if (!in_array($s, ["delivery", "pickup", "dinein"], true)) {
                $servicesError = "Invalid service selected.";
                $hasError = 1;
                break;
            }
        }
    }

    if (empty($area)) {
        $areaError = "Please select an area.";
        $hasError = 1;
    } elseif (!in_array($area, ["uttara", "mirpur", "dhanmondi", "gulshan", "banani", "mohammadpur"], true)) {
        $areaError = "Invalid area selection.";
        $hasError = 1;
    }

    if (empty($opentime)) {
        $opentimeError = "Please select opening time.";
        $hasError = 1;
    } elseif (!preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $opentime)) {
        $opentimeError = "Invalid opening time.";
        $hasError = 1;
    }

    if (empty($closetime)) {
        $closetimeError = "Please select closing time.";
        $hasError = 1;
    } elseif (!preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $closetime)) {
        $closetimeError = "Invalid closing time.";
        $hasError = 1;
    } elseif ($closetime === $opentime) {
        $closetimeError = "Closing time must be different from opening time.";
        $hasError = 1;
    }

    // "0" valid, tai empty() na
    if ($mindelivery === "") {
        $mindeliveryError = "Minimum order amount cannot be empty.";
        $hasError = 1;
    } elseif (!preg_match("/^[0-9]{1,7}$/", $mindelivery)) {
        $mindeliveryError = "Enter a valid amount (0 or more).";
        $hasError = 1;
    }

    if (empty($paymethod)) {
        $paymethodError = "Please select a payout method.";
        $hasError = 1;
    } elseif (!in_array($paymethod, ["bkash", "nagad", "cash"], true)) {
        $paymethodError = "Invalid payout method.";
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

    if (empty($_FILES["logo"]["name"])) {
        $fileError = "Please upload the restaurant logo.";
        $hasError = 1;
    } else {
        $extension = strtolower(pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION));
        if (!in_array($extension, ["jpg", "jpeg", "png", "gif"], true)) {
            $fileError = "Only jpg, jpeg, png or gif files are allowed.";
            $hasError = 1;
        }
    }

    if (empty($hasError)) {
        $mydb = new mydb();
        $connobj = $mydb->openConn();

        if ($mydb->valueExists($connobj, "restaurant_owner", "email", $email)) {
            $emailError = "This email is already registered.";
            $hasError = 1;
        }

        if (empty($hasError)) {
            $uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR;
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $safeFileName = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES["logo"]["name"]));
            $filename = "uploads/" . $safeFileName;
            $targetPath = $uploadDir . $safeFileName;

            if (move_uploaded_file($_FILES["logo"]["tmp_name"], $targetPath)) {
                $saved = $mydb->insertOwner($connobj, "restaurant_owner", $ownername, $email, $phone,
                    $nid, $restname, $cuisine, implode(",", $services), $area, $opentime, $closetime,
                    $mindelivery, $filename, $paymethod, password_hash($password, PASSWORD_DEFAULT));

                if ($saved) {
                    $mydb->closeConn($connobj);
                    header("Location: ../../View/Pages/owner_submit.php");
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
