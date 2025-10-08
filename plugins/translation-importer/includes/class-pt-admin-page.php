<?php
// Exit if accessed directly.
if ( ! defined( 'WPINC' ) ) {
    die;
}

class PT_Admin_Page {

    private $active_theme_slug;
    private $theme_config;

    public function __construct( $active_theme_slug, $theme_config ) {
        $this->active_theme_slug = $active_theme_slug;
        $this->theme_config = $theme_config;

        add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );
        add_action( 'admin_post_pt_import_language', [ $this, 'handle_import_request' ] );
        add_action( 'wp_ajax_pt_check_language_availability', [ $this, 'ajax_check_availability' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
    }

    public function add_admin_menu() {
        add_menu_page(
            __( 'Translation Importer', 'pt-translation-importer' ),
            __( 'Translations Importer', 'pt-translation-importer' ),
            'manage_options',
            'pt-translation-importer',
            [ $this, 'render_admin_page' ],
            'dashicons-translation',
            80
        );
    }
    
    public function enqueue_scripts( $hook ) {
        if ( 'toplevel_page_pt-translation-importer' !== $hook || ! $this->active_theme_slug ) {
            return;
        }
        
        wp_enqueue_style( 'dashicons' );
        
        wp_localize_script( 'jquery-core', 'ptImporter', [
            'ajax_url'    => admin_url( 'admin-ajax.php' ),
            'nonce'       => wp_create_nonce( 'pt_importer_nonce' ),
            'site_locale' => get_locale(),
        ]);
    }

    public function render_admin_page() {
        ?>
        <style>
            #pt-importer-card { margin-top: 20px; max-width: 600px; border-radius: 5px; box-shadow: 0 3px 10px #00000010; border: none; padding: 20px 15px 0 15px; }
            #pt-importer-card .inside { padding: 1px 16px 16px; }
            #pt-importer-card h2.title { font-size: 1.3em; padding: 12px 16px; margin: 0; display: flex; align-items: center; }
            #pt-importer-card h2.title .dashicons { margin-right: 8px; }
            #pt-importer-card p { font-size: 14px; }
            #pt-importer-card select { padding: 3px 10px; margin-right: 4px; width: 100%; max-width: 100%; }
            .pt-notice { border-left-width: 4px; border-left-style: solid; padding: 10px 12px; margin: 15px 0; box-shadow: 0 1px 1px 0 rgba(0,0,0,.1); }
            .pt-notice p { margin: 0; padding: 0; }
            .pt-notice p + p { margin-top: 8px; }
            .pt-notice.pt-notice-success { border-left-color: #46b450; background: #46b45010; }
            .pt-notice.pt-notice-warning { border-left-color: #ffb900; background: #ffb90010; }
            .pt-notice.pt-notice-error { border-left-color: #dc3232; background: #dc323210; }
            .pt-notice.pt-notice-info { border-left-color: #72aee6; background: #72aee610; }
            .pt-spinner { float: none; vertical-align: middle; margin-top: 3px; margin-left: 5px; }
        </style>
        <div class="wrap">
            <h1>
                <?php _e( 'Translation Importer', 'pt-translation-importer' ); ?>
            </h1>
            
            <?php if ( ! $this->active_theme_slug ) : ?>
                <div class="notice notice-error card"><p><?php _e( 'This plugin requires the WorkScout or Listeo theme to be active.', 'pt-translation-importer' ); ?></p></div>
                <?php return; ?>
            <?php endif; ?>

            <div id="pt-importer-card" class="card">
                <h2 class="title">
                    <span class="dashicons dashicons-translation"></span>
                    <?php printf( __( 'Install Translations for %s', 'pt-translation-importer' ), esc_html( $this->theme_config['name'] ) ); ?>
                </h2>
                <div class="inside">
                    
                    <div id="pt-import-results"><?php $this->display_admin_notices(); ?></div>

                    <p><?php _e( 'Select a language from the list below. The importer will check if translations are available and then download and install all necessary files for your theme and its plugins.', 'pt-translation-importer' ); ?></p>

                    <form id="pt-importer-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                        <input type="hidden" name="action" value="pt_import_language">
                        <?php wp_nonce_field( 'pt_import_action', 'pt_nonce' ); ?>
                        
                        <div style="display: flex; align-items: center; margin-top: 20px;">
                            <select id="language_locale" name="language_locale">
                                <?php $this->render_language_dropdown(); ?>
                            </select>
                            <span id="pt-spinner" class="spinner pt-spinner"></span>
                        </div>
                        
                        <div id="pt-available-notice" class="pt-notice pt-notice-success" style="display: none;">
                            <p><?php _e( 'Translations for this language are available. Click the button below to install them.', 'pt-translation-importer' ); ?></p>
                        </div>
                        
                        <div id="pt-english-notice" class="pt-notice pt-notice-info" style="display: none;">
                            <p><?php _e( 'English is the default language of the theme and does not need to be installed.', 'pt-translation-importer' ); ?></p>
                        </div>
                        
                        <div id="pt-mismatch-notice" class="pt-notice pt-notice-warning" style="display: none;">
                            <p>
                                <strong><?php _e( 'Potential Mismatch Detected!', 'pt-translation-importer' ); ?></strong><br>
                                <?php _e( 'Your site language is', 'pt-translation-importer' ); ?> <code id="pt-site-locale-val"></code>, <?php _e( 'but the available version is', 'pt-translation-importer' ); ?> <code id="pt-selected-locale-val"></code>.
                            </p>
                             <p>
                                <?php _e( 'For the translation to work correctly, you can change your site language in', 'pt-translation-importer' ); ?>
                                <a href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>" target="_blank"><?php _e( 'Settings → General', 'pt-translation-importer' ); ?></a>.
                            </p>
                            <p>
                                <?php printf(
                                    __( 'Alternatively, if you need the specific %s version, our team can prepare it for you. Please <a href="%s" target="_blank" rel="noopener">submit a support ticket</a> to make a request.', 'pt-translation-importer' ),
                                    '<code id="pt-needed-locale-val"></code>',
                                    esc_url( $this->theme_config['support_url'] )
                                ); ?>
                            </p>
                        </div>
                        
                        <div id="pt-unavailable-notice" class="pt-notice pt-notice-warning" style="display: none;">
                            <p><?php _e( 'A translation for the selected language is not yet available.', 'pt-translation-importer' ); ?></p>
                            <p>
                                <?php printf(
                                    __( 'However, our team can prepare it for you. Please <a href="%s" target="_blank" rel="noopener">submit a support ticket</a> to make a request.', 'pt-translation-importer' ),
                                    esc_url( $this->theme_config['support_url'] )
                                ); ?>
                            </p>
                        </div>

                        <?php submit_button( __( 'Download and Install', 'pt-translation-importer' ), 'primary', 'submit', true, ['disabled' => 'disabled'] ); ?>
                    </form>
                </div>
            </div>
        </div>
        <script>
        jQuery(document).ready(function($) {
            const select = $('#language_locale');
            const spinner = $('#pt-spinner');
            const unavailableNotice = $('#pt-unavailable-notice');
            const availableNotice = $('#pt-available-notice');
            const englishNotice = $('#pt-english-notice');
            const mismatchNotice = $('#pt-mismatch-notice');
            const submitButton = $('#submit');
            const resultsDiv = $('#pt-import-results');
            const siteLocale = ptImporter.site_locale;

            // Define the change event handler first.
            select.on('change', function() {
                const locale = $(this).val();
                
                // Reset UI state
                submitButton.prop('disabled', true);
                unavailableNotice.hide();
                availableNotice.hide();
                englishNotice.hide();
                mismatchNotice.hide();
                resultsDiv.hide(); 

                if (!locale) { return; }
                
                // Handle English Variants
                if (locale.startsWith('en_')) {
                    englishNotice.show();
                    return;
                }
                
                spinner.addClass('is-active');

                // Check Availability via AJAX
                $.post(ptImporter.ajax_url, {
                    action: 'pt_check_language_availability',
                    _ajax_nonce: ptImporter.nonce,
                    locale: locale,
                }).done(function(response) {
                    if (response.success && response.data.available) {
                        // File exists on the server. NOW check for mismatch.
                        const siteBaseLang = siteLocale.split('_')[0];
                        const selectedBaseLang = locale.split('_')[0];
                        
                        if (locale !== siteLocale && siteBaseLang === selectedBaseLang) {
                            // Mismatch found AND file is available. Show the specific mismatch notice.
                            mismatchNotice.find('#pt-site-locale-val').text(siteLocale);
                            mismatchNotice.find('#pt-selected-locale-val').text(locale);
                            mismatchNotice.find('#pt-needed-locale-val').text(siteLocale);
                            mismatchNotice.show();
                        } else {
                            // No mismatch, everything is perfect. Show the standard available notice.
                            availableNotice.show();
                        }
                        submitButton.prop('disabled', false); // Enable button in both "available" cases.
                    } else {
                        // File does NOT exist on the server. Just show the unavailable notice.
                        unavailableNotice.show();
                    }
                }).always(function() {
                    spinner.removeClass('is-active');
                });
            });

            // Pre-select the dropdown to the user's language.
            select.val(siteLocale);
            
            // Check if a results message is already visible from a redirect.
            if (resultsDiv.children().length === 0) {
                // If the results area is EMPTY, it's a fresh visit. Trigger the check.
                select.trigger('change');
            }
        });
        </script>
        <?php
    }

    public function ajax_check_availability() {
        check_ajax_referer( 'pt_importer_nonce' );
        $locale = isset( $_POST['locale'] ) ? sanitize_text_field( $_POST['locale'] ) : '';
        if ( empty( $locale ) || ! $this->theme_config ) { wp_send_json_error(); }
        $theme_text_domain = $this->active_theme_slug;
        $check_filename = "{$theme_text_domain}-{$locale}.mo";
        $url_to_check = $this->theme_config['url'] . 'mo/' . $check_filename;
        $response = wp_remote_head( $url_to_check, ['timeout' => 10] );
        if ( 200 === wp_remote_retrieve_response_code( $response ) ) {
            wp_send_json_success( ['available' => true] );
        } else {
            wp_send_json_success( ['available' => false] );
        }
    }
    
    public function handle_import_request() {
        if ( ! isset( $_POST['pt_nonce'] ) || ! wp_verify_nonce( $_POST['pt_nonce'], 'pt_import_action' ) ) {
            wp_die('Security check failed.');
        }
        if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Permission denied.' ); }
        $locale = isset( $_POST['language_locale'] ) ? sanitize_text_field( $_POST['language_locale'] ) : '';
        if ( empty( $locale ) || ! $this->theme_config ) {
            $this->set_admin_notice('error', 'Invalid request.');
        } else {
            $importer = new PT_Importer( $this->theme_config );
            $result = $importer->download_and_import_language( $locale );
            $this->set_admin_notice($result['status'], $result['message']);
        }
        wp_safe_redirect( admin_url( 'admin.php?page=pt-translation-importer' ) );
        exit;
    }

    private function render_language_dropdown() {
        $languages = PT_Language_List::get_all();
        echo '<option value="">' . __( '-- Select a Language --', 'pt-translation-importer' ) . '</option>';
        foreach ( $languages as $locale => $name ) {
            echo '<option value="' . esc_attr( $locale ) . '">' . esc_html( $name ) . '</option>';
        }
    }
    
    private function set_admin_notice( $type, $message ) {
        set_transient( 'pt_importer_admin_notice', [ 'type' => $type, 'message' => $message ], 30 );
    }

    private function display_admin_notices() {
        $notice = get_transient( 'pt_importer_admin_notice' );
        if ( $notice ) {
            $class = 'pt-notice pt-notice-' . esc_attr( $notice['type'] );
            printf( '<div class="%s">%s</div>', $class, wp_kses_post( $notice['message'], [ 'p' => [], 'ul' => ['style' => true], 'li' => ['style' => true], 'span' => ['style' => true], 'hr' => ['style' => true], 'strong' => [], 'br' => [], 'code' => [], 'a' => ['href' => true, 'target' => true, 'rel' => true] ] ) );
            delete_transient( 'pt_importer_admin_notice' );
        }
    }
}