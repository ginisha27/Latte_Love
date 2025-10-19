<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Order at Latte Love</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<nav class="navbar">
  <div class="logo">☕ Latte Love</div>
  <ul class="nav-links">
    <li><a href="index.html">Home</a></li>
    <li><a href="menu.html">Menu</a></li>
    <li><a href="about.html">About</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="location.html">Location</a></li>
    <li><a href="reviews.php">Reviews</a></li>
  </ul>
</nav>

<section class="order-page">
  <h2>Place Your Order</h2>
  <form id="orderForm" action="submit_order.php" method="POST">

    <!-- Espresso -->
    <div class="order-item">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQrjyHlkViXf1t9FlpAnmlozT9DZSvPbFi-Lg&s" alt="Espresso" class="order-img" />
<br>
      <label>Espresso (₹120): </label>
      <input type="hidden" name="items[]" value="Espresso" />
      <input type="number" name="quantities[]" min="0" value="0" />
    </div>

    <!-- Cappuccino -->
    <div class="order-item">
      <img src="https://dairyfarmersofcanada.ca/sites/default/files/image_file_browser/conso_recipe/2022/Capuccino.jpg" alt="Cappuccino" class="order-img" />
<br>
      <label>Cappuccino (₹150): </label>
      <input type="hidden" name="items[]" value="Cappuccino" />
      <input type="number" name="quantities[]" min="0" value="0" />
    </div>

    <!-- Latte -->
    <div class="order-item">
      <img src="https://www.cuisinart.com/dw/image/v2/ABAF_PRD/on/demandware.static/-/Sites-us-cuisinart-sfra-Library/default/dw42dcae51/images/recipe-Images/cafe-latte1-recipe_resized.jpg?sw=1200&sh=630" alt="Latte" class="order-img" />
<br>
      <label>Latte (₹170): </label>
      <input type="hidden" name="items[]" value="Latte" />
      <input type="number" name="quantities[]" min="0" value="0" />
    </div>

    <!-- Mocha -->
    <div class="order-item">
      <img src="https://gatherforbread.com/wp-content/uploads/2014/10/Dark-Chocolate-Mocha-1-683x1024.jpg" alt="Mocha" class="order-img" />
<br>
      <label>Mocha (₹180): </label>
      <input type="hidden" name="items[]" value="Mocha" />
      <input type="number" name="quantities[]" min="0" value="0" />
    </div>

    <!-- Cold Coffee -->
    <div class="order-item">
      <img src="https://www.milkmaid.in/sites/default/files/2024-05/Cold-Coffee-335x300.jpg" alt="Cold Coffee" class="order-img" />
<br>
      <label>Cold Coffee (₹160): </label>
      <input type="hidden" name="items[]" value="Cold Coffee" />
      <input type="number" name="quantities[]" min="0" value="0" />
    </div>

    <hr />

    <div>
      <input type="text" name="name" placeholder="Your Name" required />
    </div>
    <div>
      <input type="tel" name="phone" placeholder="Phone Number" required />
    </div>
<div>
      <input type="text" name="address" placeholder="Address" required />
    </div>

    <button type="submit">Confirm Order</button>
  </form>
</section>

<footer>
  <p>© 2025 Latte Love | Crafted with ❤️</p>
</footer>

</body>
</html>
