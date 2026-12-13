<?php
/*
 * "In Short" summaries (free version of Aimogen Pro's module).
 *
 * Adds a short, editor-style summary box ("In short") to the top of a post, the way
 * editorial sites put the verdict or short answer directly under the title.
 *
 * - The summary is stored in post meta and added at render time through the_content.
 *   post_content is never modified, so a summary can be edited, regenerated, hidden or
 *   removed without touching the article.
 * - Summaries are generated per post from the editor box, or automatically when a post is
 *   first published (opt-in). Very long articles are summarized from their opening and
 *   ending. Aimogen Pro adds bulk generation for existing posts and reads long articles
 *   section by section.
 *
 * Pro compatibility: same post meta keys, settings option, shortcode, CSS classes and
 * cron hook as Pro's module, so summaries and settings carry over. With Pro active, Pro's
 * module runs instead.
 */
defined('ABSPATH') or die();

if (!defined('AIMOGEN_IN_SHORT_OPTION')) {
    define('AIMOGEN_IN_SHORT_OPTION', 'aimogen_in_short_settings');
}
if (!defined('AIMOGEN_IN_SHORT_META')) {
    define('AIMOGEN_IN_SHORT_META', '_aimogen_in_short');
}
if (!defined('AIMOGEN_IN_SHORT_INFO_META')) {
    define('AIMOGEN_IN_SHORT_INFO_META', '_aimogen_in_short_info');
}
if (!defined('AIMOGEN_IN_SHORT_HIDE_META')) {
    define('AIMOGEN_IN_SHORT_HIDE_META', '_aimogen_in_short_hide');
}
if (!defined('AIMOGEN_IN_SHORT_CRON_HOOK')) {
    define('AIMOGEN_IN_SHORT_CRON_HOOK', 'aimogen_in_short_cron_generate');
}

aimogen_lite_boot('aimogen_lite_in_short_register');

function aimogen_lite_in_short_register()
{
    add_action('admin_init', 'aimogen_lite_in_short_register_setting');
    add_action('wp_after_insert_post', 'aimogen_lite_in_short_after_insert_post', 20, 4);
    add_action(AIMOGEN_IN_SHORT_CRON_HOOK, 'aimogen_lite_in_short_run_cron', 10, 1);
    add_action('wp_enqueue_scripts', 'aimogen_lite_in_short_maybe_enqueue_style');
    add_filter('the_content', 'aimogen_lite_in_short_filter_content', 20);
    add_shortcode('aimogen_in_short', 'aimogen_lite_in_short_shortcode');
    add_action('add_meta_boxes', 'aimogen_lite_in_short_register_meta_box', 20, 2);
    add_action('save_post', 'aimogen_lite_in_short_save_meta_box', 10, 2);
    add_action('wp_ajax_aimogen_lite_in_short_generate', 'aimogen_lite_in_short_ajax_generate');
    add_filter('aimogen_lite_settings_tabs', 'aimogen_lite_in_short_tab');
}

/* ------------------------------------------------------------------------- */
/* Settings                                                                  */
/* ------------------------------------------------------------------------- */

function aimogen_lite_in_short_default_settings()
{
    return array(
        'enabled'              => 'on',
        'post_types'           => array('post'),
        'position'             => 'top',
        'label'                => 'In short',
        'style'                => 'card',
        'accent_color'         => '#2563eb',
        'auto_generate'        => '',
        'regenerate_on_update' => '',
        'min_words'            => 150,
        'format'               => 'paragraph',
        'length'               => 'auto',
        'tone'                 => 'match',
        'language'             => '',
        'instructions'         => '',
        'model'                => '',
        'temperature'          => '0.3',
    );
}

function aimogen_lite_in_short_get_settings()
{
    $saved = get_option(AIMOGEN_IN_SHORT_OPTION, array());
    $settings = array_merge(aimogen_lite_in_short_default_settings(), is_array($saved) ? $saved : array());
    if (!is_array($settings['post_types'])) {
        $settings['post_types'] = array();
    }
    return $settings;
}

function aimogen_lite_in_short_choices()
{
    return array(
        'position' => array(
            'top'           => __('Top of the post content (recommended)', 'aimogen'),
            'after_first_p' => __('After the first paragraph', 'aimogen'),
            'manual'        => __('Manual only - use the [aimogen_in_short] shortcode', 'aimogen'),
        ),
        'style' => array(
            'card'    => __('Card (tinted background, accent border)', 'aimogen'),
            'outline' => __('Outline (bordered box)', 'aimogen'),
            'minimal' => __('Minimal (accent line only)', 'aimogen'),
        ),
        'format' => array(
            'paragraph' => __('Single paragraph', 'aimogen'),
            'bullets'   => __('Bullet points', 'aimogen'),
        ),
        'length' => array(
            'auto'   => __('Auto - scale with article length', 'aimogen'),
            'short'  => __('Short (2 sentences / 3 bullets)', 'aimogen'),
            'medium' => __('Medium (3 sentences / 4 bullets)', 'aimogen'),
            'long'   => __('Long (4-5 sentences / 5-6 bullets)', 'aimogen'),
        ),
        'tone' => array(
            'match'          => __("Match the article's voice", 'aimogen'),
            'neutral'        => __('Neutral and factual', 'aimogen'),
            'conversational' => __('Conversational', 'aimogen'),
            'professional'   => __('Professional', 'aimogen'),
        ),
    );
}

