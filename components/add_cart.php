<?php 
//add products to cart
if (isset($_POST['add_to_cart'])) {
        if (!empty($user_id)) {
            $id = unique_id();
            $product_id = filter_var($_POST['product_id'] ?? '', FILTER_SANITIZE_STRING);
            $qty = filter_var($_POST['qty'] ?? '1', FILTER_VALIDATE_INT, [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 99,
                ],
            ]);

            if ($qty === false) {
                $warning_msg[] = 'Invalid quantity.';
            } else {
                $verify_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ? AND product_id = ?");
                $verify_cart->execute([$user_id, $product_id]);

                $cart_items_count = count_rows($conn, "SELECT COUNT(*) FROM `cart` WHERE user_id = ?", [$user_id]);

                if ($verify_cart->rowCount() > 0) {
                    $warning_msg[] = 'already added to cart!';
                } elseif ($cart_items_count >= 20) {
                    $warning_msg[] = 'maximum number of items allowed in cart!';
                } else {
                    $select_price = $conn->prepare("SELECT * FROM `products` WHERE id = ? LIMIT 1");
                    $select_price->execute([$product_id]);
                    $fetch_price = $select_price->fetch(PDO::FETCH_ASSOC);

                    if (!$fetch_price) {
                        $warning_msg[] = 'Product not found.';
                    } else {
                        $insert_cart = $conn->prepare("INSERT INTO `cart`(id, user_id, product_id, price, quantity) VALUES(?,?,?,?,?)");
                        $insert_cart->execute([$id, $user_id, $product_id, $fetch_price['price'], $qty]);
                        $success_msg[] = 'added to cart!';
                    }
                }
            }
        } else {
            $warning_msg[] = 'please login first!';
        }
}
?>