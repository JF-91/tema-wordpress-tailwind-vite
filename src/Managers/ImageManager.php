<?php

namespace App\Managers;

class ImageManager {
    
    public function __construct() {
        add_action('after_setup_theme', [$this, 'setupImageSupport']);
        add_action('after_setup_theme', [$this, 'addImageSizes']);
    }

    public function setupImageSupport(): void {
        /*
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
         */
        add_theme_support('post-thumbnails');
    }

    public function addImageSizes(): void {
        // Custom image sizes
        add_image_size('project-thumbnail', 400, 300, true);
        add_image_size('project-large', 800, 600, true);
        add_image_size('hero-image', 1200, 600, true);
    }
}
