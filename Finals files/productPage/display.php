<?php
require "db.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products page</title>
    <link rel="stylesheet" href="prodStyle.css">
    <script src="cart.js"></script>
</head>
<body>
    <header>
        <section class="navbar">
            <section class="logo"><p>PRODUCT PAGE</p></section>
            <section class="links">
                <a href="admin.php" class="admin-btn">Admin Panel</a>
                <a href="cart.php" class="cart-btn">View Cart</a>
            </section>
        </section>
    </header>
    <main>
        <div class="display">
            
                <?php
                    $db->displayProducts();
                ?>
            
        </div>
    </main>
</body>
</html>

