<?php

namespace App\Filters;

/**
 * Block Filters
 * Manages which blocks are available in the editor
 */
class BlockFilters {

    /**
     * Initialize the filters
     */
    public function __construct() {
        add_filter('allowed_block_types_all', [$this, 'filterAllowedBlocks'], 10, 2);
        add_filter('block_categories_all', [$this, 'addCustomBlockCategory'], 10, 2);
    }

    /**
     * Filter allowed blocks to only show custom blocks and minimal core blocks
     */
    public function filterAllowedBlocks($allowed_blocks, $editor_context) {
        // Get all registered blocks
        $registered_blocks = \WP_Block_Type_Registry::get_instance()->get_all_registered();
        
        $allowed = [];
        
        // Add allowed core blocks from configuration
        $allowedCoreBlocks = BlockFilterConfig::getAllowedCoreBlocks();
        foreach ($allowedCoreBlocks as $coreBlock) {
            if (isset($registered_blocks[$coreBlock]) && !BlockFilterConfig::isBlockDisabled($coreBlock)) {
                $allowed[] = $coreBlock;
            }
        }
        
        // Add custom blocks (blocks that start with our theme prefix or are in our blocks directory)
        foreach ($registered_blocks as $block_name => $block_type) {
            // Skip if block is disabled
            if (BlockFilterConfig::isBlockDisabled($block_name)) {
                continue;
            }
            
            // Allow blocks that start with our theme namespace
            if (strpos($block_name, 'john/') === 0) {
                $allowed[] = $block_name;
                continue;
            }
            
            // Allow blocks from our blocks directory
            if ($this->isCustomBlock($block_name, $block_type)) {
                $allowed[] = $block_name;
            }
        }
        
        // Remove duplicates
        $allowed = array_unique($allowed);
        
        /**
         * Filter the final allowed blocks list
         * 
         * @param array $allowed Array of allowed block names
         * @param object $editor_context The editor context
         */
        return apply_filters('john_final_allowed_blocks', $allowed, $editor_context);
    }

    /**
     * Check if a block is from our custom blocks directory
     */
    private function isCustomBlock(string $blockName, $blockType): bool {
        // Check if the block has a file property pointing to our blocks-build directory
        if (isset($blockType->file) && is_string($blockType->file)) {
            $blocksPath = get_template_directory() . '/blocks-build/';
            return strpos($blockType->file, $blocksPath) !== false;
        }
        
        return false;
    }

    /**
     * Add custom block category
     */
    public function addCustomBlockCategory($categories, $editor_context) {
        // Add our custom category at the beginning
        array_unshift($categories, [
            'slug'  => 'john-blocks',
            'title' => 'John Custom Blocks',
            'icon'  => 'admin-customizer',
        ]);
        
        return $categories;
    }
}
