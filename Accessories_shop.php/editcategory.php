<?php

require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (!isset($_GET['id'])) {
    header("Location: viewcategories.php");
    exit;
}

$category = getCategoryById($pdo, $_GET['id']);

if (!$category) {
    header("Location: viewcategories.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Accessories Shop</h2>

    <p>Update Category Information</p>

    <p>
        <a href="viewcategories.php" class="view-link">
            Back to Categories
        </a>
    </p>

    <form action="core/handleForms.php" method="POST">

        <input type="hidden" name="category_id"
               value="<?php echo $category['category_id']; ?>">

        <label>Category Name:</label>
        <input type="text" name="category_name"
               value="<?php echo $category['category_name']; ?>" required>

        <input type="submit" name="editCategoryBtn"
               value="Update Category">

    </form>

</div>

</body>
</html>