<?php

include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header("location: login.php");
    exit();
}
// Add product to database
if (isset($_POST['publish'])) {
    $id = unique_id();
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $stock = filter_var($_POST['stock'], FILTER_SANITIZE_STRING);
    $status = 'active';

    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_files/' .$image;

    $select_image = $conn->prepare("SELECT * FROM products WHERE image = ? AND seller_id = ?");
    $select_image->execute([$image, $seller_id]);

    if (!empty($image)) {
        if ($select_image->rowCount() > 0) {
            $warning_msg[] = 'image name repeated';
        } elseif ($image_size > 2000000) {
            $warning_msg[] = 'image size is too large';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
        }
    } else {
        $image = '';
    }
    if ($select_image->rowCount() > 0 && $image != '') {
        $warning_msg[] = 'please rename your image';
    } else {
        $insert_product = $conn->prepare("INSERT INTO products (id, seller_id, name, price, image, stock, product_detail, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insert_product->execute([$id, $seller_id, $name, $price, $image, $stock, $description, $status]);
        $success_msg[] = 'product inserted successfully';
    }

}

//Add product to database as draft
if (isset($_POST['draft'])) {
    $id = unique_id();
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
    $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
    $stock = filter_var($_POST['stock'], FILTER_SANITIZE_STRING);
    $status = 'deactive';

    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_files/' .$image;

    $select_image = $conn->prepare("SELECT * FROM products WHERE image = ? AND seller_id = ?");
    $select_image->execute([$image, $seller_id]);

    if (!empty($image)) {
        if ($select_image->rowCount() > 0) {
            $warning_msg[] = 'image name repeated';
        } elseif ($image_size > 2000000) {
            $warning_msg[] = 'image size is too large';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
        }
    } else {
        $image = '';
    }
    if ($select_image->rowCount() > 0 && $image != '') {
        $warning_msg[] = 'please rename your image';
    } else {
        $insert_product = $conn->prepare("INSERT INTO products (id, seller_id, name, price, image, stock, product_detail, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insert_product->execute([$id, $seller_id, $name, $price, $image, $stock, $description, $status]);
        $success_msg[] = 'product saved as draft successfully';
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Admin Dashboard</title>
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
                <h1>Add Product</h1>
                <img src="../image/divider-swirls.png" alt="separator">
            </div>
            <div class="form-container">
                <form action="" method="post" enctype="multipart/form-data" class="register">
                    <div class="input-field">
                        <p>product name<span>*</span></p>
                        <input type="text" name="name" id="" maxlength="100" placeholder="add product name" required class="box">
                    </div>
                     <div class="input-field">
                        <p>product price<span>*</span></p>
                        <input type="number" name="price" id="" maxlength="100" placeholder="add product price" required class="box">
                    </div>
                     <div class="input-field">
                        <p>product detail<span>*</span></p>
                        <textarea name="description" required maxlength="1000" placeholder="add product detail" id="" class="box"></textarea>
                       
                    </div>
                     <div class="input-field">
                        <p>product stock<span>*</span></p>
                        <input type="number" name="stock" id="" maxlength="10" min="0" max="9999999999" placeholder="add product stock" required class="box">
                    </div>
                     <div class="input-field">
                        <p>product image<span>*</span></p>
                        <input type="file" name="image" id="" accept="image/*" required class="box">
                    </div>
                    <div class="flex-btn">
                        <input type="submit" name="publish" value="add product" class="btn">
                        <input type="submit" name="draft" value="save as draft" class="btn">
                    </div>
                </form>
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