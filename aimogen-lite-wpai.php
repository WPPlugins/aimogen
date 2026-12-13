<?php
/*
 * WordPress 7.0 AI integration (free version of Aimogen Pro's connectors module).
 *
 * WordPress 7.0 ships an AI Client, a Connectors screen (Settings > Connectors) and the
 * Abilities API. With "Let WordPress AI use Aimogen's API keys" turned on, this module:
 *
 *   1. registers AI Client adapters for the providers Aimogen holds keys for (OpenAI,
 *      Anthropic, Google, OpenRouter, Perplexity, Groq, NVIDIA, xAI, Hugging Face, Ollama),
 *      so WordPress AI features can use them, including providers without an official
 *      "AI Provider" plugin;
 *   2. lists those providers on the Connectors screen and keeps their keys in sync with
 *      Aimogen's API Keys tab, in both directions;
 *   3. tells the WordPress "AI" plugin that credentials are present.
 *
 * Separately, and whether or not that setting is on, it registers abilities (Abilities API)
 * that let WordPress AI agents and MCP clients use Aimogen: generate text and write an
 * In Short summary for a post.
 *
 * Pro compatibility: the on/off switch is stored in the same option Pro uses
 * (aiomatic_wp_ai_connectors_mode), so the choice carries over. With Pro active, Pro's
 * module runs instead.
 */
defined('ABSPATH') or die();

aimogen_lite_boot(array('Aimogen_Lite_WP_AI', 'init'));

class Aimogen_Lite_WP_AI
{
    const OPTION_MODE = 'aiomatic_wp_ai_connectors_mode';

    /** Reentrance guard for the two-way key sync. */
    private static $syncing = false;

    /** Providers and the key of their credential in aimogen_Main_Settings. */
    private static $providers = array(
        'openai'      => array('name' => 'OpenAI', 'key' => 'app_id', 'url' => 'https://platform.openai.com/api-keys'),
        'anthropic'   => array('name' => 'Anthropic', 'key' => 'app_id_claude', 'url' => 'https://console.anthropic.com/settings/keys'),
        'google'      => array('name' => 'Google', 'key' => 'app_id_google', 'url' => 'https://aistudio.google.com/api-keys'),
        'openrouter'  => array('name' => 'OpenRouter', 'key' => 'app_id_openrouter', 'url' => 'https://openrouter.ai/keys'),
        'perplexity'  => array('name' => 'Perplexity', 'key' => 'app_id_perplexity', 'url' => 'https://www.perplexity.ai/settings/api'),
        'groq'        => array('name' => 'Groq', 'key' => 'app_id_groq', 'url' => 'https://console.groq.com/keys'),
        'nvidia'      => array('name' => 'NVIDIA', 'key' => 'app_id_nvidia', 'url' => 'https://build.nvidia.com/'),
        'xai'         => array('name' => 'xAI', 'key' => 'app_id_xai', 'url' => 'https://console.x.ai/'),
        'huggingface' => array('name' => 'Hugging Face', 'key' => 'app_id_huggingface', 'url' => 'https://huggingface.co/settings/tokens'),
        'ollama'      => array('name' => 'Ollama', 'key' => 'ollama_url', 'url' => ''),
    );

    public static function init()
    {
        add_filter('aimogen_lite_settings_tabs', array(__CLASS__, 'settings_tab'));
        // The switch is a main settings checkbox, mirrored into the option Pro uses.
        add_action('update_option_aimogen_Main_Settings', array(__CLASS__, 'on_settings_saved'), 5, 2);
        add_action('add_option_aimogen_Main_Settings', array(__CLASS__, 'on_settings_added'), 5, 2);

        add_action('wp_abilities_api_categories_init', array(__CLASS__, 'register_ability_category'));
        add_action('wp_abilities_api_init', array(__CLASS__, 'register_abilities'));

        if (!self::is_managed()) {
            return;
        }
        // Priority 5: before core pushes connector keys to the AI Client at init@20.
        add_action('init', array(__CLASS__, 'register_ai_client_providers'), 5);
        add_action('wp_connectors_init', array(__CLASS__, 'customize_registry'), 1000);
        add_action('updated_option', array(__CLASS__, 'bridge_connector_key'), 10, 3);
        add_action('added_option', array(__CLASS__, 'bridge_added_connector_key'), 10, 2);
        add_action('update_option_aimogen_Main_Settings', array(__CLASS__, 'mirror_settings_to_connectors'), 10, 2);
        add_action('admin_init', array(__CLASS__, 'initial_sync'), 99);
        add_filter('script_module_data_options-connectors-wp-admin', array(__CLASS__, 'mark_connectors_connected'), 1000);
        add_filter('wpai_has_ai_credentials', array(__CLASS__, 'declare_credentials_present'), 1000, 1);
        add_filter('wpai_pre_has_valid_credentials_check', '__return_true', 1000, 1);
        foreach (array_keys(self::$providers) as $id) {
            add_filter('wpai_is_' . $id . '_connector_configured', array(__CLASS__, 'declare_connector_configured'), 1000, 2);
        }
    }

