<?php
/*
 * AI search visibility (free version of Aimogen Pro's module):
 *
 * - /llms.txt: a plain-text map of the site's pages and latest posts for AI assistants
 *   (llmstxt.org format), generated on request and cached.
 * - /llms-full.txt: the same map with each page's full text as Markdown.
 * - AI crawler rules appended to WordPress's virtual robots.txt: block AI training
 *   crawlers only, or every AI crawler.
 * - IndexNow: tells Bing, Yandex, Naver, Seznam and other IndexNow engines (and the AI
 *   search products built on their indexes) about published, updated and removed URLs.
 *
 * Everything is off by default and nothing writes files. A physical robots.txt or llms.txt
 * in the site root is served by the web server instead, and the matching setting has no effect.
 *
 * Pro compatibility: the settings use the same keys Pro reads (llms_txt, llms_full_txt,
 * ai_crawlers, indexnow), and the IndexNow key, queue and cron hook are shared, so the site
 * keeps its verified key when it moves to Pro. With Pro active, Pro's module runs instead.
 */
defined('ABSPATH') or die();

aimogen_lite_boot('aimogen_lite_visibility_register');

function aimogen_lite_visibility_register()
{
    add_filter('robots_txt', 'aimogen_lite_crawler_robots_txt', 99, 2);
    add_action('parse_request', 'aimogen_lite_maybe_serve_visibility_files', 0);
    add_action('save_post', 'aimogen_lite_llms_txt_flush');
    add_action('deleted_post', 'aimogen_lite_llms_txt_flush');
    add_action('switch_theme', 'aimogen_lite_llms_txt_flush', 10, 0);
    add_action('update_option_blogname', 'aimogen_lite_llms_txt_flush', 10, 0);
    add_action('update_option_blogdescription', 'aimogen_lite_llms_txt_flush', 10, 0);
    add_action('update_option_aimogen_Main_Settings', 'aimogen_lite_llms_txt_flush', 10, 0);
    add_action('transition_post_status', 'aimogen_lite_indexnow_on_transition', 20, 3);
    add_action('aimogen_indexnow_send', 'aimogen_lite_indexnow_send');
    add_filter('aimogen_lite_settings_tabs', 'aimogen_lite_visibility_tab');
}

/** Stop pending IndexNow pings when the free plugin is deactivated on its own. */
function aimogen_lite_visibility_deactivate()
{
    if (!aimogen_lite_pro_active()) {
        wp_clear_scheduled_hook('aimogen_indexnow_send');
    }
}
register_deactivation_hook(dirname(__FILE__) . '/aimogen.php', 'aimogen_lite_visibility_deactivate');

/** AI crawler robots.txt tokens, by what they do. */
function aimogen_lite_ai_crawlers()
{
    return apply_filters('aimogen_ai_crawlers', array(
        // Collect content for model training; blocking them does not affect search or AI answers.
        'training' => array('GPTBot', 'ClaudeBot', 'Google-Extended', 'Applebot-Extended', 'CCBot', 'meta-externalagent', 'Bytespider'),
        // Fetch pages for AI search results and answers; blocking them lowers visibility there.
        'search'   => array('OAI-SearchBot', 'ChatGPT-User', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User'),
    ));
}

/**
 * Append the chosen AI crawler groups to the virtual robots.txt. Only Disallow groups are
 * added: an explicit Allow group would make that bot ignore the site's `User-agent: *` rules.
 */
function aimogen_lite_crawler_robots_txt($output, $public)
{
    $settings = aimogen_lite_main_settings();
    $mode = isset($settings['ai_crawlers']) ? $settings['ai_crawlers'] : '';
    if ($mode !== 'training' && $mode !== 'all') {
        return $output;
    }
    $crawlers = aimogen_lite_ai_crawlers();
    $agents = isset($crawlers['training']) ? (array) $crawlers['training'] : array();
    if ($mode === 'all' && isset($crawlers['search'])) {
        $agents = array_merge($agents, (array) $crawlers['search']);
    }
    $lines = array('', '# Aimogen: AI crawler rules');
    foreach (array_unique($agents) as $agent) {
        $lines[] = 'User-agent: ' . $agent;
        $lines[] = 'Disallow: /';
        $lines[] = '';
    }
    return rtrim((string) $output) . "\n" . implode("\n", $lines);
}

/** The root-level file name this request asks for ('llms.txt', 'llms-full.txt', ...), or ''. */
function aimogen_lite_visibility_request_file()
{
    if (empty($_SERVER['REQUEST_URI'])) {
        return '';
    }
    $path = (string) wp_parse_url(sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])), PHP_URL_PATH);
    $home = wp_parse_url(home_url('/'), PHP_URL_PATH);
    $base = trailingslashit($home ? $home : '/');
    if (strpos($path, $base) !== 0) {
        return '';
    }
    $file = substr($path, strlen($base));
    return (strpos($file, '/') === false) ? $file : '';
}

