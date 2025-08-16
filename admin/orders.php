<?php
require_once 'includes/header.php';
require_once 'includes/db_connect.php';
?>

<h2>Manage Orders</h2>

<div class="table-container">
    <h3>All Orders</h3>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Order Date</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- In a real application, you would fetch orders from the database and loop through them here. -->
            <tr>
                <td>101</td>
                <td>John Doe</td>
                <td>2023-10-27</td>
                <td>$1099.98</td>
                <td>Shipped</td>
                <td>
                    <a href="view_order.php?id=101" class="btn-edit">View Details</a>
                </td>
            </tr>
            <tr>
                <td>102</td>
                <td>Jane Smith</td>
                <td>2023-10-26</td>
                <td>$1499.00</td>
                <td>Processing</td>
                <td>
                    <a href="view_order.php?id=102" class="btn-edit">View Details</a>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
