<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>HomeRentals</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <div class="logo">HomeRentals</div>
  <nav>
    <a href="index.php">Home</a>
    <a href="listings.php">Listings</a>
    <?php
      session_start();
      if (isset($_SESSION['user_id'])) {
        if ($_SESSION['user_type'] == 'landlord') {
          echo '<a href="add_property.php">Add Property</a>';
        }
        echo '<a href="logout.php">Logout (' . $_SESSION['user_name'] . ')</a>';
      } else {
        echo '<a href="login.php">Login</a>';
        echo '<a href="signup.php">Sign Up</a>';
      }
    ?>
  </nav>
</header>
