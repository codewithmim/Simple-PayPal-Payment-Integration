<?php 
// Include the database configuration file to establish the connection
require 'config/config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PayPal Project</title>
    <!-- Link to Bootstrap CSS for responsive styling -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Link to Font Awesome for icons (not used here but included for potential expansion) -->
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</head>
<body>
    <!-- Navigation bar using Bootstrap classes -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">Simple Store</a>
    </nav>
    <!-- Main container for product display -->
    <div class="container mt-4">
        <div class="row">
            <?php
            // Prepare and execute a query to fetch all products from the database
            $stmt = $connection->query("SELECT * FROM products");
            $stmt->execute();
            // Fetch all results as objects for easy access
            $products = $stmt->fetchAll(PDO::FETCH_OBJ);
            // Loop through each product to display it
            foreach ($products as $product) {
            ?>
                <!-- Column for each product card (Bootstrap grid: 3 columns on medium screens) -->
                <div class="col-md-4">
                    <!-- Product card container -->
                    <div class="card mb-4">
                        <!-- Display product image -->
                        <img src="<?php echo $product->image; ?>" class="card-img-top" alt="Product Image">
                        <div class="card-body">
                            <!-- Product title -->
                            <h5 class="card-title"><?php echo $product->title; ?></h5>
                            <!-- Product price -->
                            <p class="card-text">$<?php echo $product->price; ?></p>
                            <!-- Shortened product description (first 100 characters + ellipsis) -->
                            <p class="card-text"><?php echo substr($product->description, 0, 100) . '...'; ?></p> <!-- Shorten desc -->
                            <!-- Link to payment page with product ID in URL -->
                            <a href="pay.php?id=<?php echo $product->id; ?>" class="btn btn-primary">Pay Now</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>