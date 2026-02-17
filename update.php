<?php
include "config.php";

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "UPDATE users SET name=?, email=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $name, $email, $id);
    $stmt->execute();
    header("Location: index.php");
}

$result = $conn->query("SELECT * FROM users WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head><title>Update User</title></head>
<body>
    <h2>Update User</h2>
    <form method="POST">
        <input type="text" name="name" value="<?= $row['name'] ?>" required>
        <input type="email" name="email" value="<?= $row['email'] ?>" required>
        <input type="submit" name="update" value="Update User">
    </form>
</body>
</html>
