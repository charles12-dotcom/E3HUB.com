<?php

include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header("location: login.php");
    exit();
}

// Retrieve product id from the form or URL
if(isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
} elseif(isset($_GET['id'])) {
    $product_id = $_GET['id'];
} else {
    $product_id = '';
}

// Edit Product
if (isset($_POST['update'])) {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $stock = filter_var($_POST['stock'], FILTER_SANITIZE_STRING);
    $status =  filter_var($_POST['status'], FILTER_SANITIZE_STRING);


    // Update product details in the database (including status)
    $update_product = $conn->prepare("UPDATE products SET name = ?, price = ?, product_detail = ?, stock = ?, status = ? WHERE id = ? AND seller_id = ?");
    $update_product->execute([$name, $price, $description, $stock, $status, $product_id, $seller_id]);
    $success_msg[] = 'Product updated successfully';

    // Handle image file update (only if a new file was uploaded)
    $old_image = isset($_POST['old_image']) ? $_POST['old_image'] : '';
    if (!empty($_FILES['image']['name'])) {
        $image = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = '../uploaded_files/' . $image;

        $select_image = $conn->prepare("SELECT * FROM products WHERE image = ? AND seller_id = ?");
        $select_image->execute([$image, $seller_id]);

        if ($image_size > 2000000) {
            $warning_msg[] = 'image size exceeds the 2MB limit';
        } elseif ($select_image->rowCount() > 0) {
            $warning_msg[] = 'Please rename the image to avoid conflicts';
        } else {
            if (move_uploaded_file($image_tmp_name, $image_folder)) {
                $update_image = $conn->prepare("UPDATE products SET image = ? WHERE id = ? AND seller_id = ?");
                $update_image->execute([$image, $product_id, $seller_id]);
                if (!empty($old_image) && $old_image != $image && file_exists('../uploaded_files/' . $old_image)) {
                    @unlink('../uploaded_files/' . $old_image);
                }
                $success_msg[] = 'Image updated successfully';
            } else {
                $warning_msg[] = 'Failed to move uploaded image';
            }
        }
    }

}

// Delete image
if (isset($_POST['delete_image'])) {
    $product_id = $_POST['product_id'];
    $product_id = filter_var($product_id, FILTER_SANITIZE_STRING);

    // fetch product details including the image
    $select_img = $conn->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
    $select_img->execute([$product_id, $seller_id]);
    $fetch_image = $select_img->fetch(PDO::FETCH_ASSOC);

    if ($fetch_image && !empty($fetch_image['image'])) {
        $image_path = '../uploaded_files/' . $fetch_image['image'];
        if (file_exists($image_path)) @unlink($image_path);

        $update_image = $conn->prepare("UPDATE products SET image = ? WHERE id = ? AND seller_id = ?");
        $update_image->execute(['', $product_id, $seller_id]);

        $success_msg[] = 'Image deleted successfully';
    }
}


// delete product
if (isset($_POST['delete_product'])){
    $product_id = $_POST['product_id'];
    $product_id = filter_var($product_id, FILTER_SANITIZE_STRING);

    // fetch product to get image
    $select_del = $conn->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
    $select_del->execute([$product_id, $seller_id]);
    $fetch_delete_image = $select_del->fetch(PDO::FETCH_ASSOC);

    if (!empty($fetch_delete_image['image'])) {
        $image_path = '../uploaded_files/' . $fetch_delete_image['image'];
        if (file_exists($image_path)) @unlink($image_path);
    }

    $delete_product = $conn->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
    $delete_product->execute([$product_id, $seller_id]);
    // Success message
    $success_msg[] = 'Product deleted successfully';

    //Redirect to view products page
    header('Location: view_products.php');
    exit();
}
    


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Edit Product</title>
    <link href="../css/admin_style.css" rel="stylesheet" type="text/css">
	  <link href="../fontawesome-free-7.2.0-web/css/all.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/brands.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/solid.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/regular.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/fontawesome.css" rel="stylesheet">

</head>
<body class="add-products">
    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>
        
        <section class="post-editor">
            <div class="heading">
                <h1>Edit Product</h1>
                <img src="../image/divider-swirls.png" alt="separator">
            </div>
            <div class="box-container">
                <?php
                    $product_id = filter_var($product_id, FILTER_SANITIZE_STRING);
                    $select_product = $conn->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
                    $select_product->execute([$product_id, $seller_id]);
                
                    if ($select_product->rowCount() > 0) {
                        while ($fetch_product = $select_product->fetch(PDO::FETCH_ASSOC)) {

                    
                ?>
                <div class="form-container">
                <form action="" method="post" enctype="multipart/form-data" class="register">
                    <input type="hidden" name="old_image" value="<?= $fetch_product['image']; ?>">
                    <input type="hidden" name="product_id" value="<?= $fetch_product['id']; ?>">

                      <div class="input-field">
                        <p>product status<span>*</span></p>
                        <select name="status" class="box" id="box">
                            <option value="<?= $fetch_product['status']; ?>" selected>
                                <?= $fetch_product['status']; ?>
                            </option>
                            <option value="active">active</option>
                            <option value="deactive">deactive</option>
                        </select>
                    </div>

                    <div class="input-field">
                        <p>product name<span>*</span></p>
                        <input type="text" name="name"  value="<?= $fetch_product['name']; ?>" class="box">
                    </div>

                     <div class="input-field">
                        <p>product price<span>*</span></p>
                        <input type="number" name="price"  value="<?= $fetch_product['price']; ?>" class="box">
                    </div>

                     <div class="input-field">
                        <p>product description<span>*</span></p>
                        <textarea name="description" class="box"><?= $fetch_product['product_detail']; ?></textarea>
                       
                    </div>

                     <div class="input-field">
                        <p>product stock<span>*</span></p>
                        <input type="number" name="stock" value="<?= $fetch_product['stock']; ?>" id="" maxlength="10" min="0" max="9999999999" placeholder="add product stock" required class="box">
                    </div>

                     <div class="input-field">
                        <p>product image<span>*</span></p>
                        <input type="file" name="image" id="" accept="image/*" class="box">
                        <?php if($fetch_product['image'] !=''){ ?>
                        <img src="../uploaded_files/<?= $fetch_product['image'];?>" alt="" class="image">
                        <div class="flex-btn">
                            <input type="submit" class="btn btn-danger" name="delete_image" value="Delete Image">
                            <a href="view_products.php" class="btn btn-ghost">Go Back</a>
                        </div>
                      <?php } ?>
                    </div>

                    <div class="flex-btn">
                        <input type="submit" name="update" value="update product" class="btn">
                        <input type="submit" name="delete_product" value="delete product" class="btn">
                    </div>
                </form>
        </div>
                <?php  
                        }
                } else {
                 ?>
                 <div class="empty">
                    <p>no product added yet!</p>
                 </div>
                <?php 
                }
                ?>
            </div>
        </section>
    </div>
     <script src="../fontawesome-free-7.2.0-web/js/all.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/brands.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/solid.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/fontawesome.js"></script>
	  <script src="../fontawesome-free-7.2.0-web/js/regular.js"></script>
    <script src="../js/admin_script.js"></script>
</body>
</html>