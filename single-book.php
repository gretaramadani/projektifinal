<?php

get_header();
?>

<div class="container">
    <?php
    if ( have_posts() ) {
        while ( have_posts() ) {
            the_post();
            
            $price = get_post_meta( get_the_ID(), '_book_price', true );
            $original_price = get_post_meta( get_the_ID(), '_book_original_price', true );
            $stock = get_post_meta( get_the_ID(), '_book_stock', true );
            $isbn = get_post_meta( get_the_ID(), '_book_isbn', true );
            $pages = get_post_meta( get_the_ID(), '_book_pages', true );
            $language = get_post_meta( get_the_ID(), '_book_language', true );
            $publisher = get_post_meta( get_the_ID(), '_book_publisher', true );
            $publication_date = get_post_meta( get_the_ID(), '_book_publication_date', true );
            $rating = get_post_meta( get_the_ID(), '_book_rating', true );
            ?>
            
            <nav style="margin-bottom: 20px;">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'book' ) ); ?>" class="btn btn-secondary">
                    &larr; <?php _e( 'Back to Books', 'bookstore' ); ?>
                </a>
            </nav>

            <div style="display: grid; grid-template-columns: 300px 1fr; gap: 40px;">
                <div class="book-cover">
                    <?php
                    if ( has_post_thumbnail() ) {
                        the_post_thumbnail( 'large' );
                    } else {
                        echo '<img src="https://via.placeholder.com/300x400?text=No+Cover" alt="' . esc_attr( get_the_title() ) . '">';
                    }
                    ?>
                </div>

                <div class="book-details">
                    <h1><?php the_title(); ?></h1>

                    <div class="book-author">
                        <strong><?php _e( 'Author:', 'bookstore' ); ?></strong>
                        <?php
                        $authors = get_the_terms( get_the_ID(), 'book_author' );
                        if ( $authors && ! is_wp_error( $authors ) ) {
                            echo implode( ', ', wp_list_pluck( $authors, 'name' ) );
                        }
                        ?>
                    </div>

                    <div class="book-rating">
                        <?php
                        if ( $rating ) {
                            echo '⭐ ' . esc_html( $rating ) . '/5.0';
                        }
                        ?>
                    </div>

                    <div style="margin: 20px 0;">
                        <span class="book-price">
                            <?php echo '$' . esc_html( $price ); ?>
                        </span>
                        <?php
                        if ( $original_price && $original_price > $price ) {
                            echo '<span style="text-decoration: line-through; color: #999; margin-left: 10px;">$' . esc_html( $original_price ) . '</span>';
                        }
                        ?>
                    </div>

                    <div style="margin: 20px 0;">
                        <p>
                            <strong><?php _e( 'Availability:', 'bookstore' ); ?></strong>
                            <?php
                            if ( $stock > 0 ) {
                                echo '<span style="color: green;">✓ ' . __( 'In Stock', 'bookstore' ) . ' (' . esc_html( $stock ) . ' available)</span>';
                            } else {
                                echo '<span style="color: red;">✗ ' . __( 'Out of Stock', 'bookstore' ) . '</span>';
                            }
                            ?>
                        </p>
                    </div>

                    <div class="book-actions" style="margin: 30px 0;">
                        <input type="number" id="quantity" name="quantity" min="1" value="1" max="<?php echo esc_attr( $stock ); ?>" style="padding: 10px; width: 80px; border: 1px solid #ddd; border-radius: 4px;">
                        <button class="btn btn-primary" id="add-to-cart-btn" data-post-id="<?php the_ID(); ?>" <?php echo $stock <= 0 ? 'disabled' : ''; ?>>
                            <?php _e( 'Add to Cart', 'bookstore' ); ?>
                        </button>
                    </div>

                    <div class="book-info-box" style="background-color: #f5f5f5; padding: 20px; border-radius: 4px; margin-top: 30px;">
                        <h3><?php _e( 'Book Information', 'bookstore' ); ?></h3>
                        <div style="margin-top: 10px;">
                            <?php if ( $isbn ) : ?>
                                <p><strong><?php _e( 'ISBN:', 'bookstore' ); ?></strong> <?php echo esc_html( $isbn ); ?></p>
                            <?php endif; ?>
                            <?php if ( $pages ) : ?>
                                <p><strong><?php _e( 'Pages:', 'bookstore' ); ?></strong> <?php echo esc_html( $pages ); ?></p>
                            <?php endif; ?>
                            <?php if ( $language ) : ?>
                                <p><strong><?php _e( 'Language:', 'bookstore' ); ?></strong> <?php echo esc_html( $language ); ?></p>
                            <?php endif; ?>
                            <?php if ( $publisher ) : ?>
                                <p><strong><?php _e( 'Publisher:', 'bookstore' ); ?></strong> <?php echo esc_html( $publisher ); ?></p>
                            <?php endif; ?>
                            <?php if ( $publication_date ) : ?>
                                <p><strong><?php _e( 'Published:', 'bookstore' ); ?></strong> <?php echo esc_html( date( 'F j, Y', strtotime( $publication_date ) ) ); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-top: 40px; background-color: #fff; padding: 30px; border-radius: 8px;">
                <h2><?php _e( 'Description', 'bookstore' ); ?></h2>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </div>

            <div style="margin-top: 40px; background-color: #fff; padding: 30px; border-radius: 8px;">
                <h2><?php _e( 'Related Books', 'bookstore' ); ?></h2>
                <div class="books-grid">
                    <?php
                    $categories = wp_get_post_terms( get_the_ID(), 'book_category', array( 'fields' => 'ids' ) );
                    
                    if ( $categories ) {
                        $related_args = array(
                            'post_type'      => 'book',
                            'posts_per_page' => 4,
                            'post__not_in'   => array( get_the_ID() ),
                            'tax_query'      => array(
                                array(
                                    'taxonomy' => 'book_category',
                                    'field'    => 'term_id',
                                    'terms'    => $categories,
                                ),
                            ),
                        );
                        
                        $related_query = new WP_Query( $related_args );
                        
                        if ( $related_query->have_posts() ) {
                            while ( $related_query->have_posts() ) {
                                $related_query->the_post();
                                get_template_part( 'template-parts/book-card' );
                            }
                            wp_reset_postdata();
                        }
                    }
                    ?>
                </div>
            </div>

            <?php
        }
    }
    ?>
</div>

<?php get_footer();
