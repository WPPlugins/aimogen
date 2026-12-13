<?php
/*
 * AI editor tools (free): a block editor sidebar, and a box in the classic editor, that
 *
 * - suggest SEO-friendly titles,
 * - write the excerpt and the meta description,
 * - rewrite the selected text (improve, fix grammar, shorten, expand, simplify, change the
 *   tone or translate), and
 * - generate a featured image for the post.
 *
 * Every result is shown as a preview first; nothing changes until the author applies it,
 * and applied changes are ordinary unsaved edits until the post is saved.
 *
 * Aimogen Pro replaces this with its full AI Editor (any field, custom fields, bulk runs,
 * field mapping) and its multi-provider image tools. With Pro active, Pro's tools run instead.
 */
defined('ABSPATH') or die();

aimogen_lite_boot('aimogen_lite_editor_register');

function aimogen_lite_editor_register()
{
    add_action('enqueue_block_editor_assets', 'aimogen_lite_editor_block_assets');
    add_action('add_meta_boxes', 'aimogen_lite_editor_classic_meta_box', 30, 2);
    add_action('wp_ajax_aimogen_lite_editor_run', 'aimogen_lite_editor_ajax_run');
    add_action('wp_ajax_aimogen_lite_editor_save_meta', 'aimogen_lite_editor_ajax_save_meta');
    add_action('wp_ajax_aimogen_lite_featured_image', 'aimogen_lite_featured_image_ajax');
    add_action('wp_head', 'aimogen_lite_editor_meta_description', 1);
    add_filter('aimogen_lite_settings_tabs', 'aimogen_lite_editor_tab');
}

/** Whether the tools are offered for this post. */
function aimogen_lite_editor_supports($post)
{
    $post = get_post($post);
    if (!($post instanceof WP_Post) || !aimogen_lite_post_type_allowed($post->post_type) || !current_user_can('edit_post', $post->ID)) {
        return false;
    }
    return (bool) apply_filters('aimogen_lite_editor_supports_post', !aimogen_lite_setting_on('lite_editor_off'), $post);
}

/** Rewrite actions offered for selected text, with the instruction each one gives the AI. */
function aimogen_lite_editor_rewrite_actions()
{
    return array(
        'improve'  => array(__('Improve writing', 'aimogen'), 'Improve the clarity, flow and word choice. Keep the meaning, facts, tone and approximate length.'),
        'grammar'  => array(__('Fix spelling and grammar', 'aimogen'), 'Fix spelling, grammar and punctuation mistakes only. Change nothing else.'),
        'shorter'  => array(__('Make shorter', 'aimogen'), 'Make it about 40% shorter. Keep the key points and facts.'),
        'longer'   => array(__('Make longer', 'aimogen'), 'Expand it to about twice the length with relevant detail, explanation or examples. Do not invent statistics, quotes or sources.'),
        'simplify' => array(__('Simplify', 'aimogen'), 'Rewrite it in plain language that a 12-year-old can understand. Short sentences, common words.'),
        'formal'   => array(__('More formal', 'aimogen'), 'Rewrite it in a more formal, professional tone.'),
        'casual'   => array(__('More casual', 'aimogen'), 'Rewrite it in a friendlier, more conversational tone.'),
        'translate'=> array(__('Translate', 'aimogen'), ''),
    );
}

