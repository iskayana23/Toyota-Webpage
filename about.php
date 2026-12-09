<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Toyota</title>
    <?php 
        require('inc/links.php');
    ?>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            color: #333;
        
        }

        header {
            background-color: #e50000;
            color: white;
            text-align: center;
            padding: 1rem;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            max-width: 1400px;
            margin: 0 auto;
            padding-top: 100px;
            padding-bottom: 100px;
        }
        
        .card {
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 350px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height:max-content;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.2);
        }
        
        .card img {
            width: 100%;
            height: 400px; /* Adjusted height for a smaller image */
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .card:hover img {
            transform: scale(1.1);
        }

        .card-content {
            padding: 40px; /* Reduced padding for smaller text area */
        }
        
        .card-title {
            font-size: 1rem; /* Reduced font size for title */
            font-weight: bold;
            text-align: center;
            margin-bottom: 8px;
        }
        .card-description {
            font-size: 0.8rem; /* Reduced font size for description */
            text-align: center;
            color: #666;
            margin-bottom: 10px;
        }

        .social-links {
            margin: 0.8rem 0;
        }

        .social-links a {
            margin: 0 0.5rem;
            color: #333;
            text-decoration: none;
            font-size: 1.2rem; /* Reduced icon size */
        }

        .social-links a:hover {
            color: #0078D7;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 1rem;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        .div-container {
            width: 80%;
            margin: auto;
            overflow: hidden;
            padding: 20px;
        }
        .about-section {
            margin-bottom: 30px;
        }
         
        h2 {
            color: #e50000;
        }
       

    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<?php
    require('inc/header.php');
?>


    <div class="container">
        <div class="card">
            <img src="img/product/ced.jpg" alt="ced">
            <div class="card-content">
                <h2 class="card-title">Front End</h2>
                <div class="card-description">
                    <p class="card-description">JOHN CEDRIC CADIGAL</p>
                    <br>
                    <p class="card-description">Focused on building responsive, user-friendly websites with clean and modern designs that prioritize functionality. Transforms ideas into visually appealing, seamless digital experiences using HTML, CSS, JavaScript, and modern frameworks.</p>                   
                </div>
                    <br>
                <div class="card-socmed">
                    <p style="text-align: center; font-weight: bold;">Social Media</p>
                    <div style="display: flex; justify-content: center; gap: 15px; font-size: 1.5rem;">
                        <a href="https://www.facebook.com/jeysiiiiiiiiiiiiiiiiiiiiiiiii" target="_blank" style="color: black;"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/jys_cdrc/" target="_blank" style="color: black;"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>


        <div class="card">
            <img src="img/product/me.png" alt="jess">
            <div class="card-content">
                <h2 class="card-title">Structure</h2>
                <div class="card-description">
                    <p class="card-description">JESSIE ENCARGUEZ</p>
                    <br>
                    <p class="card-description">Focused on building robust, efficient, and scalable structures that prioritize stability, functionality, and innovation. Transforms concepts into well-organized frameworks, ensuring seamless integration and optimal performance.</p>
                </div>
                    <br>
                <div class="card-socmed">
                    <p style="text-align: center; font-weight: bold;">Social Media</p>
                    <div style="display: flex; justify-content: center; gap: 15px; font-size: 1.5rem;">
                        <a href="https://www.facebook.com/potato.encrgz26/" target="_blank"><i class="fab fa-facebook-f" style="color: black;"></i></a>
                        <a href="https://www.instagram.com/iskyn_/?hl=en" target="_blank"><i class="fab fa-instagram" style="color: black;"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <img src="img/product/jayren.jpg" alt="jayren">
            <div class="card-content">
                <h2 class="card-title">Back End</h2>
                <div class="card-description">
                    <p class="card-description">JAYREN BIDAR</p>
                    <br>
                    <p class="card-description">Focused on developing secure, and scalable server-side systems that drive seamless application performance. Skilled in designing databases, APIs, and server logic to ensure smooth data flow and efficient communication between systems.</p>
                </div>
                    <br>
                <div class="card-socmed">
                    <p style="text-align: center; font-weight: bold;">Social Media</p>
                    <div style="display: flex; justify-content: center; gap: 15px; font-size: 1.5rem;">
                        <a href="https://www.facebook.com/jayren.bidar.3" target="_blank"><i class="fab fa-facebook-f" style="color: black;"></i></a>
                        <a href="IG LINK" target="_blank"><i class="fab fa-instagram" style="color: black;"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>

    <div class="div-container">
        <h2>About Toyota</h2>
        
        <div class="about-section">
            <h3>Our History</h3>
            <p>Toyota Motor Corporation is a Japanese multinational automotive manufacturer headquartered in Toyota City, Aichi Prefecture, Japan. Founded by Kiichiro Toyoda and incorporated in 1937, Toyota has grown from a small Japanese carmaker to one of the largest automobile manufacturers in the world.</p>
        </div>

        <div class="about-section">
            <h3>Our Mission</h3>
            <p>At Toyota, our mission is to create vehicles that are safe, reliable, and innovative. We strive to contribute to a more prosperous society through our commitment to quality, constant innovation, and respect for the planet.</p>
        </div>

        <div class="about-section">
            <h3>Our Values</h3>
            <ul>
                <li>Continuous Improvement (Kaizen)</li>
                <li>Respect for People</li>
                <li>Customer First</li>
                <li>Environmental Responsibility</li>
                <li>Innovation and Creativity</li>
            </ul>
        </div>

        <div class="about-section">
            <h3>Global Presence</h3>
            <p>Toyota operates in more than 170 countries and regions, with a diverse range of vehicles tailored to meet local needs and preferences. Our global network of employees, dealers, and suppliers work together to deliver high-quality products and services to our customers worldwide.</p>
        </div>
    </div>

    <br>

<?php 
    require('inc/footer.php');
?>
</body>
</html>
