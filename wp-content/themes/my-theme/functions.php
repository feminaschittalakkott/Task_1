<?php
function treatment_theme_assets() {
    wp_enqueue_style('main-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_script(
        'tailwind-cdn', 'https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4', array(), '4.0', false);
}
add_action('wp_enqueue_scripts', 'treatment_theme_assets');


function treatment_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails'); // Image field
}
add_action('after_setup_theme', 'treatment_theme_setup');

function register_treatments_cpt() {
    $labels = array(
        'name'               => 'Treatments',
        'singular_name'      => 'Treatment',
        'menu_name'          => 'Treatments',
        'add_new_item'       => 'Add New Treatment',
        'edit_item'          => 'Edit Treatment',
        'all_items'          => 'All Treatments'
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-medical',
        'supports'           => array(
            'title',      // "Name" field
            'editor',     // Main content editor
            'excerpt',    // "Short Description" field
            'thumbnail'   // "Image" field
        ),
        'rewrite'            => array('slug' => 'treatments'),
    );

    register_post_type('treatments', $args);
}
add_action('init', 'register_treatments_cpt');
function register_treatment_taxonomy() {
    $labels = array(
        'name'              => 'Treatment Categories',
        'singular_name'     => 'Treatment Category',
        'search_items'      => 'Search Categories',
        'all_items'         => 'All Categories',
        'edit_item'         => 'Edit Category',
        'update_item'       => 'Update Category',
        'add_new_item'      => 'Add New Category',
    );

    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'rewrite'           => array('slug' => 'treatment-category'),
    );

    register_taxonomy('treatment_category', array('treatments'), $args);
}
add_action('init', 'register_treatment_taxonomy');
