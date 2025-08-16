<?php
require_once 'includes/header.php';
require_once 'includes/db_connect.php';

// Handle form submission for adding a new product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // In a real application, you would handle file uploads and insert the product into the database.
    // For now, we'll just display a success message.
    echo "<p class='success'>Product added successfully! (This is a placeholder message)</p>";
}

// Handle product deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // In a real application, you would delete the product from the database.
    // For now, we'll just display a success message.
    echo "<p class='success'>Product deleted successfully! (This is a placeholder message)</p>";
}
?>

<h2>Manage Products</h2>

<!-- Add Product Form -->
<div class="form-container">
    <h3>Add New Product</h3>
    <form action="products.php" method="post" enctype="multipart/form-data">
        <div class="input-group">
            <label for="name">Product Name</label>
            <input type="text" name="name" id="name" required>
        </div>
        <div class="input-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" required></textarea>
        </div>
        <div class="input-group">
            <label for="price">Price</label>
            <input type="number" name="price" id="price" step="0.01" required>
        </div>
        <div class="input-group">
            <label for="image">Product Image</label>
            <input type="file" name="image" id="image">
        </div>
        <button type="submit" name="add_product" class="btn">Add Product</button>
    </form>
</div>

<!-- Product List -->
<div class="table-container">
    <h3>Existing Products</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- In a real application, you would fetch products from the database and loop through them here. -->
            <tr>
                <td>1</td>
                <td>Sample Laptop 1</td>
                <td>This is a great laptop for all your needs.</td>
                <td>$999.99</td>
                <td>
                    <a href="edit_product.php?id=1" class="btn-edit">Edit</a>
                    <a href="products.php?delete=1" class="btn-delete" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>Sample Laptop 2</td>
                <td>A powerful machine for gaming and professional work.</td>
                <td>$1499.00</td>
                <td>
                    <a href="edit_product.php?id=2" class="btn-edit">Edit</a>
                    <a href="products.php?delete=2" class="btn-delete" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
