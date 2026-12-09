<?php require_once 'user_auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toyota Car Catalog</title>
    <?php 
        require('inc/links.php');
    ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f0f0f0;
        }

        .header {
            background: white;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .logo {
            height: 40px;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .car-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .car-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeIn 0.5s ease-out forwards;
            opacity: 0;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .car-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .car-info {
            padding: 1rem;
        }

        .car-name {
            font-size: 1.1rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .car-description {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .car-price {
            font-size: 0.9rem;
            color: #333;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .availability {
            background-color: #4CAF50;
            color: white;
            text-align: center;
            padding: 0.5rem;
            font-size: 0.9rem;
        }

        .buy-button {
            background-color: #e60012;
            color: white;
            text-align: center;
            padding: 0.5rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .buy-button:hover {
            background-color: #cc0000;
        }

        @media screen and(max-width: 1200px) {
            .car-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media screen and (max-width: 900px) {
            .car-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media screen and (max-width: 600px) {
            .car-grid {
                grid-template-columns: 1fr;
            }
        }

        .footer {
            text-align: center;
            padding: 2rem;
            background: white;
            margin-top: 2rem;
            font-size: 0.8rem;
            color: #666;
        }

        .car-card a{
            text-decoration: none;
            color: white;
        }

        /* Animation delays for staggered effect */
        .car-card:nth-child(1) { animation-delay: 0.1s; }
        .car-card:nth-child(2) { animation-delay: 0.2s; }
        .car-card:nth-child(3) { animation-delay: 0.3s; }
        .car-card:nth-child(4) { animation-delay: 0.4s; }
        .car-card:nth-child(5) { animation-delay: 0.5s; }
        .car-card:nth-child(6) { animation-delay: 0.6s; }
        .car-card:nth-child(7) { animation-delay: 0.7s; }
        .car-card:nth-child(8) { animation-delay: 0.8s; }
        .car-card:nth-child(9) { animation-delay: 0.9s; }
        .car-card:nth-child(10) { animation-delay: 1s; }
        .car-card:nth-child(11) { animation-delay: 1.1s; }
        .car-card:nth-child(12) { animation-delay: 1.2s; }
    </style>
</head>
<body>
<?php require(getAppropriateHeader()); ?>

    <div class="container">
        <div class="car-grid">
        <div class="car-card">
                <img src="img/product/heavy1.png" alt="1" class="car-image">
                <div class="car-info">
                    <div class="car-name">Toyota Land Cruiser 2024</div>
                    <div class="car-description">Engine: 3.3L V6 Twin-Turbo Diesel Engine</div>
                    <div class="car-description">Horsepower: 305 hp at 4,000 rpm</div>
                    <div class="car-description">Highway Driving: Around 9-10 km/L</div>
                    <div class="car-description">Fuel Tank Capacity: 110 liters</div>
                    <div class="car-price"><strong>$89,000 - $115,000 </strong></div>
                    <div class="car-price">₱5,200,000 - ₱6,800,000</div>
                </div>
                <div class="buy-button"><a href="Cars.php?category_id=">Go</a></div>
            </div>
            <div class="car-card">
                <img src="img/product/family2.png" alt="2" class="car-image">
                <div class="car-info">
                    <div class="car-name">Toyota Yaris</div>
                    <div class="car-description">Engine: 3.5L V6 Twin-Turbo Gasoline Engine</div>
                    <div class="car-description">Horsepower: 389 hp at 5,200 rpm</div>
                    <div class="car-description">Highway Driving: Around 18-20 km/L</div>
                    <div class="car-description">Fuel Tank Capacity: 110 liters</div>
                    <div class="car-price"><strong>$36,000 - $55,000 </strong></div>
                    <div class="car-price">₱2,000,000 - ₱3,100,000</div>
                </div>
                <div class="buy-button"><a href="Cars.php?category_id=">Go</a></div>
            </div>
            <div class="car-card">
                <img src="img/product/family3.png" alt="3" class="car-image">
                <div class="car-info">
                    <div class="car-name">Toyota Tundra</div>
                    <div class="car-description">Engine: 2.7L 4-Cylinder Gasoline Engine</div>
                    <div class="car-description">Horsepower: 159 hp at 5,200 rpm</div>
                    <div class="car-description">Highway Driving: Around 18-20 km/L </div>
                    <div class="car-description">Fuel Tank Capacity: 80 liters</div>
                    <div class="car-price"><strong> $28,000 - $45,000 </strong></div>
                    <div class="car-price">₱1,600,000 - ₱2,500,000</div>
                </div>
                <div class="buy-button"><a href="Cars.php?category_id=">Go</a></div>
            </div>
            <div class="car-card">
                <img src="img/product/family4.png" alt="4" class="car-image">
                <div class="car-info">
                    <div class="car-name">Toyota Hilux</div>
                    <div class="car-description">Engine: 2.4L 4-Cylinder Diesel Engine</div>
                    <div class="car-description">Horsepower: 150 hp at 3,400 rpm</div>
                    <div class="car-description">Highway Driving: Around 13-15 km/L</div>
                    <div class="car-description">Fuel Tank Capacity: 80 liters</div>
                    <div class="car-price"><strong> $33,000 - $50,000</strong></div>
                    <div class="car-price">₱1,700,000 - ₱2,600,000</div>
                </div>
                <div class="buy-button"><a href="Cars.php?category_id=">Go</a></div>
            </div>

        </div>
    </div>

    <br><br><br><br>

    <?php 
    require('inc/footer.php');
?>
</body>
</html>