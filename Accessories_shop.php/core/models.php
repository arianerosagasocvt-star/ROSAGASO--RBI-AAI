<?php

function getAllProducts($pdo) {
    $sql = "SELECT products.*,
                   categories.category_name,
                   added_user.first_name AS added_first_name,
                   added_user.last_name AS added_last_name,
                   updated_user.first_name AS updated_first_name,
                   updated_user.last_name AS updated_last_name
            FROM products
            JOIN categories
            ON products.category_id = categories.category_id
            LEFT JOIN users AS added_user
            ON products.added_by = added_user.user_id
            LEFT JOIN users AS updated_user
            ON products.last_updated_by = updated_user.user_id
            WHERE products.deleted_at IS NULL
            ORDER BY products.product_id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function searchProduct($pdo, $search) {
    $sql = "SELECT products.*,
                   categories.category_name,
                   added_user.first_name AS added_first_name,
                   added_user.last_name AS added_last_name,
                   updated_user.first_name AS updated_first_name,
                   updated_user.last_name AS updated_last_name
            FROM products
            JOIN categories
            ON products.category_id = categories.category_id
            LEFT JOIN users AS added_user
            ON products.added_by = added_user.user_id
            LEFT JOIN users AS updated_user
            ON products.last_updated_by = updated_user.user_id
            WHERE products.product_name LIKE ?
            AND products.deleted_at IS NULL
            ORDER BY products.product_id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%" . $search . "%"]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function insertProduct($pdo, $product_name, $price, $stock, $category_id, $user_id, $image) {
    $sql = "INSERT INTO products
            (product_name, price, stock, category_id, added_by, image)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        $product_name,
        $price,
        $stock,
        $category_id,
        $user_id,
        $image
    ]);
}

function getProductById($pdo, $product_id) {
    $sql = "SELECT * FROM products
            WHERE product_id = ?
            AND deleted_at IS NULL";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$product_id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function updateProduct($pdo, $product_name, $price, $stock, $category_id, $product_id, $user_id) {
    $sql = "UPDATE products
            SET product_name = ?,
                price = ?,
                stock = ?,
                category_id = ?,
                last_updated_by = ?
            WHERE product_id = ?
            AND deleted_at IS NULL";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        $product_name,
        $price,
        $stock,
        $category_id,
        $user_id,
        $product_id
    ]);
}

function deleteProduct($pdo, $product_id, $user_id) {
    $sql = "UPDATE products
            SET deleted_at = CURRENT_TIMESTAMP,
                deleted_by = ?
            WHERE product_id = ?
            AND deleted_at IS NULL";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([$user_id, $product_id]);
}

function getDeletedProducts($pdo) {
    $sql = "SELECT products.*,
                   categories.category_name,
                   deleted_user.first_name AS deleted_first_name,
                   deleted_user.last_name AS deleted_last_name
            FROM products
            JOIN categories
            ON products.category_id = categories.category_id
            LEFT JOIN users AS deleted_user
            ON products.deleted_by = deleted_user.user_id
            WHERE products.deleted_at IS NOT NULL
            ORDER BY products.deleted_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function restoreProduct($pdo, $product_id) {
    $sql = "UPDATE products
            SET deleted_at = NULL,
                deleted_by = NULL
            WHERE product_id = ?
            AND deleted_at IS NOT NULL";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([$product_id]);
}

function getAllCategories($pdo) {
    $sql = "SELECT categories.*,
                   added_user.first_name AS added_first_name,
                   added_user.last_name AS added_last_name,
                   updated_user.first_name AS updated_first_name,
                   updated_user.last_name AS updated_last_name
            FROM categories
            LEFT JOIN users AS added_user
            ON categories.added_by = added_user.user_id
            LEFT JOIN users AS updated_user
            ON categories.last_updated_by = updated_user.user_id
            ORDER BY categories.category_id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function insertCategory($pdo, $category_name, $user_id) {
    $sql = "INSERT INTO categories
            (category_name, added_by)
            VALUES (?, ?)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([$category_name, $user_id]);
}

function getCategoryById($pdo, $category_id) {
    $sql = "SELECT * FROM categories WHERE category_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$category_id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function searchCategory($pdo, $search) {
    $sql = "SELECT categories.*,
                   added_user.first_name AS added_first_name,
                   added_user.last_name AS added_last_name,
                   updated_user.first_name AS updated_first_name,
                   updated_user.last_name AS updated_last_name
            FROM categories
            LEFT JOIN users AS added_user
            ON categories.added_by = added_user.user_id
            LEFT JOIN users AS updated_user
            ON categories.last_updated_by = updated_user.user_id
            WHERE categories.category_name LIKE ?
            ORDER BY categories.category_id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["%" . $search . "%"]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function updateCategory($pdo, $category_name, $category_id, $user_id) {
    $sql = "UPDATE categories
            SET category_name = ?,
                last_updated_by = ?
            WHERE category_id = ?";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        $category_name,
        $user_id,
        $category_id
    ]);
}

function deleteCategory($pdo, $category_id) {
    $sql = "DELETE FROM categories WHERE category_id = ?";
    $stmt = $pdo->prepare($sql);

    return $stmt->execute([$category_id]);
}

?>
