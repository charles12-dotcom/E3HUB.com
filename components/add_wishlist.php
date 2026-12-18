<?php
// add products to wishlist
if (isset($_POST['add_to_wishlist'])) {
    if (!empty($user_id)) {
        $product_id = filter_var($_POST['product_id'] ?? '', FILTER_SANITIZE_STRING);

        $verify_wishlist = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ? AND product_id = ?");
        $verify_wishlist->execute([$user_id, $product_id]);

        if ($verify_wishlist->rowCount() > 0) {
            $warning_msg[] = 'already added to wishlist!';
        } else {
            $id = unique_id();
            $insert_wishlist = $conn->prepare("INSERT INTO `wishlist`(id, user_id, product_id) VALUES(?,?,?)");
            $insert_wishlist->execute([$id, $user_id, $product_id]);
            $success_msg[] = 'added to wishlist!';
        }
    } else {
        $warning_msg[] = 'please login first!';
    }
}
?>