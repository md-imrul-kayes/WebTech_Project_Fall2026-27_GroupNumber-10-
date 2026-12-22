<?php require_once __DIR__ . "/../../Controller/customer_register_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Registration</title>

  <link rel="stylesheet" href="../Design/style.css">


</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Customer Registration</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="login.php">Login</a>
  </nav>

  <hr>


  <form id="customerForm" action="" method="post" novalidate onsubmit="return validateForm()">


    <fieldset>
      <legend>Personal Information</legend>

      <p>
        <label for="fullname">Full Name:</label><br>
        <input type="text" id="fullname" name="fullname" value="<?php echo old("fullname"); ?>">
        <span class="error"><?php echo $nameError; ?></span>
      </p>

      <p>
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" value="<?php echo old("username"); ?>">
        <span class="error"><?php echo $usernameError; ?></span>
      </p>

      <p>
        <label for="email">Email Address:</label><br>
        <input type="email" id="email" name="email" value="<?php echo old("email"); ?>">
        <span class="error"><?php echo $emailError; ?></span>
      </p>

      <p>
        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX" value="<?php echo old("phone"); ?>">
        <span class="error"><?php echo $phoneError; ?></span>
      </p>

      <p>
        <b>Gender:</b>
        <span class="error"><?php echo $genderError; ?></span><br>
        <input type="radio" id="male" name="gender" value="male"<?php echo oldChecked("gender", "male"); ?>>
        <label for="male">Male</label><br>
        <input type="radio" id="female" name="gender" value="female"<?php echo oldChecked("gender", "female"); ?>>
        <label for="female">Female</label><br>
        <input type="radio" id="other" name="gender" value="other"<?php echo oldChecked("gender", "other"); ?>>
        <label for="other">Other</label>
      </p>
    </fieldset>

    <fieldset>
      <legend>Delivery Information</legend>

      <p>
        <label for="address">Delivery Address:</label><br>
        <textarea id="address" name="address" rows="3"><?php echo old("address"); ?></textarea>
        <span class="error"><?php echo $addressError; ?></span>
      </p>
    </fieldset>

    <fieldset>
      <legend>Account Information</legend>

      <p>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password">
        <span class="error"><?php echo $passwordError; ?></span>
      </p>

      <p>
        <label for="cpassword">Confirm Password:</label><br>
        <input type="password" id="cpassword" name="cpassword">
        <span class="error"><?php echo $cpasswordError; ?></span>
      </p>
    </fieldset>

    <fieldset>
      <legend>Payment Information</legend>

      <p>
        <label for="payment">Select Payment Method:</label><br>
        <select id="payment" name="payment">
          <option value=""<?php echo oldSelected("payment", ""); ?>>-- Select Payment Method --</option>
          <option value="cod"<?php echo oldSelected("payment", "cod"); ?>>Cash on Delivery</option>
          <option value="bkash"<?php echo oldSelected("payment", "bkash"); ?>>bKash</option>
          <option value="nagad"<?php echo oldSelected("payment", "nagad"); ?>>Nagad</option>
          <option value="card"<?php echo oldSelected("payment", "card"); ?>>Credit / Debit Card</option>
        </select>
        <span class="error"><?php echo $paymentError; ?></span>
      </p>
    </fieldset>

    <p>
      <input type="checkbox" id="terms" name="terms"<?php if (isset($_POST["terms"])) echo " checked"; ?>>
      <label for="terms">I agree to the terms and condition</label>
      <span class="error"><?php echo $termsError; ?></span>
    </p>


    <div id="customerMessage"></div>

    <p>
      <button type="submit" name="submit">Register</button>
      <button type="button" onclick="clearForm('customerForm')">Clear</button>
    </p>

  </form>

  <p>Already have an account? <a href="login.php">Login here</a></p>

  <script src="../JS/form_utils.js"></script>
  <script src="../JS/customer_validation.js"></script>

</body>
</html>
