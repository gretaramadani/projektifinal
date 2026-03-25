<?php

get_header();
?>

<div class="container">
    <h1 class="page-title"><?php _e( 'Welcome to Our Book Store', 'bookstore' ); ?></h1>
    
    <div style="display: grid; grid-template-columns: 1fr 300px; gap: 30px;">
        <main class="main-area">
            <?php
            if ( have_posts() ) {
                while ( have_posts() ) {
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <div class="entry-meta">
                            <?php printf( esc_html__( 'By %s on %s', 'bookstore' ), esc_html( get_the_author() ), esc_html( get_the_date() ) ); ?>
                        </div>
                        <div class="entry-content">
                            <?php the_excerpt(); ?>
                            <a href="<?php the_permalink(); ?>" class="read-more"><?php _e( 'Read More', 'bookstore' ); ?></a>
                        </div>
                    </article>
                    <?php
                }
                

                the_posts_pagination();
            } else {
                ?>
                <p><?php _e( 'No posts found.', 'bookstore' ); ?></p>
                <?php
            }
            ?>
        </main>

        <aside class="sidebar-area">
            <?php
            if ( is_active_sidebar( 'primary-sidebar' ) ) {
                dynamic_sidebar( 'primary-sidebar' );
            }
            ?>
        </aside>
    </div>
</div>

<?php get_footer();
