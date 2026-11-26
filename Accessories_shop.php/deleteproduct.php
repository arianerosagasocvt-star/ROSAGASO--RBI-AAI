<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once 'core/dbConfig.php';
require_once 'core/models.php';

if (isset($_GET['id'])) {

    $product = getProductById($pdo, $_GET['id']);

    if ($product) {
        deleteProduct($pdo, $_GET['id'], $_SESSION['user_id']);
    }
}

header("Location: viewproducts.php");
exit;

?>
