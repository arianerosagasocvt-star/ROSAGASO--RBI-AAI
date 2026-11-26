<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'core/dbConfig.php';

$sql = "SELECT user_id, first_name, last_name, username, created_at
        FROM users
        ORDER BY user_id";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Registered Users</h1>

    <p class="back-home">
        <a href="index.php">Back to Home</a>
    </p>

    <table>
        <tr>
            <th>User ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Username</th>
            <th>Date Registered</th>
        </tr>

        <?php foreach ($users as $user) { ?>
        <tr>
            <td><?php echo $user['user_id']; ?></td>
            <td><?php echo $user['first_name']; ?></td>
            <td><?php echo $user['last_name']; ?></td>
            <td><?php echo $user['username']; ?></td>
            <td><?php echo $user['created_at']; ?></td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>