/** Saved with the main settings form: the option is registered in the same settings group. */
function aimogen_lite_in_short_register_setting()
{
    register_setting('aimogen_option_group', AIMOGEN_IN_SHORT_OPTION, array(
        'sanitize_callback' => 'aimogen_lite_in_short_sanitize_settings',
    ));
}

function aimogen_lite_in_short_sanitize_settings($input)
{
    $defaults = aimogen_lite_in_short_default_settings();
    $choices  = aimogen_lite_in_short_choices();
    $input    = is_array($input) ? $input : array();
    $out      = array();

    foreach (array('enabled', 'auto_generate', 'regenerate_on_update') as $flag) {
        $out[$flag] = (isset($input[$flag]) && ($input[$flag] === 'on' || $input[$flag] === '1')) ? 'on' : '';
    }
    $out['post_types'] = array();
    if (isset($input['post_types']) && is_array($input['post_types'])) {
        foreach ($input['post_types'] as $pt) {
            $pt = sanitize_key($pt);
            if ($pt !== '' && aimogen_lite_post_type_allowed($pt)) {
                $out['post_types'][] = $pt;
            }
        }
    }
    $out['post_types'] = array_values(array_unique($out['post_types']));
    foreach (array('position', 'style', 'format', 'length', 'tone') as $key) {
        $value = isset($input[$key]) ? sanitize_key($input[$key]) : '';
        $out[$key] = isset($choices[$key][$value]) ? $value : $defaults[$key];
    }
    $label = isset($input['label']) ? sanitize_text_field(wp_unslash($input['label'])) : '';
    $out['label'] = ($label === '') ? $defaults['label'] : mb_substr($label, 0, 60);
    $color = isset($input['accent_color']) ? sanitize_hex_color($input['accent_color']) : '';
    $out['accent_color'] = $color ? $color : $defaults['accent_color'];
    $out['min_words'] = isset($input['min_words']) ? max(0, min(5000, absint($input['min_words']))) : $defaults['min_words'];
    $out['language'] = isset($input['language']) ? mb_substr(sanitize_text_field(wp_unslash($input['language'])), 0, 60) : '';
    $out['instructions'] = isset($input['instructions']) ? mb_substr(sanitize_textarea_field(wp_unslash($input['instructions'])), 0, 2000) : '';
    $model = isset($input['model']) ? sanitize_text_field(wp_unslash($input['model'])) : '';
    if ($model !== '' && !in_array($model, aimogen_get_all_models(true), true)) {
        $model = '';
    }
    $out['model'] = $model;
    $temperature = (isset($input['temperature']) && $input['temperature'] !== '') ? floatval($input['temperature']) : floatval($defaults['temperature']);
    $out['temperature'] = (string) max(0, min(1.5, $temperature));
    return $out;
}

function aimogen_lite_in_short_supports_post($post)
{
    $post = get_post($post);
    if (!($post instanceof WP_Post)) {
        return false;
    }
    $settings = aimogen_lite_in_short_get_settings();
    return in_array($post->post_type, $settings['post_types'], true) && aimogen_lite_post_type_allowed($post->post_type);
}

/* ------------------------------------------------------------------------- */
/* Generation                                                                */
/* ------------------------------------------------------------------------- */

function aimogen_lite_in_short_outline($text)
{
    $outline = array();
    foreach (explode("\n", (string) $text) as $line) {
        if (preg_match('/^(#{2,6})\s+(.+)$/u', $line, $m)) {
            $outline[] = str_repeat('  ', max(0, strlen($m[1]) - 2)) . '- ' . $m[2];
        }
    }
    return $outline;
}

/** Hash of the article text: tells whether a stored summary still describes the post. */
function aimogen_lite_in_short_content_hash($post, $content = null)
{
    $post = get_post($post);
    if ($content === null) {
        $content = $post instanceof WP_Post ? $post->post_content : '';
    }
    $title = $post instanceof WP_Post ? $post->post_title : '';
    return md5($title . "\n" . aimogen_lite_article_text($content));
}

function aimogen_lite_in_short_format_rule($settings, $word_count)
{
    $length = $settings['length'];
    if ($length === 'auto') {
        $length = $word_count < 700 ? 'short' : ($word_count < 2200 ? 'medium' : 'long');
    }
    if ($settings['format'] === 'bullets') {
        $counts = array('short' => '3', 'medium' => '4', 'long' => '5 to 6');
        return 'Write exactly ' . $counts[$length] . ' bullet points, ordered from most to least important. Each bullet is one complete, self-contained sentence of at most 25 words. Put each bullet on its own line and start it with "- ".';
    }
    $rules = array(
        'short'  => '2 sentences, about 30 to 45 words in total',
        'medium' => '3 sentences, about 45 to 70 words in total',
        'long'   => '4 to 5 sentences, about 70 to 110 words in total',
    );
    return 'Write a single paragraph of ' . $rules[$length] . '. No line breaks, no bullet points.';
}

function aimogen_lite_in_short_tone_rule($settings)
{
    switch ($settings['tone']) {
        case 'neutral':
            return 'Tone: neutral, factual and objective, in the third person.';
        case 'conversational':
            return 'Tone: plain, friendly and conversational, like an editor talking to a reader. Short, direct sentences.';
        case 'professional':
            return 'Tone: professional, crisp and authoritative.';
        default:
            return "Tone: match the article's own voice and point of view. If the author writes in the first person (\"I\", \"we\"), you may too. Plain, direct sentences.";
    }
}

