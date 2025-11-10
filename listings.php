<?php
include('includes/db_connect.php');
include('includes/header.php');
?>

<section class="featured">
  <h2>Available Properties</h2>
  <div class="property-grid">
    <?php
    $sql = "SELECT properties.*, users.name AS landlord_name FROM properties 
            JOIN users ON properties.landlord_id = users.id 
            ORDER BY properties.created_at DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "
        <div class='property-card'>
          <img src='{$row['image']}' alt='Property Image'>
          <h3>{$row['title']}</h3>
          <p><strong>Location:</strong> {$row['location']}</p>
          <p><strong>Rent:</strong> Ksh {$row['price']}</p>
          <p><strong>Landlord:</strong> {$row['landlord_name']}</p>
          <a href='#' class='btn-small'>View Details</a>
        </div>
        ";
      }
    } else {
      echo "<p>No properties listed yet.</p>";
    }
    ?>
  </div>
</section>

<?php include('includes/footer.php'); ?>
