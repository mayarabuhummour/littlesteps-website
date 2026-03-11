<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="../CSS/checkout.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<link rel="stylesheet"
 href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
</head>
<body>

<header>
    <a href="#" class="logo"><img src="../Images/Logo (2).png" alt=""></a>

    <ul class="navmenu">
        <li><a href="../php/index.html">Home</a></li>
        <li><a href="../php/about.html">About Us</a></li>
        <li><a href="../php/products.html">Products</a></li>
    </ul>

    <div class="nav-icon">
        <a href="../php/login.php"> <i class='bx bx-user' ></i></a>
        <a href="../php/cart.php"><i class='bx bx-cart' ></i></a>
    </div>
</header>
    <section class="main-home">
    <div class="main-text">
        <center>
        <h1>Check Out</h1>
        <h5>We appreciate your order and look forward to serving you again soon. Thank you for choosing Little Steps!</h5>
        </center> 
    </div>
    
    <main>
        <div class="checkout-form">
            <form>
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="fullName" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" required>
                </div>

                <div class="form-group">
                    <label for="cardNumber">Credit Card Number</label>
                    <input type="text" id="cardNumber" name="cardNumber" required>
                </div>

                <div class="form-group">
                    <label for="expirationDate">Expiration Date</label>
                    <input type="text" id="expirationDate" name="expirationDate" placeholder="MM/YYYY" required>
                </div>

                <div class="form-group">
                    <label for="cvv">CVV</label>
                    <input type="text" id="cvv" name="cvv" required>
                </div>

                <center> <button type="submit" class="checkout-btn">Proceed to Payment</button> </center>
            </form>
        </div>
    </main>
    

</body>

</html>