function aimogen_lite_in_short_build_prompt($title, $body, $outline, $settings, $word_count, $shortened)
{
    $language = trim($settings['language']) !== ''
        ? 'Write the summary in ' . trim($settings['language']) . '.'
        : 'Write the summary in the same language the article is written in.';
    $prompt  = "You are a senior editor writing the \"In short\" summary box that sits at the very top of a blog article, directly under the title. Readers use it to understand, in a few seconds, what the article says and what its answer or verdict is.\n\n";
    $prompt .= "Requirements:\n";
    $prompt .= "- Cover the ENTIRE article, not just its introduction: the core answer, verdict or outcome; the main points from every major section (use the section outline below as a coverage checklist and merge minor sections together); and the conclusion or key recommendation.\n";
    $prompt .= "- Open with the single most important takeaway: the short answer to the question the title raises, the verdict, or the outcome.\n";
    $prompt .= "- Be specific. Keep the concrete names, numbers, results and recommendations the article gives. Never use filler such as \"this article discusses\", \"in this post\", \"we explore\" or \"read on to learn\".\n";
    $prompt .= "- Use only information stated in the article. Do not add facts, opinions or advice that are not in it.\n";
    $prompt .= '- ' . aimogen_lite_in_short_tone_rule($settings) . "\n";
    $prompt .= '- ' . $language . "\n";
    $prompt .= '- Format: ' . aimogen_lite_in_short_format_rule($settings, $word_count) . "\n";
    $prompt .= "- Output only the summary text. No heading, no label (such as \"In short\", \"Summary\" or \"TL;DR\"), no quotation marks around it, no markdown emphasis, no HTML.\n";
    if (trim($settings['instructions']) !== '') {
        $prompt .= "\nAdditional instructions from the site owner:\n" . trim($settings['instructions']) . "\n";
    }
    $prompt .= "\nArticle title: " . $title . "\n";
    if (!empty($outline)) {
        $prompt .= "\nSection outline (coverage checklist):\n" . implode("\n", $outline) . "\n";
    }
    $label = $shortened ? 'Article (the middle is shortened; use the outline for the parts left out)' : 'Full article';
    $prompt .= "\n" . $label . ":\n\"\"\"\n" . $body . "\n\"\"\"\n";
    return $prompt;
}

