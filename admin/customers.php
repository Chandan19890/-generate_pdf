<?php
require_once 'includes/header.php';
require_once 'includes/db_connect.php';
?>

<h2>Manage Customers</h2>

<div class="table-container">
    <h3>All Customers</h3>
    <table>
        <thead>
            <tr>
                <th>Customer ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Registration Date</th>
            </tr>
        </thead>
        <tbody>
            <!-- In a real application, you would fetch customers from the database and loop through them here. -->
            <tr>
                <td>1</td>
                <td>John Doe</td>
                <td>john.doe@example.com</td>
                <td>2023-01-15</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Jane Smith</td>
                <td>jane.smith@example.com</td>
                <td>2023-02-20</td>
            </tr>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
