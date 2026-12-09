
<?php
require_once 'user_auth.php';
require_once 'db_connection.php';

// Check if user is logged in and is an admin
if (getUserLevel() !== 'admin') {
    header("Location: login.php");
    exit();
}

$categories = [];
$message = '';

// Fetch categories
try {
    $stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error fetching categories: " . $e->getMessage();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                addProduct($pdo);
                break;
            case 'edit':
                editProduct($pdo);
                break;
            case 'archive':
                archiveProduct($pdo);
                break;
            case 'unarchive':
                unarchiveProduct($pdo);
                break;
        }
    }
}

// Fetch all non-archived products
try {
    $stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.archived = 0 ORDER BY p.model_name");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error fetching products: " . $e->getMessage();
}

// Fetch all archived products
try {
    $stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.archived = 1 ORDER BY p.model_name");
    $archivedProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error fetching archived products: " . $e->getMessage();
}

function addProduct($pdo) {
    try {
        $model_name = filter_input(INPUT_POST, 'model_name', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        $price_usd_min = filter_input(INPUT_POST, 'price_usd_min', FILTER_VALIDATE_FLOAT);
        $price_usd_max = filter_input(INPUT_POST, 'price_usd_max', FILTER_VALIDATE_FLOAT);
        $price_php_min = filter_input(INPUT_POST, 'price_php_min', FILTER_VALIDATE_FLOAT);
        $price_php_max = filter_input(INPUT_POST, 'price_php_max', FILTER_VALIDATE_FLOAT);
        $image_url = filter_input(INPUT_POST, 'image_url', FILTER_SANITIZE_URL);
        $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
        $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

        $stmt = $pdo->prepare("INSERT INTO products (model_name, description, price_usd_min, price_usd_max, price_php_min, price_php_max, image_url, category_id, stock, archived) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
        $stmt->execute([$model_name, $description, $price_usd_min, $price_usd_max, $price_php_min, $price_php_max, $image_url, $category_id, $stock]);

        $GLOBALS['message'] = "Product added successfully!";
    } catch (PDOException $e) {
        $GLOBALS['message'] = "Error adding product: " . $e->getMessage();
    }
}

function editProduct($pdo) {
    try {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $model_name = filter_input(INPUT_POST, 'model_name', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        $price_usd_min = filter_input(INPUT_POST, 'price_usd_min', FILTER_VALIDATE_FLOAT);
        $price_usd_max = filter_input(INPUT_POST, 'price_usd_max', FILTER_VALIDATE_FLOAT);
        $price_php_min = filter_input(INPUT_POST, 'price_php_min', FILTER_VALIDATE_FLOAT);
        $price_php_max = filter_input(INPUT_POST, 'price_php_max', FILTER_VALIDATE_FLOAT);
        $image_url = filter_input(INPUT_POST, 'image_url', FILTER_SANITIZE_URL);
        $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
        $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

        $stmt = $pdo->prepare("UPDATE products SET model_name = ?, description = ?, price_usd_min = ?, price_usd_max = ?, price_php_min = ?, price_php_max = ?, image_url = ?, category_id = ?, stock = ? WHERE id = ?");
        $stmt->execute([$model_name, $description, $price_usd_min, $price_usd_max, $price_php_min, $price_php_max, $image_url, $category_id, $stock, $id]);

        $GLOBALS['message'] = "Product updated successfully!";
    } catch (PDOException $e) {
        $GLOBALS['message'] = "Error updating product: " . $e->getMessage();
    }
}

function archiveProduct($pdo) {
    try {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        $stmt = $pdo->prepare("UPDATE products SET archived = 1 WHERE id = ?");
        $stmt->execute([$id]);

        $GLOBALS['message'] = "Product archived successfully!";
    } catch (PDOException $e) {
        $GLOBALS['message'] = "Error archiving product: " . $e->getMessage();
    }
}

function unarchiveProduct($pdo) {
    try {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        $stmt = $pdo->prepare("UPDATE products SET archived = 0 WHERE id = ?");
        $stmt->execute([$id]);

        $GLOBALS['message'] = "Product unarchived successfully!";
    } catch (PDOException $e) {
        $GLOBALS['message'] = "Error unarchiving product: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Toyota Admin</title>
    <?php 
        require('inc/links.php');
    ?>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            display: flex;
            gap: 2rem;
        }
        .add-product, .product-list, .archived-product-list {
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            flex: 1;
        }
        h1, h2 {
            color: #E50000;
            text-align: center;
            margin-bottom: 2rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"],
        input[type="url"],
        textarea,
        select {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        input[type="submit"], button {
            background-color: #E50000;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        input[type="submit"]:hover, button:hover {
            background-color: #C00000;
        }
        .message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
        }
        .product-item {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .product-item.out-of-stock {
            opacity: 0.5;
        }
        .product-image {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
        }
        .product-info {
            flex: 1;
            min-width: 200px;
        }
        .product-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            width: 100%;
        }
        .edit-form {
            width: 100%;
            margin-top: 1rem;
            padding: 1rem;
            background-color: #f0f0f0;
            border-radius: 4px;
            display: none;
        }

        @media screen and (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            .product-item {
                flex-direction: column;
            }
            .product-image {
                width: 100%;
                height: auto;
                max-height: 200px;
            }
            .product-info {
                width: 100%;
            }
            .product-actions {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
<?php require(getAppropriateHeader()); ?>

<div class="container">
    <div class="add-product">
        <h2>Add New Car Model</h2>
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        <form action="" method="POST">
            <input type="hidden" name="action" value="add">
            <div class="form-group">
                <label for="model_name">Model Name</label>
                <input type="text" id="model_name" name="model_name" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"></textarea>
            </div>
            <div class="form-group">
                <label for="price_usd_min">Minimum Price (USD)</label>
                <input type="number" id="price_usd_min" name="price_usd_min" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="price_usd_max">Maximum Price (USD)</label>
                <input type="number" id="price_usd_max" name="price_usd_max" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="price_php_min">Minimum Price (PHP)</label>
                <input type="number" id="price_php_min" name="price_php_min" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="price_php_max">Maximum Price (PHP)</label>
                <input type="number" id="price_php_max" name="price_php_max" step="0.01" required>
            </div>
            <div class="form-group">
                <label for="image_url">Image URL</label>
                <input type="text" id="image_url" name="image_url" placeholder="img/product/picture.jpg" required>
            </div>
            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select a category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" value="10" required>
            </div>
            <input type="submit" value="Add Product">
        </form>
    </div>
</div>

<div class="container">
    <div class="product-list">
        <h2>Existing Products</h2>
        <?php foreach ($products as $product): ?>
            <div class="product-item <?php echo $product['stock'] <= 0 ? 'out-of-stock' : ''; ?>">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['model_name']); ?>" class="product-image">
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($product['model_name']); ?></h3>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name']); ?></p>
                    <p><strong>Description:</strong> <?php echo htmlspecialchars($product['description']); ?></p>
                    <p><strong>Price:</strong> $<?php echo number_format($product['price_usd_min'], 2); ?> - $<?php echo number_format($product['price_usd_max'], 2); ?> USD</p>
                    <p><strong>Stock:</strong> <?php echo $product['stock']; ?></p>
                    <div class="product-actions">
                        <button onclick="showEditForm(<?php echo $product['id']; ?>)">Edit</button>
                        <form action="" method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="archive">
                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                            <input type="submit" value="Archive" onclick="return confirm('Are you sure you want to archive this product?');">
                        </form>
                    </div>
                </div>
                
                <div id="edit-form-<?php echo $product['id']; ?>" class="edit-form">
                    <h4>Edit Product</h4>
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                        <div class="form-group">
                            <label for="edit_model_name_<?php echo $product['id']; ?>">Model Name</label>
                            <input type="text" id="edit_model_name_<?php echo $product['id']; ?>" name="model_name" value="<?php echo htmlspecialchars($product['model_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_description_<?php echo $product['id']; ?>">Description</label>
                            <textarea id="edit_description_<?php echo $product['id']; ?>" name="description" rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="edit_price_usd_min_<?php echo $product['id']; ?>">Minimum Price (USD)</label>
                            <input type="number" id="edit_price_usd_min_<?php echo $product['id']; ?>" name="price_usd_min" step="0.01" value="<?php echo $product['price_usd_min']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_price_usd_max_<?php echo $product['id']; ?>">Maximum Price (USD)</label>
                            <input type="number" id="edit_price_usd_max_<?php echo $product['id']; ?>" name="price_usd_max" step="0.01" value="<?php echo $product['price_usd_max']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_price_php_min_<?php echo $product['id']; ?>">Minimum Price (PHP)</label>
                            <input type="number" id="edit_price_php_min_<?php echo $product['id']; ?>" name="price_php_min" step="0.01" value="<?php echo $product['price_php_min']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_price_php_max_<?php echo $product['id']; ?>">Maximum Price (PHP)</label>
                            <input type="number" id="edit_price_php_max_<?php echo $product['id']; ?>" name="price_php_max" step="0.01" value="<?php echo $product['price_php_max']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_image_url_<?php echo $product['id']; ?>">Image URL</label>
                            <input type="text" id="edit_image_url_<?php echo $product['id']; ?>" name="image_url" value="<?php echo htmlspecialchars($product['image_url']); ?>"  placeholder="img/product/picture.jpg" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_category_id_<?php echo $product['id']; ?>">Category</label>
                            <select id="edit_category_id_<?php echo $product['id']; ?>" name="category_id" required>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" <?php echo $category['id'] == $product['category_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($category['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit_stock_<?php echo $product['id']; ?>">Stock</label>
                            <input type="number" id="edit_stock_<?php echo $product['id']; ?>" name="stock" value="<?php echo $product['stock']; ?>" required>
                        </div>
                        <input type="submit" value="Update Product">
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="container">
    <div class="archived-product-list">
        <h2>Archived Products</h2>
        <?php foreach ($archivedProducts as $product): ?>
            <div class="product-item">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['model_name']); ?>" class="product-image">
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($product['model_name']); ?></h3>
                    <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name']); ?></p>
                    <p><strong>Description:</strong> <?php echo htmlspecialchars($product['description']); ?></p>
                    <p><strong>Price:</strong> $<?php echo number_format($product['price_usd_min'], 2); ?> - $<?php echo number_format($product['price_usd_max'], 2); ?> USD</p>
                    <p><strong>Stock:</strong> <?php echo $product['stock']; ?></p>
                    <div class="product-actions">
                        <form action="" method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="unarchive">
                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                            <input type="submit" value="Unarchive" onclick="return confirm('Are you sure you want to unarchive this product?');">
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    function showEditForm(productId) {
        const editForm = document.getElementById(`edit-form-${productId}`);
        const allEditForms = document.querySelectorAll('.edit-form');
        
        // Hide all edit forms
        allEditForms.forEach(form => {
            form.style.display = 'none';
        });

        // Toggle the clicked edit form
        editForm.style.display = editForm.style.display === 'none' ? 'block' : 'none';
    }

    document.addEventListener('DOMContentLoaded', (event) => {
        const addForm = document.querySelector('form[action=""]');
        addForm.addEventListener('submit', (e) => {
            const priceUsdMin = parseFloat(document.getElementById('price_usd_min').value);
            const priceUsdMax = parseFloat(document.getElementById('price_usd_max').value);
            const pricePhpMin = parseFloat(document.getElementById('price_php_min').value);
            const pricePhpMax = parseFloat(document.getElementById('price_php_max').value);

            if (priceUsdMin > priceUsdMax) {
                e.preventDefault();
                alert('Minimum USD price cannot be greater than maximum USD price.');
            }

            if (pricePhpMin > pricePhpMax) {
                e.preventDefault();
                alert('Minimum PHP price cannot be greater than maximum PHP price.');
            }
        });

        const editForms = document.querySelectorAll('form[action=""]');
        editForms.forEach(form => {
            form.addEventListener('submit', (e) => {
                const formId = form.querySelector('input[name="id"]').value;
                const priceUsdMin = parseFloat(document.getElementById(`edit_price_usd_min_${formId}`).value);
                const priceUsdMax = parseFloat(document.getElementById(`edit_price_usd_max_${formId}`).value);
                const pricePhpMin = parseFloat(document.getElementById(`edit_price_php_min_${formId}`).value);
                const pricePhpMax = parseFloat(document.getElementById(`edit_price_php_max_${formId}`).value);

                if (priceUsdMin > priceUsdMax) {
                    e.preventDefault();
                    alert('Minimum USD price cannot be greater than maximum USD price.');
                }

                if (pricePhpMin > pricePhpMax) {
                    e.preventDefault();
                    alert('Minimum PHP price cannot be greater than maximum PHP price.');
                }
            });
        });
    });
</script>
</body>
</html>
</ReactProject>
