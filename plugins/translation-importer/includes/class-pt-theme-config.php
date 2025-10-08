<?php
// Exit if accessed directly.
if ( ! defined( 'WPINC' ) ) {
    die;
}

class PT_Theme_Config {

    public static function get_config( $theme_slug ) {
        if ( ! $theme_slug ) {
            return null;
        }

        $all_configs = [
            'workscout' => [
                'name' => 'WorkScout',
                'url' => 'https://purethemes.net/workscout-theme-translations/',
                'support_url' => 'https://themeforest.net/item/workscout-job-board-wordpress-theme/13591801/support/contact',
                'text_domains' => [
                    'workscout'                     => 'theme',
                    'workscout_core'                => 'plugin',
                    'workscout_elementor'           => 'plugin',
                    'workscout-freelancer'          => 'plugin',
                    'wp-job-manager'                => 'plugin',
                    'wp-job-manager-alerts'         => 'plugin',
                    'wp-job-manager-applications'   => 'plugin',
                    'wp-job-manager-bookmarks'      => 'plugin',
                    'wp-job-manager-resumes'        => 'plugin',
                    'wp-job-manager-wc-paid-listings' => 'plugin',
                ]
            ],
            'listeo' => [
                'name' => 'Listeo',
                'url' => 'https://purethemes.net/listeo-theme-translations/',
                'support_url' => 'https://themeforest.net/item/listeo-directory-listings-wordpress-theme/23239259/support/contact',
                'text_domains' => [
                    'listeo'            => 'theme',
                    'listeo_core'       => 'plugin', // CORRECTED
                    'listeo_elementor'  => 'plugin', // CORRECTED
                ]
            ]
        ];

        return $all_configs[$theme_slug] ?? null;
    }
}