/** Normalize a model reply: a paragraph of plain text, or one "- " bullet per line. */
function aimogen_lite_in_short_clean_response($raw, $format)
{
    $text = preg_replace('/^```[a-z]*\s*|\s*```$/im', '', (string) $raw);
    $text = html_entity_decode(wp_strip_all_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = str_replace(array("\r\n", "\r"), "\n", trim($text));
    // Drop a label the model added despite instructions (only a real label: followed by a colon or dash, or alone on its line).
    $label_re = '/^\s*(?:#+\s*)?(?:\*\*|__)?\s*(?:in short|in summary|summary|tl;?\s?dr|key takeaways?|the short answer)\s*(?:\*\*|__)?\s*(?:[:\-\x{2013}\x{2014}]|(?=\n)|$)\s*(?:\*\*|__)?\s*/iu';
    $text = preg_replace($label_re, '', $text, 1);
    $text = str_replace(array('**', '__'), '', $text);
    $text = preg_replace('/^#+\s*/m', '', $text);
    $lines = array_values(array_filter(array_map('trim', explode("\n", $text)), 'strlen'));
    if (empty($lines)) {
        return '';
    }
    $bullet_re = '/^(?:[-*\x{2022}\x{2013}\x{2014}]|\d+[.)])\s+/u';
    $bullets = 0;
    foreach ($lines as $line) {
        if (preg_match($bullet_re, $line)) {
            $bullets++;
        }
    }
    if ($format === 'bullets' && $bullets >= 2) {
        $out = array();
        foreach ($lines as $line) {
            if (preg_match($bullet_re, $line)) {
                $out[] = '- ' . trim(preg_replace($bullet_re, '', $line));
            } elseif (!empty($out)) {
                $out[count($out) - 1] .= ' ' . $line;
            }
        }
        return implode("\n", $out);
    }
    $joined = array();
    foreach ($lines as $line) {
        $joined[] = trim(preg_replace($bullet_re, '', $line));
    }
    $paragraph = trim(preg_replace('/\s+/u', ' ', implode(' ', $joined)));
    return aimogen_lite_trim_quotes($paragraph);
}

/**
 * Generate an In Short summary for a post. Does not save anything.
 *
 * @return array|WP_Error array('summary', 'model', 'hash', 'words')
 */
function aimogen_lite_in_short_generate($post, $content = null, $title = null)
{
    $post = get_post($post);
    if (!($post instanceof WP_Post)) {
        return new WP_Error('aimogen_in_short_no_post', __('Invalid post.', 'aimogen'));
    }
    $settings = aimogen_lite_in_short_get_settings();
    $content  = ($content === null) ? $post->post_content : (string) $content;
    $title    = trim(wp_strip_all_tags(($title === null || trim($title) === '') ? $post->post_title : (string) $title));

    $text  = aimogen_lite_article_text($content);
    $words = aimogen_lite_word_count($text);
    if ($words < 30) {
        return new WP_Error('aimogen_in_short_empty', __('This post does not have enough content to summarize.', 'aimogen'));
    }
    $model = trim((string) $settings['model']);
    if ($model === '') {
        $model = aimogen_lite_default_model();
    }
    $body = aimogen_lite_fit_text($text, aimogen_lite_input_budget($model));
    $prompt = aimogen_lite_in_short_build_prompt($title, $body, aimogen_lite_in_short_outline($text), $settings, $words, $body !== $text);
    $prompt = (string) apply_filters('aimogen_in_short_prompt', $prompt, $post, $settings);

    $raw = aimogen_lite_ai_text($prompt, $model, floatval($settings['temperature']), 'inShortSummary', 1000);
    if (is_wp_error($raw)) {
        return $raw;
    }
    $summary = aimogen_lite_in_short_clean_response($raw, $settings['format']);
    if ($summary === '') {
        $raw = aimogen_lite_ai_text($prompt . "\n\nReply with the summary text only.", $model, floatval($settings['temperature']), 'inShortSummary', 1000);
        if (is_wp_error($raw)) {
            return $raw;
        }
        $summary = aimogen_lite_in_short_clean_response($raw, $settings['format']);
    }
    if ($summary === '') {
        return new WP_Error('aimogen_in_short_empty_reply', __('The AI returned an empty summary. Please try again.', 'aimogen'));
    }
    $summary = (string) apply_filters('aimogen_in_short_summary', $summary, $post, $settings);
    return array(
        'summary' => sanitize_textarea_field($summary),
        'model'   => $model,
        'hash'    => md5($title . "\n" . $text),
        'words'   => $words,
    );
}

function aimogen_lite_in_short_save($post_id, $summary, $info)
{
    $summary = sanitize_textarea_field((string) $summary);
    if (trim($summary) === '') {
        delete_post_meta($post_id, AIMOGEN_IN_SHORT_META);
        delete_post_meta($post_id, AIMOGEN_IN_SHORT_INFO_META);
        return;
    }
    update_post_meta($post_id, AIMOGEN_IN_SHORT_META, wp_slash($summary));
    update_post_meta($post_id, AIMOGEN_IN_SHORT_INFO_META, array_merge(array(
        'model'     => '',
        'generated' => time(),
        'hash'      => '',
        'source'    => 'ai',
    ), is_array($info) ? $info : array()));
}

/** Generate and store a summary. Returns the generate() result or WP_Error. */
function aimogen_lite_in_short_generate_and_save($post_id, $content = null, $title = null)
{
    $lock = 'aimogen_in_short_lock_' . (int) $post_id;
    if (get_transient($lock)) {
        return new WP_Error('aimogen_in_short_locked', __('A summary is already being generated for this post. Try again in a minute.', 'aimogen'));
    }
    set_transient($lock, 1, 5 * MINUTE_IN_SECONDS);
    $result = aimogen_lite_in_short_generate($post_id, $content, $title);
    if (!is_wp_error($result)) {
        aimogen_lite_in_short_save($post_id, $result['summary'], array(
            'model'     => $result['model'],
            'generated' => time(),
            'hash'      => $result['hash'],
            'source'    => 'ai',
        ));
        do_action('aimogen_in_short_generated', $post_id, $result);
    }
    delete_transient($lock);
    return $result;
}

/** 'missing' | 'current' | 'outdated' */
function aimogen_lite_in_short_status($post)
{
    $post = get_post($post);
    if (!($post instanceof WP_Post)) {
        return 'missing';
    }
    $summary = get_post_meta($post->ID, AIMOGEN_IN_SHORT_META, true);
    if (!is_string($summary) || trim($summary) === '') {
        return 'missing';
    }
    $info = get_post_meta($post->ID, AIMOGEN_IN_SHORT_INFO_META, true);
    if (is_array($info) && !empty($info['hash']) && $info['hash'] !== aimogen_lite_in_short_content_hash($post)) {
        return 'outdated';
    }
    return 'current';
}

/* ------------------------------------------------------------------------- */
/* Automatic generation on publish (opt-in)                                  */
/* ------------------------------------------------------------------------- */

function aimogen_lite_in_short_after_insert_post($post_id, $post, $update, $post_before)
{
    if (!($post instanceof WP_Post) || wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
        return;
    }
    if ($post->post_status !== 'publish' || !aimogen_lite_in_short_supports_post($post)) {
        return;
    }
    $settings = aimogen_lite_in_short_get_settings();
    $was_published = ($post_before instanceof WP_Post) && $post_before->post_status === 'publish';
    $status = aimogen_lite_in_short_status($post);
    $schedule = false;
    if (!$was_published && $settings['auto_generate'] === 'on' && $status === 'missing') {
        $schedule = true;
    } elseif ($settings['regenerate_on_update'] === 'on' && $status === 'outdated') {
        $info = get_post_meta($post_id, AIMOGEN_IN_SHORT_INFO_META, true);
        // Never overwrite a summary someone edited by hand.
        if (!is_array($info) || !isset($info['source']) || $info['source'] !== 'manual') {
            $schedule = true;
        }
    }
    if ($schedule && !wp_next_scheduled(AIMOGEN_IN_SHORT_CRON_HOOK, array((int) $post_id))) {
        // Deferred to cron so publishing stays fast and other plugins can finish changing the post.
        wp_schedule_single_event(time() + 60, AIMOGEN_IN_SHORT_CRON_HOOK, array((int) $post_id));
    }
}

function aimogen_lite_in_short_run_cron($post_id)
{
    $post = get_post($post_id);
    if (!($post instanceof WP_Post) || $post->post_status !== 'publish' || !aimogen_lite_in_short_supports_post($post)) {
        return;
    }
    $settings = aimogen_lite_in_short_get_settings();
    $status = aimogen_lite_in_short_status($post);
    if ($status === 'current') {
        return;
    }
    if ($status === 'outdated') {
        $info = get_post_meta($post->ID, AIMOGEN_IN_SHORT_INFO_META, true);
        if ($settings['regenerate_on_update'] !== 'on' || (is_array($info) && isset($info['source']) && $info['source'] === 'manual')) {
            return;
        }
    }
    if (aimogen_lite_word_count(aimogen_lite_article_text($post->post_content)) < (int) $settings['min_words']) {
        return;
    }
    $result = aimogen_lite_in_short_generate_and_save($post->ID);
    if (is_wp_error($result)) {
        aimogen_log_to_file('[In Short] Automatic summary failed for post ' . $post->ID . ': ' . $result->get_error_message());
    }
}

/* ------------------------------------------------------------------------- */
/* Front end                                                                 */
/* ------------------------------------------------------------------------- */

function aimogen_lite_in_short_render_summary_html($summary)
{
    $summary = trim(str_replace(array("\r\n", "\r"), "\n", (string) $summary));
    if ($summary === '') {
        return '';
    }
    $lines = array_values(array_filter(array_map('trim', explode("\n", $summary)), 'strlen'));
    $is_list = count($lines) >= 2;
    foreach ($lines as $line) {
        if (strpos($line, '- ') !== 0) {
            $is_list = false;
            break;
        }
    }
    if ($is_list) {
        $html = '<ul>';
        foreach ($lines as $line) {
            $html .= '<li>' . esc_html(trim(substr($line, 2))) . '</li>';
        }
        return $html . '</ul>';
    }
    $html = '';
    foreach (preg_split("/\n\s*\n/", $summary) as $para) {
        $para = trim(preg_replace('/\s+/u', ' ', $para));
        if ($para !== '') {
            $html .= '<p>' . esc_html($para) . '</p>';
        }
    }
    return $html;
}

/** Full box markup for a post, or '' when there is nothing to show. */
function aimogen_lite_in_short_get_html($post_id = 0, $args = array())
{
    $post_id = $post_id ? (int) $post_id : (int) get_the_ID();
    if ($post_id < 1 || get_post_meta($post_id, AIMOGEN_IN_SHORT_HIDE_META, true) === 'on') {
        return '';
    }
    $summary = get_post_meta($post_id, AIMOGEN_IN_SHORT_META, true);
    if (!is_string($summary) || trim($summary) === '') {
        return '';
    }
    $settings = aimogen_lite_in_short_get_settings();
    $label = (isset($args['label']) && $args['label'] !== '') ? $args['label'] : $settings['label'];
    $style = (isset($args['style']) && in_array($args['style'], array('card', 'outline', 'minimal'), true)) ? $args['style'] : $settings['style'];
    $color = sanitize_hex_color($settings['accent_color']);
    aimogen_lite_in_short_enqueue_style();
    $html  = '<aside class="aimogen-in-short aimogen-in-short--' . esc_attr($style) . '" aria-label="' . esc_attr($label) . '"';
    if ($color) {
        $html .= ' style="--aimogen-in-short-accent:' . esc_attr($color) . ';"';
    }
    $html .= '><div class="aimogen-in-short__label">' . esc_html($label) . '</div>';
    $html .= '<div class="aimogen-in-short__body">' . aimogen_lite_in_short_render_summary_html($summary) . '</div></aside>';
    return (string) apply_filters('aimogen_in_short_html', $html, $post_id, $summary, $settings);
}

function aimogen_lite_in_short_enqueue_style()
{
    if (!wp_style_is('aimogen-in-short', 'enqueued')) {
        wp_enqueue_style('aimogen-in-short', plugins_url('styles/aimogen-in-short.css', __FILE__), array(), AIMOGEN_LITE_MAJOR_VERSION);
    }
}

function aimogen_lite_in_short_maybe_enqueue_style()
{
    if (!is_singular()) {
        return;
    }
    $settings = aimogen_lite_in_short_get_settings();
    if ($settings['enabled'] !== 'on' || $settings['position'] === 'manual') {
        return;
    }
    $post_id = get_queried_object_id();
    if ($post_id && aimogen_lite_in_short_supports_post($post_id) && get_post_meta($post_id, AIMOGEN_IN_SHORT_META, true) !== '') {
        aimogen_lite_in_short_enqueue_style();
    }
}

function aimogen_lite_in_short_filter_content($content)
{
    static $done = array();
    if (is_admin() || is_feed() || !is_singular() || !in_the_loop() || !is_main_query()) {
        return $content;
    }
    if ((defined('REST_REQUEST') && REST_REQUEST) || doing_filter('get_the_excerpt') || doing_filter('wp_trim_excerpt')) {
        return $content;
    }
    $post_id = (int) get_the_ID();
    if ($post_id < 1 || $post_id !== (int) get_queried_object_id() || isset($done[$post_id])) {
        return $content;
    }
    $settings = aimogen_lite_in_short_get_settings();
    if ($settings['enabled'] !== 'on' || $settings['position'] === 'manual' || !aimogen_lite_in_short_supports_post($post_id)) {
        return $content;
    }
    if (strpos($content, 'aimogen-in-short') !== false) {
        return $content;
    }
    $box = aimogen_lite_in_short_get_html($post_id);
    if ($box === '') {
        return $content;
    }
    $done[$post_id] = true;
    if ($settings['position'] === 'after_first_p') {
        $pos = stripos($content, '</p>');
        if ($pos !== false) {
            $pos += 4;
            return substr($content, 0, $pos) . "\n" . $box . "\n" . substr($content, $pos);
        }
    }
    return $box . "\n" . $content;
}

function aimogen_lite_in_short_shortcode($atts)
{
    $atts = shortcode_atts(array('post_id' => 0, 'label' => '', 'style' => ''), $atts, 'aimogen_in_short');
    return aimogen_lite_in_short_get_html(absint($atts['post_id']), array(
        'label' => sanitize_text_field($atts['label']),
        'style' => sanitize_key($atts['style']),
    ));
}

/* ------------------------------------------------------------------------- */
/* Post editor box                                                           */
/* ------------------------------------------------------------------------- */

function aimogen_lite_in_short_register_meta_box($post_type, $post = null)
{
    if (!($post instanceof WP_Post) || !aimogen_lite_in_short_supports_post($post) || !current_user_can('edit_post', $post->ID)) {
        return;
    }
    add_meta_box('aimogen_in_short_box', esc_html__('In Short Summary (Aimogen)', 'aimogen'), 'aimogen_lite_in_short_render_meta_box', $post_type, 'side', 'default');
}

function aimogen_lite_in_short_status_text($post)
{
    $post = get_post($post);
    $status = aimogen_lite_in_short_status($post);
    if ($status === 'missing') {
        return __('No summary yet.', 'aimogen');
    }
    $info = get_post_meta($post->ID, AIMOGEN_IN_SHORT_INFO_META, true);
    $info = is_array($info) ? $info : array();
    $when = !empty($info['generated']) ? wp_date(get_option('date_format'), (int) $info['generated']) : '';
    if (isset($info['source']) && $info['source'] === 'manual') {
        $text = __('Edited manually.', 'aimogen');
    } else {
        /* translators: 1: AI model, 2: date */
        $text = sprintf(__('Generated with %1$s on %2$s.', 'aimogen'), !empty($info['model']) ? $info['model'] : 'AI', $when);
    }
    if ($status === 'outdated') {
        $text .= ' ' . __('The post changed since then - consider regenerating.', 'aimogen');
    }
    return $text;
}

function aimogen_lite_in_short_render_meta_box($post)
{
    $summary = get_post_meta($post->ID, AIMOGEN_IN_SHORT_META, true);
    $summary = is_string($summary) ? $summary : '';
    $hidden  = get_post_meta($post->ID, AIMOGEN_IN_SHORT_HIDE_META, true) === 'on';
    wp_nonce_field('aimogen_in_short_save_' . $post->ID, 'aimogen_in_short_box_nonce');
    $ajax_nonce = wp_create_nonce('aimogen_lite_in_short_' . $post->ID);
    ?>
    <div class="aimogen-in-short-box" id="aimogen-lite-in-short-box">
        <p class="aimogen-in-short-box__status"><?php echo esc_html(aimogen_lite_in_short_status_text($post)); ?></p>
        <textarea name="aimogen_in_short_text" class="aimogen-in-short-box__text widefat" rows="7" placeholder="<?php esc_attr_e('No summary yet. Generate one with AI or write your own.', 'aimogen'); ?>"><?php echo esc_textarea($summary); ?></textarea>
        <input type="hidden" name="aimogen_in_short_dirty" class="aimogen-in-short-box__dirty" value="0" />
        <p class="description"><?php esc_html_e('For bullet points, start each line with "- ".', 'aimogen'); ?></p>
        <p>
            <button type="button" class="button button-secondary aimogen-in-short-box__generate"><?php echo $summary === '' ? esc_html__('Generate with AI', 'aimogen') : esc_html__('Regenerate with AI', 'aimogen'); ?></button>
            <span class="spinner aimogen-in-short-box__spinner"></span>
        </p>
        <p class="aimogen-in-short-box__error" role="alert" style="color:#b32d2e"></p>
        <label><input type="checkbox" name="aimogen_in_short_hide" value="on" <?php checked($hidden); ?> /> <?php esc_html_e('Hide the In Short box on this post', 'aimogen'); ?></label>
    </div>
    <script>
    (function () {
        var box = document.getElementById('aimogen-lite-in-short-box');
        if (!box) { return; }
        var text = box.querySelector('.aimogen-in-short-box__text');
        var dirty = box.querySelector('.aimogen-in-short-box__dirty');
        var button = box.querySelector('.aimogen-in-short-box__generate');
        var spinner = box.querySelector('.aimogen-in-short-box__spinner');
        var error = box.querySelector('.aimogen-in-short-box__error');
        var status = box.querySelector('.aimogen-in-short-box__status');
        text.addEventListener('input', function () { dirty.value = '1'; });
        /* The editor's current, possibly unsaved, title and content. */
        function currentPost() {
            var store = null;
            try { store = window.wp && wp.data && wp.data.select('core/editor'); } catch (e) { store = null; }
            if (store && typeof store.getEditedPostContent === 'function') {
                return { title: store.getEditedPostAttribute('title') || '', content: store.getEditedPostContent() || '' };
            }
            var titleField = document.getElementById('title');
            var content = '';
            if (window.tinymce && tinymce.get('content') && !tinymce.get('content').isHidden()) {
                content = tinymce.get('content').getContent();
            } else if (document.getElementById('content')) {
                content = document.getElementById('content').value;
            }
            return { title: titleField ? titleField.value : '', content: content };
        }
        button.addEventListener('click', function () {
            var current = currentPost();
            var data = new FormData();
            data.append('action', 'aimogen_lite_in_short_generate');
            data.append('nonce', <?php echo wp_json_encode($ajax_nonce); ?>);
            data.append('post_id', <?php echo (int) $post->ID; ?>);
            data.append('title', current.title);
            data.append('content', current.content);
            button.disabled = true;
            spinner.classList.add('is-active');
            error.textContent = '';
            fetch(ajaxurl, { method: 'POST', credentials: 'same-origin', body: data })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res && res.success) {
                        text.value = res.data.summary;
                        dirty.value = '0';
                        status.textContent = res.data.status;
                    } else {
                        error.textContent = (res && res.data && res.data.message) ? res.data.message : <?php echo wp_json_encode(__('Generation failed.', 'aimogen')); ?>;
                    }
                })
                .catch(function () { error.textContent = <?php echo wp_json_encode(__('Generation failed.', 'aimogen')); ?>; })
                .then(function () { button.disabled = false; spinner.classList.remove('is-active'); });
        });
    })();
    </script>
    <?php
}

