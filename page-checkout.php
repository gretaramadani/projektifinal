<?php

get_header();
?>

<div class="container">
    <h1 class="page-title"><?php _e( 'Checkout', 'bookstore' ); ?></h1>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <div class="checkout-form">
            <h2><?php _e( 'Billing Information', 'bookstore' ); ?></h2>

            <form id="checkoutForm" method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="fname"><?php _e( 'First Name', 'bookstore' ); ?> *</label>
                        <input type="text" id="fname" name="fname" required>
                    </div>
                    <div class="form-group">
                        <label for="lname"><?php _e( 'Last Name', 'bookstore' ); ?> *</label>
                        <input type="text" id="lname" name="lname" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email"><?php _e( 'Email', 'bookstore' ); ?> *</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="phone"><?php _e( 'Phone', 'bookstore' ); ?> *</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>

                <div class="form-group">
                    <label for="address"><?php _e( 'Address', 'bookstore' ); ?> *</label>
                    <input type="text" id="address" name="address" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city"><?php _e( 'City', 'bookstore' ); ?> *</label>
                        <input type="text" id="city" name="city" required>
                    </div>
                    <div class="form-group">
                        <label for="state"><?php _e( 'State', 'bookstore' ); ?> *</label>
                        <input type="text" id="state" name="state" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="zipcode"><?php _e( 'ZIP Code', 'bookstore' ); ?> *</label>
                        <input type="text" id="zipcode" name="zipcode" required>
                    </div>
                    <div class="form-group">
                        <label for="country"><?php _e( 'Country', 'bookstore' ); ?> *</label>
                        <input type="text" id="country" name="country" required>
                    </div>
                </div>

                <h2 style="margin-top: 30px;"><?php _e( 'Payment Information', 'bookstore' ); ?></h2>

                <div class="form-group">
                    <label for="card_name"><?php _e( 'Name on Card', 'bookstore' ); ?> *</label>
                    <input type="text" id="card_name" name="card_name" required>
                </div>

                <div class="form-group">
                    <label for="card_number"><?php _e( 'Card Number', 'bookstore' ); ?> *</label>
                    <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="expiry"><?php _e( 'Expiry Date', 'bookstore' ); ?> *</label>
                        <input type="text" id="expiry" name="expiry" placeholder="MM/YY" maxlength="5" required>
                    </div>
                    <div class="form-group">
                        <label for="cvv"><?php _e( 'CVV', 'bookstore' ); ?> *</label>
                        <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="3" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="agree_terms" required>
                        <?php _e( 'I agree to the terms and conditions', 'bookstore' ); ?>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 16px;">
                    <?php _e( 'Complete Purchase', 'bookstore' ); ?>
                </button>
            </form>
        </div>

        <div class="checkout-form">
            <h2><?php _e( 'Order Summary', 'bookstore' ); ?></h2>

            <?php
            if ( ! isset( $_SESSION ) ) {
                session_start();
            }
            
            $cart = isset( $_SESSION['bookstore_cart'] ) ? $_SESSION['bookstore_cart'] : array();
            $total = 0;
            
            if ( ! empty( $cart ) ) {
                ?>
                <div style="border-bottom: 1px solid #ddd; padding-bottom: 15px; margin-bottom: 15px;">
                    <?php
                    foreach ( $cart as $post_id => $quantity ) {
                        $post = get_post( $post_id );
                        $price = floatval( get_post_meta( $post_id, '_book_price', true ) );
                        $item_total = $price * $quantity;
                        $total += $item_total;
                        ?>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <div>
                                <strong><?php echo esc_html( $post->post_title ); ?></strong>
                                <div style="font-size: 12px; color: #999;">x<?php echo esc_html( $quantity ); ?></div>
                            </div>
                            <span>$<?php echo number_format( $item_total, 2 ); ?></span>
                        </div>
                        <?php
                    }
                    ?>
                </div>

                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span><?php _e( 'Subtotal', 'bookstore' ); ?></span>
                        <span>$<?php echo number_format( $total, 2 ); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span><?php _e( 'Shipping', 'bookstore' ); ?></span>
                        <span>$<?php echo number_format( 10, 2 ); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span><?php _e( 'Tax', 'bookstore' ); ?></span>
                        <span>$<?php echo number_format( ( $total * 0.08 ), 2 ); ?></span>
                    </div>
                </div>

                <div style="background-color: #f5f5f5; padding: 15px; border-radius: 4px;">
                    <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold; color: #d4941e;">
                        <span><?php _e( 'Total Due', 'bookstore' ); ?></span>
                        <span>$<?php echo number_format( ( $total + 10 + ( $total * 0.08 ) ), 2 ); ?></span>
                    </div>
                </div>

                <p style="margin-top: 15px; font-size: 12px; color: #999;">
                    <?php _e( 'Note: This is a demo checkout form. Credit card data will not actually be processed.', 'bookstore' ); ?>
                </p>
                <?php
            } else {
                ?>
                <p><?php _e( 'Your cart is empty.', 'bookstore' ); ?></p>
                <?php
            }
            ?>
        </div>
    </div>
</div>

<?php get_footer();
