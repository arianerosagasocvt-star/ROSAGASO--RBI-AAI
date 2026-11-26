
<?php

require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (isset($_GET['search'])) {
    $categories = searchCategory($pdo, $_GET['search']);
} else {
    $categories = getAllCategories($pdo);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Accessories Shop</h2>

    <p>
        <a href="index.php" class="view-link">Home</a>
        |
        <a href="viewproducts.php" class="view-link">View Products</a>
    </p>

    <h3>Add Category</h3>

    <form action="core/handleForms.php" method="POST">

        <label>Category Name:</label>
        <input type="text" name="category_name"
               placeholder="Enter category name" required>

        <input type="submit" name="insertCategoryBtn"
               value="Add Category">

    </form>

    <h3>Category List</h3>

    <form action="viewcategories.php" method="GET">
        <input type="text" name="search"
               placeholder="Search category name"
               value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

        <input type="submit" value="Search">
        <a href="viewcategories.php">Show All</a>
    </form>

    <?php if (isset($_GET['error']) && $_GET['error'] == 'category_in_use') { ?>
        <p>This category cannot be deleted because products are using it.</p>
    <?php } ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Added By</th>
            <th>Last Updated By</th>
            <th>Last Updated</th>
            <th>Actions</th>
        </tr>

        <?php if (!empty($categories)) { ?>
            <?php foreach ($categories as $row) { ?>
                <tr>
                    <td><?php echo $row['category_id']; ?></td>
                    <td><?php echo $row['category_name']; ?></td>

                    <td>
                        <?php
                        if ($row['added_first_name']) {
                            echo $row['added_first_name'] . " " . $row['added_last_name'];
                        } else {
                            echo "Unknown";
                        }
                        ?>
                    </td>

                    <td>
                        <?php
                        if ($row['updated_first_name']) {
                            echo $row['updated_first_name'] . " " . $row['updated_last_name'];
                        } else {
                            echo "Not yet updated";
                        }
                        ?>
                    </td>

                    <td><?php echo $row['last_updated']; ?></td>

                    <td>
                        <a href="editcategory.php?id=<?php echo $row['category_id']; ?>">Edit</a>
                        |
                        <form action="core/handleForms.php" method="POST" style="display:inline;">
                            <input type="hidden" name="category_id" value="<?php echo $row['category_id']; ?>">
                            <button type="submit" name="deleteCategoryBtn"
                                onclick="return confirm('Are you sure you want to delete this category?');">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="6">No categories found.</td>
            </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