/** Data the panel script needs. */
function aimogen_lite_editor_boot_data($post)
{
    $actions = array();
    foreach (aimogen_lite_editor_rewrite_actions() as $id => $action) {
        $actions[] = array('id' => $id, 'label' => $action[0]);
    }
    $seo = aimogen_seo_plugins_active();
    return array(
        'ajaxUrl'       => admin_url('admin-ajax.php'),
        'nonce'         => wp_create_nonce('aimogen_lite_editor_' . $post->ID),
        'postId'        => (int) $post->ID,
        'actions'       => $actions,
        'seoPlugin'     => $seo !== false,
        'metaDesc'      => $seo === false ? (string) get_post_meta($post->ID, 'aimogen_html_meta', true) : '',
        'thumbnails'    => post_type_supports($post->post_type, 'thumbnail') && current_theme_supports('post-thumbnails'),
        'i18n'          => array(
            'panelTitle'    => __('Aimogen AI Tools', 'aimogen'),
            'docHint'       => __('Suggest titles, write the excerpt and meta description, rewrite selected text or create a featured image. You review every result before it is applied.', 'aimogen'),
            'open'          => __('Open Aimogen AI Tools', 'aimogen'),
            'titles'        => __('Title', 'aimogen'),
            'suggestTitles' => __('Suggest titles', 'aimogen'),
            'use'           => __('Use', 'aimogen'),
            'excerpt'       => __('Excerpt', 'aimogen'),
            'writeExcerpt'  => __('Write excerpt', 'aimogen'),
            'meta'          => __('Meta description', 'aimogen'),
            'writeMeta'     => __('Write meta description', 'aimogen'),
            'metaSeoNote'   => __('Your SEO plugin manages meta descriptions: copy this text into its field.', 'aimogen'),
            'copy'          => __('Copy', 'aimogen'),
            'copied'        => __('Copied', 'aimogen'),
            'saveMeta'      => __('Save meta description', 'aimogen'),
            'saved'         => __('Saved', 'aimogen'),
            'rewrite'       => __('Rewrite selected text', 'aimogen'),
            'rewriteHint'   => __('Select text in a paragraph, heading or list item, or just click in a block to rewrite all of it.', 'aimogen'),
            'classicHint'   => __('Select the text to rewrite in the editor first.', 'aimogen'),
            'language'      => __('Language', 'aimogen'),
            'run'           => __('Rewrite', 'aimogen'),
            'noSelection'   => __('Select some text first (in the block editor, clicking in a paragraph, heading or list item is enough).', 'aimogen'),
            'apply'         => __('Apply', 'aimogen'),
            'discard'       => __('Discard', 'aimogen'),
            'before'        => __('Before', 'aimogen'),
            'after'         => __('After', 'aimogen'),
            'image'         => __('Featured image', 'aimogen'),
            'imagePrompt'   => __('Describe the image (optional, the post title is used when empty)', 'aimogen'),
            'makeImage'     => __('Generate featured image', 'aimogen'),
            'imageDone'     => __('Featured image set. Save the post to keep it.', 'aimogen'),
            'imageDoneClassic' => __('Featured image set.', 'aimogen'),
            'working'       => __('Working...', 'aimogen'),
            'failed'        => __('The request failed.', 'aimogen'),
            'blockChanged'  => __('The block changed while the AI was working, so the result was not applied. Run it again.', 'aimogen'),
        ),
    );
}

function aimogen_lite_editor_block_assets()
{
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    $post = get_post();
    if (!$screen || $screen->base !== 'post' || !$post || !aimogen_lite_editor_supports($post)) {
        return;
    }
    wp_enqueue_script('aimogen-lite-editor', plugins_url('scripts/aimogen-lite-editor.js', __FILE__), array('wp-plugins', 'wp-element', 'wp-data', 'wp-components', 'wp-rich-text', 'wp-block-editor', 'wp-editor', 'wp-edit-post'), AIMOGEN_LITE_MAJOR_VERSION, true);
    wp_localize_script('aimogen-lite-editor', 'aimogenLiteEditor', aimogen_lite_editor_boot_data($post));
    wp_enqueue_style('aimogen-lite-editor', plugins_url('styles/aimogen-lite-editor.css', __FILE__), array(), AIMOGEN_LITE_MAJOR_VERSION);
}

