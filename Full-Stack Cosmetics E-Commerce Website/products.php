<?php include("server1.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Page</title>
    <link rel="stylesheet" href="project.css">
     
</head>

<body>
    <header>
        <nav>
            <ul>
                <li> <a href="home.php" > Home </a> </li>
                <li> <a href="about_us.php" > About </a> </li>
                <li> <a href="products.php"> Products </a> </li>
                <li> <a href="contact_us.php"> Contact Us </a> </li>
                <li> <a href="login.php" target="_blank"> Login Here </a> </li>
                <li><form method="GET" class="logout" ><input type="submit" name="logout" value="Logout" class="logout" ></form></li>
            </ul>
        </nav>
        <div id="logo">
        <img src="Images/logo.png" width="130px" alt="image not displayed">
    </div>
    </header>
    
<div class="grid">
<?php
$records = mysqli_query($db, "SELECT * FROM product");

while($data = mysqli_fetch_array($records)) {
?>
    <div class="card">
        <img src=" Images/<?php echo $data['image']; ?>" alt="Product">
        <h3>ID: <?php echo $data['id']; ?></h3>
        <h3>Name: <?php echo $data['productname']; ?></h3>
        <h3>Color: <?php echo $data['color']; ?></h3>
        <h3>Price: <?php echo $data['price']; ?></h3>
        <a href="edit.php?id=<?php echo $data['id']; ?>" class="button">Edit</a>
        <a href="delete.php?id=<?php echo $data['id']; ?>" class="button">Delete</a>
    </div>
<?php
}
?>
</div>

        <div class="footer-container">
        <div class="footer-content">
            
            <div class="footer-sections">
                <div class="footer-column">
                    <h3>SHOP</h3>
                    <ul>
                        <li><a href="#">Face</a></li>
                        <li><a href="#">Eye</a></li>
                        <li><a href="#">Lip</a></li>
                        <li><a href="#">Tools</a></li>
                        <li><a href="#">Online Only</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>COMPANY</h3>
                    <ul>
                        <li><a href="about_us.html">About Us</a></li>
                        <li><a href="#">Rare Impact</a></li>
                        <li><a href="#">Made Accessible</a></li>
                        <li><a href="#">Sustainability</a></li>
                        <li><a href="#">Store Locator</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>CUSTOMER SERVICE</h3>
                    <ul>
                        <li><a href="contact_us.html">Contact Us</a></li>
                        <li><a href="#">Shipping & Returns</a></li>
                        <li><a href="#">Start a U.S. Return</a></li>
                        <li><a href="#">FAQs</a></li>
                        <li><a href="#">U.S. Gift Card Balance</a></li>
                        <li><a href="#">Shade Match Live Chat</a></li>
                        <li><a href="#">Klarna</a></li>
                        <li><a href="#">Accessibility</a></li>
                    </ul>
                </div>
                
            </div>
            <div class="footer-bottom">
                <div class="copyright">©️ 2025 Rare Beauty all rights reserved</div>
                <div class="footer-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">UGC Terms of Service</a>
                    <div class="privacy-checker">
                        <a href="#">CA Notice at Collection</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</html>