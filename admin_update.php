<?php
@include 'config.php';

if(!isset($_GET['edit'])){
   header('location:admin.php');
   exit;
}

$id = (int) $_GET['edit'];

if(isset($_POST['update_product'])){

   $product_name  = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_image = $_FILES['product_image']['name'];
   $tmp_name      = $_FILES['product_image']['tmp_name'];
   $folder        = 'uploaded_img/'.$product_image;

   if(empty($product_name) || empty($product_price)){
      $message[] = 'please fill out all fields';
   } else {

      if(!empty($product_image)){
         move_uploaded_file($tmp_name, $folder);
         $update = "UPDATE products SET
                    product_name='$product_name',
                    product_price='$product_price',
                    product_image='$product_image'
                    WHERE product_id='$id'";
      } else {
         $update = "UPDATE products SET
                    product_name='$product_name',
                    product_price='$product_price'
                    WHERE product_id='$id'";
      }

      mysqli_query($conn, $update);
      header('location:admin.php');
      exit;
   }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <!-- Bootstrap CSS -->
   <link href="css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="styleadmin.css">
   <title>Update Product</title>
</head>
<body>

<?php
if(isset($message)){
   foreach($message as $message){
      echo '<div class="alert alert-warning text-center" role="alert">'.$message.'</div>';
   }
}
?>

<div class="container my-5">

   <?php
   $select = mysqli_query($conn, "SELECT * FROM products WHERE product_id = '$id'");

   if(mysqli_num_rows($select) == 0){
      echo "<h3 class='text-center'>Product not found</h3>";
      exit;
   }

   $row = mysqli_fetch_assoc($select);
   ?>

   <div class="mx-auto" style="max-width:600px;">
    <div class="card shadow-sm p-4">
        <h3 class="card-title mb-4 fw-bold text-center">Update Product</h3>
        <form action="" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label fw-bold fs-4">Product Name</label>
                <input type="text" class="form-control form-control-lg"
                       name="product_name" value="<?php echo $row['product_name']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold fs-4">Product Price (PHP)</label>
                <input type="number" min="0" class="form-control form-control-lg"
                       name="product_price" value="<?php echo $row['product_price']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold fs-4">Product Image</label>
                <input type="file" class="form-control form-control-lg"
                       name="product_image" accept="image/png, image/jpeg, image/jpg">
                <small class="text-muted fs-5">Leave empty if you don’t want to change the image</small>
            </div>

            <button type="submit" name="update_product" class="btn btn-primary btn-lg w-100 mb-3">
                Update Product
            </button>

            <a href="admin.php" class="btn btn-secondary btn-lg w-100">Go Back</a>
        </form>
    </div>
</div>


<!-- Bootstrap JS (optional) -->
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
