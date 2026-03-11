<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../Assets/favicon.ico">
    <link rel="stylesheet" href="../CSS/cart.css">
    <title>Cart</title>
</head>

<body>

    <header>
        <a href="#" class="logo"><img src="../Images/Logo (2).png" alt="logo"></a>
        <ul class="navmenu">
            <li><a href="../php/index.html">Home</a></li>
            <li><a href="../php/about.html">About Us</a></li>
            <li><a href="../php/products.html">Products</a></li>
            <li><a href="../php/signout.php">Sign Out</a></li>
        </ul>
        <div class="nav-icon">
            <a href="../php/login.php"><i class='bx bx-user'></i></a>
            <a href="../php/cart.php"><i class='bx bx-cart'></i></a>
        </div>
    </header>

    <nav>
        <?php
        include("connect.php");
        session_start();
        if (!array_key_exists('currentuser', $_SESSION)) {
            header("location:login.php");
        }

        if (isset($_SESSION['currentuser'])) {
            $user = $_SESSION['currentuser'];

        } else {
            header("location:login.php");
        }
        ?>
    </nav>

    <h1 class="main-title">My Cart</h1>

    <div class="container">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Price</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $user = $_SESSION['currentuser'];
                $sql = "select * from cart where name='$user';";
                $result = mysqli_query($con, $sql);
                if ($result) {
                    $total = 0;
                    while ($row = mysqli_fetch_array($result)) {
                        $id = $row['id'];
                        $product_name = $row['product_name'];
                        $product_quantity = $row['product_quantity'];
                        $product_price = $row['product_price'] * $product_quantity;
                        $total += $product_price;

                        echo '
                        <tr>
                            <td>' . $product_name . '</td>
                            <td>' . $product_price . ' JD</td>
                            <td>
                                <form action="updateItem.php">
                                    <input type="number" name="product_quantity" value= ' . $product_quantity . '>
                                    <input type="hidden" name="product_id" value= ' . $id . '>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </form>
                            </td>
                            <td>
                                <button class="btn btn-danger">
                                    <a class="text-light" href="deleteItem.php?id=' . $id . '">Delete</a>
                                </button>
                            </td>
                        </tr>';
                    }
                }
                ?>
            </tbody>
        </table>
        <?php
        echo "<p>Total: $total JD<p/>";
        ?>
    </div>

    <!-- Contact Section -->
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
                    <a href="../php/signup.php">  <p>Sign Up</p></a>
                        <a href="../php/login.php">  <p>Login</p></a>
            </div>


          
        </div>

    </section>

    <div class="end-text">
        <p>Copyright © @2024. All Rights Reserved. Designed By Mayar Abu Hummour.</p>
    </div>

</body>

</html>
