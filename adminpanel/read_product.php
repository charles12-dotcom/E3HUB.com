<?php  
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header('Location: login.php');
    exit();
}

$get_id = filter_var($_GET['post_id'], FILTER_SANITIZE_STRING);

//Delete Product
if (isset($_POST['delete'])){
    $p_id = $_POST['product_id'];
    $p_id = filter_var($p_id, FILTER_SANITIZE_STRING);

     $delete_img = $conn->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
    $delete_img->execute([$p_id, $seller_id]);
    $fetch_delete_image = $delete_img->fetch(PDO::FETCH_ASSOC);

    if ($fetch_delete_image['image'] != '') {
        $image_path = '../uploaded_files/' . $fetch_delete_image['image'];
        if (file_exists($image_path)) @unlink($image_path);
    }

    $delete_product = $conn->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
    $delete_product->execute([$p_id, $seller_id]);
    header('Location: view_products.php');
    exit();



}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - Product detail page</title>
    <link href="../css/admin_style.css" rel="stylesheet" type="text/css">
	  <link href="../fontawesome-free-7.2.0-web/css/all.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/brands.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/solid.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/regular.css" rel="stylesheet">
	  <link href="../fontawesome-free-7.2.0-web/css/fontawesome.css" rel="stylesheet">
</head>
<body class="view-products">
    <div class="main-container">
        <?php include '../components/admin_header.php'; ?>

        <section class="read-post">
              <div class="heading">
                <h1>Product Detail</h1>
                <img src="../image/divider-swirls.png" alt="separator">
            </div>

            <div class="box-container">
                <?php 
                $select_product = $conn->prepare("SELECT * FROM products WHERE seller_id = ? AND id = ?");
                $select_product->execute([$seller_id, $get_id]);
                if ($select_product->rowCount() > 0) {
                    while ($fetch_product = $select_product->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                        <form action="" method="post" class="box">
                            <input type="hidden" name="product_id" value="<?= $fetch_product['id']; ?>">
                            
                            <div class="status" style="color: <?php if ($fetch_product['status'] == 'active') {echo 'limegreen'; } else {echo "coral"; } ?>">
                                <?= $fetch_product['status']; ?>

                            </div>

                            <?php if ($fetch_product['image'] != '') { ?>
                                <img src="../uploaded_files/<?= $fetch_product['image']; ?>" class="image">
                            <?php } ?>
                           
                            <div class="price">
                                <?= $fetch_product['price']; ?>
                            </div>

                            <div class="title"><?= $fetch_product['name']; ?></div>

                            <div class="content"><?= $fetch_product['product_detail']; ?></div>

                            <div class="flex-btn">
                          
                                    <a href="edit_product.php?id=<?= $fetch_product['id']; ?>" class="btn">edit</a>
                                    <button type="submit" name="delete" class="btn" onClick="return confirm('delete this product');">
                                        delete
                                    </button>
                                    <a href="view_products.php?post_id=<?= $fetch_product['id']; ?>" class="btn">
                                        go back
                                    </a>
                                
                            </div>
                        </form>
                        <?php
                    }
                } else {
                    echo '<div class="empty">
                    <p>no product added yet <br> <a href="add_product.php" class="btn" style="margin-top: 1.5rem;">add products</a></p>
                    </div>';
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