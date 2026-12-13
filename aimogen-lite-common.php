<?php
/*
 * Shared helpers for the free ("lite") feature modules:
 * AI search visibility, In Short summaries, the editor sidebar, featured images,
 * chat transcripts and the WordPress AI Client integration.
 *
 * Aimogen Pro ships the full versions of these features. Pro runs alongside this
 * plugin, so every lite module registers its hooks only when Pro is not active
 * (checked on plugins_loaded, after both plugins have loaded), and stores its data
 * under the same post meta keys and options Pro uses, so nothing is lost on upgrade.
 * All functions here use the aimogen_lite_ prefix: Pro already defines several
 * aimogen_* functions with the names the Pro modules use.
 */
defined('ABSPATH') or die();

/** Whether Aimogen Pro is loaded. Only reliable from plugins_loaded on. */
function aimogen_lite_pro_active()
{
    return defined('AIMOGEN_IS_PRO');
}

/**
 * Run $callback on plugins_loaded when Aimogen Pro is not active.
 * Modules use this to register their hooks, so Pro's own versions run instead when it is.
 */
function aimogen_lite_boot($callback)
{
    add_action('plugins_loaded', function () use ($callback) {
        if (!aimogen_lite_pro_active()) {
            call_user_func($callback);
        }
    }, 20);
}

/** The free plugin's main settings, always as an array. */
function aimogen_lite_main_settings()
{
    $settings = get_option('aimogen_Main_Settings', array());
    return is_array($settings) ? $settings : array();
}

/** Whether a checkbox in the main settings is on. */
function aimogen_lite_setting_on($key)
{
    $settings = aimogen_lite_main_settings();
    return isset($settings[$key]) && $settings[$key] === 'on';
}

/** The model the lite tools use when none is chosen: the plugin's default model. */
function aimogen_lite_default_model()
{
    $model = aimogen_get_default_model_name(aimogen_lite_main_settings());
    $all = aimogen_get_all_models(true);
    if (is_array($all) && !empty($all) && !in_array($model, $all, true)) {
        $model = AIMOGEN_DEFAULT_MODEL;
    }
    return $model;
}

/** Rough token estimate, using the plugin's tokenizer for shorter texts. */
function aimogen_lite_estimate_tokens($text)
{
    $text = (string) $text;
    if (strlen($text) < 120000) {
        $encoded = aimogen_encode($text);
        if (is_array($encoded)) {
            return count($encoded);
        }
    }
    return (int) ceil(strlen($text) / 3.5);
}

/**
 * One text generation request through the plugin's engine.
 *
 * @param string $prompt      The full prompt.
 * @param string $model       Model ID; '' uses the default model.
 * @param float  $temperature Sampling temperature (dropped by the engine for models that reject it).
 * @param string $env         Request label, used in logs and usage limits.
 * @param int    $max_output  Upper bound for the reply, in tokens; 0 lets the model decide.
 * @return string|WP_Error The reply text.
 */
/**
 * Trim whitespace, straight and curly quotes (plus any $extra characters) from both ends.
 * UTF-8 safe, unlike trim(), which works on single bytes.
 */
function aimogen_lite_trim_quotes($text, $extra = '')
{
    $set = '\s"\'\x{201C}\x{201D}\x{2018}\x{2019}' . preg_quote($extra, '/');
    return (string) preg_replace('/^[' . $set . ']+|[' . $set . ']+$/u', '', (string) $text);
}

