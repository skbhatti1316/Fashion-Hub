<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Get user id
$user_query = $conn->query("SELECT id FROM users WHERE username='" . $_SESSION['username'] . "'");
$user = $user_query->fetch_assoc();
$user_id = $user['id'];

// Remove item from cart
if (isset($_GET['remove'])) {
    $cart_id = (int)$_GET['remove'];
    $conn->query("DELETE FROM cart WHERE id=$cart_id AND user_id=$user_id");
    header("Location: cart.php");
}

// Fetch cart items
$cart_result = $conn->query("SELECT c.id as cart_id, p.* , c.quantity FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=$user_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Your Cart</h1>
        <nav>
            <a href="products.php">Products</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="cart-items">
        <?php if ($cart_result->num_rows > 0): ?>
            <?php while ($row = $cart_result->fetch_assoc()): ?>
                <div class="cart-card">
                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" width="150">
                    <h3><?php echo $row['name']; ?></h3>
                    <p>Price: ₹<?php echo $row['price']; ?></p>
                    <p>Quantity: <?php echo $row['quantity']; ?></p>
                    <a href="cart.php?remove=<?php echo $row['cart_id']; ?>"><button>Remove</button></a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>
    </div>
</body>
</html>
