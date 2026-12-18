<?php  
include '../components/connect.php';

if (isset($_COOKIE['seller_id'])) {
    $seller_id = $_COOKIE['seller_id'];
} else {
    $seller_id = '';
    header('Location: login.php');
    exit();
}

//Delete Product
if (isset($_POST['delete'])){
    $p_id = $_POST['product_id'];
    $p_id = filter_var($p_id, FILTER_SANITIZE_STRING);

    $delete_product = $conn->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
    $delete_product->execute([$p_id, $seller_id]);
    $success_msg[] = 'Product deleted successfully';

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E3HUB - View Products</title>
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

        <section class="show-post">
              <div class="heading">
                <h1>View Products</h1>
                <img src="../image/divider-swirls.png" alt="separator">
            </div>
            <div class="box-container">
                <?php 
                $select_products = $conn->prepare("SELECT * FROM products WHERE seller_id = ?");
                $select_products->execute([$seller_id]);
                if ($select_products->rowCount() > 0) {
                while ($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)) { ?>
                    <form action="" method="post" class="box product-card-admin">
                        <div class="product-card-admin__media">
                            <?php if ($fetch_products['image'] != '') { ?>
                                <img src="../uploaded_files/<?= e($fetch_products['image']); ?>" class="image" alt="<?= e($fetch_products['name']); ?>">
                            <?php } else { ?>
                                <div class="image no-image"><i class="fa-solid fa-image"></i></div>
                            <?php } ?>
                        </div>
                        <div class="product-card-admin__content">
                            <div class="product-card-admin__top">
                                <span class="status status-<?= e($fetch_products['status']); ?>"><?= e($fetch_products['status']); ?></span>
                                <div class="price">$<?= number_format((float) $fetch_products['price'], 2); ?></div>
                            </div>
                            <h3 class="title"><?= e($fetch_products['name']); ?></h3>
                            <div class="flex-btn product-card-admin__actions">
                                <a href="edit_product.php?id=<?= e($fetch_products['id']); ?>" class="btn">edit</a>
                                <button type="submit" name="delete" class="btn" onClick="return confirm('delete this product');">delete</button>
                                <a href="read_product.php?post_id=<?= e($fetch_products['id']); ?>" class="btn">read</a>
                            </div>
                            <input type="hidden" name="product_id" value="<?= e($fetch_products['id']); ?>">
                        </div>
                    </form>
                <?php }
                } else {
                    echo '<div class="empty"><p>No products added yet! <br><a href="add_products.php" class="btn" style="margin-top: 1.5rem;">Add Products</a></p></div>';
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