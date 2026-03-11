<?php
session_start();
include("connect.php");

if (isset($_POST["register"])) {
    $name = $_POST['name'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $confirmpassword = $_POST['confirmpassword'];

 // Check if the email is already registered
 $checkEmailQuery = "SELECT * FROM users WHERE email = '$email'";
 $checkEmailResult = mysqli_query($con, $checkEmailQuery);

 if (mysqli_num_rows($checkEmailResult) > 0) {
     $msg = "Email is already registered. Please use a different email address.";
     echo "<script>alert('$msg');</script>";
 } else {
    if ($confirmpassword == $password) {
        $sql = "INSERT INTO users (name, email, password, confirmpassword) VALUES ('$name', '$email', '$password', '$confirmpassword')";
        $result = mysqli_query($con, $sql);

        if ($result) {
            header("Location:login.php");
            exit(); 
        } else {
            echo "Data insertion failure";
            die(mysqli_error($con));
        }
    } else {
        $msg="Passwords do not match🙁";
        echo "<script>alert('$msg');</script>";
    }
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="../CSS/signup.css">
</head>
<body>
    <form action method="POST">
        <div class="container">
            <h1>Sign Up</h1>
            <div class="input-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="input-group">
                <label for="confirmpassword">Confirm Password</label>
                <input type="password" id="confirmpassword" name="confirmpassword" required>
            </div>
       <button type="submit" name="register" a href="login.php"> Sign Up </button></a>

        </div>
    </form>
</body>
</html>