/** Classic editor: the same panel in a side box. Hidden in the block editor, which uses the sidebar. */
function aimogen_lite_editor_classic_meta_box($post_type, $post = null)
{
    if (!($post instanceof WP_Post) || !aimogen_lite_editor_supports($post)) {
        return;
    }
    add_meta_box('aimogen_lite_editor_box', esc_html__('Aimogen AI Tools', 'aimogen'), 'aimogen_lite_editor_render_classic_box', $post_type, 'side', 'high', array('__back_compat_meta_box' => true));
}

function aimogen_lite_editor_render_classic_box($post)
{
    wp_enqueue_script('aimogen-lite-editor', plugins_url('scripts/aimogen-lite-editor.js', __FILE__), array(), AIMOGEN_LITE_MAJOR_VERSION, true);
    wp_localize_script('aimogen-lite-editor', 'aimogenLiteEditor', aimogen_lite_editor_boot_data($post));
    wp_enqueue_style('aimogen-lite-editor', plugins_url('styles/aimogen-lite-editor.css', __FILE__), array(), AIMOGEN_LITE_MAJOR_VERSION);
    echo '<div id="aimogen-lite-editor-classic" class="aimogen-lite-editor"></div>';
}

/* ------------------------------------------------------------------------------------------
 * AI requests
 * ---------------------------------------------------------------------------------------- */

function aimogen_lite_editor_model()
{
    $settings = aimogen_lite_main_settings();
    $model = isset($settings['lite_editor_model']) ? trim((string) $settings['lite_editor_model']) : '';
    if ($model === '' || !in_array($model, aimogen_get_all_models(true), true)) {
        $model = aimogen_lite_default_model();
    }
    return $model;
}

/** Article text for prompts, shortened to fit the model. */
function aimogen_lite_editor_article($content, $model)
{
    return aimogen_lite_fit_text(aimogen_lite_article_text($content), (int) min(6000, aimogen_lite_input_budget($model)));
}

function aimogen_lite_editor_ajax_guard()
{
    $post_id = isset($_POST['post_id']) ? absint($_POST['post_id']) : 0;
    if (!$post_id || !check_ajax_referer('aimogen_lite_editor_' . $post_id, 'nonce', false) || !current_user_can('edit_post', $post_id)) {
        wp_send_json_error(array('message' => __('You are not allowed to do this.', 'aimogen')), 403);
    }
    return $post_id;
}

