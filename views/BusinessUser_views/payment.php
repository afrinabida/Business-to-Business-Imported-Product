<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}



$productId = $_SESSION['order_product_id'] ?? '';
$productName = $_SESSION['order_product_name'] ?? 'Product';
$productPrice = $_SESSION['order_product_price'] ?? 0;
$userName = $_SESSION['user_name'] ?? '';
$userEmail = $_SESSION['user_email'] ?? '';
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Payment Form</title>
       <link rel="stylesheet" href="../../CSS/styles.css">
      <link rel="stylesheet" href="../../CSS/payment.css">
    </head>
    <body>
        <div class="container">
            <h2>Payment Form</h2>
            
            <div class="product-info">
                <p><strong>Product:</strong> <?php echo htmlspecialchars($productName); ?></p>
                <p><strong>Product ID:</strong> <?php echo htmlspecialchars($productId); ?></p>
                <p><strong>Price:</strong> $<?php echo htmlspecialchars($productPrice); ?></p>
            </div>

            <form id="paymentForm" method="POST" action="payment.php">
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" id="user_name" name="user_name" value="<?php echo htmlspecialchars($userName); ?>" required><br>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($userEmail); ?>" required><br>
                </div>

                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="1" value="1" required><br>
                </div>

                <div class="form-group">
                    <label>Total Amount</label>
                    <p id="totalAmount">$<?php echo htmlspecialchars($productPrice); ?></p>
                    <input type="hidden" id="product_id" name="product_id" value="<?php echo htmlspecialchars($productId); ?>">
                    <input type="hidden" id="productPrice" name="productPrice" value="<?php echo htmlspecialchars($productPrice); ?>">
                    <input type="hidden" id="amount" name="amount" value="<?php echo htmlspecialchars($productPrice); ?>">
                </div>

                <div class="form-group">
                    <label>Select Bank</label>
                    <select id="bank_name" name="bank_name" required>
                        <option value="">--Select Bank--</option>
                        <option value="Bank A">Bangladsh Bank</option>
                        <option value="Bank B">Bank B</option>
                        <option value="Bank C">Bank C</option>
                    </select><br>
                </div>

                <div class="form-group">
                    <label>Transaction ID</label>
                    <input type="text" id="transaction_id" name="transaction_id" placeholder="Enter your transaction ID" required><br>
                </div>

                <input type="hidden" name="payment_method" value="Online Banking">

                <button type="submit" class="btn-submit">Pay Now</button>
                <p class="error" id="errorMsg"></p>
                <div id="resultMsg"></div>
            </form>
        </div>
        
        <script src="../../js/payment.js"></script>
    </body>
</html>