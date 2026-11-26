<?php

session_start();

require_once 'dbConfig.php';
require_once 'models.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['insertProductBtn'])) {

    $imageName = NULL;

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $imageType = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($imageType, $allowedTypes)) {
            die("Invalid image format.");
        }

        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            die("Image must not exceed 5MB.");
        }

        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid('product_', true) . '.' . strtolower($extension);

        $uploadFolder = '../uploads/';

        if (!is_dir($uploadFolder)) {
            mkdir($uploadFolder, 0777, true);
        }

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $uploadFolder . $imageName
        );
    }

    insertProduct(
        $pdo,
        $_POST['product_name'],
        $_POST['price'],
        $_POST['stock'],
        $_POST['category_id'],
        $user_id,
        $imageName
    );

    header("Location: ../viewproducts.php");
    exit;
}

if (isset($_POST['editProductBtn'])) {

    updateProduct(
        $pdo,
        $_POST['product_name'],
        $_POST['price'],
        $_POST['stock'],
        $_POST['category_id'],
        $_POST['product_id'],
        $user_id
    );

    header("Location: ../viewproducts.php");
    exit;
}

if (isset($_GET['deleteProduct'])) {

    deleteProduct(
        $pdo,
        $_GET['deleteProduct'],
        $user_id
    );

    header("Location: ../viewproducts.php");
    exit;
}

if (isset($_GET['restoreProduct'])) {

    restoreProduct(
        $pdo,
        $_GET['restoreProduct']
    );

    header("Location: ../recyclebin.php");
    exit;
}

if (isset($_POST['insertCategoryBtn'])) {

    insertCategory(
        $pdo,
        $_POST['category_name'],
        $user_id
    );

    header("Location: ../viewcategories.php");
    exit;
}

if (isset($_POST['editCategoryBtn'])) {

    updateCategory(
        $pdo,
        $_POST['category_name'],
        $_POST['category_id'],
        $user_id
    );

    header("Location: ../viewcategories.php");
    exit;
}

if (isset($_POST['deleteCategoryBtn'])) {

    try {

        deleteCategory($pdo, $_POST['category_id']);

        header("Location: ../viewcategories.php");
        exit;

    } catch(PDOException $e) {

        header("Location: ../viewcategories.php?error=category_in_use");
        exit;
    }
}

?>
