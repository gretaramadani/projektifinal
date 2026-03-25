<?php

get_header();
?>

<div class="container">
    <h1 class="page-title"><?php _e( 'Our Books', 'bookstore' ); ?></h1>
    
    <div style="display: grid; grid-template-columns: 1fr 300px; gap: 30px;">
        <main class="main-area">
            <?php
            $paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
            
            $args = array(
                'post_type'      => 'book',
                'posts_per_page' => 12,
                'paged'          => $paged,
                'orderby'        => isset( $_GET['orderby'] ) ? sanitize_text_field( $_GET['orderby'] ) : 'date',
                'order'          => isset( $_GET['order'] ) ? sanitize_text_field( $_GET['order'] ) : 'DESC',
            );
            

            if ( isset( $_GET['category'] ) && ! empty( $_GET['category'] ) ) {
                $args['tax_query'] = array(
                    array(
                        'taxonomy' => 'book_category',
                        'field'    => 'slug',
                        'terms'    => sanitize_text_field( $_GET['category'] ),
                    ),
                );
            }
            
            if ( isset( $_GET['min_price'] ) && isset( $_GET['max_price'] ) ) {
                $min_price = floatval( $_GET['min_price'] );
                $max_price = floatval( $_GET['max_price'] );
            }
            
            $query = new WP_Query( $args );
            
            if ( $query->have_posts() ) {
                ?>
                <div class="books-grid">
                    <?php
                    while ( $query->have_posts() ) {
                        $query->the_post();
                        get_template_part( 'template-parts/book-card' );
                    }
                    wp_reset_postdata();
                    ?>
                </div>
                
                <div style="display: flex; justify-content: center; margin-top: 40px; gap: 10px;">
                    <?php
                    echo paginate_links( array(
                        'total'   => $query->max_num_pages,
                        'current' => $paged,
                        'type'    => 'list',
                    ) );
                    ?>
                </div>
                <?php
            } else {
                ?>
                <p><?php _e( 'No books found.', 'bookstore' ); ?></p>
                <?php
            }
            ?>
        </main>

        <aside class="sidebar">
            <div class="sidebar-widget">
                <h3 class="widget-title"><?php _e( 'Categories', 'bookstore' ); ?></h3>
                <ul class="categories-list">
                    <?php
                    $categories = get_terms( array(
                        'taxonomy'   => 'book_category',
                        'hide_empty' => true,
                    ) );
                    
                    foreach ( $categories as $category ) {
                        $active = isset( $_GET['category'] ) && $_GET['category'] === $category->slug ? 'style="color: #d4941e; font-weight: bold;"' : '';
                        echo '<li><a href="' . esc_url( add_query_arg( 'category', $category->slug ) ) . '" ' . $active . '>' . esc_html( $category->name ) . ' (' . intval( $category->count ) . ')</a></li>';
                    }
                    ?>
                </ul>
            </div>

            <div class="sidebar-widget">
                <h3 class="widget-title"><?php _e( 'Price Range', 'bookstore' ); ?></h3>
                <form method="get" class="price-filter">
                    <input type="hidden" name="post_type" value="book">
                    <label><?php _e( 'Min Price:', 'bookstore' ); ?></label>
                    <input type="number" name="min_price" min="0" step="0.01" value="<?php echo isset( $_GET['min_price'] ) ? esc_attr( $_GET['min_price'] ) : ''; ?>" class="price-input" placeholder="0">
                    
                    <label style="margin-top: 10px;"><?php _e( 'Max Price:', 'bookstore' ); ?></label>
                    <input type="number" name="max_price" min="0" step="0.01" value="<?php echo isset( $_GET['max_price'] ) ? esc_attr( $_GET['max_price'] ) : ''; ?>" class="price-input" placeholder="999">
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                        <?php _e( 'Filter', 'bookstore' ); ?>
                    </button>
                </form>
            </div>

            <div class="sidebar-widget">
                <h3 class="widget-title"><?php _e( 'Sort By', 'bookstore' ); ?></h3>
                <form method="get">
                    <select name="orderby" onchange="this.form.submit();" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <option value="date" <?php selected( isset( $_GET['orderby'] ) ? $_GET['orderby'] : 'date', 'date' ); ?>>
                            <?php _e( 'Newest', 'bookstore' ); ?>
                        </option>
                        <option value="title" <?php selected( isset( $_GET['orderby'] ) ? $_GET['orderby'] : '', 'title' ); ?>>
                            <?php _e( 'Title A-Z', 'bookstore' ); ?>
                        </option>
                        <option value="meta_value_num" <?php selected( isset( $_GET['orderby'] ) ? $_GET['orderby'] : '', 'meta_value_num' ); ?>>
                            <?php _e( 'Price Low to High', 'bookstore' ); ?>
                        </option>
                    </select>
                </form>
            </div>

            <?php
            if ( is_active_sidebar( 'primary-sidebar' ) ) {
                dynamic_sidebar( 'primary-sidebar' );
            }
            ?>
        </aside>
    </div>
</div>

<?php get_footer();
