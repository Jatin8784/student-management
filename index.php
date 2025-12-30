<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Student Management</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Student Management System</h2>

        <a href="add.php" class="btn">+ Add Student</a>

        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Action</th>
            </tr>

            <?php
            $result = mysqli_query($con, "SELECT * FROM students ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['password']) ?></td>
                    <td class="action-btn">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="delete"
                            onclick="return confirm('Delete this student?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>

</html>