<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start(); // Start the session to use session variables

    // Retrieve user_id from session
    $user_id = $_SESSION['user_id'];
    $order_details = htmlspecialchars($_POST['order-details']);
    $street_address = htmlspecialchars($_POST['street-address']);
    $city = htmlspecialchars($_POST['city']);
    $state = htmlspecialchars($_POST['state']);
    $zip = htmlspecialchars($_POST['zip']);
    $payment_method = htmlspecialchars($_POST['payment-method']);
    $credit_card = htmlspecialchars($_POST['credit-card']);
    $expiration_date = htmlspecialchars($_POST['expiration-date']);
    $cvv = htmlspecialchars($_POST['cvv']);
    $paypal_email = htmlspecialchars($_POST['paypal-email']);
    $gift_card_number = htmlspecialchars($_POST['gift-card-number']);

    $full_address = $street_address . ', ' . $city . ', ' . $state . ' ' . $zip;

    // Here you can process the payment method as needed
    // For this example, we'll assume payment is successfully processed

    // Get product details and calculate total price
    $order_items = explode(', ', $order_details);
    $total_price = 0;
    foreach ($order_items as $order_item) {
        list($quantity, $product_name) = explode(' x ', $order_item);
        $product_query = $conn->prepare("SELECT id, price FROM products WHERE name = ?");
        $product_query->bind_param("s", $product_name);
        $product_query->execute();
        $product_result = $product_query->get_result();
        
        if ($product_result->num_rows > 0) {
            $product_row = $product_result->fetch_assoc();
            $product_id = $product_row['id'];
            $product_price = $product_row['price'];
            $total_price = $quantity * $product_price;

            // Insert the order details into the orders table for each item
            $order_query = $conn->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price, address, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
            $order_query->bind_param("iiidss", $user_id, $product_id, $quantity, $total_price, $full_address, $payment_method);
            
            if (!$order_query->execute()) {
                echo "<h2>Error: " . $order_query->error . "</h2>";
                exit();
            }
        } else {
            echo "<h2>Product not found: $product_name</h2>";
            exit();
        }
    }
    
    // Redirect to thank you page with order details
    header("Location: thankyou.html?address=$full_address&total=$total_price");
    exit();
} else {
    echo "<h2>Invalid request</h2>";
}
?>
