<?php include("db.php");

if (isset($_POST["submit"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    if ($name && $email) {
        mysqli_query($con, "INSERT INTO students(name,email,password) VALUES('$name','$email','$password')");
        header("Location:index.php");
    }
}


?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Add Student</h2>
        <form method="POST">
            <div class="form-group">
                <input type="text" name="name" placeholder="Student Name" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button name="submit" onclick="return confirm('Student Add Successfully')">Save Student</button>
        </form>
    </div>