function aimogen_lite_ai_text($prompt, $model = '', $temperature = 0.7, $env = 'aimogenLiteTool', $max_output = 0)
{
    $model = trim((string) $model);
    if ($model === '') {
        $model = aimogen_lite_default_model();
    }
    $settings = aimogen_lite_main_settings();
    $token = '';
    if (!empty($settings['app_id'])) {
        $ids = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', trim($settings['app_id'])))));
        if (!empty($ids)) {
            $token = $ids[array_rand($ids)];
        }
    }
    $token = apply_filters('aimogen_openai_api_key', $token);

    $max_tokens = (int) aimogen_get_max_tokens($model);
    if ($max_tokens <= 0) {
        $max_tokens = 4096;
    }
    $query_token_count = aimogen_lite_estimate_tokens($prompt);
    $available = aimogen_compute_available_tokens($model, $max_tokens, $prompt, $query_token_count);
    if ($max_output > 0 && $available > $max_output) {
        $available = $max_output;
    }
    if ($available < 64) {
        return new WP_Error('aimogen_lite_too_long', __('The text is too long for the selected AI model. Choose a model with a larger context window.', 'aimogen'));
    }

    $finish_reason = '';
    $error = '';
    $thread_id = '';
    $result = aimogen_generate_text($token, $model, $prompt, $available, $temperature, 1, 0, 0, false, $env, 0, $finish_reason, $error, true, true, false, '', '', 'user', '', $thread_id, '', 'disabled', '', false, false, array(), '');
    if ($result === false || !is_string($result) || trim($result) === '') {
        $message = (is_string($error) && $error !== '') ? $error : __('The AI provider returned no usable response.', 'aimogen');
        aimogen_log_to_file('[' . $env . '] Generation failed: ' . $message);
        if (stripos($message, 'api key') !== false) {
            /* translators: 1: the provider's error, 2: the AI model */
            $message = sprintf(__('%1$s Add the API key for %2$s in Aimogen > Settings > API Keys, or pick a model from a provider you have a key for.', 'aimogen'), rtrim($message, '.!? ') . '.', $model);
        }
        return new WP_Error('aimogen_lite_provider', $message);
    }
    // Reasoning models may return their thinking inline.
    $result = preg_replace('/<think>.*?<\/think>/is', '', $result);
    return trim($result);
}

/** Article HTML as structured plain text: headings kept as "## Heading", lists as "- item". */
function aimogen_lite_article_text($content)
{
    $content = (string) $content;
    if ($content === '') {
        return '';
    }
    $content = preg_replace('#<aside[^>]*class="[^"]*aimogen-in-short[^"]*"[^>]*>.*?</aside>#is', '', $content);
    $content = preg_replace('#\[aimogen_in_short[^\]]*\]#i', '', $content);
    $content = preg_replace('#<!--.*?-->#s', '', $content);
    $content = strip_shortcodes($content);
    $content = preg_replace('#<(script|style|noscript|svg|iframe|object|embed|form|button|select|textarea|nav)\b[^>]*>.*?</\1>#is', ' ', $content);
    $content = preg_replace_callback('#<h([1-6])\b[^>]*>(.*?)</h\1>#is', function ($m) {
        $text = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags($m[2])));
        if ($text === '') {
            return "\n";
        }
        return "\n\n" . str_repeat('#', max(2, (int) $m[1])) . ' ' . $text . "\n\n";
    }, $content);
    $content = preg_replace('#<li\b[^>]*>#i', "\n- ", $content);
    $content = preg_replace('#<(td|th)\b[^>]*>#i', ' | ', $content);
    $content = preg_replace('#<br\s*/?>#i', "\n", $content);
    $content = preg_replace('#</(p|div|section|article|blockquote|figure|figcaption|tr|table|ul|ol|dl|dt|dd|pre|header|footer)>#i', "\n\n", $content);
    $content = wp_strip_all_tags($content);
    $content = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $content = str_replace(array("\r\n", "\r", "\xC2\xA0"), array("\n", "\n", ' '), $content);
    $clean = array();
    foreach (explode("\n", $content) as $line) {
        $clean[] = trim(trim(preg_replace('/[ \t]+/u', ' ', $line)), ' |');
    }
    $content = preg_replace("/\n{3,}/", "\n\n", implode("\n", $clean));
    return trim($content);
}

/** Word count that also copes with scripts written without spaces. */
function aimogen_lite_word_count($text)
{
    $text = trim((string) $text);
    if ($text === '') {
        return 0;
    }
    $words = preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
    $count = is_array($words) ? count($words) : 0;
    if ($count < 20 && function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > 400) {
        $count = (int) (mb_strlen($text, 'UTF-8') / 2);
    }
    return $count;
}

/**
 * Shorten article text to roughly $max_tokens, keeping its opening and ending, which carry
 * the framing and the verdict. Returns the text unchanged when it already fits.
 */
function aimogen_lite_fit_text($text, $max_tokens)
{
    $text = (string) $text;
    if (aimogen_lite_estimate_tokens($text) <= $max_tokens) {
        return $text;
    }
    $chars = max(2000, (int) ($max_tokens * 3.5));
    $head = mb_substr($text, 0, (int) ($chars * 0.7), 'UTF-8');
    $tail = mb_substr($text, max(0, mb_strlen($text, 'UTF-8') - (int) ($chars * 0.3)), null, 'UTF-8');
    return $head . "\n\n[...]\n\n" . $tail;
}

/** Token budget for article text in a single request to $model. */
function aimogen_lite_input_budget($model)
{
    $input = (int) aimogen_get_max_input_tokens($model);
    if ($input <= 0) {
        $input = 16000;
    }
    return (int) max(1500, min(14000, $input * 0.5));
}

