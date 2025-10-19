<?php
include 'db_connect.php';

// Handle new review submission (AJAX or normal form)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action']) && $_POST['action'] === 'add_review') {
    $name = htmlspecialchars($_POST['name']);
    $review = htmlspecialchars($_POST['review']);
    $rating = (int)$_POST['rating'];

    $stmt = $conn->prepare("INSERT INTO reviews (name, review, rating) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $review, $rating);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    exit("success");
}

// Fetch reviews from database
$result = $conn->query("SELECT name, review, rating, created_at FROM reviews ORDER BY created_at DESC");
$reviews = [];
while ($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Latte Love - Reviews</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="logo">☕ Latte Love</div>
  <ul class="nav-links">
    <li><a href="index.html">Home</a></li>
    <li><a href="menu.html">Menu</a></li>
    <li><a href="about.html">About</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="location.html">Location</a></li>
    <li><a href="reviews.php" class="active">Reviews</a></li>
  </ul>
</nav>

<!-- Reviews Section -->
<section class="reviews">
  <h1>Customer Reviews 💬</h1>
  <p>We’d love to hear your thoughts about Latte Love!</p>

  <!-- Review Form -->
  <form id="reviewForm">
    <input type="hidden" name="action" value="add_review" />
    <input type="text" name="name" id="name" placeholder="Your Name" required />
    <textarea name="review" id="reviewText" placeholder="Write your review..." required></textarea>
    <label for="rating">Rating:</label>
    <select name="rating" id="rating" required>
      <option value="">⭐ Select</option>
      <option value="5">⭐⭐⭐⭐⭐</option>
      <option value="4">⭐⭐⭐⭐</option>
      <option value="3">⭐⭐⭐</option>
      <option value="2">⭐⭐</option>
      <option value="1">⭐</option>
    </select>
    <button type="submit">Submit Review</button>
  </form>

  <!-- Display Reviews -->
  <div id="reviewsList">
    <h2>What Others Say:</h2>
    <ul id="reviewsContainer">
      <?php foreach ($reviews as $rev): ?>
        <li>
          <strong><?= htmlspecialchars($rev['name']) ?></strong>
          <span>(<?= str_repeat("⭐", (int)$rev['rating']) ?>)</span><br>
          <?= htmlspecialchars($rev['review']) ?><br>
          <small>Posted on <?= date('d M Y', strtotime($rev['created_at'])) ?></small>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Latte Love | Crafted with ❤️</p>
</footer>

<!-- JavaScript for AJAX submission -->
<script>
document.getElementById("reviewForm").addEventListener("submit", function(e) {
  e.preventDefault();
  
  const formData = new FormData(this);
  
  fetch("reviews.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(response => {
    if (response.trim() === "success") {
      alert("Thank you! Your review has been submitted.");
      location.reload();
    }
  })
  .catch(() => alert("Something went wrong. Please try again."));
});
</script>

</body>
</html>
