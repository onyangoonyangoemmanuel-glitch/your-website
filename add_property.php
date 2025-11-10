<?php
session_start();
include('includes/db_connect.php');
include('includes/header.php');

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'landlord') {
  echo "<script>alert('Access denied. Landlords only!'); window.location='login.php';</script>";
  exit;
}
?>

<div class="form-container">
  <h2>Add New Property</h2>
  <form method="POST" action="" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Property Title" required>
    <input type="text" name="location" placeholder="Location" required>
    <input type="number" name="price" placeholder="Monthly Rent (Ksh)" required>
    <textarea name="description" placeholder="Description" rows="5" required></textarea>
    <input type="file" name="image" accept="image/*" required>
    <button type="submit" name="add_property">Add Property</button>
  </form>
</div>

<?php
if (isset($_POST['add_property'])) {
  $title = $_POST['title'];
  $location = $_POST['location'];
  $price = $_POST['price'];
  $description = $_POST['description'];
  $landlord_id = $_SESSION['user_id'];

  $imageName = basename($_FILES['image']['name']);
  $targetDir = "uploads/";
  if (!file_exists($targetDir)) mkdir($targetDir);
  $targetFile = $targetDir . time() . "_" . $imageName;

  if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
    $stmt = $conn->prepare("INSERT INTO properties (landlord_id, title, location, price, description, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdss", $landlord_id, $title, $location, $price, $description, $targetFile);
    if ($stmt->execute()) {
      echo "<script>alert('Property added successfully!'); window.location='listings.php';</script>";
    } else {
      echo "<script>alert('Database error.');</script>";
    }
  } else {
    echo "<script>alert('Failed to upload image.');</script>";
  }
}
?>

<?php include('includes/footer.php'); ?>
