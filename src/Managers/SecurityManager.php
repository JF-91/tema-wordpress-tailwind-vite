<?php

namespace App\Managers;

class SecurityManager {
    
    public function __construct() {
        add_action('init', [$this, 'setupSecurity']);
        add_action('wp_head', [$this, 'removeGeneratorMeta']);
    }

    public function setupSecurity(): void {
        // Remove WordPress version from various places
        remove_action('wp_head', 'wp_generator');
        
        // Remove RSD link
        remove_action('wp_head', 'rsd_link');
        
        // Remove wlwmanifest.xml
        remove_action('wp_head', 'wlwmanifest_link');
        
        // Remove shortlink
        remove_action('wp_head', 'wp_shortlink_wp_head');
        
        // Remove feed links (if not needed)
        // remove_action('wp_head', 'feed_links_extra', 3);
        // remove_action('wp_head', 'feed_links', 2);
    }

    public function removeGeneratorMeta(): void {
        // Additional security headers can be added here
    }
}