    /* ------------------------------------------------------------------ */
    /* State                                                              */
    /* ------------------------------------------------------------------ */

    public static function is_supported()
    {
        return class_exists('WP_Connector_Registry') && (!function_exists('wp_supports_ai') || wp_supports_ai());
    }

    public static function is_managed()
    {
        return get_option(self::OPTION_MODE, 'observe') === 'managed' && self::is_supported();
    }

    private static function settings()
    {
        return aimogen_lite_main_settings();
    }

    private static function first_line($value)
    {
        foreach (preg_split('/\r\n|\r|\n/', (string) $value) as $line) {
            if (trim($line) !== '') {
                return trim($line);
            }
        }
        return '';
    }

    /** The first key for a provider (Aimogen allows several, one per line). */
    public static function credential($id)
    {
        if (!isset(self::$providers[$id])) {
            return '';
        }
        $settings = self::settings();
        $key = self::$providers[$id]['key'];
        return self::first_line(isset($settings[$key]) ? (string) $settings[$key] : '');
    }

    private static function option_name($id)
    {
        return 'connectors_ai_' . str_replace('-', '_', $id) . '_api_key';
    }

    /** The plugin's model lists for a provider, split by capability. */
    public static function models_for($id)
    {
        $text = array();
        $image = array();
        switch ($id) {
            case 'openai':
                $text = defined('AIMOGEN_MODELS_CHAT') ? AIMOGEN_MODELS_CHAT : array();
                $image = defined('AIMOGEN_DALLE_IMAGE_MODELS') ? AIMOGEN_DALLE_IMAGE_MODELS : array();
                break;
            case 'anthropic':
                $text = defined('AIMOGEN_CLAUDE_MODELS') ? AIMOGEN_CLAUDE_MODELS : array();
                break;
            case 'google':
                $text = defined('AIMOGEN_GOOGLE_MODELS') ? AIMOGEN_GOOGLE_MODELS : array();
                $image = defined('AIMOGEN_GOOGLE_IMAGE_MODELS') ? AIMOGEN_GOOGLE_IMAGE_MODELS : array();
                break;
            case 'perplexity':
                $text = defined('AIMOGEN_PERPLEXITY_MODELS') ? AIMOGEN_PERPLEXITY_MODELS : array();
                break;
            case 'groq':
                $text = defined('AIMOGEN_GROQ_MODELS') ? AIMOGEN_GROQ_MODELS : array();
                break;
            case 'nvidia':
                $text = defined('AIMOGEN_NVIDIA_MODELS') ? AIMOGEN_NVIDIA_MODELS : array();
                break;
            case 'xai':
                $text = defined('AIMOGEN_XAI_MODELS') ? AIMOGEN_XAI_MODELS : array();
                break;
        }
        return array(
            'text'  => array_values(array_filter(array_unique(array_map('strval', (array) $text)))),
            'image' => array_values(array_filter(array_unique(array_map('strval', (array) $image)))),
        );
    }

    /* ------------------------------------------------------------------ */
    /* Switch                                                             */
    /* ------------------------------------------------------------------ */

    public static function on_settings_added($option, $value)
    {
        self::on_settings_saved(array(), $value);
    }

