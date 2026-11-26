<?php
require_once 'core/dbConfig.php';

$message = "";

if (isset($_POST['registerBtn'])) {
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $checkUser = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $checkUser->execute([$username]);

    if ($checkUser->rowCount() > 0) {
        $message = "Username already exists.";
    } else {
        $sql = "INSERT INTO users (first_name, last_name, username, password)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$firstName, $lastName, $username, $password]);

        $message = "Registration successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Accessories Shop - Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Accessories Shop</h2>
    <h3>Create an Account</h3>

    <form method="POST" class="register-form">

        <input type="text" name="first_name" placeholder="First Name" required>

        <input type="text" name="last_name" placeholder="Last Name" required>

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" id="password" placeholder="Password" required>

        <div class="show-password">
            <input type="checkbox" id="showPassword" onclick="togglePassword()">
            <label for="showPassword">Show Password</label>
        </div>

        <button type="submit" name="registerBtn">Register</button>

    </form>

    <p><?php echo $message; ?></p>

    <p>Already have an account? <a href="login.php">Login here</a></p>

</div>

<script>
function togglePassword() {
    var password = document.getElementById("password");

    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }
}
</script>

</body>
</html>