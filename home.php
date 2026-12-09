<?php
require_once 'user_auth.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toyota</title>
    <?php 
        require('inc/links.php');
    ?>
    <link rel="stylesheet" href="style.css">
    <style>
        .welcome-message {
            color: #fff;
            width: 100%;
            z-index: 10;
        }
        .welcome-message p {
            margin: 0;
            font-size: 1.2em;
        }
        .swiper-container {
            position: relative;
        }
        body {
            background-color: #f0f0f0;
        }

    </style>
</head>
<body>
<!-- Navbar -->
<?php 
    require(getAppropriateHeader());
?>

<br><br>

<!-- Swiper with Welcome Message -->
<div class="swiper-container">

    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="img/product/Car8.jpg" alt="Car"></div>
            <div class="swiper-slide"><img src="img/product/Car10.jpg" alt="Car"></div>
            <div class="swiper-slide"><img src="img/product/Car2.jpg" alt="Car"></div>
            <div class="swiper-slide"><img src="img/product/Car6.jpg" alt="Car"></div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
    <div class="swiper-text-overlay">
    <?php if (isLoggedIn()): ?>
        <div class="welcome-message">
            <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>, Welcome!</p>
        </div>
    <?php endif; ?>
        <h2>RELIABILITY</h2>
        <p>long lasting and requiring fewer repairs</p>
    </div>
</div>

<br><br><br>
<!-- Choices -->

<div class="car-choices">
    <a href="smallcar.php">Small Cars</a>
    <a href="familycar.php">Family Cars</a>
    <a href="heavycar.php">Heavy Cars</a>
    <a href="sportscar.php">Sports Cars</a>
</div>


<!-- Car Collection -->
<div class="container">
        <div class="card">
            <img src="img/product/Car5.jpg" alt="Small Car">
            <div class="card-content">
                <h2 class="card-title">Small Car</h2>
                <p class="card-description">Engine Type: 1.0L Gasoline Engine</p>
                <p class="card-description"> Horsepower: Approximately 66 hp at 6,000 rpm.</p> 
                <p class="card-description"> Highway Driving: 20-22 km/L  </p>         
                <div class="card-price">
                    <p class="card-price-usd">$18,000 - $20,000</p>
                    <p class="card-price-php">₱1,000,000 - ₱1,140,000</p>
                </div>
                <div class="card-actions">
                    <a href="smallcar.php" class="card-link">Explore</a>
                    <a href="application.php" class="card-link">Buy</a>
                </div>
            </div>
        </div>

        <div class="card">
            <img src="img/product/familycar.webp" alt="Family Car">
            <div class="card-content">
                <h2 class="card-title">Family Car</h2>
                <p class="card-description">Engine Type: 2.0L Gasoline Engine.</p>
                <p class="card-description">Horsepower: Up to 186 hp for hybrid variants.</p>
                <p class="card-description"> Highway Driving: 21-22 km/L</p>
                <div class="card-price">
                    <p class="card-price-usd">$18,000 - $20,000</p>
                    <p class="card-price-php">₱1,000,000 - ₱1,140,000</p>
                </div>
                <div class="card-actions">
                    <a href="familycar.php" class="card-link">Explore</a>
                    <a href="application.php" class="card-link">Buy</a>
                </div>
            </div>
        </div>

        <div class="card">
            <img src="img/product/Car3.jpg" alt="Heavy Car">
            <div class="card-content">
                <h2 class="card-title">Heavy Car</h2>
                <p class="card-description">Engine Type: 3.3L V6 Twin-Turbo Diesel</p>
                <p class="card-description">Horsepower: 305 hp at 4,000 rpm</p>
                <p class="card-description">Highway Driving: 14-16 km/L.</p>
                <p class="card-description">Fuel Tank Capacity: 110 liters</p>

                <div class="card-price">
                    <p class="card-price-usd">$19,000 - $20,000</p>
                    <p class="card-price-php">₱1,050,000 - ₱1,140,000</p>
                </div>
                <div class="card-actions">
                    <a href="heavycar.php" class="card-link">Explore</a>
                    <a href="application.php" class="card-link">Buy</a>
                </div>
            </div>
        </div>

        <div class="card">
            <img src="img/product/sportscar.jpg" alt="Sports Car">
            <div class="card-content">
                <h2 class="card-title">Sports Car</h2>
                <p class="card-description">Engine Type: 3.0L Inline-6 Turbocharged</p>
                <p class="card-description">Horsepower: 382 hp at 5,800 rpm</p>
                <p class="card-description">Highway Driving: 12-14 km/L</p>
                <p class="card-description">Fuel Tank Capacity: 52 liters</p>
                <div class="card-price">
                    <p class="card-price-usd">$28,000 - $30,000</p>
                    <p class="card-price-php">₱1,550,000 - ₱1,700,000 </p>
                </div>
                <div class="card-actions">
                    <a href="sportscar.php" class="card-link">Explore</a>
                    <a href="application.php" class="card-link">Buy</a>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer -->
     <?php 
      require('inc/footer.php');
     ?>


<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".mySwiper", {
        spaceBetween: 30,
        centeredSlides: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>
</body>
</html>

