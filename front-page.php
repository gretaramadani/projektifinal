<?php

get_header();
?>

<div class="hero-slider">
    <div class="slider-container">
        <div class="slide active">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/images/slide-1.jpg' ); ?>" alt="<?php _e( 'Welcome to Our Book Store', 'bookstore' ); ?>" class="slide-image">
            <div class="slide-content">
                <h2><?php _e( 'Welcome to Our Book Store', 'bookstore' ); ?></h2>
                <p><?php _e( 'Discover thousands of books across all genres', 'bookstore' ); ?></p>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'book' ) ); ?>" class="btn btn-primary" style="display: inline-block; margin-top: 20px;">
                    <?php _e( 'Shop Now', 'bookstore' ); ?>
                </a>
            </div>
        </div>
        <div class="slide">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/images/slide-2.jpg' ); ?>" alt="<?php _e( 'New Releases', 'bookstore' ); ?>" class="slide-image">
            <div class="slide-content">
                <h2><?php _e( 'New Releases', 'bookstore' ); ?></h2>
                <p><?php _e( 'Check out our latest collection of bestsellers', 'bookstore' ); ?></p>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'book' ) ); ?>" class="btn btn-primary" style="display: inline-block; margin-top: 20px;">
                    <?php _e( 'Explore', 'bookstore' ); ?>
                </a>
            </div>
        </div>
        <div class="slide">
            <img src="<?php echo esc_url( get_template_directory_uri() . '/images/slide-3.jpg' ); ?>" alt="<?php _e( 'Special Offers', 'bookstore' ); ?>" class="slide-image">
            <div class="slide-content">
                <h2><?php _e( 'Special Offers', 'bookstore' ); ?></h2>
                <p><?php _e( 'Get up to 50% off on selected titles', 'bookstore' ); ?></p>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'book' ) ); ?>" class="btn btn-primary" style="display: inline-block; margin-top: 20px;">
                    <?php _e( 'Shop Sales', 'bookstore' ); ?>
                </a>
            </div>
        </div>
    </div>
    
    <button class="slider-arrow prev" id="slider-prev">&lt;</button>
    <button class="slider-arrow next" id="slider-next">&gt;</button>
    
    <div class="slider-controls" id="slider-controls"></div>
</div>

<div class="container">
    <h2 class="page-title"><?php _e( 'Featured Books', 'bookstore' ); ?></h2>
    
    <div class="books-grid">
        <?php
        $args = array(
            'post_type'      => 'book',
            'posts_per_page' => 8,
            'orderby'        => 'date',
            'order'          => 'DESC',
        );
        
        $query = new WP_Query( $args );
        
        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                get_template_part( 'template-parts/book-card' );
            }
            wp_reset_postdata();
        }
        ?>
    </div>

    <div style="text-align: center; margin: 40px 0;">
        <a href="<?php echo esc_url( get_post_type_archive_link( 'book' ) ); ?>" class="btn btn-primary">
            <?php _e( 'View All Books', 'bookstore' ); ?>
        </a>
    </div>
</div>

<?php get_footer();
