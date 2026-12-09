<?php
require_once 'db_connect.php';
require_once 'user_auth.php';


// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch all categories
$categories_sql = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_sql);

if (!$categories_result) {
    die("Error fetching categories: " . $conn->error);
}

// Get current category filter
$current_category = isset($_GET['category']) ? $_GET['category'] : null;

// Count total products excluding archived products
$count_sql = "SELECT COUNT(*) as total FROM products p 
              JOIN categories c ON p.category_id = c.id
              WHERE p.archived = 0";
if ($current_category) {
    $count_sql .= " AND c.slug = '" . $conn->real_escape_string($current_category) . "'";
}
$count_result = $conn->query($count_sql);
$count_row = $count_result->fetch_assoc();
$total_products = $count_row['total'];

// Build the products query based on category filter, excluding archived products
$products_sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM products p 
                JOIN categories c ON p.category_id = c.id
                WHERE p.archived = 0";
if ($current_category) {
    $products_sql .= " AND c.slug = '" . $conn->real_escape_string($current_category) . "'";
}
$products_sql .= " ORDER BY p.model_name";

$products_result = $conn->query($products_sql);

if (!$products_result) {
    die("Error fetching products: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toyota Cars</title>
    <?php require('inc/links.php'); ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
        }

        .category-nav {
            position: sticky;
            top: 0;
            background-color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            z-index: 1000;
            margin-bottom: 2rem;
        }

        .category-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            gap: 1rem;
            padding: 0 1rem;
        }

        .category-link {
            text-decoration: none;
            color: #333;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .category-link:hover {
            background-color: #f4f4f4;
        }

        .category-link.active {
            background-color: #e60012;
            color: white;
        }

        .category-link.all {
            background-color: #333;
            color: white;
        }

        .category-link.all:hover {
            background-color: #444;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .product-card {
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            animation: fadeIn 0.5s ease-out;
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

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-info {
            padding: 15px;
        }

        .product-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 10px 0;
            color: #333;
        }

        .product-category {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }

        .product-description {
            font-size: 14px;
            color: #555;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .product-price {
            margin-bottom: 15px;
        }

        .price-usd {
            font-weight: bold;
            color: #e60012;
            font-size: 16px;
        }

        .price-php {
            color: #666;
            font-size: 14px;
        }

        .availability {
            background-color: #4caf50;
            color: white;
            text-align: center;
            padding: 5px;
            margin-bottom: 10px;
            border-radius: 4px;
            font-size: 14px;
        }

        .buy-button {
            display: block;
            background-color: #e60012;
            color: white;
            text-align: center;
            padding: 10px;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }

        .buy-button:hover {
            background-color: #c5000f;
        }

        .category-count {
            background-color: #f4f4f4;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            margin: 1rem auto;
            max-width: 1200px;
            text-align: center;
            color: #666;
        }

        @media (max-width: 768px) {
            .category-container {
                flex-wrap: wrap;
                justify-content: flex-start;
            }

            .category-link {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
<?php require(getAppropriateHeader()); ?>

    <nav class="category-nav">
        <div class="category-container">
            <a href="Cars.php" class="category-link <?php echo !$current_category ? 'all' : ''; ?>">
                All Cars
            </a>
            <?php while($category = $categories_result->fetch_assoc()): ?>
                <a href="?category=<?php echo htmlspecialchars($category['slug']); ?>" 
                   class="category-link <?php echo $current_category === $category['slug'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($category['name']); ?>
                </a>
            <?php endwhile; ?>
        </div>
    </nav>

    <div class="category-count">
        Showing <?php echo $total_products; ?> cars
        <?php echo $current_category ? 'in ' . ucfirst(str_replace('-', ' ', $current_category)) : ''; ?>
    </div>

    <div class="product-grid">
        <?php
        if ($products_result->num_rows > 0) {
            while($row = $products_result->fetch_assoc()) {
        ?>
            <div class="product-card">
                <img src="<?php echo htmlspecialchars($row['image_url']); ?>" 
                     alt="<?php echo htmlspecialchars($row['model_name']); ?>" 
                     class="product-image">
                <div class="product-info text-center">
                    <h2 class="product-title"><?php echo htmlspecialchars($row['model_name']); ?></h2>
                    <p class="product-category"><?php echo htmlspecialchars($row['category_name']); ?></p>
                    <p class="product-description"><?php echo htmlspecialchars($row['description']); ?></p>
                    <div class="product-price">
                        <p class="price-usd">$<?php echo number_format($row['price_usd_min']); ?> - $<?php echo number_format($row['price_usd_max']); ?></p>
                        <p class="price-php">₱<?php echo number_format($row['price_php_min']); ?> - ₱<?php echo number_format($row['price_php_max']); ?></p>
                    </div>
                    <div class="availability">
                        Available: <?php echo $row['stock']; ?>
                    </div>
                    <a href="application.php?id=<?php echo $row['id']; ?>" class="buy-button">Buy</a>
                </div>
            </div>
        <?php
            }
        } else {
            echo '<p style="text-align: center; width: 100%; padding: 2rem;">No cars found in this category</p>';
        }
        ?>
    </div>

    <?php $conn->close(); ?>
</body>
</html>

