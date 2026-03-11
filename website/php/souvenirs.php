<?php


include("connect.php");
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_SESSION['currentuser'])) {
        $name = $_POST['product_name'];
        $image = $_POST['product_image'];
        $price = $_POST['product_price'];
        $quantity = $_POST['product_quantity'];
        $user = $_SESSION['currentuser'];


        $sql = "insert into cart (product_name, product_image, product_price, product_quantity,name) values ('$name','$image',$price,$quantity,'$user')";
        $result = mysqli_query($con, $sql);
    } else {
        echo '<script>alert("Please login first")</script>';
        require("login.php");
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="../Assets/favicon.ico">
    <link rel="stylesheet" href="../CSS/balloons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet"
     href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <title>Products</title>

</head>

<body>
<header>
        <a href="#" class="logo"><img src="../Images/Logo (2).png" alt=""></a>

        <ul class="navmenu">
            <li><a href="../php/index.html">Home</a></li>
            <li><a href="../php/about.html">About Us</a></li>
            <li><a href="../php/products.html" class="active">Products</a></li>
        </ul>

        <div class="nav-icon">
            <a href="../php/login.php"> <i class='bx bx-user' ></i></a>
            <a href="../php/cart.php"><i class='bx bx-cart' ></i></a>
        </div>
    </header>

    <section class="main-home">
        <div class="main-text">
            <center> 
    <h5>Discover the enchantment of charming keepsakes and explore the delight shared by our delighted clientele!</h5>
    <h1>Step into a realm of <br> souvenir wonder</h1>
             </center>

        </div>
    <nav>
        <?php
        if (!array_key_exists('currentuser', $_SESSION)){
            header("location:login.php");
        }
        if (isset($_SESSION['currentuser'])) {
            $user = $_SESSION['currentuser'];
        } else {
            header("location:login.php");
        }
        ?>
    </nav>
    <div class="container">
        <div class="row">
            <?php
            $sql = "select * from souvenirs;";
            $result = mysqli_query($con, $sql);
            while ($row = mysqli_fetch_array($result)) {
                $id = $row['id'];
                $name = $row['product_name'];
                $desc = $row['product_desc'];
                $image = $row['product_image'];
                $price = $row['product_price'];

                echo '
                <div class="card col-md-4 my-5 mx-auto" style="width: 18rem;">
                    <img src="' . $image . '" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">' . $name . '</h5>
                        <p class="card-text">' . $desc . '</p>
                        <p class="card-text"> price: ' . $price . ' JD</p>

                        <form method="post">
                            <input type="hidden" name="product_name" value= ' . $name . '>
                            <input type="hidden" name="product_image" value= ' . $image . '>
                            <input  type="hidden" name="product_price" value= ' . $price . '>
                            <input class ="form-control" type="number"  name="product_quantity" min="1" required>
                            <input  class="btn btn-outline-light go-btn mt-2" type="submit" name="add_to_cart" value="Add to Cart">
                        </form>
                    </div>
                </div>
                ';

            }

            ?>
        </div>
    </div>


    <!-- contact-section -->
    <section class="contact">
        <div class="contact-info">
            <div class="first-info">
                <p>Ammman <br> Jordan</p>
                <p>0778973667</p>
                <p>mayar.auhummour@yahoo.com</p>

                <div class="social-icon">
                    <a href="#"><i class='bx bxl-facebook'></i></a>
                    <a href="#"><i class='bx bxl-twitter' ></i></a>
                    <a href="#"><i class='bx bxl-instagram' ></i></a>
                    <a href="#"><i class='bx bxl-youtube' ></i></a>
                    <a href="#"><i class='bx bxl-linkedin' ></i></a>
                </div>
            </div>

            <div class="second-info">
                <h4>Support</h4>
                <a href="#Contact">  <p>Contact us</p></a>
                <a href="../php/about.html">  <p>About page</p></a>
            </div>

            <div class="third-info">
                <h4>Shop</h4>
                <a href="../php/choclates.php"> <p>Choclates</p></a>
                <a href="../php/souvenirs.php"> <p>Souvenirs</p></a>
                <a href="../php/Balloons.php"> <p>Balloons & Accessories</p></a>
            </div>

            <div class="fourth-info">
                <h4>Company</h4>
                <a href="../php/about.html">  <p>About</p></a>
                <a href="../php/signout.php">  <p>Sign Out</p></a>
                        <a href="../php/login.php">  <p>Login</p></a>
            </div>


          
        </div>
    </section>

    <div class="end-text">
        <p>Copyright © @2024. All Rights Reserved.Designd By Mayar Abu Hummour.</p>
    </div>

   


   
    <script src="../script.js"></script>  
</body>
</html>