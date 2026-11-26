<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'core/dbConfig.php';
require_once 'core/models.php';

$products = getDeletedProducts($pdo);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Recycle Bin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Accessories Shop</h2>

    <p>
        <a href="viewproducts.php">Back to Products</a>
    </p>

    <h3>Recycle Bin</h3>

    <table>

        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Deleted By</th>
            <th>Date Deleted</th>
            <th>Action</th>
        </tr>

        <?php if (!empty($products)) { ?>

            <?php foreach ($products as $row) { ?>

                <tr>

                    <td><?php echo $row['product_id']; ?></td>

                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>

                    <td><?php echo htmlspecialchars($row['category_name']); ?></td>

                    <td>
                        <?php
                        if (!empty($row['deleted_first_name'])) {
                            echo $row['deleted_first_name'] . " " . $row['deleted_last_name'];
                        } else {
                            echo "Unknown";
                        }
                        ?>
                    </td>

                    <td><?php echo $row['deleted_at']; ?></td>

                    <td>
                        <a href="core/handleForms.php?restoreProduct=<?php echo $row['product_id']; ?>"
                           onclick="return confirm('Restore this product?');">
                            Restore
                        </a>
                    </td>

                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="6">Recycle Bin is empty.</td>
            </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
