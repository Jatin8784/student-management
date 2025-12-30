<?php
include("db.php");

$id = $_GET["id"];

$data = mysqli_fetch_assoc(
    mysqli_query($con, "SELECT * FROM students WHERE id=$id")
);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    mysqli_query(
        $con,
        "UPDATE students 
         SET name='$name', email='$email', password='$password'
         WHERE id=$id"
    );

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Edit Student</h2>

        <form method="POST">

            <div class="form-group">
                <input type="text" name="name"
                    value="<?php echo htmlspecialchars($data['name']); ?>" required>
            </div>

            <div class="form-group">
                <input type="email" name="email"
                    value="<?php echo htmlspecialchars($data['email']); ?>" required>
            </div>

            <!-- Best practice: leave password empty -->
            <div class="form-group">
                <input type="password" name="password"
                    placeholder="Enter new password" required>
            </div>

            <button name="update" onclick="return confirm('Are you want to save it')">Update Student</button>
        </form>
    </div>

</body>

</html>