function aimogen_lite_editor_ajax_run()
{
    $post_id = aimogen_lite_editor_ajax_guard();
    $task = isset($_POST['task']) ? sanitize_key(wp_unslash($_POST['task'])) : '';
    $title = isset($_POST['title']) ? sanitize_text_field(wp_unslash($_POST['title'])) : '';
    $content = isset($_POST['content']) ? wp_kses_post(wp_unslash($_POST['content'])) : '';
    if ($content === '') {
        $content = (string) get_post_field('post_content', $post_id);
    }
    if ($title === '') {
        $title = (string) get_post_field('post_title', $post_id);
    }
    $model = aimogen_lite_editor_model();
    $article = aimogen_lite_editor_article($content, $model);
    $language = 'Write in the same language as the article.';

    switch ($task) {
        case 'titles':
            if (aimogen_lite_word_count($article) < 20 && trim($title) === '') {
                wp_send_json_error(array('message' => __('Write some content or a working title first.', 'aimogen')));
            }
            $prompt = "Suggest 5 alternative titles for the blog article below. Each title must be specific to the article, accurate, compelling, SEO-friendly and at most 65 characters, with the main topic near the start. Vary the angle (benefit, question, number, how-to, direct statement). No clickbait, no quotation marks, no numbering, no emojis. " . $language . " Output exactly 5 lines, one title per line, nothing else.\n\nCurrent title: " . $title . "\n\nArticle:\n\"\"\"\n" . $article . "\n\"\"\"";
            $reply = aimogen_lite_ai_text($prompt, $model, 0.8, 'liteEditorTitles', 600);
            if (is_wp_error($reply)) {
                wp_send_json_error(array('message' => aimogen_lite_safe_error($reply->get_error_message())));
            }
            $titles = array();
            foreach (preg_split('/\r\n|\r|\n/', $reply) as $line) {
                $line = aimogen_lite_trim_quotes(preg_replace('/^\s*(?:[-*\x{2022}]|\d+[.)])\s*/u', '', wp_strip_all_tags($line)), '*');
                if ($line !== '' && mb_strlen($line, 'UTF-8') <= 200) {
                    $titles[] = $line;
                }
            }
            if (empty($titles)) {
                wp_send_json_error(array('message' => __('The AI returned no titles. Please try again.', 'aimogen')));
            }
            wp_send_json_success(array('titles' => array_slice(array_values(array_unique($titles)), 0, 5)));
            break;

        case 'excerpt':
        case 'meta':
            if (aimogen_lite_word_count($article) < 30) {
                wp_send_json_error(array('message' => __('This post does not have enough content yet.', 'aimogen')));
            }
            if ($task === 'excerpt') {
                $prompt = "Write the excerpt for the blog article below: one or two sentences, at most 55 words, that tell a reader what the article gives them and make them want to read it. Specific, plain language, no filler such as \"in this article\". " . $language . " Output only the excerpt, without quotation marks.\n\nTitle: " . $title . "\n\nArticle:\n\"\"\"\n" . $article . "\n\"\"\"";
            } else {
                $prompt = "Write the meta description for the blog article below, for search results: 140 to 155 characters, one or two sentences, with the main topic near the start and a reason to click. Specific, no filler, no quotation marks, no emojis. " . $language . " Output only the meta description.\n\nTitle: " . $title . "\n\nArticle:\n\"\"\"\n" . $article . "\n\"\"\"";
            }
            $reply = aimogen_lite_ai_text($prompt, $model, 0.5, $task === 'excerpt' ? 'liteEditorExcerpt' : 'liteEditorMeta', 400);
            if (is_wp_error($reply)) {
                wp_send_json_error(array('message' => aimogen_lite_safe_error($reply->get_error_message())));
            }
            $text = aimogen_lite_trim_quotes(preg_replace('/\s+/u', ' ', wp_strip_all_tags($reply)));
            wp_send_json_success(array('text' => sanitize_textarea_field($text)));
            break;

        case 'rewrite':
            $action = isset($_POST['rewrite_action']) ? sanitize_key(wp_unslash($_POST['rewrite_action'])) : '';
            $actions = aimogen_lite_editor_rewrite_actions();
            if (!isset($actions[$action])) {
                wp_send_json_error(array('message' => __('Unknown action.', 'aimogen')));
            }
            $text = isset($_POST['text']) ? wp_kses(wp_unslash($_POST['text']), aimogen_lite_editor_inline_tags()) : '';
            if (trim(wp_strip_all_tags($text)) === '') {
                wp_send_json_error(array('message' => __('There is no text to rewrite.', 'aimogen')));
            }
            if (aimogen_lite_estimate_tokens($text) > 6000) {
                wp_send_json_error(array('message' => __('The selection is too long. Rewrite it in smaller parts.', 'aimogen')));
            }
            $is_html = isset($_POST['html']) && $_POST['html'] === '1';
            if ($action === 'translate') {
                $target = isset($_POST['language']) ? sanitize_text_field(wp_unslash($_POST['language'])) : '';
                if ($target === '') {
                    wp_send_json_error(array('message' => __('Enter the language to translate to.', 'aimogen')));
                }
                $instruction = 'Translate it into ' . mb_substr($target, 0, 40) . '. Keep the meaning, tone and formatting.';
                $language_rule = '';
            } else {
                $instruction = $actions[$action][1];
                $language_rule = ' Keep the language of the text.';
            }
            $format_rule = $is_html
                ? ' The text is HTML: keep its inline tags (links, bold, italic, code) around the matching words and do not add new tags, headings or wrappers.'
                : ' Return plain text without markdown or HTML.';
            $prompt = "Rewrite the text below. " . $instruction . $language_rule . $format_rule . " It is part of the article \"" . $title . "\", for context only. Output only the rewritten text, with no introduction, notes or quotation marks.\n\nText:\n\"\"\"\n" . $text . "\n\"\"\"";
            $max_output = (int) min(8000, max(300, aimogen_lite_estimate_tokens($text) * ($action === 'longer' ? 3 : 2) + 200));
            $reply = aimogen_lite_ai_text($prompt, $model, $action === 'grammar' ? 0.2 : 0.7, 'liteEditorRewrite', $max_output);
            if (is_wp_error($reply)) {
                wp_send_json_error(array('message' => aimogen_lite_safe_error($reply->get_error_message())));
            }
            $reply = preg_replace('/^```[a-z]*\s*|\s*```$/im', '', trim($reply));
            $reply = aimogen_lite_trim_quotes($reply);
            $reply = $is_html ? wp_kses($reply, aimogen_lite_editor_inline_tags()) : sanitize_textarea_field(wp_strip_all_tags($reply));
            if (trim(wp_strip_all_tags($reply)) === '') {
                wp_send_json_error(array('message' => __('The AI returned an empty result. Please try again.', 'aimogen')));
            }
            wp_send_json_success(array('text' => $reply));
            break;
    }
    wp_send_json_error(array('message' => __('Unknown task.', 'aimogen')));
}