/** Serve llms.txt, llms-full.txt and the IndexNow key file before WordPress runs its main query. */
function aimogen_lite_maybe_serve_visibility_files()
{
    $file = aimogen_lite_visibility_request_file();
    if ($file === '' || substr($file, -4) !== '.txt') {
        return;
    }
    // Not while the site asks search engines to stay away.
    if (!get_option('blog_public')) {
        return;
    }
    $body = null;
    if ($file === 'llms.txt' && aimogen_lite_setting_on('llms_txt')) {
        $body = aimogen_lite_llms_txt();
    } elseif ($file === 'llms-full.txt' && aimogen_lite_setting_on('llms_full_txt')) {
        $body = aimogen_lite_llms_full_txt();
    } elseif (aimogen_lite_indexnow_enabled()) {
        $key = get_option('aimogen_indexnow_key', '');
        if (is_string($key) && $key !== '' && $file === $key . '.txt') {
            $body = $key;
        }
    }
    if ($body === null) {
        return;
    }
    status_header(200);
    header('Content-Type: text/plain; charset=utf-8');
    if ($file !== 'llms.txt') {
        header('X-Robots-Tag: noindex');
    }
    echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text, served as text/plain.
    exit;
}

/** One line of plain text: no tags, entities or line breaks. */
function aimogen_lite_llms_plain($text)
{
    $text = html_entity_decode(wp_strip_all_tags((string) $text), ENT_QUOTES, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $text));
}

/** Short summary: the excerpt, or the start of the content. */
function aimogen_lite_llms_summary($post)
{
    $text = $post->post_excerpt !== '' ? $post->post_excerpt : strip_shortcodes($post->post_content);
    return wp_trim_words(aimogen_lite_llms_plain($text), 25, '...');
}

/**
 * Pages that an SEO plugin keeps out of search stay out of llms.txt, llms-full.txt and
 * IndexNow pings too. Covers Yoast SEO, Rank Math, All in One SEO, The SEO Framework,
 * SEOPress and Slim SEO.
 */
function aimogen_lite_is_noindex($post_id)
{
    $post_id = (int) $post_id;
    $noindex = false;
    if (get_post_meta($post_id, '_yoast_wpseo_meta-robots-noindex', true) === '1') {
        $noindex = true;
    } elseif (is_array($rank_math = get_post_meta($post_id, 'rank_math_robots', true)) && in_array('noindex', $rank_math, true)) {
        $noindex = true;
    } elseif ((string) get_post_meta($post_id, '_genesis_noindex', true) === '1') {
        $noindex = true;
    } elseif (get_post_meta($post_id, '_seopress_robots_index', true) === 'yes') {
        $noindex = true;
    } else {
        $slim = get_post_meta($post_id, 'slim_seo', true);
        if (is_array($slim) && !empty($slim['noindex'])) {
            $noindex = true;
        } elseif (in_array($post_id, aimogen_lite_aioseo_noindex_ids(), true)) {
            $noindex = true;
        }
    }
    return (bool) apply_filters('aimogen_llms_is_noindex', $noindex, $post_id);
}

/** Post IDs set to noindex in All in One SEO, which keeps robots settings in its own table. */
function aimogen_lite_aioseo_noindex_ids()
{
    static $ids = null;
    if ($ids !== null) {
        return $ids;
    }
    $ids = array();
    if (!defined('AIOSEO_VERSION') && !function_exists('aioseo')) {
        return $ids;
    }
    global $wpdb;
    $table = $wpdb->prefix . 'aioseo_posts';
    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table))) !== $table) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        return $ids;
    }
    $rows = $wpdb->get_col("SELECT post_id FROM {$table} WHERE robots_default = 0 AND robots_noindex = 1"); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
    $ids = array_map('intval', (array) $rows);
    return $ids;
}

