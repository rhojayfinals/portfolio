<?php

/**
 * Helpers used by the portfolio views.
 * Loaded by the Home controller ($helpers = ['portfolio']).
 */

if (! function_exists('img_slot')) {
    /**
     * Image box that shows a dashed placeholder until the image file exists in public/.
     */
    function img_slot(string $path, string $label, string $class = ''): string
    {
        return '<div class="slot' . ($class !== '' ? ' ' . esc($class, 'attr') : '') . '"><span>Add image:<br>' . esc($path) . '</span>'
            . '<img src="' . esc(base_url($path), 'attr') . '" alt="' . esc($label, 'attr') . '" onerror="this.remove()"></div>';
    }
}

if (! function_exists('github_url')) {
    /**
     * Returns the GitHub profile link from the social links list.
     */
    function github_url(array $socials): string
    {
        foreach ($socials as $social) {
            if ($social['name'] === 'GitHub') {
                return $social['url'];
            }
        }

        return '#';
    }
}