/** Inline HTML a rewrite may keep: what paragraph, heading and list item blocks hold. */
function aimogen_lite_editor_inline_tags()
{
    return array(
        'a'      => array('href' => true, 'title' => true, 'target' => true, 'rel' => true),
        'strong' => array(),
        'b'      => array(),
        'em'     => array(),
        'i'      => array(),
        'code'   => array(),
        'br'     => array(),
        'mark'   => array('class' => true, 'style' => true),
        'sub'    => array(),
        'sup'    => array(),
        's'      => array(),
        'kbd'    => array(),
        'img'    => array('src' => true, 'alt' => true, 'class' => true, 'width' => true, 'height' => true),
        'span'   => array('class' => true),
        'p'      => array(),
        'ul'     => array(),
        'ol'     => array(),
        'li'     => array(),
        'h2'     => array(),
        'h3'     => array(),
        'h4'     => array(),
        'blockquote' => array(),
    );
}

/** Save the meta description when no SEO plugin manages it. */
function aimogen_lite_editor_ajax_save_meta()
{
    $post_id = aimogen_lite_editor_ajax_guard();
    if (aimogen_seo_plugins_active() !== false) {
        wp_send_json_error(array('message' => __('Your SEO plugin manages meta descriptions: paste the text into its field.', 'aimogen')));
    }
    $text = isset($_POST['text']) ? sanitize_textarea_field(wp_unslash($_POST['text'])) : '';
    $text = trim(preg_replace('/\s+/u', ' ', $text));
    if ($text === '') {
        delete_post_meta($post_id, 'aimogen_html_meta');
    } else {
        update_post_meta($post_id, 'aimogen_html_meta', $text);
    }
    wp_send_json_success(array('text' => $text));
}

/** Print the meta description saved by Aimogen when no SEO plugin is active. */
function aimogen_lite_editor_meta_description()
{
    if (!is_singular() || aimogen_seo_plugins_active() !== false) {
        return;
    }
    $description = get_post_meta(get_queried_object_id(), 'aimogen_html_meta', true);
    if (!is_string($description) || trim($description) === '') {
        return;
    }
    echo '<meta name="description" content="' . esc_attr(trim($description)) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr(trim($description)) . '">' . "\n";
}

/* ------------------------------------------------------------------------------------------
 * Featured image
 * ---------------------------------------------------------------------------------------- */

function aimogen_lite_featured_image_defaults()
{
    return array(
        'model'  => 'gpt-image-2.6-sunburst',
        'size'   => '1536x1024',
        'prompt' => 'A high-quality editorial featured image for a blog post titled "%%post_title%%". %%post_excerpt%% Photorealistic, natural light, clean composition. No text, letters, logos or watermarks.',
    );
}

