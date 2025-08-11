<?php

namespace App\Filters;

use Timber\Timber;

class TimberContext {
    
    public function __construct() {
        add_filter('timber/context', [$this, 'addToContext']);
    }

    public function addToContext(array $context): array {
        $context['foo'] = 'bar';
        $context['stuff'] = 'I am a value set in your functions.php file';
        $context['notes'] = 'These values are available everytime you call Timber::context();';
        $context['menu'] = Timber::get_menu('primary_navigation');
        $context['site'] = $this;

        return $context;
    }
}
