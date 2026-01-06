<?php
require "db.php";

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO students (name, password) VALUES (:name, :password)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([
        ':name' => $name,
        ':password' => $password
    ])) {
        header("Location: login.php");
        exit();
    } else {
        echo "Error registering student.";
    }
}
?>

<h2>Student Registration</h2>
<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button name="register">Register</button>
</form>

<a href="login.php">Already registered? Login here</a>
