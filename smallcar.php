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

        .car-card a{
            text-decoration: none;
            color: white;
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
                <img src="img/product/small-1.jpg" alt="1" class="car-image">
                <div class="car-info">
                    <div class="car-name">Toyota Wigo 2024</div>
                    <div class="car-description">Engine: 1.0L 3-cylinder engine</div>
                    <div class="car-description">Horsepower: 67 hp at 6,000 rpm</div>
                    <div class="car-description">Highway Driving: Around 22-25 km/L</div>
                    <div class="car-description">Fuel Tank Capacity: 33 liters</div>
                    <div class="car-price"><strong>$10,000 - $12,000</strong></div>
                    <div class="car-price">₱950,000 - ₱1,100,000</div>
                </div>
                <div class="buy-button"><a href="Cars.php?category_id=">Go</a></div>
            </div>
            <div class="car-card">
                <img src="img/product/small-6.jpg" alt="2" class="car-image">
                <div class="car-info">
                    <div class="car-name">Toyota Avanza 2024</div>
                    <div class="car-description">Engine: 1.0L 3-cylinder petrol engine</div>
                    <div class="car-description">Horsepower: 72 hp at 6,000 rpm</div>
                    <div class="car-description">Highway Driving: Around 22-24 km/L</div>
                    <div class="car-description">Fuel Tank Capacity: 35 liters</div>
                    <div class="car-price"><strong>$16,000 - $18,000</strong></div>
                    <div class="car-price">₱980,000 - ₱1,150,000</div>
                </div>
                <div class="buy-button"><a href="Cars.php?category_id=">Go</a></div>
            </div>
            <div class="car-card">
                <img src="img/product/small-2.jpg" alt="3" class="car-image">
                <div class="car-info">
                    <div class="car-name">Toyota Yaris Sedan </div>
                    <div class="car-description">Engine: 1.5L 4-cylinder engine</div>
                    <div class="car-description">Horsepower: 106 hp at 6,000 rpm</div>
                    <div class="car-description">Highway Driving: Around 18-20 km/L</div>
                    <div class="car-description">Fuel Tank Capacity: 42 liters</div>
                    <div class="car-price"><strong>$17,000 - $19,000</strong></div>
                    <div class="car-price"> ₱950,000 - ₱1,100,000</div>
                </div>
                <div class="buy-button"><a href="Cars.php?category_id=">Go</a></div>
            </div>
            <div class="car-card">
                <img src="img/product/small-3.jpg" alt="4" class="car-image">
                <div class="car-info">
                    <div class="car-name">Toyota Corolla Axio</div>
                    <div class="car-description">Engine: 1.5L 4-cylinder</div>
                    <div class="car-description">Horsepower: 109 hp at 6,000 rpm</div>
                    <div class="car-description">Highway Driving: Around 16-18 km/L</div>
                    <div class="car-description">Fuel Tank Capacity: 45 liters</div>
                    <div class="car-price"><strong>$18,000 - $20,000</strong></div>
                    <div class="car-price">₱1,000,000 - ₱1,140,000</div>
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