<?php
// Exit if accessed directly.
if ( ! defined( 'WPINC' ) ) {
    die;
}

class PT_Importer {
    
    private $theme_config;
    private $debug_log = [];

    public function __construct( $theme_config ) {
        $this->theme_config = $theme_config;
    }

    public function download_and_import_language( $locale ) {
        require_once ABSPATH . 'wp-admin/includes/file.php';

        WP_Filesystem();
        global $wp_filesystem;

        $dest_theme_dir = trailingslashit( WP_LANG_DIR ) . 'themes/';
        $dest_plugin_dir = trailingslashit( WP_LANG_DIR ) . 'plugins/';

        if ( ! $wp_filesystem->is_dir( $dest_theme_dir ) && ! $wp_filesystem->mkdir( $dest_theme_dir, FS_CHMOD_DIR ) ) {
            return ['status' => 'error', 'message' => '<strong>Critical Error:</strong> Could not create directory: <code>wp-content/languages/themes/</code>. Please check folder permissions.'];
        }
        if ( ! $wp_filesystem->is_dir( $dest_plugin_dir ) && ! $wp_filesystem->mkdir( $dest_plugin_dir, FS_CHMOD_DIR ) ) {
            return ['status' => 'error', 'message' => '<strong>Critical Error:</strong> Could not create directory: <code>wp-content/languages/plugins/</code>. Please check folder permissions.'];
        }

        $base_url = $this->theme_config['url'];
        $text_domains = $this->theme_config['text_domains'];
        
        foreach ( $text_domains as $domain => $type ) {
            foreach ( ['po', 'mo'] as $ext ) {
                $filename = "{$domain}-{$locale}.{$ext}";
                $remote_url = "{$base_url}{$ext}/{$filename}";
                $this->process_file( $filename, $remote_url, $type, $dest_theme_dir, $dest_plugin_dir );
            }
        }

        return $this->generate_final_report();
    }

    private function process_file( $filename, $remote_url, $type, $dest_theme_dir, $dest_plugin_dir ) {
        global $wp_filesystem;
        
        $temp_file = download_url( $remote_url, 15 );

        if ( is_wp_error( $temp_file ) ) {
            $this->debug_log[] = [ 'file' => $filename, 'status' => 'not_found' ];
            return;
        }

        $destination_path = ( $type === 'theme' ) ? $dest_theme_dir . $filename : $dest_plugin_dir . $filename;

        if ( $wp_filesystem->move( $temp_file, $destination_path, true ) ) {
            $this->debug_log[] = [ 'file' => $filename, 'status' => 'success' ];
        } else {
            $this->debug_log[] = [ 'file' => $filename, 'status' => 'move_failed' ];
            $wp_filesystem->delete( $temp_file );
        }
    }

    private function generate_final_report() {
        $success_count = 0;
        $not_found_count = 0;
        $failed_count = 0;
        $html_report = '<ul style="margin: 0; list-style-type: none; font-family: monospace; font-size: 13px;">';

        foreach($this->debug_log as $log) {
            switch($log['status']) {
                case 'success':
                    $success_count++;
                    $html_report .= '<li><span style="color: #46b450; margin-right: 5px;">✔</span>' . esc_html($log['file']) . '</li>';
                    break;
                case 'not_found':
                    $not_found_count++;
                    $html_report .= '<li><span style="color: #ffb900; margin-right: 5px;">!</span>' . esc_html($log['file']) . ' (Not found on server)</li>';
                    break;
                case 'move_failed':
                    $failed_count++;
                    $html_report .= '<li><span style="color: #dc3232; margin-right: 5px;">✖</span>' . esc_html($log['file']) . ' (Move failed)</li>';
                    break;
            }
        }
        $html_report .= '</ul>';

        if ( $success_count > 0 ) {
            $status = ($failed_count > 0) ? 'warning' : 'success';
            $message = sprintf('<strong>Import Complete:</strong> %d files were successfully installed.', $success_count);
            if ($failed_count > 0) {
                 $message .= sprintf(' %d files failed to be moved.', $failed_count);
            }
             if ($not_found_count > 0) {
                 $message .= sprintf(' %d files could not be found on the server.', $not_found_count);
            }
            $message .= '<hr style="margin: 10px 0; border: 0; border-top: 1px solid #ddd;">' . $html_report;
            return ['status' => $status, 'message' => $message];
        }

        return ['status' => 'error', 'message' => '<strong>Import Failed.</strong> No matching files were found on the server or they could not be installed. Please review the report below.<hr>' . $html_report];
    }
}