<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toyota Car Hub</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: white;
            color: black;
            overflow-x: hidden;
            display: flex; /* Use flexbox for easier layout */
            flex-direction: column; /* Stack elements vertically */
            align-items: center; /* Center horizontally */
            height: 100vh; /* Make the body take the full viewport height */
        }

        h1 {
            text-align: center;
            color: black;
            margin-bottom: 20px; /* Add some space between title and image */
            margin-top: center;
        }

        .rest-section {
            text-align: right; /* Align image and button to the right */
        }

        .rest-section img {
            max-width: 80%; /* Increased width for better visibility */
            height: auto;
            display: none; /* Initially hide the image */
        }

        .rest-section button {
            margin-left: 10px; /* Add some space between image and button */
        }
    </style>
</head>
<body>
    <h1>Development of Toyota Car Hub in Dasmariñas</h1>

    <div class="rest-section">
        <img src="img/product/ey.jpg" alt="Toyota Car Hub" onclick="window.location.href='home.php';">
        <button onclick="showImage()">&#8594;</button> </div>

    <script>
        function showImage() {
            const img = document.querySelector('.rest-section img');
            img.style.display = 'block';
        }
    </script>
</body>
</html>