<?php include('server1.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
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
            </ul>
        </nav>
        <div id="logo">
        <img src="Images/logo.png" width="130px" alt="image not displayed">
    </div>
    </header>
        <h1 id="signup">Sign Up</h1>
        <form method="POST" action="signup.php" id="form">

            <label for="name" class="label">Name</label> 
            <input type="text" name="un" required class="input">  

            <label for="email" class="label">Email</label> 
            <input type="email" name="email" required class="input"> 

            <label for="password" class="label">Password</label> 
            <input type="password" name="pass0" required class="input"> 

            <label for="pass_configuration" class="label">Confirm Password</label> 
            <input type="password" name="psw2" required class="input"> 

            <input type="Submit" name="register" value="SignUp" class="input">
        </form>
    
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
</body>
</html>