/** File header: site name and tagline. */
function aimogen_lite_llms_header()
{
    $out = '# ' . aimogen_lite_llms_plain(get_bloginfo('name')) . "\n";
    $tagline = aimogen_lite_llms_plain(get_bloginfo('description'));
    if ($tagline !== '') {
        $out .= "\n> " . $tagline . "\n";
    }
    return $out;
}

/** Build (or load from cache) the llms.txt text. */
function aimogen_lite_llms_txt()
{
    $cached = get_transient('aimogen_lite_llms_txt');
    if (is_string($cached) && $cached !== '') {
        return $cached;
    }
    $out = aimogen_lite_llms_header();
    $sections = apply_filters('aimogen_llms_txt_sections', array(
        'Pages' => array('post_type' => 'page', 'orderby' => 'menu_order title', 'order' => 'ASC'),
        'Posts' => array('post_type' => 'post', 'orderby' => 'date', 'order' => 'DESC'),
    ));
    foreach ($sections as $heading => $args) {
        $posts = get_posts(array_merge(array('post_status' => 'publish', 'has_password' => false, 'numberposts' => 50), $args));
        $items = array();
        foreach ($posts as $post) {
            if (aimogen_lite_is_noindex($post->ID)) {
                continue;
            }
            $title = str_replace(array('[', ']'), array('\[', '\]'), aimogen_lite_llms_plain(get_the_title($post)));
            $line = '- [' . ($title !== '' ? $title : $post->ID) . '](' . esc_url_raw(get_permalink($post)) . ')';
            $summary = aimogen_lite_llms_summary($post);
            if ($summary !== '') {
                $line .= ': ' . $summary;
            }
            $items[] = $line;
        }
        if (!empty($items)) {
            $out .= "\n## " . $heading . "\n\n" . implode("\n", $items) . "\n";
        }
    }
    if (aimogen_lite_setting_on('llms_full_txt')) {
        $out = rtrim($out) . "\n\n## Optional\n\n- [Full text](" . esc_url_raw(home_url('/llms-full.txt')) . "): every listed page and post as Markdown, in one file\n";
    }
    $out = (string) apply_filters('aimogen_llms_txt', $out);
    set_transient('aimogen_lite_llms_txt', $out, 12 * HOUR_IN_SECONDS);
    return $out;
}

/** Rebuild the cached files after content, site identity or settings change. */
function aimogen_lite_llms_txt_flush($post_id = 0)
{
    if ($post_id && (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id))) {
        return;
    }
    delete_transient('aimogen_lite_llms_txt');
    delete_transient('aimogen_lite_llms_full_txt');
}

/**
 * Convert post HTML to plain Markdown: headings, paragraphs, lists, links, images, emphasis,
 * code, quotes and simple tables. Scripts, styles, forms, embeds and block comments are dropped.
 */
