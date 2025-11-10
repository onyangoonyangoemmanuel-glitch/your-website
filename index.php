<?php include('includes/db_connect.php'); ?>
<?php include('includes/header.php'); ?>

<section class="hero">
  <h1>Find Your Perfect Home</h1>
  <p>Browse thousands of rental listings across Kenya</p>
  <a href="listings.php" class="btn">View Properties</a>
</section>

<section class="featured">
  <h2>Featured Properties</h2>
  <div class="property-grid">
    <?php
      $sql = "SELECT * FROM properties ORDER BY created_at DESC LIMIT 3";
      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
          echo "
          <div class='property-card'>
            <img src='images/{$row['image']}' alt='{$row['title']}'>
            <h3>{$row['title']}</h3>
            <p>{$row['location']}</p>
            <p><strong>KES {$row['price']}</strong></p>
            <a href='property.php?id={$row['id']}' class='btn-small'>View Details</a>
          </div>";
        }
      } else {
        echo "<p>No properties yet.</p>";
      }
    ?>
  </div>
</section>

<?php include('includes/footer.php'); ?>
