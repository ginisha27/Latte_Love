<?php
include 'db_connect.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Server-side validation
    if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
        echo "Invalid name format";
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
        exit;
    }

    // Save to database
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    echo "success";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact - Latte Love</title>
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
      <li><a href="contact.php" class="active">Contact</a></li>
      <li><a href="location.html">Location</a></li>
      <li><a href="reviews.php">Reviews</a></li>
    </ul>
  </nav>

  <!-- Contact Section -->
  <section class="contact-page">
    <h1>Contact Us</h1>
    <p>We’d love to hear from you! Reach out with your queries or feedback.</p>

    <div class="contact-info">
      <p><strong>📍 Address:</strong> Latte Love Café, Sector 17, Chandigarh</p>
      <p><strong>📞 Phone:</strong> +91 9865781234</p>
      <p><strong>📧 Email:</strong> hello@lattelove.com</p>
    </div>

    <!-- Contact Form -->
    <form id="contactForm" class="form-container" method="POST" action="contact.php">
      <input type="text" id="name" name="name" placeholder="Your Name" required />
      <input type="email" id="email" name="email" placeholder="Your Email" required />
      <textarea id="message" name="message" placeholder="Your Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </section>

  <footer>
    <p>&copy; 2025 Latte Love | Crafted with ❤️</p>
  </footer>

  <!-- JavaScript for form handling -->
  <script>
  document.getElementById("contactForm").addEventListener("submit", function(e) {
      e.preventDefault();

      const formData = new FormData(this);

      fetch("contact.php", {
          method: "POST",
          body: formData
      })
      .then(res => res.text())
      .then(response => {
          if (response.trim() === "success") {
              alert("Message sent successfully! ☕");
              document.getElementById("contactForm").reset();
          } else {
              alert("Error: " + response);
          }
      })
      .catch(() => alert("Something went wrong. Please try again later."));
  });
  </script>
</body>
</html>
