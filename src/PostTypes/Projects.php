<?php

namespace App\PostTypes;

class Projects {
    
    public function __construct() {
        add_action('init', [$this, 'register']);
    }

    public function register(): void {
        $labels = [
            'name'                  => _x('Projects', 'Post Type General Name', 'timber-starter'),
            'singular_name'         => _x('Project', 'Post Type Singular Name', 'timber-starter'),
            'menu_name'             => __('Projects', 'timber-starter'),
            'name_admin_bar'        => __('Project', 'timber-starter'),
            'archives'              => __('Project Archives', 'timber-starter'),
            'attributes'            => __('Project Attributes', 'timber-starter'),
            'parent_item_colon'     => __('Parent Project:', 'timber-starter'),
            'all_items'             => __('All Projects', 'timber-starter'),
            'add_new_item'          => __('Add New Project', 'timber-starter'),
            'add_new'               => __('Add New', 'timber-starter'),
            'new_item'              => __('New Project', 'timber-starter'),
            'edit_item'             => __('Edit Project', 'timber-starter'),
            'update_item'           => __('Update Project', 'timber-starter'),
            'view_item'             => __('View Project', 'timber-starter'),
            'view_items'            => __('View Projects', 'timber-starter'),
            'search_items'          => __('Search Project', 'timber-starter'),
            'not_found'             => __('Not found', 'timber-starter'),
            'not_found_in_trash'    => __('Not found in Trash', 'timber-starter'),
        ];

        $args = [
            'label'                 => __('Project', 'timber-starter'),
            'description'           => __('Portfolio projects', 'timber-starter'),
            'labels'                => $labels,
            'supports'              => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions'],
            'taxonomies'            => ['project_category', 'project_tag'],
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'menu_position'         => 20,
            'menu_icon'             => 'dashicons-portfolio',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => true,
            'can_export'            => true,
            'has_archive'           => true,
            'exclude_from_search'   => false,
            'publicly_queryable'    => true,
            'capability_type'       => 'post',
            'show_in_rest'          => true,
        ];

        register_post_type('project', $args);
    }
}
