<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'core/dbConfig.php';
require_once 'core/models.php';

$categories = getAllCategories($pdo);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Accessories Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Accessories Shop</h2>

    <p class="welcome-message">
        Welcome, <?php echo $_SESSION['first_name']; ?>!
    </p>

    <p class="logout-link">
        <a href="logout.php" onclick="return confirm('Are you sure you want to log out?');">
            Logout
        </a>
    </p>

    <p>
        <a href="viewproducts.php" class="view-link">View Products</a>

        <a href="viewcategories.php" class="view-link">Manage Categories</a>

        <a href="viewuser.php" class="view-link">View Users</a>
    </p>

    <h3>Add Product</h3>

    <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">

        <label>Product Name:</label>
        <input type="text" name="product_name"
               placeholder="Enter product name" required>

        <label>Price:</label>
        <input type="number" name="price"
               placeholder="Enter price" step="0.01" min="0" required>

        <label>Stock:</label>
        <input type="number" name="stock"
               placeholder="Enter stock quantity" min="0" required>

        <label>Category:</label>
        <select name="category_id" required>
            <?php foreach ($categories as $category) { ?>
                <option value="<?php echo $category['category_id']; ?>">
                    <?php echo $category['category_name']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Product Image:</label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required>

        <input type="submit" name="insertProductBtn"
               value="Add Product">

    </form>

</div>

</body>
</html>
