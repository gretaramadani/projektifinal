<?php

define( 'BOOKSTORE_VERSION', '1.0.0' );
define( 'BOOKSTORE_DIR', get_template_directory() );
define( 'BOOKSTORE_URI', get_template_directory_uri() );

function bookstore_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'post-formats', array( 'aside', 'image', 'video' ) );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 100,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    register_nav_menus( array(
        'primary'   => esc_html__( 'Primary Menu', 'bookstore' ),
        'footer'    => esc_html__( 'Footer Menu', 'bookstore' ),
    ) );

    load_theme_textdomain( 'bookstore', BOOKSTORE_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'bookstore_setup' );

function bookstore_register_book_post_type() {
    $labels = array(
        'name'               => _x( 'Books', 'post type general name', 'bookstore' ),
        'singular_name'      => _x( 'Book', 'post type singular name', 'bookstore' ),
        'menu_name'          => _x( 'Books', 'admin menu', 'bookstore' ),
        'name_admin_bar'     => _x( 'Book', 'add new on admin bar', 'bookstore' ),
        'add_new'            => _x( 'Add New', 'book', 'bookstore' ),
        'add_new_item'       => __( 'Add New Book', 'bookstore' ),
        'new_item'           => __( 'New Book', 'bookstore' ),
        'edit_item'          => __( 'Edit Book', 'bookstore' ),
        'view_item'          => __( 'View Book', 'bookstore' ),
        'all_items'          => __( 'All Books', 'bookstore' ),
        'search_items'       => __( 'Search Books', 'bookstore' ),
        'not_found'          => __( 'No books found.', 'bookstore' ),
        'not_found_in_trash' => __( 'No books found in Trash.', 'bookstore' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'book' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'book', $args );
}
add_action( 'init', 'bookstore_register_book_post_type' );

function bookstore_register_taxonomies() {
    $cat_labels = array(
        'name'              => _x( 'Book Categories', 'taxonomy general name', 'bookstore' ),
        'singular_name'     => _x( 'Book Category', 'taxonomy singular name', 'bookstore' ),
        'search_items'      => __( 'Search Categories', 'bookstore' ),
        'all_items'         => __( 'All Categories', 'bookstore' ),
        'parent_item'       => __( 'Parent Category', 'bookstore' ),
        'edit_item'         => __( 'Edit Category', 'bookstore' ),
        'update_item'       => __( 'Update Category', 'bookstore' ),
        'add_new_item'      => __( 'Add New Category', 'bookstore' ),
        'new_item_name'     => __( 'New Category Name', 'bookstore' ),
        'menu_name'         => __( 'Categories', 'bookstore' ),
    );

    register_taxonomy(
        'book_category',
        'book',
        array(
            'hierarchical'      => true,
            'labels'            => $cat_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'book-category' ),
            'show_in_rest'      => true,
        )
    );

    $author_labels = array(
        'name'              => _x( 'Authors', 'taxonomy general name', 'bookstore' ),
        'singular_name'     => _x( 'Author', 'taxonomy singular name', 'bookstore' ),
    );

    register_taxonomy(
        'book_author',
        'book',
        array(
            'hierarchical'      => false,
            'labels'            => $author_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'book-author' ),
            'show_in_rest'      => true,
        )
    );
}
add_action( 'init', 'bookstore_register_taxonomies' );

