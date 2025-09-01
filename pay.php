<?php 
// Include the database configuration file to access the connection
require 'config/config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pay with PayPal</title>
    <!-- Link to Bootstrap CSS for styling -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <!-- Main container for payment page content -->
    <div class="container mt-5 text-center">
        <?php
        // Check if product ID is provided in the URL
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            // Prepare a secure query to fetch the specific product by ID
            $stmt = $connection->prepare("SELECT * FROM products WHERE id = ?");
            // Execute the query with the ID parameter to prevent SQL injection
            $stmt->execute([$id]);
            // Fetch the product as an object
            $product = $stmt->fetch(PDO::FETCH_OBJ);
            if ($product) {
                // Display the product title and price if found
                echo "<h2>Paying for: " . $product->title . " - $" . $product->price . "</h2>";
            }
        }
        ?>
        <!-- Container where the PayPal button will be rendered -->
        <div id="paypal-button-container"></div>
    </div>
    <!-- Load PayPal JavaScript SDK with your Client ID and currency -->
    <script src="https://www.paypal.com/sdk/js?client-id=AaKEu6c-D-88wkZKSpVSgUkjAPHQotQ9p5OUXI-CbR-k9tgfvsvkc6Xa63JnRxyBRNZviV64Py_XIfsP&currency=USD"></script>
    <script>
        // Initialize PayPal buttons with configuration
        paypal.Buttons({
            // Function to create the order on PayPal's server
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            // Set the payment amount dynamically from the product price
                            value: '<?php echo $product ? $product->price : "0.00"; ?>'
                        }
                    }]
                });
            },
            // Function called when the user approves the transaction
            onApprove: function(data, actions) {
                // Capture the order to complete the payment
                return actions.order.capture().then(function(details) {
                    // Alert the user with the payer's name upon success
                    alert('Transaction completed by ' + details.payer.name.given_name);
                    // Redirect back to the main page after payment
                    window.location.href = 'index.php';  // Redirect back
                });
            }
        // Render the buttons in the specified container
        }).render('#paypal-button-container');
    </script>
</body>
</html>