function aimogen_lite_in_short_save_meta_box($post_id, $post)
{
    if (!isset($_POST['aimogen_in_short_box_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['aimogen_in_short_box_nonce'])), 'aimogen_in_short_save_' . $post_id)) {
        return;
    }
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id) || !current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['aimogen_in_short_hide']) && $_POST['aimogen_in_short_hide'] === 'on') {
        update_post_meta($post_id, AIMOGEN_IN_SHORT_HIDE_META, 'on');
    } else {
        delete_post_meta($post_id, AIMOGEN_IN_SHORT_HIDE_META);
    }
    // Only write the text when the user edited it in this page load: a summary generated
    // after the page opened must not be overwritten by the stale textarea.
    if (!isset($_POST['aimogen_in_short_dirty']) || $_POST['aimogen_in_short_dirty'] !== '1' || !isset($_POST['aimogen_in_short_text'])) {
        return;
    }
    $new = sanitize_textarea_field(wp_unslash($_POST['aimogen_in_short_text']));
    $old = get_post_meta($post_id, AIMOGEN_IN_SHORT_META, true);
    if (trim($new) === trim((string) $old)) {
        return;
    }
    $info = get_post_meta($post_id, AIMOGEN_IN_SHORT_INFO_META, true);
    $info = is_array($info) ? $info : array();
    $info['source'] = 'manual';
    $info['generated'] = time();
    $info['hash'] = aimogen_lite_in_short_content_hash($post);
    aimogen_lite_in_short_save($post_id, $new, $info);
}

