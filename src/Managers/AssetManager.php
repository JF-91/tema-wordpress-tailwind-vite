<?php

namespace App\Managers;

class AssetManager {
    
    private bool $useVite;
    
    public function __construct() {
        $this->useVite = file_exists(get_template_directory() . '/dist/.vite/manifest.json') || $this->isViteDevServerRunning();
        
        add_action('wp_enqueue_scripts', [$this, 'enqueueAssets'], 10); // Higher priority than ViteManager
        add_action('admin_enqueue_scripts', [$this, 'enqueueAdminAssets']);
        add_action('wp_head', [$this, 'addPreconnects'], 5);
    }

    private function isViteDevServerRunning(): bool {
        // Simple check if Vite dev server is accessible
        if (!function_exists('curl_init')) {
            return false;
        }
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:3000/@vite/client');
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return $httpCode === 200;
    }

    public function addPreconnects(): void {
        // Add preconnect for Google Fonts
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . PHP_EOL;
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . PHP_EOL;
    }

    public function enqueueAssets(): void {
        // Debug: Add a comment to verify this method is running
        if (defined('WP_DEBUG') && WP_DEBUG) {
            echo '<!-- AssetManager::enqueueAssets() called -->' . PHP_EOL;
        }
        
        // Load Google Fonts
        wp_enqueue_style(
            'google-fonts',
            'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap',
            [],
            null
        );

        // Check if Vite built assets exist
        $manifestPath = get_template_directory() . '/dist/.vite/manifest.json';
        if (file_exists($manifestPath)) {
            if (defined('WP_DEBUG') && WP_DEBUG) {
                echo '<!-- Using Vite assets -->' . PHP_EOL;
            }
            $this->enqueueViteAssets();
        } else {
            if (defined('WP_DEBUG') && WP_DEBUG) {
                echo '<!-- Using legacy assets -->' . PHP_EOL;
            }
            $this->enqueueLegacyAssets();
        }

        // Localize script data
        $this->localizeScripts();
    }

    private function enqueueViteAssets(): void {
        $manifestPath = get_template_directory() . '/dist/.vite/manifest.json';
        $manifest = json_decode(file_get_contents($manifestPath), true);
        
        if (!$manifest) return;

        // Enqueue CSS
        if (isset($manifest['assets/styles/main.css'])) {
            wp_enqueue_style(
                'theme-main-css',
                get_template_directory_uri() . '/dist/' . $manifest['assets/styles/main.css']['file'],
                ['google-fonts'],
                null
            );
        }

        // Enqueue JS  
        if (isset($manifest['assets/scripts/site.js'])) {
            $entry = $manifest['assets/scripts/site.js'];
            
            wp_enqueue_script(
                'theme-main-js',
                get_template_directory_uri() . '/dist/' . $entry['file'],
                [],
                null,
                true
            );
            wp_script_add_data('theme-main-js', 'type', 'module');

            // Enqueue CSS imports from JS if any
            if (isset($entry['css'])) {
                foreach ($entry['css'] as $index => $css) {
                    wp_enqueue_style(
                        "theme-js-css-{$index}",
                        get_template_directory_uri() . '/dist/' . $css,
                        ['google-fonts'],
                        null
                    );
                }
            }
        }
    }

    private function enqueueLegacyAssets(): void {
        // Legacy CSS
        wp_enqueue_style(
            'theme-style',
            get_stylesheet_uri(),
            ['google-fonts'],
            wp_get_theme()->get('Version')
        );

        // Legacy site.js (modern ES6+ without jQuery)
        $site_js_path = get_template_directory() . '/assets/scripts/site.js';
        if (file_exists($site_js_path)) {
            wp_enqueue_script(
                'theme-site-js',
                get_template_directory_uri() . '/assets/scripts/site.js',
                [], // No jQuery dependency
                wp_get_theme()->get('Version'),
                true
            );
            wp_script_add_data('theme-site-js', 'type', 'module');
        }
    }

    private function localizeScripts(): void {
        // Determine which script handle to use
        $script_handle = $this->useVite ? 'theme-main' : 'theme-site-js';
        
        // Only localize if the script is registered
        if (wp_script_is($script_handle, 'registered') || wp_script_is($script_handle, 'enqueued')) {
            wp_localize_script($script_handle, 'themeAjax', [
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('theme_nonce'),
                'homeUrl' => home_url('/'),
                'themeUrl' => get_template_directory_uri(),
                'isVite' => $this->useVite,
            ]);
        }
    }

    public function enqueueAdminAssets(): void {
        // Admin styles
        $admin_css_path = get_template_directory() . '/assets/styles/admin.css';
        if (file_exists($admin_css_path)) {
            wp_enqueue_style(
                'theme-admin-style',
                get_template_directory_uri() . '/assets/styles/admin.css',
                [],
                wp_get_theme()->get('Version')
            );
        }

        // Admin JavaScript if needed
        $admin_js_path = get_template_directory() . '/assets/scripts/admin.js';
        if (file_exists($admin_js_path)) {
            wp_enqueue_script(
                'theme-admin-js',
                get_template_directory_uri() . '/assets/scripts/admin.js',
                ['jquery'],
                wp_get_theme()->get('Version'),
                true
            );
        }
    }

    public function isUsingVite(): bool {
        return $this->useVite;
    }
}
