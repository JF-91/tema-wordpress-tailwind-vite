<?php

namespace App\Filters;

class TwigFilters {
    
    public function __construct() {
        add_filter('timber/twig/filters', [$this, 'addFiltersToTwig']);
        add_filter('timber/twig/functions', [$this, 'addFunctionsToTwig']);
        add_filter('timber/twig/environment/options', [$this, 'updateTwigEnvironmentOptions']);
    }

    /**
     * This is where you can add your own functions to twig.
     *
     * @link https://timber.github.io/docs/v2/hooks/filters/#timber/twig/filters
     * @param array $filters an array of Twig filters.
     */
    public function addFiltersToTwig($filters) {
        $additional_filters = [
            'myfoo' => [
                'callable' => [$this, 'myfoo'],
            ],
        ];

        return array_merge($filters, $additional_filters);
    }

    /**
     * This is where you can add your own functions to twig.
     *
     * @link https://timber.github.io/docs/v2/hooks/filters/#timber/twig/functions
     * @param array $functions an array of existing Twig functions.
     */
    public function addFunctionsToTwig($functions) {
        $additional_functions = [
            'get_theme_mod' => [
                'callable' => 'get_theme_mod',
            ],
        ];

        return array_merge($functions, $additional_functions);
    }

    /**
     * Updates Twig environment options.
     *
     * @see https://twig.symfony.com/doc/2.x/api.html#environment-options
     *
     * @param array $options an array of environment options
     *
     * @return array
     */
    public function updateTwigEnvironmentOptions($options) {
        // $options['autoescape'] = true;

        return $options;
    }

    /**
     * This would return 'foo bar!'.
     *
     * @param string $text being 'foo', then returned 'foo bar!'
     */
    public function myfoo($text) {
        $text .= ' bar!';

        return $text;
    }
}
