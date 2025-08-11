<?php

namespace App\Managers;

class ViteManager {
    
    private string $manifestPath;
    private ?array $manifest = null;
    private bool $isDev;
    
    public function __construct() {
        $this->manifestPath = get_template_directory() . '/dist/manifest.json';
        
        // Check if Vite dev server is running
        $devServerRunning = $this->isViteDevServerRunning();
        
        // Use dev mode if: no manifest exists OR dev server is running
        $this->isDev = !file_exists($this->manifestPath) || $devServerRunning;
        
        add_action('wp_enqueue_scripts', [$this, 'enqueueAssets'], 5); // Lower priority than AssetManager
        add_action('wp_head', [$this, 'addViteDevServer'], 1);
    }

    private function isViteDevServerRunning(): bool {
        // Simple check if Vite dev server is accessible
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:3000/@vite/client');
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return $httpCode === 200;
    }

    public function addViteDevServer(): void {
        if ($this->isDev) {
            echo '<script type="module" crossorigin src="http://localhost:3000/@vite/client"></script>' . PHP_EOL;
        }
    }

    public function enqueueAssets(): void {
        if ($this->isDev) {
            $this->enqueueDevelopmentAssets();
        } else {
            $this->enqueueProductionAssets();
        }
    }

    private function enqueueDevelopmentAssets(): void {
        // Development mode - load from Vite dev server
        wp_enqueue_script(
            'vite-main',
            'http://localhost:3000/assets/scripts/site.js',
            [],
            null,
            true
        );
        wp_script_add_data('vite-main', 'type', 'module');
        
        // In development, CSS is loaded via JS, but we can also load it directly for better reliability
        wp_enqueue_style(
            'vite-main-css',
            'http://localhost:3000/assets/styles/main.css',
            [],
            null
        );
    }

    private function enqueueProductionAssets(): void {
        $manifest = $this->getManifest();
        
        if (!$manifest) {
            return;
        }

        // Enqueue main CSS
        if (isset($manifest['assets/styles/main.css'])) {
            wp_enqueue_style(
                'theme-main',
                get_template_directory_uri() . '/dist/' . $manifest['assets/styles/main.css']['file'],
                [],
                null
            );
        }

        // Enqueue main JS
        if (isset($manifest['assets/scripts/site.js'])) {
            $entry = $manifest['assets/scripts/site.js'];
            
            wp_enqueue_script(
                'theme-main',
                get_template_directory_uri() . '/dist/' . $entry['file'],
                [],
                null,
                true
            );
            wp_script_add_data('theme-main', 'type', 'module');

            // Enqueue CSS imports from JS
            if (isset($entry['css'])) {
                foreach ($entry['css'] as $css) {
                    wp_enqueue_style(
                        'theme-main-css',
                        get_template_directory_uri() . '/dist/' . $css,
                        [],
                        null
                    );
                }
            }
        }
    }

    private function getManifest(): ?array {
        if ($this->manifest !== null) {
            return $this->manifest;
        }

        if (!file_exists($this->manifestPath)) {
            return null;
        }

        $content = file_get_contents($this->manifestPath);
        $this->manifest = $content ? json_decode($content, true) : null;

        return $this->manifest;
    }

    public function asset(string $entry): string {
        if ($this->isDev) {
            return "http://localhost:3000/{$entry}";
        }

        $manifest = $this->getManifest();
        
        if (isset($manifest[$entry])) {
            return get_template_directory_uri() . '/dist/' . $manifest[$entry]['file'];
        }

        return '';
    }
}
