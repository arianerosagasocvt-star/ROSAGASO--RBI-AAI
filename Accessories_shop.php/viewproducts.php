<?php

require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (isset($_GET['search'])) {
    $products = searchProduct($pdo, $_GET['search']);
} else {
    $products = getAllProducts($pdo);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>View Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Accessories Shop</h2>

    <p>
        <a href="index.php">Add New Product</a> |
        <a href="viewcategories.php">Manage Categories</a> |
        <a href="recyclebin.php">Recycle Bin</a>
    </p>

    <h3>Product List</h3>

    <form action="viewproducts.php" method="GET">

        <input type="text" name="search"
               placeholder="Search product name"
               value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">

        <input type="submit" value="Search">
        <a href="viewproducts.php">Show All</a>

    </form>

    <br>

    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Category</th>
            <th>Added By</th>
            <th>Last Updated By</th>
            <th>Last Updated</th>
            <th>Actions</th>
        </tr>

        <?php if (!empty($products)) { ?>

            <?php foreach ($products as $row) { ?>

                <tr>
                    <td><?php echo $row['product_id']; ?></td>

                    <td>
                        <?php if (!empty($row['image'])) { ?>
                            <img src="uploads/<?php echo rawurlencode(basename($row['image'])); ?>"
                                 width="70" height="70"
                                 style="object-fit:cover;">
                        <?php } else { ?>
                            No Image
                        <?php } ?>
                    </td>

                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td>₱<?php echo $row['price']; ?></td>
                    <td><?php echo $row['stock']; ?></td>
                    <td><?php echo htmlspecialchars($row['category_name']); ?></td>

                    <td>
                        <?php
                        echo !empty($row['added_first_name'])
                            ? $row['added_first_name'] . " " . $row['added_last_name']
                            : "Unknown";
                        ?>
                    </td>

                    <td>
                        <?php
                        echo !empty($row['updated_first_name'])
                            ? $row['updated_first_name'] . " " . $row['updated_last_name']
                            : "Not yet updated";
                        ?>
                    </td>

                    <td><?php echo $row['last_updated']; ?></td>

                    <td>
                        <a href="editproduct.php?id=<?php echo $row['product_id']; ?>">Edit</a>
                        |
                        <a href="deleteproduct.php?id=<?php echo $row['product_id']; ?>">Delete</a>
                    </td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="10">No products found.</td>
            </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