function aimogen_lite_in_short_ajax_generate()
{
    $post_id = isset($_POST['post_id']) ? absint($_POST['post_id']) : 0;
    if (!$post_id || !check_ajax_referer('aimogen_lite_in_short_' . $post_id, 'nonce', false) || !current_user_can('edit_post', $post_id)) {
        wp_send_json_error(array('message' => __('You are not allowed to do this.', 'aimogen')), 403);
    }
    // Use the editor's unsaved title and content when sent, so the summary matches what the author sees.
    $content = isset($_POST['content']) ? wp_kses_post(wp_unslash($_POST['content'])) : null;
    $title = isset($_POST['title']) ? sanitize_text_field(wp_unslash($_POST['title'])) : null;
    $result = aimogen_lite_in_short_generate_and_save($post_id, ($content === '' ? null : $content), $title);
    if (is_wp_error($result)) {
        wp_send_json_error(array('message' => aimogen_lite_safe_error($result->get_error_message())));
    }
    wp_send_json_success(array(
        'summary' => $result['summary'],
        'status'  => aimogen_lite_in_short_status_text($post_id),
    ));
}

/* ------------------------------------------------------------------------- */
/* Settings tab                                                              */
/* ------------------------------------------------------------------------- */

function aimogen_lite_in_short_tab($tabs)
{
    $tabs['tab-21'] = array(
        'label'  => __('In Short Summaries', 'aimogen'),
        'icon'   => '❝',
        'render' => 'aimogen_lite_in_short_render_tab',
    );
    return $tabs;
}

