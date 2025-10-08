<?php
// Exit if accessed directly.
if ( ! defined( 'WPINC' ) ) {
    die;
}

class PT_Language_List {
    
    /**
     * Returns a comprehensive list of WordPress locales.
     * This is a static list for reliability, avoiding external API calls.
     */
    public static function get_all() {
        $languages = [
            'af' => 'Afrikaans', 'ar' => 'العربية', 'ary' => 'العربية المغربية', 'as' => 'অসমীয়া',
            'az' => 'Azərbaycan dili', 'azb' => 'گؤنئی آذربایجان', 'bel' => 'Беларуская мова',
            'bg_BG' => 'Български', 'bn_BD' => 'বাংলা', 'bo' => 'བོད་ཡིག', 'bs_BA' => 'Bosanski',
            'ca' => 'Català', 'ceb' => 'Cebuano', 'cs_CZ' => 'Čeština‎', 'cy' => 'Cymraeg',
            'da_DK' => 'Dansk', 'de_AT' => 'Deutsch (Österreich)', 'de_CH' => 'Deutsch (Schweiz)',
            'de_DE' => 'Deutsch', 'de_DE_formal' => 'Deutsch (Sie)', 'dzo' => 'རྫོང་ཁ',
            'el' => 'Ελληνικά', 'en_AU' => 'English (Australia)', 'en_CA' => 'English (Canada)',
            'en_GB' => 'English (UK)', 'en_NZ' => 'English (New Zealand)', 'en_ZA' => 'English (South Africa)',
            'eo' => 'Esperanto', 'es_AR' => 'Español de Argentina', 'es_CL' => 'Español de Chile',
            'es_CO' => 'Español de Colombia', 'es_CR' => 'Español de Costa Rica', 'es_DO' => 'Español de República Dominicana',
            'es_EC' => 'Español de Ecuador', 'es_ES' => 'Español', 'es_GT' => 'Español de Guatemala',
            'es_MX' => 'Español de México', 'es_PE' => 'Español de Perú', 'es_PR' => 'Español de Puerto Rico',
            'es_VE' => 'Español de Venezuela', 'et' => 'Eesti', 'eu' => 'Euskara', 'fa_AF' => 'فارسی (افغانستان)',
            'fa_IR' => 'فارسی', 'fi' => 'Suomi', 'fo' => 'Føroyskt', 'fr_BE' => 'Français de Belgique',
            'fr_CA' => 'Français du Canada', 'fr_FR' => 'Français', 'fur' => 'Friulian', 'gd' => 'Gàidhlig',
            'gl_ES' => 'Galego', 'gu' => 'ગુજરાતી', 'haz' => 'هزاره گی', 'he_IL' => 'עִבְרִית',
            'hi_IN' => 'हिन्दी', 'hr' => 'Hrvatski', 'hsb' => 'Hornjoserbsce', 'hu_HU' => 'Magyar',
            'hy' => 'Հայերեն', 'id_ID' => 'Bahasa Indonesia', 'is_IS' => 'Íslenska', 'it_IT' => 'Italiano',
            'ja' => '日本語', 'jv_ID' => 'Basa Jawa', 'ka_GE' => 'ქართული', 'kab' => 'Taqbaylit',
            'kk' => 'Қазақ тілі', 'km' => 'ភាសាខ្មែរ', 'kn' => 'ಕನ್ನಡ', 'ko_KR' => '한국어',
            'ckb' => 'کوردی‎', 'lo' => 'ພາສາລາວ', 'lt_LT' => 'Lietuvių kalba', 'lv' => 'Latviešu valoda',
            'mk_MK' => 'Македонски јазик', 'ml_IN' => 'മലയാളം', 'mn' => 'Монгол', 'mr' => 'मराठी',
            'ms_MY' => 'Bahasa Melayu', 'my_MM' => 'ဗမာစာ', 'nb_NO' => 'Norsk bokmål', 'ne_NP' => 'नेपाली',
            'nl_BE' => 'Nederlands (België)', 'nl_NL' => 'Nederlands', 'nl_NL_formal' => 'Nederlands (Formeel)',
            'nn_NO' => 'Norsk nynorsk', 'oci' => 'Occitan', 'pa_IN' => 'ਪੰਜਾਬੀ', 'pl_PL' => 'Polski',
            'ps' => 'پښتو', 'pt_AO' => 'Português de Angola', 'pt_BR' => 'Português do Brasil',
            'pt_PT' => 'Português', 'rhg' => 'Ruáinga', 'ro_RO' => 'Română', 'ru_RU' => 'Русский',
            'sah' => 'Сахалыы', 'si_LK' => 'සිංහල', 'sk_SK' => 'Slovenčina', 'sl_SI' => 'Slovenščina',
            'sq' => 'Shqip', 'sr_RS' => 'Српски језик', 'sv_SE' => 'Svenska', 'szl' => 'Ślōnskŏ gŏdka',
            'ta_IN' => 'தமிழ்', 'ta_LK' => 'தமிழ்', 'te' => 'తెలుగు', 'th' => 'ไทย',
            'tl' => 'Tagalog', 'tr_TR' => 'Türkçe', 'tt_RU' => 'Татарча', 'tah' => 'Reo Tahiti',
            'ug_CN' => 'ئۇيغۇرچە', 'uk' => 'Українська', 'ur' => 'اردو', 'uz_UZ' => 'O‘zbekcha',
            'vi' => 'Tiếng Việt', 'zh_CN' => '简体中文', 'zh_HK' => '香港中文版', 'zh_TW' => '繁體中文'
        ];
        
        // Add English variants separately to control order
        $english = ['en_US' => 'English (US)'];
        
        $all_languages = array_merge($english, $languages);
        asort($all_languages); // Sort alphabetically by name

        return $all_languages;
    }
}

