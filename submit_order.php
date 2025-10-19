<?php
include 'db_connect.php';

echo '<!DOCTYPE html>';
echo '<html lang="en">';
echo '<head>';
echo '<meta charset="UTF-8">';
echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '<title>Complete Your Payment - Latte Love</title>';

// Inline CSS for styling
echo '<style>
  body {
    font-family: Arial, sans-serif;
    background: #fffaf5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    color: #6f4e37;
  }
  .payment-container {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 400px;
    text-align: center;
  }
  .payment-container h1 {
    margin-bottom: 20px;
  }
  input[type="text"] {
    width: 90%;
    padding: 10px;
    margin: 20px 0;
    border: 2px solid #6f4e37;
    border-radius: 8px;
    font-size: 16px;
  }
  button {
    background-color: #6f4e37;
    border: none;
    color: white;
    padding: 12px 30px;
    font-weight: bold;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  button:hover {
    background-color: #8b5e3c;
  }
</style>';
echo '</head><body>';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $address = htmlspecialchars($_POST['address']);
    $items = $_POST['items'];
    $quantities = $_POST['quantities'];

    $prices = [
        'Espresso' => 120,
        'Cappuccino' => 150,
        'Latte' => 170,
        'Mocha' => 180,
        'Cold Coffee' => 160
    ];

    $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, address, item_name, quantity, total, payment_status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $totalAmount = 0;
    $lastOrderId = 0;
    for ($i = 0; $i < count($items); $i++) {
        $item = $items[$i];
        $quantity = intval($quantities[$i]);
        if ($quantity > 0) {
            $price = $prices[$item];
            $total = $price * $quantity;
            $totalAmount += $total;
            $stmt->bind_param("ssssis", $name, $phone, $address, $item, $quantity, $total);
            $stmt->execute();

            if ($lastOrderId === 0) {
                $lastOrderId = $conn->insert_id;
            }
        }
    }

    $stmt->close();
    $conn->close();

    // Display payment form
    echo '<div class="payment-container">';
    echo '<h1>Complete Your Payment</h1>';
    echo '<p>Total Amount to Pay: ₹' . $totalAmount . '</p>';
    echo '<form id="upiForm" onsubmit="return makePayment()">';
    echo '<label for="upiId">Enter Your UPI ID</label><br>';
    echo '<input type="text" id="upiId" name="upiId" placeholder="example@bank" required/><br>';
    echo '<button type="submit">Pay Now</button>';
    echo '</form>';

    // JavaScript to redirect to UPI app with your merchant UPI ID
    echo '<script>
        function makePayment() {
            // You can optionally ignore user input for UPI ID and hardcode your merchant UPI ID here
            const merchantUpiId = "ginishamiglani12@oksbi";
            const paymentUrl = `upi://pay?pa=${encodeURIComponent(merchantUpiId)}&pn=Latte%20Love&tn=Order%20Payment&am=' . $totalAmount . '&cu=INR`;
            window.location.href = paymentUrl;
            alert("If no app opens, please install a UPI app like Google Pay or PhonePe.");
            return false;
        }
    </script>';
    echo '</div>';
} else {
    echo '<p>Invalid request.</p>';
}

echo '</body></html>';
?>
