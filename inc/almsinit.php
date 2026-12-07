<?php
/**
 * @package AlmsPlugin
 * All plugin bootup functions
 */

defined('ABSPATH') || exit;

/**
 * Initial Class
 */
class AlmsAwpBootup
{
    /**
     * Init hooks
     */
    public function __construct()
    {
        add_action('init', array($this, 'awpInit'));
        add_action('admin_init', array($this, 'awpRegisterSettings'));
        add_action('wp_enqueue_scripts', array($this, 'awpFrontEnqueue'));
        add_action('admin_enqueue_scripts', array($this, 'awpAdminEnqueue'));
        add_action('enqueue_block_editor_assets', array($this, 'awpBlockEditorAssets'));
        add_action('admin_menu', array($this, 'awpAdminPage'));
    }

    /**
     * Load textdomain and register [awp_parallax] shortcode
     */
    public function awpInit()
    {
        load_plugin_textdomain('arlen-awesome-parallax', false, dirname(plugin_basename(dirname(__FILE__))) . '/languages');
        add_shortcode('awp_parallax', array($this, 'awpShortcode'));
    }

    /**
     * Register plugin settings
     */
    public function awpRegisterSettings()
    {
        register_setting(
            'awp_settings_group',
            'awp_settings',
            array(
                'type'              => 'array',
                'sanitize_callback' => array($this, 'awpSanitizeSettings'),
                'default'           => array(
                    'respect_reduced_motion' => 1,
                    'disable_on_mobile'      => 0,
                ),
            )
        );
    }

    /**
     * Sanitize plugin settings
     *
     * @param array $input Raw settings input.
     * @return array
     */
    public function awpSanitizeSettings($input)
    {
        return array(
            'respect_reduced_motion' => !empty($input['respect_reduced_motion']) ? 1 : 0,
            'disable_on_mobile'      => !empty($input['disable_on_mobile']) ? 1 : 0,
        );
    }

    /**
     * Get plugin settings with defaults
     *
     * @return array
     */
    public static function getSettings()
    {
        $defaults = array(
            'respect_reduced_motion' => 1,
            'disable_on_mobile'      => 0,
        );
        $saved = get_option('awp_settings', array());
        return wp_parse_args(is_array($saved) ? $saved : array(), $defaults);
    }

    /**
     * Shortcode [awp_parallax effect="awp_effect1_up"]...[/awp_parallax]
     *
     * @param array       $atts    Shortcode attributes.
     * @param string|null $content Inner content.
     * @return string
     */
    public function awpShortcode($atts, $content = null)
    {
        if (empty($content)) {
            return '';
        }

        $atts = shortcode_atts(
            array(
                'effect' => 'awp_effect1_up',
                'scale'  => '',
                'delay'  => '',
                'class'  => '',
            ),
            $atts,
            'awp_parallax'
        );

        $effect_class = sanitize_html_class($atts['effect'], 'awp_effect1_up');
        $extra_class  = !empty($atts['class']) ? ' ' . sanitize_html_class($atts['class']) : '';

        $data_attrs = '';
        if ($atts['scale'] !== '' && is_numeric($atts['scale'])) {
            $scale = max(1.0, min(3.0, (float) $atts['scale']));
            $data_attrs .= ' data-awp-scale="' . esc_attr((string) $scale) . '"';
        }
        if ($atts['delay'] !== '' && is_numeric($atts['delay'])) {
            $delay = max(0.0, min(5.0, (float) $atts['delay']));
            $data_attrs .= ' data-awp-delay="' . esc_attr((string) $delay) . '"';
        }

        return '<div class="awp-parallax-wrap ' . esc_attr($effect_class . $extra_class) . '"' . $data_attrs . '>' . do_shortcode($content) . '</div>';
    }

    /**
     * Enqueue admin styles and scripts only on the AWP Effects page
     *
     * @param string $hook Current admin page hook.
     */
    public function awpAdminEnqueue($hook = '')
    {
        if ($hook !== 'toplevel_page_alms_plugin') {
            return;
        }

        wp_enqueue_style('awp-admin-style', plugins_url('../assets/awp-admin.css', __FILE__), array(), AWP_VERSION);
        wp_enqueue_script('alms_awp_js', plugins_url(AWPJS, __FILE__), array(), AWP_VERSION, true);
        wp_enqueue_script('awp-frontend-init', plugins_url('../assets/awp-frontend.js', __FILE__), array('alms_awp_js'), AWP_VERSION, true);
        wp_localize_script('awp-frontend-init', 'awpSettings', array(
            'respectReducedMotion' => false,
            'disableOnMobile'      => false,
        ));
        wp_enqueue_script('awp-admin-script', plugins_url('../assets/awp-admin.js', __FILE__), array(), AWP_VERSION, true);
    }

    /**
     * Enqueue frontend parallax library and smart initializer
     */
    public function awpFrontEnqueue()
    {
        $settings = self::getSettings();

        wp_enqueue_script('alms_awp_js', plugins_url(AWPJS, __FILE__), array(), AWP_VERSION, true);
        wp_enqueue_script('awp-frontend-init', plugins_url('../assets/awp-frontend.js', __FILE__), array('alms_awp_js'), AWP_VERSION, true);
        wp_localize_script('awp-frontend-init', 'awpSettings', array(
            'respectReducedMotion' => !empty($settings['respect_reduced_motion']),
            'disableOnMobile'      => !empty($settings['disable_on_mobile']),
        ));
    }

    /**
     * Enqueue Gutenberg Block Editor parallax control
     */
    public function awpBlockEditorAssets()
    {
        wp_enqueue_script(
            'awp-block-ext',
            plugins_url('../assets/awp-block-ext.js', __FILE__),
            array('wp-hooks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-compose', 'wp-i18n'),
            AWP_VERSION,
            true
        );
    }

    /**
     * Add admin menu page
     */
    public function awpAdminPage()
    {
        add_menu_page(
            __('Awesome Parallax Effects', 'arlen-awesome-parallax'),
            __('AWP Effects', 'arlen-awesome-parallax'),
            'manage_options',
            'alms_plugin',
            array($this, 'awpAdminPageLink'),
            'dashicons-tide',
            null
        );
    }

    /**
     * Render admin page
     */
    public function awpAdminPageLink()
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        require_once plugin_dir_path(__FILE__) . 'almsadmin.php';
    }
}
