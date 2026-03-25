<?php

$price = get_post_meta( get_the_ID(), '_book_price', true );
$original_price = get_post_meta( get_the_ID(), '_book_original_price', true );
$stock = get_post_meta( get_the_ID(), '_book_stock', true );
$rating = get_post_meta( get_the_ID(), '_book_rating', true );
?>

<div class="book-card">
    <div class="book-cover">
        <?php
        if ( has_post_thumbnail() ) {
            the_post_thumbnail( 'medium' );
        } else {
            echo '<img src="https://via.placeholder.com/250x300?text=No+Cover" alt="' . esc_attr( get_the_title() ) . '">';
        }
        ?>
    </div>

    <div class="book-info">
        <h3 class="book-title">
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h3>

        <div class="book-author">
            <?php
            $authors = get_the_terms( get_the_ID(), 'book_author' );
            if ( $authors && ! is_wp_error( $authors ) ) {
                echo esc_html( implode( ', ', wp_list_pluck( $authors, 'name' ) ) );
            } else {
                echo __( 'Unknown Author', 'bookstore' );
            }
            ?>
        </div>

        <?php
        if ( $rating ) {
            echo '<div class="book-rating">⭐ ' . esc_html( $rating ) . '/5.0</div>';
        }
        ?>

        <div class="book-price">
            <?php echo '$' . esc_html( $price ); ?>
            <?php
            if ( $original_price && $original_price > $price ) {
                echo '<span style="text-decoration: line-through; color: #999; margin-left: 10px; font-size: 14px;">$' . esc_html( $original_price ) . '</span>';
            }
            ?>
        </div>

        <div class="book-actions">
            <a href="<?php the_permalink(); ?>" class="btn btn-secondary">
                <?php _e( 'View Details', 'bookstore' ); ?>
            </a>
            <button class="btn btn-primary add-to-cart-btn" data-post-id="<?php the_ID(); ?>" <?php echo $stock <= 0 ? 'disabled' : ''; ?>>
                🛒 <?php _e( 'Cart', 'bookstore' ); ?>
            </button>
        </div>
    </div>
</div>
