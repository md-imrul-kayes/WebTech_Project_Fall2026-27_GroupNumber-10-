<?php require_once __DIR__ . "/../../Controller/customer_view_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Details - FoodExpress</title>
  <link rel="stylesheet" href="../Design/style.css">
</head>
<body>

  <header>
    <h1>FoodExpress</h1>
    <h2>Customer Details</h2>
  </header>

  <nav>
    <a href="home.php">Home</a> |
    <a href="customer_list.php">Customer List</a> |
    <a href="../../Controller/logout_control.php">Logout</a>
    <span>(Logged in as: <b><?php echo h($_SESSION["name"]); ?></b>)</span>
  </nav>

  <hr>

  <div class="details">
    <h2>Customer Details</h2>
    <?php if ($message != "") { ?>
      <div class="success"><?php echo h($message); ?></div>
    <?php } ?>
    <p><b>ID:</b> <?php echo h($row["id"]); ?></p>
    <p><b>Full Name:</b> <?php echo h($row["fullname"]); ?></p>
    <p><b>Username:</b> <?php echo h($row["username"]); ?></p>
    <p><b>Email:</b> <?php echo h($row["email"]); ?></p>
    <p><b>Phone Number:</b> <?php echo h($row["phone"]); ?></p>
    <p><b>Gender:</b> <?php echo h($row["gender"]); ?></p>
    <p><b>Delivery Address:</b> <?php echo h($row["address"]); ?></p>
    <p><b>Payment Method:</b> <?php echo h($row["payment_method"]); ?></p>
    <p><b>Registered at:</b> <?php echo h($row["created_at"]); ?></p>

    <p>
      <a href="customer_edit.php?id=<?php echo h($row["id"]); ?>">Edit</a> |
      <a href="customer_list.php">Back to list</a>
    </p>
  </div>

</body>
</html>
