<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | B2B System</title>
    <link rel="stylesheet" href="../../CSS/business_user.css">
    <link rel="stylesheet" href="../../CSS/myorder.css">
</head>
<body>
 
    <nav>
        <a href="home.php" class="logo">B2B System</a>
        <div class="nav-links">
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>
 
    <div class="dashboard-container">

    <div class="product_item_list">
    <h2>My Orders</h2>
    <div class="product_item_list">
    <table>
        <tr>
            <th>Order ID</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Payment</th>
        </tr>

        <tbody id="orderTableBody">
        <?php
        session_start();
        if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
            $i = 1;
        foreach ($_SESSION['cart'] as $item) {
            echo "<tr>
         <td>$i</td>
        <td>{$item['product_name']}</td>
        <td>1</td>
        <td>{$item['Price']}</td>
        <td>Pending</td>
        <td>
        <a href='payment.php?id={$item['product_id']}' class='pay-btn'>Pay Now</a>
        </td>
        </tr>";
            $i++;
            }
        } else {
            echo "<tr><td colspan='6'>No orders yet</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

</div>

    </div>
       
    <aside class="sidebar">
        <ul class="sidebar-menu">
            <li><a href="home.php" class="active">Dashboard</a></li>
            <li><a href="product.php">Browse Products</a></li>
            <li><a href="#">Track Orders</a></li>
            <li><a href="payment.php">Payments</a></li>
            <li><a href="#">Profile</a></li>
        </ul> 
    </aside>
 
    <main class="main-content">

    <div class="content-card">
        <h2>Quick Actions</h2>
        <div class="quick-actions">
            <a href="product.php">Browse Products</a>
            <a href="#">Place Order</a>
            <a href="#">Track Orders</a>
            <a href="#">View Payments</a>
        </div>
        </div>
    </main>
 
    </div>
 
    <footer>
        <p>&copy; 2026 B2B Imported Product Website. All Rights Reserved.</p>
    </footer>
 
</body>
</html>
