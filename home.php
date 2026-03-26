<?php
@include 'config.php';

// Fetch all products for ordering
$select = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");

// Handle order placement
if(isset($_POST['place_order'])){
    $order_name     = $_POST['order_name'];
    $order_quantity = (int)$_POST['order_quantity'];
    $order_price    = (float)$_POST['order_price'];
    $order_total    = $order_price * $order_quantity;
    $order_fullname = $_POST['order_fullname'];
    $order_address  = $_POST['order_address'];
    $order_contact  = $_POST['order_contact'];

    $insert_order = "INSERT INTO orders 
        (order_name, order_quantity, order_price, order_total, order_fullname, order_address, order_contact)
        VALUES ('$order_name', $order_quantity, $order_price, $order_total, '$order_fullname', '$order_address', '$order_contact')";

    mysqli_query($conn, $insert_order);

    echo "<script>alert('Order placed successfully!'); window.location='home.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="home.php"><img src="boxer.png" class="bench" alt="Logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.html">Contact Us</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Carousel -->
<div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active"><img src="boxer.jpeg" class="d-block w-100" alt="..."></div>
    <div class="carousel-item"><img src="redboxer.jpeg" class="d-block w-100" alt="..."></div>
    <div class="carousel-item"><img src="bench.jpeg" class="d-block w-100" alt="..."></div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<!-- Products Grid -->
<div class="container mt-5">
  <div class="row g-3 justify-content-center">
    <?php if(mysqli_num_rows($select) > 0): ?>
      <?php while($row = mysqli_fetch_assoc($select)): ?>
        <div class="col-md-4">
          <div class="card h-100">
            <img src="uploaded_img/<?php echo $row['product_image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['product_name']); ?>">
            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($row['product_name']); ?></h5>
              <p class="card-text">Price: PHP <?php echo number_format($row['product_price'], 2); ?></p>
              <!-- Buy Now button -->
              <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#buyNowModal<?php echo $row['product_id']; ?>">Buy Now</button>
            </div>
            <div class="card-footer">
              <small class="text-body-secondary">Last updated <?php echo date('M d, Y'); ?></small>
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
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="order_name" value="<?php echo htmlspecialchars($row['product_name']); ?>">
                  <input type="hidden" name="order_price" value="<?php echo $row['product_price']; ?>">

                  <div class="mb-3">
                    <label for="quantity<?php echo $row['product_id']; ?>" class="form-label">Quantity</label>
                    <input type="number" class="form-control quantity" id="quantity<?php echo $row['product_id']; ?>" name="order_quantity" value="1" min="1" data-price="<?php echo $row['product_price']; ?>">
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
                    <input type="text" class="form-control" name="order_contact" required>
                  </div>

                  <p>Total: PHP <span id="total<?php echo $row['product_id']; ?>"><?php echo number_format($row['product_price'],2); ?></span></p>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" name="place_order" class="btn btn-success">Place Order</button>
                </div>
              </form>
            </div>
          </div>
        </div>

      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12 text-center">
        <p>No products available.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Footer -->
<footer class="bg-body-tertiary mt-5">
  <div class="container py-4">
    <div class="row">
      <div class="col-md-4">
        <h5>About Us</h5>
        <p class="small">We provide high-quality products with comfort and style in mind.</p>
      </div>
      <div class="col-md-4">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="home.php" class="text-dark text-decoration-none">Home</a></li>
          <li><a href="product.php" class="text-dark text-decoration-none">Products</a></li>
          <li><a href="about.html" class="text-dark text-decoration-none">About Us</a></li>
          <li><a href="contact.html" class="text-dark text-decoration-none">Contact Us</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h5>Contact</h5>
        <p class="small mb-1">Email: info@example.com</p>
        <p class="small mb-0">Phone: +123 456 7890</p>
      </div>
    </div>
  </div>
  <div class="text-center bg-secondary py-2">
    <small>© 2026 Your Company Name. All Rights Reserved.</small>
  </div>
</footer>

<script src="js/bootstrap.bundle.min.js"></script>

<script>
// Update total dynamically in modal
document.addEventListener('DOMContentLoaded', () => {
  const qtyInputs = document.querySelectorAll('.quantity');
  qtyInputs.forEach(input => {
    input.addEventListener('input', () => {
      const quantity = parseInt(input.value) || 0;
      const price = parseFloat(input.getAttribute('data-price'));
      const totalSpan = document.getElementById('total' + input.id.replace('quantity',''));
      totalSpan.textContent = (quantity * price).toFixed(2);
    });
  });
});
</script>

</body>
</html>
