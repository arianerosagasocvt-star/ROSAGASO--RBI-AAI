<?php

require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_GET['id'])) {
    header("Location: viewproducts.php");
    exit;
}

$product = getProductById($pdo, $_GET['id']);

if (!$product) {
    header("Location: viewproducts.php");
    exit;
}

$categories = getAllCategories($pdo);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Accessories Shop</h2>

    <p>Update Product Information</p>

    <p>
        <a href="viewproducts.php" class="view-link">Back to Products</a>
    </p>

    <form action="core/handleForms.php" method="POST">

        <input type="hidden" name="product_id"
               value="<?php echo $product['product_id']; ?>">

        <label>Product Name:</label>
        <input type="text" name="product_name"
               value="<?php echo $product['product_name']; ?>" required>

        <label>Price:</label>
        <input type="number" name="price" step="0.01" min="0"
               value="<?php echo $product['price']; ?>" required>

        <label>Stock:</label>
        <input type="number" name="stock" min="0"
               value="<?php echo $product['stock']; ?>" required>

        <label>Category:</label>
        <select name="category_id" required>
            <?php foreach ($categories as $category) { ?>
                <option value="<?php echo $category['category_id']; ?>"
                    <?php if ($category['category_id'] == $product['category_id']) echo 'selected'; ?>>
                    <?php echo $category['category_name']; ?>
                </option>
            <?php } ?>
        </select>

        <input type="submit" name="editProductBtn"
               value="Update Product">

    </form>

</div>

</body>
</html>