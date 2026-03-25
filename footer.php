<?php
    </div>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-widget">
                    <h3><?php _e( 'About Us', 'bookstore' ); ?></h3>
                    <p><?php bloginfo( 'description' ); ?></p>
                </div>

                <div class="footer-widget">
                    <h3><?php _e( 'Categories', 'bookstore' ); ?></h3>
                    <ul>
                        <?php
                        $categories = get_terms( array(
                            'taxonomy'   => 'book_category',
                            'hide_empty' => false,
                            'number'     => 5,
                        ) );
                        
                        foreach ( $categories as $category ) {
                            echo '<li><a href="' . esc_url( get_term_link( $category ) ) . '">' . esc_html( $category->name ) . '</a></li>';
                        }
                        ?>
                    </ul>
                </div>

                <div class="footer-widget">
                    <h3><?php _e( 'Quick Links', 'bookstore' ); ?></h3>
                    <ul>
                        <li><a href="<?php echo esc_url( home_url( '/shop' ) ); ?>"><?php _e( 'Shop', 'bookstore' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/cart' ) ); ?>"><?php _e( 'Cart', 'bookstore' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php _e( 'Contact', 'bookstore' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php _e( 'About', 'bookstore' ); ?></a></li>
                    </ul>
                </div>

                <div class="footer-widget">
                    <h3><?php _e( 'Contact Info', 'bookstore' ); ?></h3>
                    <p>
                        <?php _e( 'Email: info@bookstore.com', 'bookstore' ); ?><br>
                        <?php _e( 'Phone: +1 (555) 123-4567', 'bookstore' ); ?><br>
                        <?php _e( 'Address: 123 Book Street, City, State 12345', 'bookstore' ); ?>
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php _e( 'All rights reserved.', 'bookstore' ); ?></p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
