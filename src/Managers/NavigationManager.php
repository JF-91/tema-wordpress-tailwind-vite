<?php

namespace App\Managers;

class NavigationManager {
    
    public function __construct() {
        add_action('after_setup_theme', [$this, 'registerMenus']);
    }

    public function registerMenus(): void {
        register_nav_menus([
            'primary_navigation' => _x('Main menu', 'Backend - menu name', 'timber-starter'),
            'footer_navigation' => _x('Footer menu', 'Backend - menu name', 'timber-starter'),
            'social_navigation' => _x('Social menu', 'Backend - menu name', 'timber-starter'),
        ]);
    }
}
