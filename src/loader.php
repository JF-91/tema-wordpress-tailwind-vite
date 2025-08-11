<?php

namespace App;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RegexIterator;

/**
 * Theme Loader
 * Autodiscovers and instantiates classes in specific folders.
 */
class Loader {

	/** @var string[] */
	private array $folders = [ 
        'Managers',
        'Filters',
        'Services',
        'PostTypes',
        'Metaboxes'
    ];

	/** @var object[] */
	private array $instances = [];

	private static ?self $instance = null;

	private function __construct() {}

	public static function init(): self {
		if (! self::$instance) {
			self::$instance = new self();
			self::$instance->loadClasses();
		}
		return self::$instance;
	}

	private function loadClasses(): void {
		$base = __DIR__;
		foreach ($this->folders as $folder) {
			$path = $base . DIRECTORY_SEPARATOR . $folder;
			if (! is_dir($path)) {
				continue;
			}
			$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));
			$regex = new RegexIterator($iterator, '/^.+\\.php$/i', RegexIterator::GET_MATCH);
			
			foreach ($regex as $fileMatch) {
				$file = $fileMatch[0];
				// Derive FQCN from path relative to src.
				$relative = str_replace($base . DIRECTORY_SEPARATOR, '', $file);
				$class = 'App\\' . str_replace([ '/', '.php' ], [ '\\', '' ], $relative);
				
				if (!class_exists($class)) {
					require_once $file;
				}
				
				if (class_exists($class)) {
					try {
						// Skip ViteManager to avoid conflicts with AssetManager
						if (strpos($class, 'ViteManager') !== false) {
							continue;
						}
						
						$this->instances[] = new $class();
					} catch (\Throwable $e) {
						if (defined('WP_DEBUG') && WP_DEBUG) {
							error_log('[theme-loader] Failed to instantiate ' . $class . ': ' . $e->getMessage());
						}
					}
				}
			}
		}
	}

	public function getInstances(): array {
		return $this->instances;
	}
}