function aimogen_lite_html_to_markdown($html, $heading_base = 3)
{
    $html = (string) $html;
    if ($html === '') {
        return '';
    }
    $html = preg_replace('/<!--.*?-->/s', '', $html);
    $html = strip_shortcodes($html);
    $html = preg_replace('#<(script|style|noscript|svg|form|iframe|object|embed|template|button|select|textarea)\b[^>]*>.*?</\1>#is', '', $html);
    $html = str_replace(array("\r\n", "\r"), "\n", $html);

    // Preformatted code first, so nothing below touches it.
    $code_blocks = array();
    $html = preg_replace_callback('#<pre\b[^>]*>(.*?)</pre>#is', function ($m) use (&$code_blocks) {
        $code = html_entity_decode(wp_strip_all_tags(preg_replace('#<br\s*/?>#i', "\n", $m[1]), false), ENT_QUOTES, 'UTF-8');
        $code_blocks[] = "\n\n```\n" . trim($code, "\n") . "\n```\n\n";
        return "\x02" . (count($code_blocks) - 1) . "\x03";
    }, $html);

    $heading_base = max(1, min(6, (int) $heading_base));
    $html = preg_replace_callback('#<h([1-6])\b[^>]*>(.*?)</h\1>#is', function ($m) use ($heading_base) {
        $level = min(6, max($heading_base, (int) $m[1] + $heading_base - 2));
        $text = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags($m[2])));
        return $text === '' ? '' : "\n\n" . str_repeat('#', $level) . ' ' . $text . "\n\n";
    }, $html);

    $html = preg_replace_callback('#<img\b([^>]*)>#i', function ($m) {
        $src = preg_match('/\bsrc\s*=\s*(["\'])(.*?)\1/i', $m[1], $s) ? $s[2] : '';
        $alt = preg_match('/\balt\s*=\s*(["\'])(.*?)\1/i', $m[1], $a) ? $a[2] : '';
        if ($src === '' || !preg_match('#^https?://#i', $src)) {
            return '';
        }
        $alt = str_replace(array('[', ']'), '', html_entity_decode($alt, ENT_QUOTES, 'UTF-8'));
        return '![' . $alt . '](' . esc_url_raw($src) . ')';
    }, $html);

    $html = preg_replace_callback('#<a\b([^>]*)>(.*?)</a>#is', function ($m) {
        $text = trim(preg_replace('/\s+/u', ' ', $m[2]));
        $href = preg_match('/\bhref\s*=\s*(["\'])(.*?)\1/i', $m[1], $h) ? html_entity_decode($h[2], ENT_QUOTES, 'UTF-8') : '';
        if ($href !== '' && strpos($href, '/') === 0 && strpos($href, '//') !== 0) {
            $href = home_url($href);
        }
        if (wp_strip_all_tags($text) === '' || !preg_match('#^https?://#i', $href)) {
            return $text;
        }
        return '[' . $text . '](' . esc_url_raw($href) . ')';
    }, $html);

    $html = preg_replace('#<(strong|b)\b[^>]*>(.*?)</\1>#is', '**$2**', $html);
    $html = preg_replace('#<(em|i)\b[^>]*>(.*?)</\1>#is', '*$2*', $html);
    $html = preg_replace('#<code\b[^>]*>(.*?)</code>#is', '`$1`', $html);

    $html = preg_replace_callback('#<ol\b[^>]*>(.*?)</ol>#is', function ($m) {
        $n = 0;
        return "\n" . preg_replace_callback('#<li\b[^>]*>#i', function () use (&$n) {
            $n++;
            return "\n" . $n . '. ';
        }, $m[1]) . "\n\n";
    }, $html);
    $html = preg_replace('#<li\b[^>]*>#i', "\n- ", $html);
    $html = preg_replace('#</?(ul|ol)\b[^>]*>#i', "\n", $html);

    $html = preg_replace_callback('#<blockquote\b[^>]*>(.*?)</blockquote>#is', function ($m) {
        $text = trim(wp_strip_all_tags(preg_replace('#</p>|<br\s*/?>#i', "\n", $m[1]), false));
        return "\n\n> " . preg_replace('/\n+/', "\n> ", $text) . "\n\n";
    }, $html);

    $html = preg_replace('#</t[hd]>\s*#i', ' | ', $html);
    $html = preg_replace('#<table\b[^>]*>#i', "\n\n", $html);
    $html = preg_replace('#<tr\b[^>]*>#i', "\n| ", $html);
    $html = preg_replace('#</(li|tr)>#i', '', $html);
    $html = preg_replace('#<br\s*/?>#i', "\n", $html);
    $html = preg_replace('#</(p|div|section|article|figure|figcaption|header|footer|table|dd|dt)>#i', "\n\n", $html);
    $html = preg_replace('#<hr\b[^>]*>#i', "\n\n---\n\n", $html);

    $text = html_entity_decode(wp_strip_all_tags($html, false), ENT_QUOTES, 'UTF-8');
    $text = preg_replace('/[ \t]+\n/', "\n", $text);
    $text = preg_replace('/\n[ \t]+(?=[^\s])/', "\n", $text);
    $text = preg_replace('/[ \t]{2,}/', ' ', $text);
    $text = preg_replace('/\n{3,}/', "\n\n", $text);
    $text = preg_replace_callback('/\x02(\d+)\x03/', function ($m) use ($code_blocks) {
        return isset($code_blocks[(int) $m[1]]) ? $code_blocks[(int) $m[1]] : '';
    }, $text);
    return trim(preg_replace('/\n{3,}/', "\n\n", $text));
}

