<?php

namespace App\Taxonomies;

class ProjectTaxonomies {
    
    public function __construct() {
        add_action('init', [$this, 'registerTaxonomies']);
    }

    public function registerTaxonomies(): void {
        $this->registerProjectCategory();
        $this->registerProjectTag();
    }

    private function registerProjectCategory(): void {
        $labels = [
            'name'                       => _x('Project Categories', 'Taxonomy General Name', 'timber-starter'),
            'singular_name'              => _x('Project Category', 'Taxonomy Singular Name', 'timber-starter'),
            'menu_name'                  => __('Categories', 'timber-starter'),
            'all_items'                  => __('All Categories', 'timber-starter'),
            'parent_item'                => __('Parent Category', 'timber-starter'),
            'parent_item_colon'          => __('Parent Category:', 'timber-starter'),
            'new_item_name'              => __('New Category Name', 'timber-starter'),
            'add_new_item'               => __('Add New Category', 'timber-starter'),
            'edit_item'                  => __('Edit Category', 'timber-starter'),
            'update_item'                => __('Update Category', 'timber-starter'),
            'view_item'                  => __('View Category', 'timber-starter'),
            'separate_items_with_commas' => __('Separate categories with commas', 'timber-starter'),
            'add_or_remove_items'        => __('Add or remove categories', 'timber-starter'),
            'choose_from_most_used'      => __('Choose from the most used', 'timber-starter'),
            'popular_items'              => __('Popular Categories', 'timber-starter'),
            'search_items'               => __('Search Categories', 'timber-starter'),
            'not_found'                  => __('Not Found', 'timber-starter'),
        ];

        $args = [
            'labels'                     => $labels,
            'hierarchical'               => true,
            'public'                     => true,
            'show_ui'                    => true,
            'show_admin_column'          => true,
            'show_in_nav_menus'          => true,
            'show_tagcloud'              => true,
            'show_in_rest'               => true,
        ];

        register_taxonomy('project_category', ['project'], $args);
    }

    private function registerProjectTag(): void {
        $labels = [
            'name'                       => _x('Project Tags', 'Taxonomy General Name', 'timber-starter'),
            'singular_name'              => _x('Project Tag', 'Taxonomy Singular Name', 'timber-starter'),
            'menu_name'                  => __('Tags', 'timber-starter'),
            'all_items'                  => __('All Tags', 'timber-starter'),
            'new_item_name'              => __('New Tag Name', 'timber-starter'),
            'add_new_item'               => __('Add New Tag', 'timber-starter'),
            'edit_item'                  => __('Edit Tag', 'timber-starter'),
            'update_item'                => __('Update Tag', 'timber-starter'),
            'view_item'                  => __('View Tag', 'timber-starter'),
            'separate_items_with_commas' => __('Separate tags with commas', 'timber-starter'),
            'add_or_remove_items'        => __('Add or remove tags', 'timber-starter'),
            'choose_from_most_used'      => __('Choose from the most used', 'timber-starter'),
            'popular_items'              => __('Popular Tags', 'timber-starter'),
            'search_items'               => __('Search Tags', 'timber-starter'),
            'not_found'                  => __('Not Found', 'timber-starter'),
        ];

        $args = [
            'labels'                     => $labels,
            'hierarchical'               => false,
            'public'                     => true,
            'show_ui'                    => true,
            'show_admin_column'          => true,
            'show_in_nav_menus'          => true,
            'show_tagcloud'              => true,
            'show_in_rest'               => true,
        ];

        register_taxonomy('project_tag', ['project'], $args);
    }
}