function aimogen_lite_in_short_render_tab($main_settings)
{
    $s = aimogen_lite_in_short_get_settings();
    $name = AIMOGEN_IN_SHORT_OPTION;
    $choices = aimogen_lite_in_short_choices();
    echo '<h3>' . esc_html__('In Short Summaries', 'aimogen') . '</h3>';
    echo '<p class="aimogen-settings-desc">' . esc_html__('Show a short AI summary ("In short") at the top of your posts, so readers get the answer or verdict in seconds. Generate it from the "In Short Summary" box in the post editor. The summary is kept separately from the post content and can be edited or hidden per post.', 'aimogen') . '</p>';
    echo '<table class="widefat">';
    echo '<tr class="aimogen-title-holder"><td colspan="2"><h2 class="aimogen-inner-title">' . esc_html__('Display', 'aimogen') . '</h2></td></tr>';
    aimogen_lite_settings_row(__('Show In Short boxes:', 'aimogen'), __('Show saved summaries on the site. Turning this off keeps the summaries but hides them.', 'aimogen'), aimogen_lite_switch_html('enabled', $s, $name));
    $types = '';
    foreach (get_post_types(array('public' => true), 'objects') as $pt => $object) {
        if (aimogen_lite_post_type_allowed($pt)) {
            $types .= '<label style="margin-right:14px;display:inline-block"><input type="checkbox" name="' . esc_attr($name) . '[post_types][]" value="' . esc_attr($pt) . '"' . checked(in_array($pt, $s['post_types'], true), true, false) . '> ' . esc_html($object->labels->singular_name) . '</label>';
        }
    }
    aimogen_lite_settings_row(__('Post types:', 'aimogen'), __('Post types that get the In Short editor box and the summary on the site.', 'aimogen'), $types);
    aimogen_lite_settings_row(__('Position:', 'aimogen'), __('Where the box appears in the post. With "Manual only", place it with the [aimogen_in_short] shortcode.', 'aimogen'), aimogen_lite_select_html('position', $s['position'], $choices['position'], $name));
    aimogen_lite_settings_row(__('Style:', 'aimogen'), __('How the box looks.', 'aimogen'), aimogen_lite_select_html('style', $s['style'], $choices['style'], $name));
    aimogen_lite_settings_row(__('Label:', 'aimogen'), __('The heading shown in the box.', 'aimogen'), '<input type="text" class="cr_width_full" name="' . esc_attr($name) . '[label]" value="' . esc_attr($s['label']) . '" maxlength="60">');
    aimogen_lite_settings_row(__('Accent color:', 'aimogen'), __('Color of the label and the border.', 'aimogen'), '<input type="color" name="' . esc_attr($name) . '[accent_color]" value="' . esc_attr($s['accent_color']) . '">');

    echo '<tr class="aimogen-title-holder"><td colspan="2"><h2 class="aimogen-inner-title">' . esc_html__('Writing', 'aimogen') . '</h2></td></tr>';
    aimogen_lite_settings_row(__('AI model:', 'aimogen'), __('The model that writes summaries. Leave on the default to use the default model from the API Keys tab.', 'aimogen'), '<select class="cr_width_full" name="' . esc_attr($name) . '[model]">' . aimogen_lite_model_options_html($s['model'], __('Default model', 'aimogen')) . '</select>');
    aimogen_lite_settings_row(__('Format:', 'aimogen'), __('A paragraph or bullet points.', 'aimogen'), aimogen_lite_select_html('format', $s['format'], $choices['format'], $name));
    aimogen_lite_settings_row(__('Length:', 'aimogen'), __('Auto makes longer articles get longer summaries.', 'aimogen'), aimogen_lite_select_html('length', $s['length'], $choices['length'], $name));
    aimogen_lite_settings_row(__('Tone:', 'aimogen'), __('The voice of the summary.', 'aimogen'), aimogen_lite_select_html('tone', $s['tone'], $choices['tone'], $name));
    aimogen_lite_settings_row(__('Language:', 'aimogen'), __('Leave empty to write in the language of the article.', 'aimogen'), '<input type="text" class="cr_width_full" name="' . esc_attr($name) . '[language]" value="' . esc_attr($s['language']) . '" placeholder="' . esc_attr__('Same as the article', 'aimogen') . '">');
    aimogen_lite_settings_row(__('Extra instructions:', 'aimogen'), __('Optional rules added to the prompt, for example terms to avoid.', 'aimogen'), '<textarea rows="3" class="cr_width_full" name="' . esc_attr($name) . '[instructions]">' . esc_textarea($s['instructions']) . '</textarea>');
    echo '<input type="hidden" name="' . esc_attr($name) . '[temperature]" value="' . esc_attr($s['temperature']) . '">';

    echo '<tr class="aimogen-title-holder"><td colspan="2"><h2 class="aimogen-inner-title">' . esc_html__('Automatic summaries', 'aimogen') . '</h2></td></tr>';
    aimogen_lite_settings_row(__('Summarize new posts when published:', 'aimogen'), __('Write a summary a minute after a post is first published. Each summary is one AI request on your API key.', 'aimogen'), aimogen_lite_switch_html('auto_generate', $s, $name));
    aimogen_lite_settings_row(__('Refresh summaries when a post changes:', 'aimogen'), __('Rewrite an AI summary after its post is updated. Summaries you edited by hand are never replaced.', 'aimogen'), aimogen_lite_switch_html('regenerate_on_update', $s, $name));
    aimogen_lite_settings_row(__('Minimum words:', 'aimogen'), __('Posts shorter than this are not summarized automatically.', 'aimogen'), '<input type="number" min="0" max="5000" name="' . esc_attr($name) . '[min_words]" value="' . esc_attr((string) $s['min_words']) . '">');
    echo '<tr><td colspan="2"><p class="description">' . esc_html__('Aimogen Pro adds bulk summaries for existing posts and reads very long articles section by section.', 'aimogen') . '</p></td></tr>';
    echo '</table>';
}