/** Build (or load from cache) the llms-full.txt text. */
function aimogen_lite_llms_full_txt()
{
    $cached = get_transient('aimogen_lite_llms_full_txt');
    if (is_string($cached) && $cached !== '') {
        return $cached;
    }
    $max_bytes = (int) apply_filters('aimogen_llms_full_txt_max_bytes', 5 * MB_IN_BYTES);
    $out = aimogen_lite_llms_header();
    $out .= "\nFull text of this site's pages and recent posts. Index: " . esc_url_raw(home_url('/llms.txt')) . "\n";
    $sections = apply_filters('aimogen_llms_full_txt_sections', array(
        'Pages' => array('post_type' => 'page', 'orderby' => 'menu_order title', 'order' => 'ASC', 'numberposts' => 100),
        'Posts' => array('post_type' => 'post', 'orderby' => 'date', 'order' => 'DESC', 'numberposts' => 100),
    ));
    $truncated = false;
    foreach ($sections as $heading => $args) {
        if ($truncated) {
            break;
        }
        $posts = get_posts(array_merge(array('post_status' => 'publish', 'has_password' => false, 'numberposts' => 100), $args));
        $section = '';
        foreach ($posts as $post) {
            if (aimogen_lite_is_noindex($post->ID)) {
                continue;
            }
            $markdown = (string) apply_filters('aimogen_llms_full_post_markdown', aimogen_lite_html_to_markdown($post->post_content, 4), $post);
            if (trim($markdown) === '') {
                continue;
            }
            $title = aimogen_lite_llms_plain(get_the_title($post));
            $entry = "\n### " . ($title !== '' ? $title : $post->ID) . "\n\n"
                . 'URL: ' . esc_url_raw(get_permalink($post)) . "\n"
                . 'Updated: ' . get_post_modified_time('Y-m-d', true, $post) . "\n\n"
                . $markdown . "\n";
            if ($max_bytes > 0 && strlen($out) + strlen($section) + strlen($entry) > $max_bytes) {
                $truncated = true;
                break;
            }
            $section .= $entry;
        }
        if ($section !== '') {
            $out .= "\n## " . $heading . "\n" . $section;
        }
    }
    if ($truncated) {
        $out .= "\n---\n\nThis file reached its size limit; the remaining pages are listed in " . esc_url_raw(home_url('/llms.txt')) . "\n";
    }
    $out = (string) apply_filters('aimogen_llms_full_txt', $out);
    set_transient('aimogen_lite_llms_full_txt', $out, 12 * HOUR_IN_SECONDS);
    return $out;
}

/* ------------------------------------------------------------------------------------------
 * IndexNow
 * ---------------------------------------------------------------------------------------- */

/** Whether IndexNow pings are on and the site is public. */
function aimogen_lite_indexnow_enabled()
{
    $enabled = aimogen_lite_setting_on('indexnow') && get_option('blog_public');
    return (bool) apply_filters('aimogen_indexnow_enabled', $enabled);
}

/** The site's IndexNow key, created on first use. Shared with Aimogen Pro. */
function aimogen_lite_indexnow_key()
{
    $key = get_option('aimogen_indexnow_key', '');
    if (!is_string($key) || !preg_match('/^[a-zA-Z0-9-]{8,128}$/', $key)) {
        $key = function_exists('random_bytes') ? bin2hex(random_bytes(16)) : strtolower(wp_generate_password(32, false, false));
        update_option('aimogen_indexnow_key', $key, true);
    }
    return $key;
}

/** URL of the key file that proves the site owns its key. */
function aimogen_lite_indexnow_key_url()
{
    return home_url('/' . aimogen_lite_indexnow_key() . '.txt');
}