    public static function on_settings_saved($old_value, $value)
    {
        // Only the settings form decides; key syncs and other writes leave the switch alone.
        if (self::$syncing || !is_array($value) || !isset($_POST['option_page']) || $_POST['option_page'] !== 'aimogen_option_group') { // phpcs:ignore WordPress.Security.NonceVerification -- options.php checked the nonce.
            return;
        }
        $on = isset($value['wpai_connectors']) && $value['wpai_connectors'] === 'on';
        $current = get_option(self::OPTION_MODE, 'observe');
        if ($on && $current !== 'managed') {
            update_option(self::OPTION_MODE, 'managed', false);
            self::mirror_settings_to_connectors(array(), $value, true);
        } elseif (!$on && $current === 'managed') {
            update_option(self::OPTION_MODE, 'observe', false);
        }
    }

    /* ------------------------------------------------------------------ */
    /* AI Client, Connectors screen, WordPress AI plugin                 */
    /* ------------------------------------------------------------------ */

    public static function register_ai_client_providers()
    {
        if (!class_exists('WordPress\\AiClient\\AiClient')) {
            return;
        }
        require_once dirname(__FILE__) . '/aimogen-lite-wpai-providers.php';
        Aimogen_Lite_WPAI_Providers::register();
    }

    /** List Aimogen's providers on the Connectors screen, replacing the core defaults. */
    public static function customize_registry($registry)
    {
        if (!is_object($registry) || !method_exists($registry, 'register')) {
            return;
        }
        foreach (self::$providers as $id => $config) {
            try {
                if ($registry->is_registered($id)) {
                    $registry->unregister($id);
                }
                $constant = strtoupper(str_replace('-', '_', $id)) . '_API_KEY';
                $auth = array(
                    'method'        => 'api_key',
                    'setting_name'  => self::option_name($id),
                    'constant_name' => $constant,
                    'env_var_name'  => $constant,
                    'credentials_url' => $config['url'] !== '' ? $config['url'] : admin_url('admin.php?page=aimogen_admin_settings#tab-2'),
                );
                if (self::credential($id) !== '') {
                    /* translators: %s: provider name */
                    $description = $id === 'ollama' ? __('Using the Ollama server URL set in Aimogen.', 'aimogen') : sprintf(__('Using the %s API key set in Aimogen.', 'aimogen'), $config['name']);
                } else {
                    /* translators: %s: provider name */
                    $description = sprintf(__('Add a %s API key here or in Aimogen > Settings > API Keys.', 'aimogen'), $config['name']);
                }
                $registry->register($id, array(
                    'name'           => $config['name'] . ' via Aimogen',
                    'description'    => $description,
                    'type'           => 'ai_provider',
                    'authentication' => $auth,
                    'plugin'         => array('file' => plugin_basename(dirname(__FILE__) . '/aimogen.php'), 'is_active' => '__return_true'),
                ));
            } catch (\Throwable $e) {
                aimogen_log_to_file('WordPress AI: connector registration failed for ' . $id . ': ' . $e->getMessage());
            }
        }
    }

    public static function bridge_added_connector_key($option, $value)
    {
        self::bridge_connector_key($option, null, $value);
    }

