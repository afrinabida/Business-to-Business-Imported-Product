<?php
require_once("../../controllers/productController.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link rel="stylesheet" href="../../CSS/index.css">
</head>
<body>

<h3 class="Product_title">Products</h3>

<div class="home_products">
<?php foreach ($products as $product) { ?>
    
    <div class="product_list">
        <img class="iteams" src="../../Resources/<?php echo $product['image']; ?>" alt="">
        <h4><?php echo $product['product_name']; ?></h4>
        <p><?php echo $product['product_Description']; ?></p>
        <p>Price: $<?php echo $product['Price']; ?></p>
         <a href="payment.php">Buy Now</a>
        <a href="../../controllers/addToCart.php?id=<?php echo $product['product_id']; ?>">Add to Cart</a>
 

 
      
    </div>

<?php } ?>
</div>

</body>
</html>
