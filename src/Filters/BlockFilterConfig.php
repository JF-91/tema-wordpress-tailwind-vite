<?php

namespace App\Filters;

/**
 * Block Filter Configuration
 * Configuration for allowed blocks in the editor
 */
class BlockFilterConfig {

    /**
     * Predefined block sets
     */
    public const MINIMAL_BLOCKS = [
        'core/paragraph',
        'core/heading',
        'core/image',
    ];

    public const COMMON_BLOCKS = [
        'core/paragraph',
        'core/heading',
        'core/image',
        'core/list',
        'core/quote',
        'core/separator',
        'core/spacer',
        'core/columns',
        'core/column',
        'core/group',
    ];

    public const EXTENDED_BLOCKS = [
        'core/paragraph',
        'core/heading',
        'core/image',
        'core/list',
        'core/quote',
        'core/separator',
        'core/spacer',
        'core/columns',
        'core/column',
        'core/group',
        'core/cover',
        'core/media-text',
        'core/buttons',
        'core/button',
        'core/gallery',
        'core/video',
        'core/audio',
        'core/table',
    ];

    /**
     * Blocks to completely disable (even if they match other criteria)
     */
    public const DISABLED_BLOCKS = [
        'core/embed',
        'core/html',
        'core/code',
        'core/preformatted',
        'core/verse',
        'core/pullquote',
        'core/calendar',
        'core/archives',
        'core/categories',
        'core/latest-comments',
        'core/latest-posts',
        'core/page-list',
        'core/rss',
        'core/search',
        'core/tag-cloud',
        'core/loginout',
    ];

    /**
     * Get the current configuration for allowed core blocks
     */
    public static function getAllowedCoreBlocks(): array {
        /**
         * Filter the allowed core blocks
         * 
         * @param array $blocks Array of allowed core block names
         */
        return apply_filters('john_allowed_core_blocks', self::COMMON_BLOCKS);
    }

    /**
     * Get disabled blocks
     */
    public static function getDisabledBlocks(): array {
        /**
         * Filter the disabled blocks
         * 
         * @param array $blocks Array of disabled block names
         */
        return apply_filters('john_disabled_blocks', self::DISABLED_BLOCKS);
    }

    /**
     * Check if a block should be disabled
     */
    public static function isBlockDisabled(string $blockName): bool {
        return in_array($blockName, self::getDisabledBlocks());
    }
}
