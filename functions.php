<?php

/**
 * Functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @link https://github.com/timber/starter-theme
 */

namespace App;

use Timber\Timber;
use App\Loader;
use BlockLoader\BlockAutoLoader;

// Load Composer dependencies.
require_once __DIR__ . '/vendor/autoload.php';

Timber::init();

// Initialize theme Loader (auto-discovers and instantiates classes).
Loader::init();

// Initialize Block Auto Loader (separado del sistema src/)
require_once __DIR__ . '/blocks/BlockAutoLoader.php';
BlockAutoLoader::init();