function bookstore_add_book_meta_boxes() {
    add_meta_box(
        'book_details',
        __( 'Book Details', 'bookstore' ),
        'bookstore_book_details_callback',
        'book',
        'normal',
        'high'
    );

    add_meta_box(
        'book_pricing',
        __( 'Pricing & Stock', 'bookstore' ),
        'bookstore_book_pricing_callback',
        'book',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'bookstore_add_book_meta_boxes' );

function bookstore_book_details_callback( $post ) {
    wp_nonce_field( 'bookstore_book_nonce', 'bookstore_book_nonce' );
    
    $isbn = get_post_meta( $post->ID, '_book_isbn', true );
    $pages = get_post_meta( $post->ID, '_book_pages', true );
    $language = get_post_meta( $post->ID, '_book_language', true );
    $publisher = get_post_meta( $post->ID, '_book_publisher', true );
    $publication_date = get_post_meta( $post->ID, '_book_publication_date', true );
    $rating = get_post_meta( $post->ID, '_book_rating', true );
    ?>
    <div style="margin-bottom: 15px;">
        <label for="book_isbn" style="display: block; margin-bottom: 5px; font-weight: bold;">
            <?php _e( 'ISBN:', 'bookstore' ); ?>
        </label>
        <input type="text" id="book_isbn" name="book_isbn" value="<?php echo esc_attr( $isbn ); ?>" style="width: 100%; padding: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="book_pages" style="display: block; margin-bottom: 5px; font-weight: bold;">
            <?php _e( 'Number of Pages:', 'bookstore' ); ?>
        </label>
        <input type="number" id="book_pages" name="book_pages" value="<?php echo esc_attr( $pages ); ?>" style="width: 100%; padding: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="book_language" style="display: block; margin-bottom: 5px; font-weight: bold;">
            <?php _e( 'Language:', 'bookstore' ); ?>
        </label>
        <input type="text" id="book_language" name="book_language" value="<?php echo esc_attr( $language ); ?>" style="width: 100%; padding: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="book_publisher" style="display: block; margin-bottom: 5px; font-weight: bold;">
            <?php _e( 'Publisher:', 'bookstore' ); ?>
        </label>
        <input type="text" id="book_publisher" name="book_publisher" value="<?php echo esc_attr( $publisher ); ?>" style="width: 100%; padding: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="book_publication_date" style="display: block; margin-bottom: 5px; font-weight: bold;">
            <?php _e( 'Publication Date:', 'bookstore' ); ?>
        </label>
        <input type="date" id="book_publication_date" name="book_publication_date" value="<?php echo esc_attr( $publication_date ); ?>" style="width: 100%; padding: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="book_rating" style="display: block; margin-bottom: 5px; font-weight: bold;">
            <?php _e( 'Rating (0-5):', 'bookstore' ); ?>
        </label>
        <input type="number" id="book_rating" name="book_rating" min="0" max="5" step="0.1" value="<?php echo esc_attr( $rating ); ?>" style="width: 100%; padding: 8px;">
    </div>
    <?php
}

function bookstore_book_pricing_callback( $post ) {
    $price = get_post_meta( $post->ID, '_book_price', true );
    $original_price = get_post_meta( $post->ID, '_book_original_price', true );
    $stock = get_post_meta( $post->ID, '_book_stock', true );
    ?>
    <div style="margin-bottom: 15px;">
        <label for="book_price" style="display: block; margin-bottom: 5px; font-weight: bold;">
            <?php _e( 'Sale Price ($):', 'bookstore' ); ?>
        </label>
        <input type="number" id="book_price" name="book_price" min="0" step="0.01" value="<?php echo esc_attr( $price ); ?>" style="width: 100%; padding: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="book_original_price" style="display: block; margin-bottom: 5px; font-weight: bold;">
            <?php _e( 'Original Price ($):', 'bookstore' ); ?>
        </label>
        <input type="number" id="book_original_price" name="book_original_price" min="0" step="0.01" value="<?php echo esc_attr( $original_price ); ?>" style="width: 100%; padding: 8px;">
    </div>
    <div style="margin-bottom: 15px;">
        <label for="book_stock" style="display: block; margin-bottom: 5px; font-weight: bold;">
            <?php _e( 'Stock Quantity:', 'bookstore' ); ?>
        </label>
        <input type="number" id="book_stock" name="book_stock" min="0" value="<?php echo esc_attr( $stock ); ?>" style="width: 100%; padding: 8px;">
    </div>
    <?php
}

function bookstore_save_book_meta( $post_id ) {
    if ( ! isset( $_POST['bookstore_book_nonce'] ) || ! wp_verify_nonce( $_POST['bookstore_book_nonce'], 'bookstore_book_nonce' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $fields = array(
        'book_isbn',
        'book_pages',
        'book_language',
        'book_publisher',
        'book_publication_date',
        'book_rating',
        'book_price',
        'book_original_price',
        'book_stock',
    );

    foreach ( $fields as $field ) {
        if ( isset( $_POST[$field] ) ) {
            update_post_meta(
                $post_id,
                '_' . $field,
                sanitize_text_field( $_POST[$field] )
            );
        }
    }
}
add_action( 'save_post', 'bookstore_save_book_meta' );

function bookstore_enqueue_scripts() {
    wp_enqueue_style( 'bookstore-style', BOOKSTORE_URI . '/style.css', array(), BOOKSTORE_VERSION );
    wp_enqueue_script( 'bookstore-slider', BOOKSTORE_URI . '/js/slider.js', array(), BOOKSTORE_VERSION, true );
    wp_enqueue_script( 'bookstore-cart', BOOKSTORE_URI . '/js/cart.js', array(), BOOKSTORE_VERSION, true );
    wp_localize_script( 'bookstore-cart', 'bookstoreData', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'bookstore_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'bookstore_enqueue_scripts' );

function bookstore_get_cart() {
    if ( ! isset( $_SESSION ) ) {
        session_start();
    }
    
    if ( ! isset( $_SESSION['bookstore_cart'] ) ) {
        $_SESSION['bookstore_cart'] = array();
    }
    
    return $_SESSION['bookstore_cart'];
}

function bookstore_add_to_cart( $post_id, $quantity = 1 ) {
    if ( ! isset( $_SESSION ) ) {
        session_start();
    }
    
    if ( ! isset( $_SESSION['bookstore_cart'] ) ) {
        $_SESSION['bookstore_cart'] = array();
    }
    
    if ( isset( $_SESSION['bookstore_cart'][$post_id] ) ) {
        $_SESSION['bookstore_cart'][$post_id] += $quantity;
    } else {
        $_SESSION['bookstore_cart'][$post_id] = $quantity;
    }
    
    return true;
}

function bookstore_remove_from_cart( $post_id ) {
    if ( ! isset( $_SESSION ) ) {
        session_start();
    }
    
    if ( isset( $_SESSION['bookstore_cart'][$post_id] ) ) {
        unset( $_SESSION['bookstore_cart'][$post_id] );
    }
}

function bookstore_clear_cart() {
    if ( ! isset( $_SESSION ) ) {
        session_start();
    }
    
    $_SESSION['bookstore_cart'] = array();
}

function bookstore_get_cart_total() {
    $cart = bookstore_get_cart();
    $total = 0;
    
    foreach ( $cart as $post_id => $quantity ) {
        $price = get_post_meta( $post_id, '_book_price', true );
        $total += ( $price * $quantity );
    }
    
    return $total;
}

function bookstore_add_to_cart_ajax() {
    check_ajax_referer( 'bookstore_nonce', 'nonce' );
    
    $post_id = intval( $_POST['post_id'] );
    $quantity = intval( $_POST['quantity'] ) ? intval( $_POST['quantity'] ) : 1;
    
    bookstore_add_to_cart( $post_id, $quantity );
    
    wp_send_json_success( array(
        'cart_count' => count( bookstore_get_cart() ),
        'message'    => __( 'Book added to cart!', 'bookstore' ),
    ) );
}
add_action( 'wp_ajax_bookstore_add_to_cart', 'bookstore_add_to_cart_ajax' );
add_action( 'wp_ajax_nopriv_bookstore_add_to_cart', 'bookstore_add_to_cart_ajax' );

// Initialize session
function bookstore_init() {
    if ( ! isset( $_SESSION ) ) {
        session_start();
    }
}
add_action( 'init', 'bookstore_init', 1 );

// Sidebar Widget Area
function bookstore_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Primary Sidebar', 'bookstore' ),
        'id'            => 'primary-sidebar',
        'description'   => esc_html__( 'Main sidebar', 'bookstore' ),
        'before_widget' => '<div id="%1$s" class="sidebar-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'bookstore_widgets_init' );
