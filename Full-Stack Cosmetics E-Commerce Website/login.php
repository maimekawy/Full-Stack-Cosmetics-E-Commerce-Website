<?php include('server1.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rare Beauty - Login</title>
    <link rel="stylesheet" href="project.css">

</head>
<body>
    <header>
        <nav>
            <ul>
                <li> <a href="home.php"> Home </a> </li>
                <li> <a href="about_us.php"> About </a> </li>
                <li> <a href="products.php"> Products </a> </li>
                <li> <a href="contact_us.php"> Contact Us </a> </li>
                <li> <a href="login.php"> Login Here </a> </li>
            </ul>
        </nav>
        <div id="logo">
            <img src="Images/logo.png" width="130px" alt="image not displayed">
        </div>
    </header>

    <div class="container-login">
        <div class="logo">
            <h1>Rare Beauty</h1>
            <p>Login to your account</p>
        </div>

        <div class="login-form">
            <h2 class="form-title-login">Login</h2>
            <form id="loginForm" method="post" action="login.php">
                <div class="input-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" placeholder="example@email.com" required>
                </div>
                
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="pass0" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" name="login" class="btn-login">Login</button>
            </form>

            <div class="no-account">
                Don't have an account? <a href="signup.php">Sign Up</a>
            </div>
        </div>
        
        <div class="newsletter">
            <p>Sign up for the latest Rare Beauty updates, special offers, and more. Unsubscribe at any time. See our <a href="#">Privacy Policy</a> for details.</p>
        </div>
        
        <div class="policy">
            <p>By clicking Login, I agree to Rare Beauty's <a href="#">Terms of Service</a> and acknowledge that I have read its <a href="#">Privacy Policy</a>.</p>
        </div>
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
                        <li><a href="about_us.php">About Us</a></li>
                        <li><a href="#">Rare Impact</a></li>
                        <li><a href="#">Made Accessible</a></li>
                        <li><a href="#">Sustainability</a></li>
                        <li><a href="#">Store Locator</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>CUSTOMER SERVICE</h3>
                    <ul>
                        <li><a href="contact_us.php">Contact Us</a></li>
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
