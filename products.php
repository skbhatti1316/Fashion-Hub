<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Fetch user id
$user_query = $conn->query("SELECT id FROM users WHERE username='" . $_SESSION['username'] . "'");
$user = $user_query->fetch_assoc();
$user_id = $user['id'];

// Add to cart
if (isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];
    // Check if product already in cart
    $check = $conn->query("SELECT * FROM cart WHERE user_id=$user_id AND product_id=$product_id");
    if ($check->num_rows > 0) {
        $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id=$user_id AND product_id=$product_id");
    } else {
        $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, 1)");
    }
    header("Location: products.php");
}

// Fetch products
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Fashion Hub - Products</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="cart.php">Cart</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="products">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="product-card">
            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
            <h3><?php echo $row['name']; ?></h3>
            <p><?php echo $row['description']; ?></p>
            <p>₹<?php echo $row['price']; ?></p>
            <a href="products.php?add=<?php echo $row['id']; ?>"><button>Add to Cart</button></a>
        </div>
        <?php endwhile; ?>
    </div>


</body>
</html>
