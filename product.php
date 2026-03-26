<?php
@include 'config.php';

// Fetch all products
$select = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");

if(isset($_POST['place_order'])){
    $order_name     = $_POST['order_name'];
    $order_quantity = (int)$_POST['order_quantity'];
    $order_price    = (float)$_POST['order_price'];
    $order_total    = $order_price * $order_quantity;
    $order_fullname = $_POST['order_fullname'];
    $order_address  = $_POST['order_address'];
    $order_contact  = $_POST['order_contact'];
    $product_id     = (int)$_POST['product_id'];
    $order_size     = $_POST['order_size'];

    // Fetch current stock
    $res = mysqli_query($conn, "SELECT product_stock FROM products WHERE product_id = $product_id");
    $row = mysqli_fetch_assoc($res);
    $current_stock = (int)$row['product_stock'];

    if($order_quantity > $current_stock){
        echo "<script>alert('Sorry, only $current_stock item(s) left in stock.'); window.history.back();</script>";
        exit;
    }

    // Insert order
    $insert_order = "INSERT INTO orders 
        (order_name, order_quantity, order_price, order_total, order_fullname, order_address, order_contact, order_size)
        VALUES ('$order_name', $order_quantity, $order_price, $order_total, '$order_fullname', '$order_address', '$order_contact', '$order_size')";

    mysqli_query($conn, $insert_order);

    // Reduce stock
    $new_stock = $current_stock - $order_quantity;
    mysqli_query($conn, "UPDATE products SET product_stock = $new_stock WHERE product_id = $product_id");

    echo "<script>alert('Order placed successfully!'); window.location='product.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="home.html"><img src="boxer.png" class="bench" alt="Logo"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="home.html">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="product.php">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.html">Contact Us</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main>
  <!-- Products Grid -->
  <div class="container mt-5">
    <div class="row g-4 justify-content-center">
      <?php if(mysqli_num_rows($select) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($select)): ?>
          <div class="col">
            <div class="card product-card h-100">
              <img src="uploaded_img/<?php echo $row['product_image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
              <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($row['product_name']); ?></h5>
                <p class="card-text">Price: PHP <?php echo number_format($row['product_price'], 2); ?></p>
                <p class="card-text">Stock: <?php echo $row['product_stock']; ?></p>
                <p class="card-text">Size: <?php echo htmlspecialchars($row['product_size']); ?></p>
                
                <!-- Buy Now Button -->
                <button class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#buyNowModal<?php echo $row['product_id']; ?>" <?php echo ($row['product_stock']==0)?'disabled':''; ?>>Checkout</button>
              </div>
            </div>
          </div>

          <!-- Buy Now Modal -->
          <div class="modal fade" id="buyNowModal<?php echo $row['product_id']; ?>" tabindex="-1" aria-labelledby="buyNowLabel<?php echo $row['product_id']; ?>" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <form method="post">
                          <div class="modal-header">
                              <h5 class="modal-title" id="buyNowLabel<?php echo $row['product_id']; ?>">Buy <?php echo htmlspecialchars($row['product_name']); ?></h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                              <input type="hidden" name="order_name" value="<?php echo htmlspecialchars($row['product_name']); ?>">
                              <input type="hidden" name="order_price" value="<?php echo $row['product_price']; ?>">
                              <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                              <input type="hidden" name="order_size" value="<?php echo htmlspecialchars($row['product_size']); ?>">

                              <div class="mb-3">
                                  <label for="quantity<?php echo $row['product_id']; ?>" class="form-label">Quantity</label>
                                  <input type="number" class="form-control quantity" id="quantity<?php echo $row['product_id']; ?>" 
                                         name="order_quantity" value="1" min="1" max="<?php echo $row['product_stock']; ?>" data-price="<?php echo $row['product_price']; ?>">
                                  <small class="text-muted">Max: <?php echo $row['product_stock']; ?></small>
                              </div>

                              <div class="mb-3">
                                  <label class="form-label">Full Name</label>
                                  <input type="text" class="form-control" name="order_fullname" required>
                              </div>
                              <div class="mb-3">
                                  <label class="form-label">Address</label>
                                  <textarea class="form-control" name="order_address" required></textarea>
                              </div>
                              <div class="mb-3">
                                  <label class="form-label">Contact</label>
                                  <input type="number" class="form-control" name="order_contact" required>
                              </div>

                              <!-- Show size -->
                              <p>Size: <strong><?php echo htmlspecialchars($row['product_size']); ?></strong></p>
                              <p>Total: PHP <span id="total<?php echo $row['product_id']; ?>"><?php echo number_format($row['product_price'],2); ?></span></p>
                          </div>
                          <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                              <button type="submit" name="place_order" class="btn btn-success" <?php echo ($row['product_stock']==0)?'disabled':''; ?>>Place Order</button>
                          </div>
                      </form>
                  </div>
              </div>
          </div>

        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12">
          <p class="text-center">No products available.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
  </main>

  <!-- Footer -->
  <footer class="bg-body-tertiary mt-5">
    <div class="text-center bg-secondary py-2">
      <small>© 2026 Your Company Name. All Rights Reserved.</small>
    </div>
  </footer>

  <script src="js/bootstrap.bundle.min.js"></script>

  <script>
  // Update total dynamically
  document.addEventListener('DOMContentLoaded', () => {
      const qtyInputs = document.querySelectorAll('.quantity');

      qtyInputs.forEach(input => {
          input.addEventListener('input', () => {
              const quantity = parseInt(input.value) || 0;
              const maxStock = parseInt(input.max);
              if(quantity > maxStock){
                  input.value = maxStock;
              } else if(quantity < 1){
                  input.value = 1;
              }

              const price = parseFloat(input.getAttribute('data-price'));
              const totalSpan = document.getElementById('total' + input.id.replace('quantity',''));
              totalSpan.textContent = (input.value * price).toFixed(2);
          });
      });
  });
  </script>

</body>
</html>