/** Post types the lite tools work with: public, with an editor UI, not the plugin's own. */
function aimogen_lite_post_type_allowed($post_type)
{
    $post_type = (string) $post_type;
    if ($post_type === '' || in_array($post_type, array('attachment', 'revision', 'nav_menu_item', 'wp_block', 'product_variation', 'shop_order', 'shop_coupon'), true)) {
        return false;
    }
    if (strpos($post_type, 'aiomatic_') === 0 || strpos($post_type, 'aimogen_') === 0) {
        return false;
    }
    $object = get_post_type_object($post_type);
    return $object !== null && !empty($object->public) && !empty($object->show_ui);
}

/** A provider error message that is safe to show: no API keys or long payloads. */
function aimogen_lite_safe_error($message)
{
    $message = wp_strip_all_tags((string) $message);
    $message = preg_replace('/\b(sk|xai|gsk|pplx|nvapi|AIza)[-_A-Za-z0-9]{12,}/', '[key]', $message);
    if (function_exists('mb_strlen') && mb_strlen($message, 'UTF-8') > 300) {
        $message = mb_substr($message, 0, 300, 'UTF-8') . '...';
    }
    return $message;
}

/* ------------------------------------------------------------------------------------------
 * Settings page tabs: modules add their own tabs to Aimogen > Settings.
 * ---------------------------------------------------------------------------------------- */

/**
 * Tabs the lite modules add to the main settings page.
 *
 * @return array<string, array{label: string, icon: string, render: callable}> Keyed by tab id (tab-N).
 */
function aimogen_lite_settings_tabs()
{
    return (array) apply_filters('aimogen_lite_settings_tabs', array());
}

/** Navigation links for the extra settings tabs. */
function aimogen_lite_render_settings_nav()
{
    foreach (aimogen_lite_settings_tabs() as $id => $tab) {
        echo '<a href="#' . esc_attr($id) . '" class="aimogen-nav-tab"><span class="aimogen-sidebar-icon">' . esc_html($tab['icon']) . '</span><span class="aimogen-sidebar-label">' . esc_html($tab['label']) . '</span></a>';
    }
}

/** Content of the extra settings tabs, inside the main settings form. */
function aimogen_lite_render_settings_tabs($settings)
{
    $settings = is_array($settings) ? $settings : array();
    foreach (aimogen_lite_settings_tabs() as $id => $tab) {
        echo '<div id="' . esc_attr($id) . '" class="tab-content">';
        call_user_func($tab['render'], $settings);
        echo '</div>';
    }
}

/** A settings row with the plugin's help bubble. */
function aimogen_lite_settings_row($label, $help, $control_html)
{
    echo '<tr><th><div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle"><div class="bws_hidden_help_text cr_min_260px">' . esc_html($help) . '</div></div><b>' . esc_html($label) . '</b></th><td>' . $control_html . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- callers build the control from escaped parts.
}

/** A toggle switch for a main settings key. */
function aimogen_lite_switch_html($key, $settings, $name = 'aimogen_Main_Settings')
{
    $checked = (isset($settings[$key]) && $settings[$key] === 'on') ? ' checked' : '';
    return '<label class="aimogen-switch"><input type="checkbox" id="' . esc_attr($key) . '" name="' . esc_attr($name) . '[' . esc_attr($key) . ']"' . $checked . '><span class="aimogen-slider round"></span></label>';
}

/** A select for a main settings key. */
function aimogen_lite_select_html($key, $current, $choices, $name = 'aimogen_Main_Settings')
{
    $html = '<select id="' . esc_attr($key) . '" name="' . esc_attr($name) . '[' . esc_attr($key) . ']" class="cr_width_full">';
    foreach ($choices as $value => $label) {
        $html .= '<option value="' . esc_attr($value) . '"' . selected((string) $current, (string) $value, false) . '>' . esc_html($label) . '</option>';
    }
    return $html . '</select>';
}

/** Options for an AI model select, with the provider shown next to each model. */
function aimogen_lite_model_options_html($current, $empty_label = '')
{
    $html = '';
    if ($empty_label !== '') {
        $html .= '<option value=""' . selected($current, '', false) . '>' . esc_html($empty_label) . '</option>';
    }
    foreach (aimogen_get_all_models(true) as $model) {
        $html .= '<option value="' . esc_attr($model) . '"' . selected($current, $model, false) . '>' . esc_html($model . aimogen_get_model_provider($model)) . '</option>';
    }
    return $html;
}