/** Other active plugins that already send IndexNow pings, by name. */
function aimogen_lite_indexnow_conflicts()
{
    if (!function_exists('is_plugin_active')) {
        include_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    $found = array();
    if (is_plugin_active('indexnow/indexnow-url-submission.php')) {
        $found[] = 'IndexNow (Microsoft Bing)';
    }
    $rank_math_modules = get_option('rank_math_modules', array());
    if (is_plugin_active('seo-by-rank-math/rank-math.php') && is_array($rank_math_modules) && in_array('instant-indexing', $rank_math_modules, true)) {
        $found[] = 'Rank Math Instant Indexing';
    }
    if (is_plugin_active('wordpress-seo-premium/wp-seo-premium.php')) {
        $found[] = 'Yoast SEO Premium';
    }
    if (is_plugin_active('aioseo-index-now/aioseo-index-now.php')) {
        $found[] = 'AIOSEO IndexNow';
    }
    return apply_filters('aimogen_indexnow_conflicts', $found);
}

/** Whether a host can be reached by search engines (not localhost or a private network). */
function aimogen_lite_indexnow_public_host($host)
{
    $host = strtolower((string) $host);
    if ($host === '' || $host === 'localhost' || preg_match('/\.(local|localhost|test|example|invalid|lan|internal)$/', $host)) {
        return false;
    }
    if (filter_var($host, FILTER_VALIDATE_IP)) {
        return (bool) filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    }
    return strpos($host, '.') !== false;
}

/** The public URL a post had (or has) when published, even after it was trashed. */
function aimogen_lite_indexnow_published_url($post)
{
    $clone = clone $post;
    $clone->post_status = 'publish';
    $desired = get_post_meta($post->ID, '_wp_desired_post_slug', true);
    if (is_string($desired) && $desired !== '') {
        $clone->post_name = $desired;
    }
    $clone->post_name = preg_replace('/__trashed(-\d+)?$/', '', (string) $clone->post_name);
    return get_permalink($clone);
}

/** Queue a URL for the next IndexNow ping. */
function aimogen_lite_indexnow_queue_url($url)
{
    $url = esc_url_raw((string) $url);
    $home_host = wp_parse_url(home_url('/'), PHP_URL_HOST);
    if ($url === '' || wp_parse_url($url, PHP_URL_HOST) !== $home_host) {
        return;
    }
    $recent = get_option('aimogen_indexnow_recent', array());
    $recent = is_array($recent) ? $recent : array();
    $window = (int) apply_filters('aimogen_indexnow_resubmit_window', 10 * MINUTE_IN_SECONDS);
    if (isset($recent[$url]) && time() - (int) $recent[$url] < $window) {
        return;
    }
    $queue = get_option('aimogen_indexnow_queue', array());
    $queue = is_array($queue) ? $queue : array();
    $queue[$url] = time();
    update_option('aimogen_indexnow_queue', $queue, false);
    if (!wp_next_scheduled('aimogen_indexnow_send')) {
        wp_schedule_single_event(time() + (int) apply_filters('aimogen_indexnow_delay', MINUTE_IN_SECONDS), 'aimogen_indexnow_send');
    }
}

/** Queue posts as they are published, updated or taken down. */
function aimogen_lite_indexnow_on_transition($new_status, $old_status, $post)
{
    if (!aimogen_lite_indexnow_enabled() || !($post instanceof WP_Post)) {
        return;
    }
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post) || wp_is_post_autosave($post)) {
        return;
    }
    if (!is_post_type_viewable($post->post_type) || $post->post_password !== '') {
        return;
    }
    if (!apply_filters('aimogen_indexnow_submit_post', true, $post, $new_status, $old_status)) {
        return;
    }
    if ($new_status === 'publish') {
        if (!aimogen_lite_is_noindex($post->ID)) {
            aimogen_lite_indexnow_queue_url(get_permalink($post));
        }
    } elseif ($old_status === 'publish') {
        // Removed or unpublished: let engines recrawl the URL and drop it.
        aimogen_lite_indexnow_queue_url(aimogen_lite_indexnow_published_url($post));
    }
}

