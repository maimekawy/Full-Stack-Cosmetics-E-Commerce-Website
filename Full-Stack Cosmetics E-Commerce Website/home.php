<?php include('server1.php'); ?>
<!DOCTYPE html>
<html>
    <head>
        <title>Home</title>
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
        <div id="logo" style="background-color: #fcfbf7; width: 100%;">
        <img src="Images/logo.png" width="130px" alt="image not displayed">
    </div>
    </header>

     <div class="container">
       <div class="text">
         <h2>
          We believe in the beauty of imperfections — real skin, real stories, real you. 
         </h2>
         <p> Experience genuine cosmetics that empower confidence, self-love, and a community where everyone belongs</p>
         <a href="products.php" class="btn">See Our Products</a>
        </div>
        <img src="Images/home.jpg" class="image" alt="Image cannot be displayed"> 
     </div>
      <h1 class="heading">Bestsellers</h1>
      <div class="product">
        <img src="Images/1.webp" class="pic">
        <p class="name">Rare Eau de Parfum</p>
        <button class="buy">ADD TO BAG</button>
      </div>
      <div class="product">
        <img src="Images/2.webp" class="pic">
        <p class="name">Mini Fragrance & Blush Set</p>
        <button class="buy">ADD TO BAG</button>
      </div>
      <div class="product">
        <img src="Images/3.webp" class="pic">
        <p class="name">Lash & Brow Essentials Set</p>
        <button class="buy">ADD TO BAG</button>
      </div>
      <div class="product">
        <img src="Images/4.webp" class="pic">
        <p class="name">Soft Pinch Cheek & Lip Trio</p>
        <button class="buy">ADD TO BAG</button>
      </div>
    <div class="background-container">
       <div class="container2">
         <div class="text2">
          <h1>Soft Pinch Liquid Blush</h1>
          <p> Meet our award-winning bestseller that’s sold every four seconds.
          Lightweight, layerable, long-lasting—and loved by so many worldwide.
          Get pinch-perfect color in just one dot.
          </p>
          <a href="#">SHOP SOFT PINCH</a>
         </div>
        <img src="Images/selena.webp" class="image2">
       </div>
      <div class="container3">
        <h1 class="heading">Foundation <br> Shade Finder</h1>
        <p>Find your best shade, along with complexion must-haves perfect for your skin tone.</p>
        <img src="Images/SHADE-FINDER-HERO-LEFT_360x.jpg" class="pic2">
        <img src="Images/SHADE-FINDER-HERO-MIDDLE_540x.webp" class="pic3">
        <img src="Images/SHADE-FINDER-HERO-RIGHT_360x.jpg" class="pic4">
        <img src="Images/linear.png" class="pic5">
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