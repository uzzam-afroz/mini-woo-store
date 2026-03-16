<?php
/**
 * Case Study Custom Post Type
 *
 * @package WooSingle
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class WooSingle_Case_Study_CPT
 */
class WooSingle_Case_Study_CPT {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
        add_action( 'init', array( $this, 'register_taxonomy' ) );
    }

    /**
     * Register Case Study post type
     */
    public function register_post_type() {
        $labels = array(
            'name'               => esc_html__( 'Case Studies', 'woosingle' ),
            'singular_name'      => esc_html__( 'Case Study', 'woosingle' ),
            'menu_name'          => esc_html__( 'Case Studies', 'woosingle' ),
            'name_admin_bar'     => esc_html__( 'Case Study', 'woosingle' ),
            'add_new'            => esc_html__( 'Add New', 'woosingle' ),
            'add_new_item'       => esc_html__( 'Add New Case Study', 'woosingle' ),
            'edit_item'          => esc_html__( 'Edit Case Study', 'woosingle' ),
            'new_item'           => esc_html__( 'New Case Study', 'woosingle' ),
            'view_item'          => esc_html__( 'View Case Study', 'woosingle' ),
            'search_items'       => esc_html__( 'Search Case Studies', 'woosingle' ),
            'not_found'          => esc_html__( 'No case studies found', 'woosingle' ),
            'not_found_in_trash' => esc_html__( 'No case studies found in trash', 'woosingle' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'case-study' ),
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_position'      => null,
            'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'menu_icon'          => 'dashicons-portfolio',
            'show_in_rest'       => true,
        );

        register_post_type( 'case_study', $args );
    }

    /**
     * Register Case Study Category taxonomy
     */
    public function register_taxonomy() {
        $labels = array(
            'name'              => esc_html__( 'Categories', 'woosingle' ),
            'singular_name'     => esc_html__( 'Category', 'woosingle' ),
            'search_items'      => esc_html__( 'Search Categories', 'woosingle' ),
            'all_items'         => esc_html__( 'All Categories', 'woosingle' ),
            'parent_item'       => esc_html__( 'Parent Category', 'woosingle' ),
            'parent_item_colon' => esc_html__( 'Parent Category:', 'woosingle' ),
            'edit_item'         => esc_html__( 'Edit Category', 'woosingle' ),
            'update_item'       => esc_html__( 'Update Category', 'woosingle' ),
            'add_new_item'      => esc_html__( 'Add New Category', 'woosingle' ),
            'new_item_name'     => esc_html__( 'New Category Name', 'woosingle' ),
            'menu_name'         => esc_html__( 'Categories', 'woosingle' ),
        );

        $args = array(
            'labels'            => $labels,
            'hierarchical'     => true,
            'show_ui'           => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => array( 'slug' => 'case-study-category' ),
        );

        register_taxonomy( 'case_study_category', array( 'case_study' ), $args );
    }
}
