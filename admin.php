<?php
@include 'config.php';

if(isset($_POST['add_product'])){

   $product_name  = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_stock = $_POST['product_stock'];
   $product_size  = $_POST['product_size'];
   $product_image = $_FILES['product_image']['name'];
   $tmp_name      = $_FILES['product_image']['tmp_name'];
   $folder        = 'uploaded_img/'.$product_image;

   if(empty($product_name) || empty($product_price) || empty($product_stock) || empty($product_size) || empty($product_image)){
      $message[] = 'Please fill out all fields';
   } else {
      $insert = "INSERT INTO products (product_name, product_price, product_stock, product_size, product_image)
                 VALUES ('$product_name','$product_price','$product_stock','$product_size','$product_image')";
      mysqli_query($conn, $insert);
      move_uploaded_file($tmp_name, $folder);
      header('location:admin.php');
      exit;
   }
}

// Delete product
if(isset($_GET['delete'])){
   $id = (int) $_GET['delete'];
   mysqli_query($conn, "DELETE FROM products WHERE product_id = $id");
   header('location:admin.php');
   exit;
}

// Update product (from modal)
if(isset($_POST['update_product'])){
    $id = (int) $_POST['product_id'];
    $name = $_POST['product_name'];
    $price = (float) $_POST['product_price'];
    $stock = $_POST['product_stock'];
    $size  = $_POST['product_size'];

    $image = $_FILES['product_image']['name'];
    $tmp_name = $_FILES['product_image']['tmp_name'];

    if(!empty($image)){
        $folder = 'uploaded_img/'.$image;
        move_uploaded_file($tmp_name, $folder);
        mysqli_query($conn, "UPDATE products SET product_name='$name', product_price='$price', product_stock='$stock', product_size='$size', product_image='$image' WHERE product_id=$id");
    } else {
        mysqli_query($conn, "UPDATE products SET product_name='$name', product_price='$price', product_stock='$stock', product_size='$size' WHERE product_id=$id");
    }

    header('location:admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Admin | Products</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <!-- Bootstrap -->
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <link rel="stylesheet" href="styleadmin.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
   <div class="container-fluid">
      <a class="navbar-brand" href="home.html"><img src="boxer.png" class="bench" alt="Logo" width="60px" height="60px"></a>
      <a class="navbar-brand" href="home.html">Admin Panel</a>
      <div class="collapse navbar-collapse">
         <ul class="navbar-nav">
            <li class="nav-item">
               <a class="nav-link active" href="admin.php">Manage Products</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="product.php">View Products</a>
            </li>
         </ul>
      </div>
   </div>
</nav>

<main>
<div class="container mt-5">

   <!-- Messages -->
   <?php if(isset($message)): ?>
      <?php foreach($message as $msg): ?>
         <div class="alert alert-warning"><?= $msg ?></div>
      <?php endforeach; ?>
   <?php endif; ?>

   <div class="row g-4">

      <!-- Add Product Card -->
      <div class="col-md-4">
         <div class="card shadow-sm">
            <div class="card-body">
               <h5 class="card-title mb-3">Add New Product</h5>
               <form action="<?= $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
                  <div class="mb-3">
                     <label class="form-label">Product Name</label>
                     <input type="text" name="product_name" class="form-control" required>
                  </div>

                  <div class="mb-3">
                     <label class="form-label">Product Price (PHP)</label>
                     <input type="number" name="product_price" class="form-control" required>
                  </div>

                  <div class="mb-3">
                     <label class="form-label">Product Stock</label>
                     <input type="number" name="product_stock" class="form-control" required>
                  </div>

                  <div class="mb-3">
                     <label class="form-label">Product Size</label>
                     <input type="text" name="product_size" class="form-control" required>
                  </div>

                  <div class="mb-3">
                     <label class="form-label">Product Image</label>
                     <input type="file" name="product_image" class="form-control"
                            accept="image/png, image/jpeg, image/jpg" required>
                  </div>

                  <button type="submit" name="add_product" class="btn btn-success w-100">
                     Add Product
                  </button>
               </form>
            </div>
         </div>
      </div>

      <!-- Product Table -->
      <div class="col-md-8">
         <div class="card shadow-sm">
            <div class="card-body">
               <h5 class="card-title mb-3">Product List</h5>

               <div class="table-responsive">
                  <table class="table table-striped align-middle">
                     <thead class="table-dark">
                        <tr>
                           <th>Image</th>
                           <th>Name</th>
                           <th>Price</th>
                           <th>Stock</th>
                           <th>Size</th>
                           <th>Actions</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php
                        $select = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");
                        while($row = mysqli_fetch_assoc($select)):
                        ?>
                        <tr>
                           <td>
                              <img src="uploaded_img/<?= $row['product_image']; ?>" width="80" class="rounded">
                           </td>
                           <td><?= htmlspecialchars($row['product_name']); ?></td>
                           <td>PHP <?= number_format($row['product_price'], 2); ?></td>
                           <td><?= $row['product_stock']; ?></td>
                           <td><?= htmlspecialchars($row['product_size']); ?></td>
                           <td>
                              <a href="#"
                                 class="btn btn-sm btn-primary editBtn"
                                 data-id="<?= $row['product_id']; ?>"
                                 data-name="<?= htmlspecialchars($row['product_name']); ?>"
                                 data-price="<?= $row['product_price']; ?>"
                                 data-stock="<?= $row['product_stock']; ?>"
                                 data-size="<?= htmlspecialchars($row['product_size']); ?>"
                                 data-image="<?= $row['product_image']; ?>">
                                 Edit
                              </a>
                              <a href="admin.php?delete=<?= $row['product_id']; ?>"
                                 class="btn btn-sm btn-danger"
                                 onclick="return confirm('Delete this product?')">
                                 Delete
                              </a>
                           </td>
                        </tr>
                        <?php endwhile; ?>
                     </tbody>
                  </table>
               </div>

            </div>
         </div>
      </div>

   </div>
</div>
</main>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editProductForm" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="product_id" id="edit_product_id">

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="product_name" id="edit_product_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Price</label>
                <input type="number" name="product_price" id="edit_product_price" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Stock</label>
                <input type="number" name="product_stock" id="edit_product_stock" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Size</label>
                <input type="text" name="product_size" id="edit_product_size" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Product Image</label>
                <input type="file" name="product_image" id="edit_product_image" class="form-control"
                       accept="image/png, image/jpeg, image/jpg">
                <small class="text-muted">Leave blank to keep current image</small>
            </div>
            <div class="mb-3">
                <img id="current_product_image" src="" width="100" class="rounded">
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update_product" class="btn btn-primary">Save Changes</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<footer>
<div class="text-center bg-secondary py-2">
      <small>© 2026 Your Company Name. All Rights Reserved.</small>
    </div>
</footer>

<script src="js/bootstrap.min.js"></script>
<script>
document.querySelectorAll('.editBtn').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.dataset.id;
        const name = this.dataset.name;
        const price = this.dataset.price;
        const stock = this.dataset.stock;
        const size  = this.dataset.size;
        const image = this.dataset.image;

        document.getElementById('edit_product_id').value = id;
        document.getElementById('edit_product_name').value = name;
        document.getElementById('edit_product_price').value = price;
        document.getElementById('edit_product_stock').value = stock;
        document.getElementById('edit_product_size').value = size;
        document.getElementById('current_product_image').src = 'uploaded_img/' + image;

        const modal = new bootstrap.Modal(document.getElementById('editProductModal'));
        modal.show();
    });
});
</script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
