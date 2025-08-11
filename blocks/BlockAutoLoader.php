<?php

namespace BlockLoader;

/**
 * Simple WordPress Block Auto Loader
 * Automatically discovers and registers WordPress blocks with block.json
 */
class BlockAutoLoader {

    /**
     * Singleton instance
     */
    private static ?self $instance = null;

    /**
     * Blocks directory path
     */
    private string $blocksPath;

    /**
     * Initialize the BlockAutoLoader
     */
    private function __construct() {
        $this->blocksPath = get_template_directory() . '/blocks-build';
        add_action('init', [$this, 'registerBlocks']);
    }

    /**
     * Get singleton instance
     */
    public static function init(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        
        return self::$instance;
    }

    /**
     * Discover and register all blocks
     */
    public function registerBlocks(): void {
        if (!is_dir($this->blocksPath)) {
            return;
        }

        $blockDirectories = glob($this->blocksPath . '/*', GLOB_ONLYDIR);
        
        if (empty($blockDirectories)) {
            return;
        }

        foreach ($blockDirectories as $blockDirectory) {
            $this->registerBlock($blockDirectory);
        }
    }

    /**
     * Register a single block if it has block.json
     */
    private function registerBlock(string $blockPath): void {
        $blockJsonPath = $blockPath . '/block.json';
        
        if (!file_exists($blockJsonPath)) {
            return;
        }

        register_block_type($blockPath);
    }
}
