<?php


include("connect.php");
session_start();

if (array_key_exists('currentuser', $_SESSION))
if (isset($_SESSION['currentuser'])) {
    header("location:products.html");
}

if (isset($_POST['login'])) {
    $name = $_POST['name'];
    $password = $_POST['password'];
    $sql = "SELECT * from users where name='$name' and password='$password';";
    $Details = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($Details);
    if ($row) {
        $_SESSION['currentuser'] = $name;
        header("location:products.html");
    } else {
        $msg="Invalid username or password 🙁";
        echo "<script>alert('$msg');</script>";
        
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="../CSS/login.css">
</head>
<body>
<form method ="POST" >
    <div class="container">
        <h2>Login</h2>
            <label for="name"><b>Username</b></label>
            <input type="text" placeholder="Enter Username" name="name" required>

            <label for="password"><b>Password</b></label>
            <input type="password" placeholder="Enter Password" name="password" required>

            <button type="submit" name = "login" >Login</button>
        </form>
        <br>
     <h5>New to Little Steps?</h5>  <a href="signup.php"> Sign up now</a>
    </div>
</body>
</html>