function aimogen_lite_featured_image_ajax()
{
    $post_id = aimogen_lite_editor_ajax_guard();
    $post = get_post($post_id);
    if (!post_type_supports($post->post_type, 'thumbnail')) {
        wp_send_json_error(array('message' => __('This post type has no featured image.', 'aimogen')));
    }
    if (!current_user_can('upload_files')) {
        wp_send_json_error(array('message' => __('You are not allowed to upload files.', 'aimogen')), 403);
    }
    $settings = aimogen_lite_main_settings();
    $defaults = aimogen_lite_featured_image_defaults();
    $title = isset($_POST['title']) ? sanitize_text_field(wp_unslash($_POST['title'])) : '';
    if ($title === '') {
        $title = $post->post_title;
    }
    $custom = isset($_POST['prompt']) ? sanitize_textarea_field(wp_unslash($_POST['prompt'])) : '';
    if (trim($custom) !== '') {
        $prompt = trim($custom);
    } else {
        if (trim($title) === '') {
            wp_send_json_error(array('message' => __('Add a title or describe the image first.', 'aimogen')));
        }
        $template = !empty($settings['lite_image_prompt']) ? (string) $settings['lite_image_prompt'] : $defaults['prompt'];
        $content = isset($_POST['content']) ? wp_kses_post(wp_unslash($_POST['content'])) : $post->post_content;
        $excerpt = $post->post_excerpt !== '' ? $post->post_excerpt : wp_trim_words(aimogen_lite_article_text($content), 40, '');
        $prompt = str_replace(array('%%post_title%%', '%%post_excerpt%%'), array($title, trim(preg_replace('/\s+/u', ' ', $excerpt))), $template);
    }
    $model = !empty($settings['lite_image_model']) ? (string) $settings['lite_image_model'] : $defaults['model'];
    $size = !empty($settings['lite_image_size']) ? (string) $settings['lite_image_size'] : $defaults['size'];
    if (!in_array($size, array('1024x1024', '1536x1024', '1024x1536'), true)) {
        $size = $defaults['size'];
    }
    $token = '';
    if (!empty($settings['app_id'])) {
        $ids = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', trim($settings['app_id'])))));
        $token = !empty($ids) ? $ids[array_rand($ids)] : '';
    }
    if ($token === '' && !aimogen_check_if_azure($settings)) {
        wp_send_json_error(array('message' => __('Image generation needs an OpenAI API key in Aimogen Settings > API Keys.', 'aimogen')));
    }
    $error = '';
    $images = aimogen_generate_ai_image($token, 1, $prompt, $size, 'liteFeaturedImage', true, 0, $error, $model, $title);
    if ($images === false || empty($images)) {
        wp_send_json_error(array('message' => aimogen_lite_safe_error($error !== '' ? $error : __('No image was returned.', 'aimogen'))));
    }
    $attach_id = '';
    $local = aimogen_copy_image_locally(reset($images), $attach_id, 'on', false, $title);
    if ($local === false || empty($attach_id)) {
        wp_send_json_error(array('message' => __('The image was generated but could not be saved to the media library.', 'aimogen')));
    }
    $attach_id = (int) $attach_id;
    wp_update_post(array('ID' => $attach_id, 'post_parent' => $post_id, 'post_title' => $title));
    update_post_meta($attach_id, '_wp_attachment_image_alt', $title);
    // The classic editor shows the thumbnail at once; the block editor applies it as an unsaved edit.
    $classic = isset($_POST['classic']) && $_POST['classic'] === '1';
    if ($classic) {
        set_post_thumbnail($post_id, $attach_id);
    }
    if (!function_exists('_wp_post_thumbnail_html')) {
        require_once ABSPATH . 'wp-admin/includes/post.php';
    }
    wp_send_json_success(array(
        'id'   => $attach_id,
        'url'  => wp_get_attachment_image_url($attach_id, 'medium'),
        'html' => $classic ? _wp_post_thumbnail_html($attach_id, $post_id) : '',
    ));
}

