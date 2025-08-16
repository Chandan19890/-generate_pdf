<?php
require_once 'includes/header.php';
require_once 'includes/db_connect.php';

// Get the order ID from the URL
$order_id = isset($_GET['id']) ? $_GET['id'] : 0;

// In a real application, you would fetch the order details from the database.
// For now, we'll use some dummy data.
$order = [
    'id' => $order_id,
    'customer_name' => 'John Doe',
    'order_date' => '2023-10-27',
    'total_amount' => 1099.98,
    'status' => 'Shipped',
    'products' => [
        ['name' => 'Sample Laptop 1', 'quantity' => 1, 'price' => 999.99],
        ['name' => 'Laptop Bag', 'quantity' => 1, 'price' => 99.99]
    ]
];
?>

<h2>Order Details</h2>

<div class="order-details">
    <h3>Order #<?php echo $order['id']; ?></h3>
    <p><strong>Customer:</strong> <?php echo $order['customer_name']; ?></p>
    <p><strong>Order Date:</strong> <?php echo $order['order_date']; ?></p>
    <p><strong>Status:</strong> <?php echo $order['status']; ?></p>

    <h4>Products in this Order</h4>
    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order['products'] as $product): ?>
                <tr>
                    <td><?php echo $product['name']; ?></td>
                    <td><?php echo $product['quantity']; ?></td>
                    <td>$<?php echo number_format($product['price'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">Total</th>
                <th>$<?php echo number_format($order['total_amount'], 2); ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
