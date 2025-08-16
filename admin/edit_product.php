<?php
require_once 'includes/header.php';
require_once 'includes/db_connect.php';

// Get the product ID from the URL
$product_id = isset($_GET['id']) ? $_GET['id'] : 0;

// In a real application, you would fetch the product details from the database.
// For now, we'll use some dummy data.
$product = [
    'id' => $product_id,
    'name' => 'Sample Laptop ' . $product_id,
    'description' => 'This is a sample description.',
    'price' => 999.99
];

// Handle form submission for updating the product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // In a real application, you would update the product in the database.
    // For now, we'll just display a success message.
    echo "<p class='success'>Product updated successfully! (This is a placeholder message)</p>";
}
?>

<h2>Edit Product</h2>

<div class="form-container">
    <form action="edit_product.php?id=<?php echo $product_id; ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
        <div class="input-group">
            <label for="name">Product Name</label>
            <input type="text" name="name" id="name" value="<?php echo $product['name']; ?>" required>
        </div>
        <div class="input-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" required><?php echo $product['description']; ?></textarea>
        </div>
        <div class="input-group">
            <label for="price">Price</label>
            <input type="number" name="price" id="price" step="0.01" value="<?php echo $product['price']; ?>" required>
        </div>
        <div class="input-group">
            <label for="image">Product Image</label>
            <input type="file" name="image" id="image">
        </div>
        <button type="submit" name="update_product" class="btn">Update Product</button>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