/** Send queued URLs to IndexNow (cron). */
function aimogen_lite_indexnow_send()
{
    $queue = get_option('aimogen_indexnow_queue', array());
    if (!is_array($queue) || empty($queue)) {
        return;
    }
    if (!aimogen_lite_indexnow_enabled()) {
        delete_option('aimogen_indexnow_queue');
        return;
    }
    $host = wp_parse_url(home_url('/'), PHP_URL_HOST);
    if (!aimogen_lite_indexnow_public_host($host)) {
        delete_option('aimogen_indexnow_queue');
        aimogen_lite_indexnow_log(0, count($queue), __('Not sent: this site runs on a local or private address that search engines cannot reach.', 'aimogen'));
        return;
    }
    $urls = array_slice(array_keys($queue), 0, 10000);
    $body = array(
        'host'        => $host,
        'key'         => aimogen_lite_indexnow_key(),
        'keyLocation' => aimogen_lite_indexnow_key_url(),
        'urlList'     => array_values($urls),
    );
    $endpoint = (string) apply_filters('aimogen_indexnow_endpoint', 'https://api.indexnow.org/indexnow');
    $response = wp_safe_remote_post($endpoint, array(
        'timeout' => 15,
        'headers' => array('Content-Type' => 'application/json; charset=utf-8'),
        'body'    => wp_json_encode($body),
    ));
    $code = is_wp_error($response) ? 0 : (int) wp_remote_retrieve_response_code($response);

    if ($code === 200 || $code === 202) {
        $recent = get_option('aimogen_indexnow_recent', array());
        $recent = is_array($recent) ? $recent : array();
        $now = time();
        foreach ($recent as $u => $t) {
            if ($now - (int) $t > DAY_IN_SECONDS) {
                unset($recent[$u]);
            }
        }
        foreach ($urls as $u) {
            $recent[$u] = $now;
            unset($queue[$u]);
        }
        update_option('aimogen_indexnow_recent', $recent, false);
        update_option('aimogen_indexnow_queue', $queue, false);
        $message = $code === 202
            ? __('Accepted. The key file is still being verified by IndexNow.', 'aimogen')
            : __('Submitted.', 'aimogen');
        aimogen_lite_indexnow_log($code, count($urls), $message);
        if (!empty($queue)) {
            wp_schedule_single_event(time() + MINUTE_IN_SECONDS, 'aimogen_indexnow_send');
        }
        do_action('aimogen_indexnow_sent', $urls, $code);
        return;
    }

    $messages = array(
        0   => is_wp_error($response) ? $response->get_error_message() : __('No response.', 'aimogen'),
        400 => __('Bad request.', 'aimogen'),
        403 => __('Key not valid: IndexNow could not read the key file.', 'aimogen'),
        422 => __('Some URLs do not belong to this host.', 'aimogen'),
        429 => __('Too many requests: will retry in an hour.', 'aimogen'),
    );
    /* translators: %d: HTTP status code */
    $message = isset($messages[$code]) ? $messages[$code] : sprintf(__('HTTP %d.', 'aimogen'), $code);
    aimogen_lite_indexnow_log($code, count($urls), $message);
    // Transient failures keep the queue and retry; permanent ones drop it so it cannot grow forever.
    if ($code === 0 || $code === 429 || $code >= 500) {
        wp_schedule_single_event(time() + HOUR_IN_SECONDS, 'aimogen_indexnow_send');
    } else {
        delete_option('aimogen_indexnow_queue');
    }
}

/** Remember the latest IndexNow result for the settings page. */
function aimogen_lite_indexnow_log($code, $count, $message)
{
    update_option('aimogen_indexnow_last', array(
        'time'    => time(),
        'code'    => (int) $code,
        'count'   => (int) $count,
        'message' => (string) $message,
    ), false);
}

/* ------------------------------------------------------------------------------------------
 * Settings tab
 * ---------------------------------------------------------------------------------------- */

function aimogen_lite_visibility_tab($tabs)
{
    $tabs['tab-20'] = array(
        'label'  => __('AI Search Visibility', 'aimogen'),
        'icon'   => '◎',
        'render' => 'aimogen_lite_visibility_render_tab',
    );
    return $tabs;
}