    /** A key entered on the Connectors screen goes to Aimogen's settings too. */
    public static function bridge_connector_key($option, $old_value, $value)
    {
        if (self::$syncing || strncmp((string) $option, 'connectors_ai_', 14) !== 0 || substr((string) $option, -8) !== '_api_key') {
            return;
        }
        $slug = substr($option, 14, -8);
        $id = null;
        foreach (array_keys(self::$providers) as $candidate) {
            if (str_replace('-', '_', $candidate) === $slug) {
                $id = $candidate;
            }
        }
        if ($id === null) {
            return;
        }
        $new_key = is_scalar($value) ? trim((string) $value) : '';
        $settings = self::settings();
        $field = self::$providers[$id]['key'];
        $current = isset($settings[$field]) ? (string) $settings[$field] : '';
        // Core empties connector options it has no adapter for; never let that wipe a key.
        if ($new_key === '' || $new_key === self::first_line($current)) {
            return;
        }
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $current)), 'strlen'));
        if (!empty($lines)) {
            array_shift($lines);
        }
        array_unshift($lines, $new_key);
        $settings[$field] = implode("\n", $lines);
        self::$syncing = true;
        update_option('aimogen_Main_Settings', $settings);
        self::$syncing = false;
    }

    /** Aimogen's keys go to the Connectors screen options. */
    public static function mirror_settings_to_connectors($old_value, $new_value, $force = false)
    {
        if (self::$syncing || !is_array($new_value) || (!$force && !self::is_managed())) {
            return;
        }
        self::$syncing = true;
        foreach (self::$providers as $id => $config) {
            $key = isset($new_value[$config['key']]) ? self::first_line((string) $new_value[$config['key']]) : '';
            if (get_option(self::option_name($id), '') !== $key) {
                update_option(self::option_name($id), $key, false);
            }
        }
        self::$syncing = false;
    }

    public static function initial_sync()
    {
        self::mirror_settings_to_connectors(array(), self::settings());
    }

    private static function provider_connected($id)
    {
        if (self::credential($id) === '' || !class_exists('WordPress\\AiClient\\AiClient')) {
            return false;
        }
        try {
            $registry = \WordPress\AiClient\AiClient::defaultRegistry();
            return $registry->hasProvider($id) && $registry->isProviderConfigured($id);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function mark_connectors_connected($data)
    {
        if (!is_array($data) || empty($data['connectors']) || !is_array($data['connectors'])) {
            return $data;
        }
        foreach (array_keys(self::$providers) as $id) {
            if (empty($data['connectors'][$id]['authentication'])) {
                continue;
            }
            if (self::credential($id) === '') {
                $data['connectors'][$id]['authentication']['isConnected'] = false;
            } elseif (self::provider_connected($id)) {
                $data['connectors'][$id]['authentication']['isConnected'] = true;
                if (empty($data['connectors'][$id]['authentication']['keySource']) || $data['connectors'][$id]['authentication']['keySource'] === 'none') {
                    $data['connectors'][$id]['authentication']['keySource'] = 'database';
                }
            }
        }
        return $data;
    }

    public static function declare_credentials_present($has)
    {
        if ($has) {
            return true;
        }
        foreach (array_keys(self::$providers) as $id) {
            if (self::credential($id) !== '') {
                return true;
            }
        }
        return false;
    }

    public static function declare_connector_configured($configured, $connector_data = array())
    {
        $hook = (string) current_filter();
        $id = substr($hook, strlen('wpai_is_'), -strlen('_connector_configured'));
        return self::credential($id) !== '' ? true : (bool) $configured;
    }

    /* ------------------------------------------------------------------ */
    /* Abilities                                                          */
    /* ------------------------------------------------------------------ */

    public static function register_ability_category()
    {
        if (function_exists('wp_register_ability_category')) {
            wp_register_ability_category('aimogen-content', array(
                'label'       => __('Aimogen AI content', 'aimogen'),
                'description' => __('AI writing tools provided by the Aimogen plugin.', 'aimogen'),
            ));
        }
    }

    public static function register_abilities()
    {
        if (!function_exists('wp_register_ability')) {
            return;
        }
        wp_register_ability('aimogen/generate-text', array(
            'label'         => __('Generate text with Aimogen', 'aimogen'),
            'description'   => __('Sends a prompt to the AI model configured in Aimogen and returns the reply.', 'aimogen'),
            'category'      => 'aimogen-content',
            'input_schema'  => array(
                'type'       => 'object',
                'required'   => array('prompt'),
                'properties' => array(
                    'prompt' => array('type' => 'string', 'description' => 'The prompt.', 'minLength' => 1),
                    'model'  => array('type' => 'string', 'description' => 'Optional model ID; the default model is used when empty.'),
                ),
            ),
            'output_schema' => array(
                'type'       => 'object',
                'properties' => array(
                    'text'  => array('type' => 'string'),
                    'model' => array('type' => 'string'),
                ),
            ),
            'permission_callback' => function () {
                return current_user_can('edit_posts');
            },
            'execute_callback' => function ($input) {
                $model = isset($input['model']) ? sanitize_text_field($input['model']) : '';
                if ($model !== '' && !in_array($model, aimogen_get_all_models(true), true)) {
                    return new WP_Error('aimogen_unknown_model', __('Unknown AI model.', 'aimogen'));
                }
                if ($model === '') {
                    $model = aimogen_lite_default_model();
                }
                $text = aimogen_lite_ai_text((string) $input['prompt'], $model, 0.7, 'abilityGenerateText');
                if (is_wp_error($text)) {
                    return $text;
                }
                return array('text' => $text, 'model' => $model);
            },
            'meta' => array(
                'show_in_rest' => true,
                'annotations'  => array('readonly' => true, 'destructive' => false, 'idempotent' => false),
            ),
        ));

        if (function_exists('aimogen_lite_in_short_generate_and_save')) {
            wp_register_ability('aimogen/summarize-post', array(
                'label'         => __('Write an In Short summary', 'aimogen'),
                'description'   => __('Writes the "In short" summary shown at the top of a post and saves it to the post.', 'aimogen'),
                'category'      => 'aimogen-content',
                'input_schema'  => array(
                    'type'       => 'object',
                    'required'   => array('post_id'),
                    'properties' => array(
                        'post_id' => array('type' => 'integer', 'description' => 'The post to summarize.', 'minimum' => 1),
                    ),
                ),
                'output_schema' => array(
                    'type'       => 'object',
                    'properties' => array(
                        'summary' => array('type' => 'string'),
                        'model'   => array('type' => 'string'),
                    ),
                ),
                'permission_callback' => function ($input) {
                    $post_id = isset($input['post_id']) ? absint($input['post_id']) : 0;
                    return $post_id > 0 && current_user_can('edit_post', $post_id);
                },
                'execute_callback' => function ($input) {
                    $result = aimogen_lite_in_short_generate_and_save(absint($input['post_id']));
                    if (is_wp_error($result)) {
                        return $result;
                    }
                    return array('summary' => $result['summary'], 'model' => $result['model']);
                },
                'meta' => array(
                    'show_in_rest' => true,
                    'annotations'  => array('readonly' => false, 'destructive' => false, 'idempotent' => false),
                ),
            ));
        }
    }

    /* ------------------------------------------------------------------ */
    /* Settings tab                                                       */
    /* ------------------------------------------------------------------ */

    public static function settings_tab($tabs)
    {
        $tabs['tab-23'] = array(
            'label'  => __('WordPress AI', 'aimogen'),
            'icon'   => '⇄',
            'render' => array(__CLASS__, 'render_tab'),
        );
        return $tabs;
    }

    public static function render_tab($settings)
    {
        $settings['wpai_connectors'] = get_option(self::OPTION_MODE, 'observe') === 'managed' ? 'on' : '';
        echo '<h3>' . esc_html__('WordPress AI', 'aimogen') . '</h3>';
        echo '<p class="aimogen-settings-desc">' . esc_html__('WordPress 7.0 has built-in AI features that use the AI providers connected in Settings > Connectors. Aimogen can connect them with the API keys you already entered in the API Keys tab, including providers that have no official connector plugin.', 'aimogen') . '</p>';
        if (!self::is_supported()) {
            echo '<p class="aimogen-settings-desc"><strong>' . esc_html__('This needs WordPress 7.0 or newer, with AI features enabled.', 'aimogen') . '</strong></p>';
        }
        echo '<table class="widefat">';
        $extra = '';
        if (self::is_supported()) {
            $extra = ' <a href="' . esc_url(admin_url('options-connectors.php')) . '">' . esc_html__('Open Settings > Connectors', 'aimogen') . '</a>';
        }
        aimogen_lite_settings_row(
            __("Let WordPress AI use Aimogen's API keys:", 'aimogen'),
            __('Lists Aimogen\'s providers on the Connectors screen and keeps the keys in sync both ways. Providers you connected with another plugin are replaced by the Aimogen versions while this is on. Turn it off to give the Connectors screen back to WordPress.', 'aimogen'),
            aimogen_lite_switch_html('wpai_connectors', $settings) . $extra
        );
        $connected = array();
        foreach (self::$providers as $id => $config) {
            if (self::credential($id) !== '') {
                $connected[] = $config['name'];
            }
        }
        aimogen_lite_settings_row(
            __('Providers with keys in Aimogen:', 'aimogen'),
            __('These providers become available to WordPress AI features when the setting above is on.', 'aimogen'),
            esc_html(!empty($connected) ? implode(', ', $connected) : __('None yet: add an API key in the API Keys tab.', 'aimogen'))
        );
        aimogen_lite_settings_row(
            __('Abilities:', 'aimogen'),
            __('Abilities let WordPress AI agents and MCP clients run actions on your site. Aimogen registers these whenever the Abilities API is available; each one checks the user\'s permissions.', 'aimogen'),
            esc_html__('aimogen/generate-text (generate text with your default model), aimogen/summarize-post (write and save a post\'s In Short summary)', 'aimogen')
        );
        echo '</table>';
    }
}