/* ------------------------------------------------------------------------------------------
 * Settings tab
 * ---------------------------------------------------------------------------------------- */

function aimogen_lite_editor_tab($tabs)
{
    $tabs['tab-22'] = array(
        'label'  => __('AI Editor Tools', 'aimogen'),
        'icon'   => '✎',
        'render' => 'aimogen_lite_editor_render_tab',
    );
    return $tabs;
}

function aimogen_lite_editor_render_tab($settings)
{
    $defaults = aimogen_lite_featured_image_defaults();
    echo '<h3>' . esc_html__('AI Editor Tools', 'aimogen') . '</h3>';
    echo '<p class="aimogen-settings-desc">' . esc_html__('In the post editor, open "Aimogen AI Tools" (the sparkle icon in the block editor toolbar, or the box in the classic editor sidebar) to suggest titles, write the excerpt and meta description, rewrite selected text and generate a featured image. Every result is previewed before you apply it.', 'aimogen') . '</p>';
    echo '<table class="widefat">';
    aimogen_lite_settings_row(__('Hide the AI tools in the editor:', 'aimogen'), __('Turn this on to remove the Aimogen AI Tools sidebar and box from the post editor.', 'aimogen'), aimogen_lite_switch_html('lite_editor_off', $settings));
    $model = isset($settings['lite_editor_model']) ? $settings['lite_editor_model'] : '';
    aimogen_lite_settings_row(__('Text model:', 'aimogen'), __('The model used for titles, excerpts, meta descriptions and rewrites.', 'aimogen'), '<select class="cr_width_full" name="aimogen_Main_Settings[lite_editor_model]">' . aimogen_lite_model_options_html($model, __('Default model', 'aimogen')) . '</select>');
    echo '<tr class="aimogen-title-holder"><td colspan="2"><h2 class="aimogen-inner-title">' . esc_html__('Featured image', 'aimogen') . '</h2></td></tr>';
    $image_models = array();
    foreach (AIMOGEN_DALLE_IMAGE_MODELS as $image_model) {
        $image_models[$image_model] = $image_model;
    }
    aimogen_lite_settings_row(__('Image model:', 'aimogen'), __('The OpenAI image model used for featured images. Needs an OpenAI API key.', 'aimogen'), aimogen_lite_select_html('lite_image_model', isset($settings['lite_image_model']) ? $settings['lite_image_model'] : $defaults['model'], $image_models));
    aimogen_lite_settings_row(__('Image size:', 'aimogen'), __('Landscape suits most themes.', 'aimogen'), aimogen_lite_select_html('lite_image_size', isset($settings['lite_image_size']) ? $settings['lite_image_size'] : $defaults['size'], array(
        '1536x1024' => __('Landscape (1536x1024)', 'aimogen'),
        '1024x1024' => __('Square (1024x1024)', 'aimogen'),
        '1024x1536' => __('Portrait (1024x1536)', 'aimogen'),
    )));
    $prompt = !empty($settings['lite_image_prompt']) ? $settings['lite_image_prompt'] : $defaults['prompt'];
    aimogen_lite_settings_row(__('Image prompt:', 'aimogen'), __('Used when the author does not describe the image. Placeholders: %%post_title%% and %%post_excerpt%%.', 'aimogen'), '<textarea rows="3" class="cr_width_full" name="aimogen_Main_Settings[lite_image_prompt]">' . esc_textarea($prompt) . '</textarea>');
    echo '<tr><td colspan="2"><p class="description">' . esc_html__('Aimogen Pro adds an AI editor for every field (including custom fields), bulk editing of existing posts, and images from more providers.', 'aimogen') . '</p></td></tr>';
    echo '</table>';
}
