<?php include('includes/db_connect.php'); ?>
<?php include('includes/header.php'); ?>

<div class="form-container">
  <h2>Create an Account</h2>
  <form method="POST" action="">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <select name="user_type" required>
      <option value="renter">Renter</option>
      <option value="landlord">Landlord</option>
    </select>
    <button type="submit" name="signup">Sign Up</button>
  </form>
</div>

<?php
if (isset($_POST['signup'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $user_type = $_POST['user_type'];

  $stmt = $conn->prepare("INSERT INTO users (name, email, password, user_type) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $email, $password, $user_type);

  if ($stmt->execute()) {
    echo "<script>alert('Account created successfully!'); window.location='login.php';</script>";
  } else {
    echo "<script>alert('Error: Email may already exist');</script>";
  }
}
?>

<?php include('includes/footer.php'); ?>