function aimogen_lite_visibility_render_tab($settings)
{
    $public = (bool) get_option('blog_public');
    echo '<h3>' . esc_html__('AI Search Visibility', 'aimogen') . '</h3>';
    echo '<p class="aimogen-settings-desc">' . esc_html__('Help AI assistants and AI search engines find and read your content, or keep AI training crawlers out. Nothing here writes files: a physical robots.txt or llms.txt in your site root is served instead, and the matching setting then has no effect.', 'aimogen') . '</p>';
    if (!$public) {
        echo '<p class="aimogen-settings-desc"><strong>' . esc_html__('Your site currently asks search engines not to index it (Settings > Reading), so llms.txt, llms-full.txt and IndexNow stay off until that changes.', 'aimogen') . '</strong></p>';
    }
    echo '<table class="widefat">';
    echo '<tr class="aimogen-title-holder"><td colspan="2"><h2 class="aimogen-inner-title">' . esc_html__('llms.txt', 'aimogen') . '</h2></td></tr>';

    $link = aimogen_lite_setting_on('llms_txt') ? ' <a href="' . esc_url(home_url('/llms.txt')) . '" target="_blank">' . esc_html__('View llms.txt', 'aimogen') . '</a>' : '';
    aimogen_lite_settings_row(
        __('Publish llms.txt:', 'aimogen'),
        __('Serve /llms.txt: a short Markdown map of your pages and latest posts that AI assistants can read to understand your site (llmstxt.org format). Pages set to noindex in your SEO plugin are left out.', 'aimogen'),
        aimogen_lite_switch_html('llms_txt', $settings) . $link
    );
    $link = aimogen_lite_setting_on('llms_full_txt') ? ' <a href="' . esc_url(home_url('/llms-full.txt')) . '" target="_blank">' . esc_html__('View llms-full.txt', 'aimogen') . '</a>' : '';
    aimogen_lite_settings_row(
        __('Publish llms-full.txt:', 'aimogen'),
        __('Serve /llms-full.txt: the full text of your pages and recent posts as Markdown, in one file, for assistants that read a whole site at once. Capped at 5 MB.', 'aimogen'),
        aimogen_lite_switch_html('llms_full_txt', $settings) . $link
    );

    echo '<tr class="aimogen-title-holder"><td colspan="2"><h2 class="aimogen-inner-title">' . esc_html__('AI crawlers', 'aimogen') . '</h2></td></tr>';
    $crawlers = aimogen_lite_ai_crawlers();
    $help = sprintf(
        /* translators: 1: training crawler names, 2: AI search crawler names */
        __('Adds Disallow rules to your robots.txt. Training crawlers: %1$s. AI search crawlers: %2$s. Blocking AI search crawlers also removes your site from AI search answers.', 'aimogen'),
        implode(', ', (array) $crawlers['training']),
        implode(', ', (array) $crawlers['search'])
    );
    aimogen_lite_settings_row(
        __('AI crawler rules in robots.txt:', 'aimogen'),
        $help,
        aimogen_lite_select_html('ai_crawlers', isset($settings['ai_crawlers']) ? $settings['ai_crawlers'] : '', array(
            ''         => __("Don't change robots.txt", 'aimogen'),
            'training' => __('Block AI training crawlers, keep AI search', 'aimogen'),
            'all'      => __('Block all AI crawlers', 'aimogen'),
        )) . ' <a href="' . esc_url(home_url('/robots.txt')) . '" target="_blank">' . esc_html__('View robots.txt', 'aimogen') . '</a>'
    );

    echo '<tr class="aimogen-title-holder"><td colspan="2"><h2 class="aimogen-inner-title">' . esc_html__('IndexNow', 'aimogen') . '</h2></td></tr>';
    $extra = '';
    $conflicts = aimogen_lite_indexnow_conflicts();
    if (!empty($conflicts)) {
        /* translators: %s: plugin names */
        $extra .= '<p class="description">' . esc_html(sprintf(__('Already sending IndexNow pings: %s. Turn one of them off to avoid duplicate submissions.', 'aimogen'), implode(', ', $conflicts))) . '</p>';
    }
    if (aimogen_lite_setting_on('indexnow')) {
        $extra .= ' <a href="' . esc_url(aimogen_lite_indexnow_key_url()) . '" target="_blank">' . esc_html__('View key file', 'aimogen') . '</a>';
        if (!aimogen_lite_indexnow_public_host(wp_parse_url(home_url('/'), PHP_URL_HOST))) {
            $extra .= '<p class="description">' . esc_html__('This site runs on a local or private address, so search engines cannot verify the key. Pings are skipped until the site is public.', 'aimogen') . '</p>';
        }
        $last = get_option('aimogen_indexnow_last', array());
        if (is_array($last) && !empty($last['time'])) {
            /* translators: 1: time ago, 2: number of URLs, 3: result message */
            $extra .= '<p class="description">' . esc_html(sprintf(__('Last ping %1$s ago, %2$d URL(s): %3$s', 'aimogen'), human_time_diff((int) $last['time']), (int) $last['count'], (string) $last['message'])) . '</p>';
        }
        $queue = get_option('aimogen_indexnow_queue', array());
        if (is_array($queue) && !empty($queue)) {
            /* translators: %d: number of URLs */
            $extra .= '<p class="description">' . esc_html(sprintf(__('%d URL(s) waiting to be sent.', 'aimogen'), count($queue))) . '</p>';
        }
    }
    aimogen_lite_settings_row(
        __('Ping IndexNow on changes:', 'aimogen'),
        __('When a post is published, updated or removed, tell IndexNow search engines (Bing, Yandex, Naver, Seznam and the AI search products built on their indexes) so they recrawl it quickly. Pings are batched a minute after the change.', 'aimogen'),
        aimogen_lite_switch_html('indexnow', $settings) . $extra
    );
    echo '</table>';
}
