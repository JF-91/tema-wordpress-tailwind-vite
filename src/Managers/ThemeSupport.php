<?php

namespace App\Managers;

class ThemeSupport {
    
    public function __construct() {
        add_action('after_setup_theme', [$this, 'register']);
    }

    public function register(): void {
        // Basic theme supports
        add_theme_support('menus');
        
        // Enable support for Block Editor wide alignment
        add_theme_support('align-wide');
        
        // Add support for editor color palette
        add_theme_support('editor-color-palette', [
            [
                'name'  => __('Primary Color', 'timber-starter'),
                'slug'  => 'primary',
                'color' => '#007cba',
            ],
            [
                'name'  => __('Secondary Color', 'timber-starter'),
                'slug'  => 'secondary',
                'color' => '#6c757d',
            ],
        ]);

        // Add support for custom line height controls
        add_theme_support('custom-line-height');

        // Add support for custom units
        add_theme_support('custom-units');
    }
}
