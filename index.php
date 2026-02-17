<?php
include('db.php');
$result = $conn->query("SELECT * FROM users");
?>

<table border="1" cellpadding="10">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
    <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td>
                <!-- Edit link that passes the user ID to the update page -->
                <a href="update.php?id=<?= $row['id']; ?>">Edit</a> |
                <!-- Delete link as before -->
                <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>
