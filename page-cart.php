<?php

get_header();
?>

<div class="container">
    <h1 class="page-title"><?php _e( 'Shopping Cart', 'bookstore' ); ?></h1>

    <div class="cart-section">
        <?php
        if ( ! isset( $_SESSION ) ) {
            session_start();
        }
        
        $cart = isset( $_SESSION['bookstore_cart'] ) ? $_SESSION['bookstore_cart'] : array();
        
        if ( ! empty( $cart ) ) {
            ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th><?php _e( 'Product', 'bookstore' ); ?></th>
                        <th><?php _e( 'Price', 'bookstore' ); ?></th>
                        <th><?php _e( 'Quantity', 'bookstore' ); ?></th>
                        <th><?php _e( 'Total', 'bookstore' ); ?></th>
                        <th><?php _e( 'Action', 'bookstore' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    
                    foreach ( $cart as $post_id => $quantity ) {
                        $post = get_post( $post_id );
                        $price = floatval( get_post_meta( $post_id, '_book_price', true ) );
                        $item_total = $price * $quantity;
                        $total += $item_total;
                        ?>
                        <tr>
                            <td>
                                <div style="display: flex; gap: 15px; align-items: center;">
                                    <?php
                                    if ( has_post_thumbnail( $post_id ) ) {
                                        echo get_the_post_thumbnail( $post_id, array( 50, 50 ) );
                                    }
                                    ?>
                                    <div>
                                        <strong><?php echo esc_html( $post->post_title ); ?></strong>
                                    </div>
                                </div>
                            </td>
                            <td>$<?php echo number_format( $price, 2 ); ?></td>
                            <td>
                                <input type="number" class="update-quantity" min="1" value="<?php echo esc_attr( $quantity ); ?>" data-post-id="<?php echo esc_attr( $post_id ); ?>" style="width: 60px; padding: 5px;">
                            </td>
                            <td>$<?php echo number_format( $item_total, 2 ); ?></td>
                            <td>
                                <button class="btn btn-secondary" onclick="removeFromCart(<?php echo esc_attr( $post_id ); ?>);" style="padding: 5px 10px; font-size: 12px;">
                                    <?php _e( 'Remove', 'bookstore' ); ?>
                                </button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>

            <div class="cart-summary">
                <div class="summary-row">
                    <span><?php _e( 'Subtotal:', 'bookstore' ); ?></span>
                    <span>$<?php echo number_format( $total, 2 ); ?></span>
                </div>
                <div class="summary-row">
                    <span><?php _e( 'Shipping:', 'bookstore' ); ?></span>
                    <span>$<?php echo number_format( 10, 2 ); ?></span>
                </div>
                <div class="summary-row">
                    <span><?php _e( 'Tax (estimated):', 'bookstore' ); ?></span>
                    <span>$<?php echo number_format( ( $total * 0.08 ), 2 ); ?></span>
                </div>
                <div class="summary-row total">
                    <span><?php _e( 'Total:', 'bookstore' ); ?></span>
                    <span>$<?php echo number_format( ( $total + 10 + ( $total * 0.08 ) ), 2 ); ?></span>
                </div>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 10px; justify-content: flex-end;">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'book' ) ); ?>" class="btn btn-secondary">
                    <?php _e( 'Continue Shopping', 'bookstore' ); ?>
                </a>
                <a href="<?php echo esc_url( home_url( '/checkout' ) ); ?>" class="btn btn-primary">
                    <?php _e( 'Proceed to Checkout', 'bookstore' ); ?>
                </a>
                <button class="btn btn-secondary" onclick="clearCart();">
                    <?php _e( 'Clear Cart', 'bookstore' ); ?>
                </button>
            </div>
            <?php
        } else {
            ?>
            <p style="text-align: center; padding: 40px;">
                <?php _e( 'Your cart is empty.', 'bookstore' ); ?>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'book' ) ); ?>" class="btn btn-primary" style="display: inline-block; margin-top: 20px;">
                    <?php _e( 'Shop Now', 'bookstore' ); ?>
                </a>
            </p>
            <?php
        }
        ?>
    </div>
</div>

<script>
function removeFromCart(postId) {
    console.log('Remove from cart:', postId);
    location.reload();
}

function clearCart() {
    if (confirm('<?php _e( 'Are you sure you want to clear your cart?', 'bookstore' ); ?>')) {
        console.log('Clear cart');
        location.reload();
    }
}
</script>

<?php get_footer();