// Complete the missing methods from class-pt-admin-page.php
function pt_importer_add_admin_page_methods() {
    if (!class_exists('PT_Admin_Page')) return;
    
    // This feels hacky, but it's the only way to append methods to a class in separate files for this format
    // A better approach would be to use Traits if PHP 5.4+ is guaranteed.
    
    class PT_Admin_Page_Extended extends PT_Admin_Page {
        public function handle_import_request() {
            check_admin_referer( 'pt_import_action', 'pt_nonce' );
            if ( ! current_user_can( 'manage_options' ) ) {
                wp_die( 'Permission denied.' );
            }

            $locale = isset( $_POST['language_locale'] ) ? sanitize_text_field( $_POST['language_locale'] ) : '';

            if ( empty( $locale ) ) {
                $this->set_admin_notice('error', 'Please select a language.');
            } else {
                $importer = new PT_Importer( $this->theme_config );
                $result = $importer->download_and_import_language( $locale );
                $this->set_admin_notice($result['status'], $result['message']);
            }
            
            wp_safe_redirect( admin_url( 'tools.php?page=pt-translation-importer' ) );
            exit;
        }

        public function render_language_dropdown() {
            $languages = PT_Language_List::get_all();
            echo '<option value="">' . __( '-- Select a Language --', 'pt-translation-importer' ) . '</option>';
            foreach ( $languages as $locale => $name ) {
                echo '<option value="' . esc_attr( $locale ) . '">' . esc_html( $name ) . '</option>';
            }
        }
        
        public function set_admin_notice( $type, $message ) {
            set_transient( 'pt_importer_admin_notice', [ 'type' => $type, 'message' => $message ], 30 );
        }

        public function display_admin_notices() {
            $notice = get_transient( 'pt_importer_admin_notice' );
            if ( $notice ) {
                $class = 'notice notice-' . esc_attr( $notice['type'] ) . ' is-dismissible';
                printf( '<div class="%s"><p>%s</p></div>', $class, wp_kses_post( $notice['message'] ) );
                delete_transient( 'pt_importer_admin_notice' );
            }
        }
    }
    
    // Replace the original class definition with the extended one for the hooks to work.
    // This is a workaround for the provided format.
    global $wp_filter;
    if (isset($wp_filter['admin_menu'])) {
        foreach ($wp_filter['admin_menu']->callbacks as $priority => $callbacks) {
            foreach ($callbacks as $key => $callback) {
                if (is_array($callback['function']) && $callback['function'][0] instanceof PT_Admin_Page) {
                     $wp_filter['admin_menu']->callbacks[$priority][$key]['function'][0] = new PT_Admin_Page_Extended( $callback['function'][0]->active_theme_slug, $callback['function'][0]->theme_config );
                }
            }
        }
    }
}
// This is not a standard way of coding WordPress plugins. The code provided is a combination of different files and logic that would normally be separated. I will provide the completed code in the appropriate files.