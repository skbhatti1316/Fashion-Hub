<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "clothing_db";

// Connect to the database
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Users table
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql_users);

// Products table
$sql_products = "CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255)
)";
$conn->query($sql_products);

// Cart table
$sql_cart = "CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
)";
$conn->query($sql_cart);

// Insert sample products
$products = [
    ['Red T-Shirt', 'Comfortable cotton T-shirt', 499.00, 'images/red_tshirt.jpg'],
    ['Blue Jeans', 'Stylish denim jeans', 999.00, 'images/blue_jeans.jpg'],
    ['White Sneakers', 'Casual sneakers for everyday wear', 1499.00, 'images/white_sneakers.jpg'],
    ['Black Jacket', 'Trendy leather jacket', 2999.00, 'images/black_jacket.jpg'],
    ['Yellow Dress', 'Elegant summer dress', 1999.00, 'images/yellow_dress.jpg']
];

foreach ($products as $p) {
    $name = $conn->real_escape_string($p[0]);
    $desc = $conn->real_escape_string($p[1]);
    $price = $p[2];
    $img = $p[3];
    $conn->query("INSERT INTO products (name, description, price, image) VALUES ('$name', '$desc', '$price', '$img')");
}

echo "Tables created and sample products inserted successfully!";
$conn->close();
?>
