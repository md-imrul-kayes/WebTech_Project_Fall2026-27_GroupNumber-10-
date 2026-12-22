<?php require_once __DIR__ . "/../../Controller/customer_edit_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Customer - FoodExpress</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Edit Customer</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="customer_list.php">Customer List</a> |
    <a href="../../Controller/logout_control.php">Logout</a>
    <span>(Logged in as: <b><?php echo h($_SESSION["name"]); ?></b>)</span>
  </nav>

  <hr>

  <form action="" method="post" novalidate>

    <fieldset>
      <legend>Edit Customer</legend>

      <p>
        <label for="fullname">Full Name:</label><br>
        <input type="text" id="fullname" name="fullname" value="<?php echo h($row["fullname"]); ?>">
        <span class="error"><?php echo $errors["fullname"] ?? ""; ?></span>
      </p>
      <p>
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" value="<?php echo h($row["username"]); ?>">
        <span class="error"><?php echo $errors["username"] ?? ""; ?></span>
      </p>
      <p>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo h($row["email"]); ?>">
        <span class="error"><?php echo $errors["email"] ?? ""; ?></span>
      </p>
      <p>
        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone" value="<?php echo h($row["phone"]); ?>">
        <span class="error"><?php echo $errors["phone"] ?? ""; ?></span>
      </p>
      <p>
        <b>Gender:</b>
        <span class="error"><?php echo $errors["gender"] ?? ""; ?></span><br>
        <input type="radio" id="gender_male" name="gender" value="male"<?php if ($row["gender"] == "male") echo " checked"; ?>>
        <label for="gender_male">Male</label><br>
        <input type="radio" id="gender_female" name="gender" value="female"<?php if ($row["gender"] == "female") echo " checked"; ?>>
        <label for="gender_female">Female</label><br>
        <input type="radio" id="gender_other" name="gender" value="other"<?php if ($row["gender"] == "other") echo " checked"; ?>>
        <label for="gender_other">Other</label><br>
      </p>
      <p>
        <label for="address">Delivery Address:</label><br>
        <textarea id="address" name="address" rows="3"><?php echo h($row["address"]); ?></textarea>
        <span class="error"><?php echo $errors["address"] ?? ""; ?></span>
      </p>
      <p>
        <label for="payment_method">Payment Method:</label><br>
        <select id="payment_method" name="payment_method">
          <option value="">-- Select --</option>
          <option value="cod"<?php if ($row["payment_method"] == "cod") echo " selected"; ?>>Cash on Delivery</option>
          <option value="bkash"<?php if ($row["payment_method"] == "bkash") echo " selected"; ?>>bKash</option>
          <option value="nagad"<?php if ($row["payment_method"] == "nagad") echo " selected"; ?>>Nagad</option>
          <option value="card"<?php if ($row["payment_method"] == "card") echo " selected"; ?>>Credit / Debit Card</option>
        </select>
        <span class="error"><?php echo $errors["payment_method"] ?? ""; ?></span>
      </p>
    </fieldset>

    <p>
      <button type="submit" name="update">Update</button>
      <a href="customer_list.php">Cancel</a>
    </p>

  </form>

  <form action="" method="post" novalidate>

    <fieldset>
      <legend>Change Password</legend>

      <p>
        <label for="newpassword">New Password:</label><br>
        <input type="password" id="newpassword" name="newpassword">
        <span class="error"><?php echo $passErrors["newpassword"] ?? ""; ?></span>
      </p>

      <p>
        <label for="cnewpassword">Confirm New Password:</label><br>
        <input type="password" id="cnewpassword" name="cnewpassword">
        <span class="error"><?php echo $passErrors["cnewpassword"] ?? ""; ?></span>
      </p>
    </fieldset>

    <p>
      <button type="submit" name="changepass">Change Password</button>
    </p>

  </form>

</body>
</html>
