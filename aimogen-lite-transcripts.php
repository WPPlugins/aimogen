<?php
/*
 * Chat transcripts (free version of Aimogen Pro's Chat Analytics).
 *
 * Records one row per chatbot message (question, reply, model, response time, errors) and
 * lists the conversations under Aimogen > Chat Transcripts. Off until it is turned on there.
 *
 * Capture is passive: it listens to hooks the chat already fires, so the chatbot works the
 * same if this module is off or fails.
 *   - wp_ajax(_nopriv)_aimogen_chat_submit and the streaming request: the question.
 *   - aimogen_after_chat_ai_query: the reply, model and errors of non-streamed replies.
 *   - wp_ajax(_nopriv)_aimogen_record_user_usage: the final text of streamed replies.
 * Chats started from wp-admin (previews) are not recorded. Visitor IPs are never stored, only
 * a salted hash.
 *
 * Pro compatibility: same table ({prefix}aimogen_chat_turns, same columns) and the same
 * standalone settings option Pro reads, so transcripts and settings carry over. Pro adds
 * engagement insights, knowledge-base gaps and sources, per-reply debugging, staff access
 * and exports. With Pro active, Pro's module runs instead.
 */
defined('ABSPATH') or die();

aimogen_lite_boot('aimogen_lite_transcripts_register');

function aimogen_lite_transcripts_register()
{
    add_action('init', 'aimogen_lite_transcripts_maybe_stream', 0);
    add_action('wp_ajax_aimogen_chat_submit', 'aimogen_lite_transcripts_begin_ajax', 1);
    add_action('wp_ajax_nopriv_aimogen_chat_submit', 'aimogen_lite_transcripts_begin_ajax', 1);
    add_action('wp_ajax_aimogen_record_user_usage', 'aimogen_lite_transcripts_usage', 1);
    add_action('wp_ajax_nopriv_aimogen_record_user_usage', 'aimogen_lite_transcripts_usage', 1);
    add_action('admin_menu', 'aimogen_lite_transcripts_menu', 20);
    add_action('admin_post_aimogen_lite_transcripts_save', 'aimogen_lite_transcripts_handle_save');
    add_action('admin_post_aimogen_lite_transcripts_delete', 'aimogen_lite_transcripts_handle_delete');
    add_action('aimogen_chat_analytics_purge', 'aimogen_lite_transcripts_purge');
    add_filter('wp_privacy_personal_data_exporters', 'aimogen_lite_transcripts_register_exporter');
    add_filter('wp_privacy_personal_data_erasers', 'aimogen_lite_transcripts_register_eraser');
    add_filter('pre_update_option_aimogen_Chatbot_Settings', 'aimogen_lite_transcripts_keep_chatbot_keys', 10, 2);
}

/** The chatbot settings form does not post these keys: keep them when it saves. */
function aimogen_lite_transcripts_keep_chatbot_keys($value, $old_value)
{
    if (is_array($value) && is_array($old_value)) {
        foreach (array('chat_analytics', 'chat_analytics_retention') as $key) {
            if (!array_key_exists($key, $value) && array_key_exists($key, $old_value)) {
                $value[$key] = $old_value[$key];
            }
        }
    }
    return $value;
}

/* ------------------------------------------------------------------ *
 * Settings and storage
 * ------------------------------------------------------------------ */

/**
 * Settings: enabled ('on'|'off'), retention_days. Stored where Aimogen Pro reads them: the
 * chatbot settings (chat_analytics, chat_analytics_retention), copied to Pro's own chatbot
 * settings when Pro is first activated, and the standalone option Pro falls back to.
 */
function aimogen_lite_transcripts_settings()
{
    $saved = get_option('aimogen_chat_analytics', array());
    $settings = wp_parse_args(is_array($saved) ? $saved : array(), array(
        'enabled'        => 'off',
        'retention_days' => 90,
    ));
    $chatbot = get_option('aimogen_Chatbot_Settings', array());
    if (is_array($chatbot) && isset($chatbot['chat_analytics'])) {
        $settings['enabled'] = $chatbot['chat_analytics'] === 'on' ? 'on' : 'off';
        $retention = isset($chatbot['chat_analytics_retention']) ? trim((string) $chatbot['chat_analytics_retention']) : '';
        $settings['retention_days'] = ($retention === '' || !is_numeric($retention)) ? 90 : $retention;
    }
    $settings['retention_days'] = min(3650, absint($settings['retention_days']));
    return $settings;
}

function aimogen_lite_transcripts_enabled()
{
    $settings = aimogen_lite_transcripts_settings();
    return (bool) apply_filters('aimogen_chat_analytics_enabled', $settings['enabled'] === 'on');
}

function aimogen_lite_transcripts_table()
{
    global $wpdb;
    return $wpdb->prefix . 'aimogen_chat_turns';
}

/** Create or update the table. Same schema and version option as Aimogen Pro. */
function aimogen_lite_transcripts_install()
{
    global $wpdb;
    $table = aimogen_lite_transcripts_table();
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE {$table} (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        created DATETIME NOT NULL,
        conv_key CHAR(32) NOT NULL DEFAULT '',
        session VARCHAR(64) NOT NULL DEFAULT '',
        chatbot_id VARCHAR(100) NOT NULL DEFAULT '',
        user_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
        visitor VARCHAR(32) NOT NULL DEFAULT '',
        page_url VARCHAR(255) NOT NULL DEFAULT '',
        model VARCHAR(191) NOT NULL DEFAULT '',
        question TEXT NULL,
        answer MEDIUMTEXT NULL,
        tokens INT(10) UNSIGNED NOT NULL DEFAULT 0,
        tokens_estimated TINYINT(1) NOT NULL DEFAULT 1,
        kb_queried TINYINT(1) NOT NULL DEFAULT 0,
        source_count SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
        top_score FLOAT NULL,
        sources MEDIUMTEXT NULL,
        latency_ms INT(10) UNSIGNED NOT NULL DEFAULT 0,
        status VARCHAR(16) NOT NULL DEFAULT 'ok',
        error_message TEXT NULL,
        merged TINYINT(3) UNSIGNED NOT NULL DEFAULT 0,
        PRIMARY KEY  (id),
        KEY created (created),
        KEY conv_key (conv_key),
        KEY chatbot_created (chatbot_id,created)
        ) {$charset_collate};";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
    update_option('aimogen_chat_analytics_db', '1', true);
}

function aimogen_lite_transcripts_ensure_table()
{
    if (get_option('aimogen_chat_analytics_db') !== '1') {
        aimogen_lite_transcripts_install();
    }
}

/** Plain text, without tags or control characters. */
function aimogen_lite_transcripts_clean($text)
{
    $text = wp_strip_all_tags((string) $text);
    $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $text);
    return trim((string) $text);
}

/* ------------------------------------------------------------------ *
 * Capture
 * ------------------------------------------------------------------ */

/** The message being recorded in this request, or null. */
function &aimogen_lite_transcripts_turn()
{
    static $turn = null;
    return $turn;
}

/** Who and where. Null when capture is off, or the chat runs from wp-admin. */
function aimogen_lite_transcripts_context()
{
    if (!aimogen_lite_transcripts_enabled()) {
        return null;
    }
    if (!empty($_REQUEST['forms_replace'])) { // phpcs:ignore WordPress.Security.NonceVerification
        return null;
    }
    $page_url = wp_get_raw_referer();
    $page_url = $page_url ? esc_url_raw($page_url) : '';
    if ($page_url !== '' && strpos($page_url, admin_url()) === 0 && !apply_filters('aimogen_chat_analytics_track_previews', false)) {
        return null;
    }
    $chatbot_id = isset($_REQUEST['chatbot_id']) ? substr(sanitize_text_field(wp_unslash($_REQUEST['chatbot_id'])), 0, 100) : ''; // phpcs:ignore WordPress.Security.NonceVerification
    if ($chatbot_id === '') {
        $chatbot_id = 'default';
    }
    $user_id = get_current_user_id();
    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
    $ip = (string) apply_filters('aimogen_chat_analytics_visitor_ip', $ip);
    $visitor = $ip !== '' ? substr(wp_hash('aimogen_chat_visitor|' . $ip), 0, 16) : '';
    $cookie = md5(get_bloginfo()) . '_session_id';
    $session = isset($_COOKIE[$cookie]) ? sanitize_text_field(wp_unslash($_COOKIE[$cookie])) : '';
    if ($session === '') {
        $session = $user_id > 0 ? 'u' . $user_id : 'v' . $visitor . '-' . gmdate('Ymd');
    }
    $session = substr($session, 0, 64);
    return array(
        'chatbot_id' => $chatbot_id,
        'session'    => $session,
        'conv_key'   => md5($chatbot_id . '|' . $session),
        'user_id'    => (int) $user_id,
        'visitor'    => $visitor,
        'page_url'   => substr($page_url, 0, 255),
    );
}

function aimogen_lite_transcripts_begin($question)
{
    $context = aimogen_lite_transcripts_context();
    if ($context === null || !apply_filters('aimogen_chat_analytics_should_capture', true, $context)) {
        return;
    }
    $turn = &aimogen_lite_transcripts_turn();
    $turn = array_merge($context, array(
        'started'       => microtime(true),
        'question'      => $question === '0' ? '' : aimogen_lite_transcripts_clean($question),
        'answer'        => '',
        'model'         => isset($_REQUEST['model']) ? sanitize_text_field(wp_unslash($_REQUEST['model'])) : '', // phpcs:ignore WordPress.Security.NonceVerification
        'latency_ms'    => 0,
        'status'        => 'ok',
        'error_message' => '',
    ));
    add_action('aimogen_after_chat_ai_query', 'aimogen_lite_transcripts_on_reply', 10, 30);
    add_action('shutdown', 'aimogen_lite_transcripts_finish', 1);
}

/** Non-streamed chat messages. */
function aimogen_lite_transcripts_begin_ajax()
{
    $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'openai-ajax-nonce')) {
        return;
    }
    $question = isset($_POST['user_question']) ? wp_unslash($_POST['user_question']) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned below.
    if ($question === '' || $question === '0') {
        $question = isset($_POST['input_text']) ? wp_unslash($_POST['input_text']) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
    }
    aimogen_lite_transcripts_begin(is_string($question) ? $question : '');
}

/** Streamed chat messages: the reply text arrives later, through the usage request. */
function aimogen_lite_transcripts_maybe_stream()
{
    if (!isset($_GET['aimogen_stream']) || $_GET['aimogen_stream'] !== 'yes') {
        return;
    }
    $nonce = isset($_REQUEST['nonce']) ? sanitize_text_field(wp_unslash($_REQUEST['nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'aimogen-streaming-nonce')) {
        return;
    }
    $question = isset($_REQUEST['user_question']) ? wp_unslash($_REQUEST['user_question']) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
    aimogen_lite_transcripts_begin(is_string($question) ? $question : '');
    $turn = &aimogen_lite_transcripts_turn();
    if ($turn !== null) {
        $turn['stream'] = true;
    }
}

/** The chat and completion paths pass $response first, $model third, $env 11th and $error 14th. */
function aimogen_lite_transcripts_on_reply()
{
    $args = func_get_args();
    $turn = &aimogen_lite_transcripts_turn();
    if ($turn === null || !isset($args[10]) || $args[10] !== 'shortcodeChat') {
        return;
    }
    $response = isset($args[0]) ? $args[0] : '';
    $text = is_string($response) ? $response : '';
    if ($text !== '') {
        $turn['answer'] = aimogen_lite_transcripts_clean($text);
        $turn['status'] = 'ok';
        $turn['error_message'] = '';
    } elseif ($response === false) {
        $turn['status'] = 'error';
        $error = isset($args[13]) && is_string($args[13]) ? $args[13] : '';
        $turn['error_message'] = aimogen_lite_transcripts_clean($error !== '' ? $error : __('The AI request failed.', 'aimogen'));
    }
    if (isset($args[2]) && is_string($args[2]) && $args[2] !== '') {
        $turn['model'] = sanitize_text_field($args[2]);
    }
    $turn['latency_ms'] = (int) round((microtime(true) - $turn['started']) * 1000);
}

/** Save the message at the end of the request. */
function aimogen_lite_transcripts_finish()
{
    $turn = &aimogen_lite_transcripts_turn();
    if ($turn === null) {
        return;
    }
    try {
        $is_stream = !empty($turn['stream']);
        if (!$is_stream && $turn['answer'] === '' && $turn['status'] === 'ok') {
            // Nothing was generated (validation error, limit reached): nothing to record.
            return;
        }
        $id = aimogen_lite_transcripts_insert($turn);
        if ($id) {
            set_transient('aimogen_lite_ct_' . $turn['conv_key'], array('id' => $id, 'pending' => $is_stream), 15 * MINUTE_IN_SECONDS);
        }
    } catch (\Throwable $e) {
        // Never interfere with the chat.
    }
    $turn = null;
}

function aimogen_lite_transcripts_insert($turn)
{
    global $wpdb;
    aimogen_lite_transcripts_ensure_table();
    $row = array(
        'created'          => current_time('mysql', true),
        'conv_key'         => $turn['conv_key'],
        'session'          => $turn['session'],
        'chatbot_id'       => $turn['chatbot_id'],
        'user_id'          => (int) $turn['user_id'],
        'visitor'          => $turn['visitor'],
        'page_url'         => $turn['page_url'],
        'model'            => substr((string) $turn['model'], 0, 191),
        'question'         => (string) $turn['question'],
        'answer'           => (string) $turn['answer'],
        'tokens'           => (int) ceil((strlen((string) $turn['question']) + strlen((string) $turn['answer'])) / 4),
        'tokens_estimated' => 1,
        'latency_ms'       => (int) $turn['latency_ms'],
        'status'           => $turn['status'] === 'error' ? 'error' : 'ok',
        'error_message'    => (string) $turn['error_message'],
        'merged'           => 1,
    );
    $row = apply_filters('aimogen_chat_analytics_turn_data', $row, 0);
    if (!is_array($row)) {
        return 0;
    }
    if ($wpdb->insert(aimogen_lite_transcripts_table(), $row) === false) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        return 0;
    }
    $id = (int) $wpdb->insert_id;
    do_action('aimogen_chat_analytics_turn_saved', $id, $row, false);
    return $id;
}

/**
 * The chat sends the final reply text in a usage request after each message. Streamed
 * replies get their text from it; replies already recorded by the chat request are skipped.
 */
function aimogen_lite_transcripts_usage()
{
    $nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
    if (!wp_verify_nonce($nonce, 'openai-persistent-nonce')) {
        return;
    }
    if (isset($_POST['source']) && $_POST['source'] === 'forms') {
        return;
    }
    $context = aimogen_lite_transcripts_context();
    if ($context === null) {
        return;
    }
    try {
        global $wpdb;
        $answer = isset($_POST['response_text']) ? aimogen_lite_transcripts_clean(wp_unslash($_POST['response_text'])) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        $question = isset($_POST['input_text']) ? aimogen_lite_transcripts_clean(wp_unslash($_POST['input_text'])) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
        $model = isset($_POST['model']) ? sanitize_text_field(wp_unslash($_POST['model'])) : '';
        $last = get_transient('aimogen_lite_ct_' . $context['conv_key']);
        if (is_array($last) && !empty($last['id'])) {
            delete_transient('aimogen_lite_ct_' . $context['conv_key']);
            if (empty($last['pending'])) {
                return; // Recorded by the chat request already.
            }
            $table = aimogen_lite_transcripts_table();
            $row = $wpdb->get_row($wpdb->prepare("SELECT id, question, answer, created FROM {$table} WHERE id = %d AND conv_key = %s", (int) $last['id'], $context['conv_key']), ARRAY_A); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            if (is_array($row) && (string) $row['answer'] === '') {
                $update = array('answer' => $answer, 'merged' => 3);
                if ((string) $row['question'] === '' && $question !== '') {
                    $update['question'] = $question;
                }
                if ($model !== '') {
                    $update['model'] = substr($model, 0, 191);
                }
                $elapsed = time() - strtotime($row['created'] . ' UTC');
                if ($elapsed > 0 && $elapsed < 900) {
                    $update['latency_ms'] = $elapsed * 1000;
                }
                $wpdb->update($table, $update, array('id' => (int) $row['id'])); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
                return;
            }
        }
        if ($answer === '') {
            return;
        }
        aimogen_lite_transcripts_insert(array_merge($context, array(
            'model'         => $model,
            'question'      => $question,
            'answer'        => $answer,
            'latency_ms'    => 0,
            'status'        => 'ok',
            'error_message' => '',
        )));
    } catch (\Throwable $e) {
        // Never interfere with the chat.
    }
}

/** Delete rows older than the retention period (daily cron, shared with Pro). */
function aimogen_lite_transcripts_purge()
{
    global $wpdb;
    $settings = aimogen_lite_transcripts_settings();
    $days = (int) apply_filters('aimogen_chat_analytics_retention_days', $settings['retention_days']);
    if ($days <= 0 || get_option('aimogen_chat_analytics_db') !== '1') {
        return;
    }
    $table = aimogen_lite_transcripts_table();
    $cutoff = gmdate('Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS);
    $wpdb->query($wpdb->prepare("DELETE FROM {$table} WHERE created < %s", $cutoff)); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}

function aimogen_lite_transcripts_deactivate()
{
    if (!aimogen_lite_pro_active()) {
        wp_clear_scheduled_hook('aimogen_chat_analytics_purge');
    }
}
register_deactivation_hook(dirname(__FILE__) . '/aimogen.php', 'aimogen_lite_transcripts_deactivate');

/* ------------------------------------------------------------------ *
 * Admin screen
 * ------------------------------------------------------------------ */

function aimogen_lite_transcripts_menu()
{
    add_submenu_page('aimogen_admin_settings', esc_html__('Chat Transcripts', 'aimogen'), esc_html__('Chat Transcripts', 'aimogen'), 'manage_options', 'aimogen_chat_transcripts', 'aimogen_lite_transcripts_page');
}

function aimogen_lite_transcripts_page_url($args = array())
{
    return add_query_arg($args, admin_url('admin.php?page=aimogen_chat_transcripts'));
}

function aimogen_lite_transcripts_handle_save()
{
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You are not allowed to do this.', 'aimogen'));
    }
    check_admin_referer('aimogen_lite_transcripts_save');
    $enabled = (isset($_POST['enabled']) && $_POST['enabled'] === 'on') ? 'on' : 'off';
    $retention = isset($_POST['retention_days']) ? min(3650, absint($_POST['retention_days'])) : 90;
    $saved = get_option('aimogen_chat_analytics', array());
    $saved = is_array($saved) ? $saved : array();
    $saved['enabled'] = $enabled;
    $saved['retention_days'] = $retention;
    update_option('aimogen_chat_analytics', $saved, false);
    $chatbot = get_option('aimogen_Chatbot_Settings', array());
    $chatbot = is_array($chatbot) ? $chatbot : array();
    $chatbot['chat_analytics'] = $enabled;
    $chatbot['chat_analytics_retention'] = (string) $retention;
    update_option('aimogen_Chatbot_Settings', $chatbot);
    if ($enabled === 'on') {
        aimogen_lite_transcripts_ensure_table();
        if (!wp_next_scheduled('aimogen_chat_analytics_purge')) {
            wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'aimogen_chat_analytics_purge');
        }
    }
    wp_safe_redirect(aimogen_lite_transcripts_page_url(array('updated' => 1)));
    exit;
}

function aimogen_lite_transcripts_handle_delete()
{
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('You are not allowed to do this.', 'aimogen'));
    }
    check_admin_referer('aimogen_lite_transcripts_delete');
    global $wpdb;
    if (get_option('aimogen_chat_analytics_db') === '1') {
        $table = aimogen_lite_transcripts_table();
        $conv = isset($_POST['conv']) ? sanitize_key(wp_unslash($_POST['conv'])) : '';
        if ($conv !== '') {
            $wpdb->delete($table, array('conv_key' => $conv)); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        } elseif (isset($_POST['all']) && $_POST['all'] === '1') {
            $wpdb->query("TRUNCATE TABLE {$table}"); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        }
    }
    wp_safe_redirect(aimogen_lite_transcripts_page_url(array('deleted' => 1)));
    exit;
}

function aimogen_lite_transcripts_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    global $wpdb;
    $settings = aimogen_lite_transcripts_settings();
    $has_table = get_option('aimogen_chat_analytics_db') === '1';
    $table = aimogen_lite_transcripts_table();
    $conv = isset($_GET['conv']) ? sanitize_key(wp_unslash($_GET['conv'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification
    echo '<div class="wrap"><h1>' . esc_html__('Chat Transcripts', 'aimogen') . '</h1>';
    if (isset($_GET['updated'])) { // phpcs:ignore WordPress.Security.NonceVerification
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Settings saved.', 'aimogen') . '</p></div>';
    }
    if (isset($_GET['deleted'])) { // phpcs:ignore WordPress.Security.NonceVerification
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Transcripts deleted.', 'aimogen') . '</p></div>';
    }

    if ($conv !== '' && $has_table) {
        $rows = $wpdb->get_results($wpdb->prepare("SELECT * FROM {$table} WHERE conv_key = %s ORDER BY created ASC, id ASC LIMIT 500", $conv), ARRAY_A); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        echo '<p><a href="' . esc_url(aimogen_lite_transcripts_page_url()) . '">&larr; ' . esc_html__('All conversations', 'aimogen') . '</a></p>';
        if (empty($rows)) {
            echo '<p>' . esc_html__('This conversation was not found.', 'aimogen') . '</p></div>';
            return;
        }
        $first = $rows[0];
        $who = (int) $first['user_id'] > 0 ? get_userdata((int) $first['user_id']) : false;
        echo '<p>' . esc_html(sprintf(
            /* translators: 1: user or "Visitor", 2: page URL */
            __('%1$s on %2$s', 'aimogen'),
            $who ? $who->display_name : __('Visitor', 'aimogen'),
            $first['page_url'] !== '' ? $first['page_url'] : __('unknown page', 'aimogen')
        )) . '</p>';
        echo '<div style="max-width:860px">';
        foreach ($rows as $row) {
            $time = wp_date(get_option('date_format') . ' ' . get_option('time_format'), strtotime($row['created'] . ' UTC'));
            echo '<div style="margin:0 0 6px;color:#646970;font-size:12px">' . esc_html($time) . ($row['model'] !== '' ? ' &middot; ' . esc_html($row['model']) : '') . ((int) $row['latency_ms'] > 0 ? ' &middot; ' . esc_html(number_format_i18n((int) $row['latency_ms'] / 1000, 1)) . 's' : '') . '</div>';
            if ((string) $row['question'] !== '') {
                echo '<div style="margin:0 0 8px 80px;padding:10px 12px;background:#e7f1fb;border-radius:8px;white-space:pre-wrap">' . esc_html($row['question']) . '</div>';
            }
            if ($row['status'] === 'error') {
                echo '<div style="margin:0 80px 18px 0;padding:10px 12px;background:#fcf0f1;border-radius:8px;white-space:pre-wrap"><strong>' . esc_html__('Error:', 'aimogen') . '</strong> ' . esc_html($row['error_message']) . '</div>';
            } else {
                echo '<div style="margin:0 80px 18px 0;padding:10px 12px;background:#f6f7f7;border-radius:8px;white-space:pre-wrap">' . esc_html($row['answer'] !== '' ? $row['answer'] : __('(no reply recorded)', 'aimogen')) . '</div>';
            }
        }
        echo '</div>';
        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" onsubmit="return confirm(\'' . esc_js(__('Delete this conversation?', 'aimogen')) . '\');">';
        wp_nonce_field('aimogen_lite_transcripts_delete');
        echo '<input type="hidden" name="action" value="aimogen_lite_transcripts_delete"><input type="hidden" name="conv" value="' . esc_attr($conv) . '">';
        submit_button(__('Delete this conversation', 'aimogen'), 'delete', 'submit', false);
        echo '</form></div>';
        return;
    }

    // Settings.
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="margin:12px 0 20px;padding:12px 16px;background:#fff;border:1px solid #dcdcde;max-width:860px">';
    wp_nonce_field('aimogen_lite_transcripts_save');
    echo '<input type="hidden" name="action" value="aimogen_lite_transcripts_save">';
    echo '<p><label><input type="checkbox" name="enabled" value="on"' . checked($settings['enabled'], 'on', false) . '> <strong>' . esc_html__('Record chatbot conversations', 'aimogen') . '</strong></label><br><span class="description">' . esc_html__('Saves each visitor question and chatbot reply so you can see what people ask. Visitor IP addresses are never stored. Mention chat logging in your privacy policy. Chats you start from wp-admin are not recorded.', 'aimogen') . '</span></p>';
    echo '<p><label>' . esc_html__('Keep transcripts for', 'aimogen') . ' <input type="number" min="0" max="3650" name="retention_days" value="' . esc_attr((string) $settings['retention_days']) . '" style="width:80px"> ' . esc_html__('days (0 keeps them forever)', 'aimogen') . '</label></p>';
    submit_button(__('Save', 'aimogen'), 'primary', 'submit', false);
    echo '</form>';

    if (!$has_table) {
        echo '<p>' . esc_html__('No conversations recorded yet.', 'aimogen') . '</p></div>';
        return;
    }
    $per_page = 20;
    $paged = isset($_GET['paged']) ? max(1, absint($_GET['paged'])) : 1; // phpcs:ignore WordPress.Security.NonceVerification
    $search = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification
    $where = '1=1';
    $params = array();
    if ($search !== '') {
        $like = '%' . $wpdb->esc_like($search) . '%';
        $where = '(question LIKE %s OR answer LIKE %s)';
        $params = array($like, $like);
    }
    $total = (int) $wpdb->get_var($params ? $wpdb->prepare("SELECT COUNT(DISTINCT conv_key) FROM {$table} WHERE {$where}", $params) : "SELECT COUNT(DISTINCT conv_key) FROM {$table}"); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared
    $sql = "SELECT conv_key, MAX(created) AS last_at, MIN(created) AS first_at, COUNT(*) AS messages, SUM(status = 'error') AS errors, MAX(user_id) AS user_id, MAX(page_url) AS page_url FROM {$table} WHERE {$where} GROUP BY conv_key ORDER BY last_at DESC LIMIT %d OFFSET %d";
    $conversations = $wpdb->get_results($wpdb->prepare($sql, array_merge($params, array($per_page, ($paged - 1) * $per_page))), ARRAY_A); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared

    echo '<form method="get" style="margin:0 0 10px"><input type="hidden" name="page" value="aimogen_chat_transcripts"><input type="search" name="s" value="' . esc_attr($search) . '" placeholder="' . esc_attr__('Search messages', 'aimogen') . '"> ';
    submit_button(__('Search', 'aimogen'), 'secondary', '', false);
    echo '</form>';
    echo '<table class="widefat striped" style="max-width:1100px"><thead><tr><th>' . esc_html__('Last message', 'aimogen') . '</th><th>' . esc_html__('First question', 'aimogen') . '</th><th>' . esc_html__('Messages', 'aimogen') . '</th><th>' . esc_html__('Who', 'aimogen') . '</th><th>' . esc_html__('Page', 'aimogen') . '</th></tr></thead><tbody>';
    if (empty($conversations)) {
        echo '<tr><td colspan="5">' . esc_html__('No conversations recorded yet.', 'aimogen') . '</td></tr>';
    }
    foreach ($conversations as $c) {
        $first_q = $wpdb->get_var($wpdb->prepare("SELECT question FROM {$table} WHERE conv_key = %s AND question <> '' ORDER BY created ASC, id ASC LIMIT 1", $c['conv_key'])); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $user = (int) $c['user_id'] > 0 ? get_userdata((int) $c['user_id']) : false;
        $link = aimogen_lite_transcripts_page_url(array('conv' => $c['conv_key']));
        echo '<tr><td><a href="' . esc_url($link) . '">' . esc_html(wp_date(get_option('date_format') . ' ' . get_option('time_format'), strtotime($c['last_at'] . ' UTC'))) . '</a></td>';
        echo '<td><a href="' . esc_url($link) . '">' . esc_html(wp_trim_words((string) $first_q, 14, '...')) . '</a></td>';
        echo '<td>' . esc_html(number_format_i18n((int) $c['messages'])) . ((int) $c['errors'] > 0 ? ' <span style="color:#b32d2e">(' . esc_html(sprintf(/* translators: %d: errors */ _n('%d error', '%d errors', (int) $c['errors'], 'aimogen'), (int) $c['errors'])) . ')</span>' : '') . '</td>';
        echo '<td>' . esc_html($user ? $user->display_name : __('Visitor', 'aimogen')) . '</td>';
        echo '<td>' . ($c['page_url'] !== '' ? '<a href="' . esc_url($c['page_url']) . '" target="_blank" rel="noopener">' . esc_html(wp_parse_url($c['page_url'], PHP_URL_PATH) ?: '/') . '</a>' : '') . '</td></tr>';
    }
    echo '</tbody></table>';
    $pages = (int) ceil($total / $per_page);
    if ($pages > 1) {
        echo '<div class="tablenav"><div class="tablenav-pages">' . paginate_links(array( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
            'base'    => add_query_arg('paged', '%#%'),
            'format'  => '',
            'current' => $paged,
            'total'   => $pages,
        )) . '</div></div>';
    }
    if ($total > 0) {
        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="margin-top:16px" onsubmit="return confirm(\'' . esc_js(__('Delete all chat transcripts? This cannot be undone.', 'aimogen')) . '\');">';
        wp_nonce_field('aimogen_lite_transcripts_delete');
        echo '<input type="hidden" name="action" value="aimogen_lite_transcripts_delete"><input type="hidden" name="all" value="1">';
        submit_button(__('Delete all transcripts', 'aimogen'), 'delete', 'submit', false);
        echo '</form>';
    }
    echo '<p class="description" style="margin-top:16px">' . esc_html__('Aimogen Pro adds chat analytics: engagement insights, daily trends, per-chatbot totals, knowledge-base gaps with the sources behind each reply, staff access and exports.', 'aimogen') . '</p>';
    echo '</div>';
}

/* ------------------------------------------------------------------ *
 * Privacy tools (Tools > Export / Erase Personal Data)
 * ------------------------------------------------------------------ */

function aimogen_lite_transcripts_register_exporter($exporters)
{
    $exporters['aimogen-chat-transcripts'] = array(
        'exporter_friendly_name' => __('Aimogen chat transcripts', 'aimogen'),
        'callback'               => 'aimogen_lite_transcripts_export',
    );
    return $exporters;
}

function aimogen_lite_transcripts_register_eraser($erasers)
{
    $erasers['aimogen-chat-transcripts'] = array(
        'eraser_friendly_name' => __('Aimogen chat transcripts', 'aimogen'),
        'callback'             => 'aimogen_lite_transcripts_erase',
    );
    return $erasers;
}

function aimogen_lite_transcripts_export($email, $page = 1)
{
    global $wpdb;
    $user = get_user_by('email', $email);
    if (!$user || get_option('aimogen_chat_analytics_db') !== '1') {
        return array('data' => array(), 'done' => true);
    }
    $table = aimogen_lite_transcripts_table();
    $limit = 200;
    $rows = $wpdb->get_results($wpdb->prepare("SELECT id, created, question, answer FROM {$table} WHERE user_id = %d ORDER BY id ASC LIMIT %d OFFSET %d", $user->ID, $limit, ($page - 1) * $limit), ARRAY_A); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
    $data = array();
    foreach ($rows as $row) {
        $data[] = array(
            'group_id'    => 'aimogen-chat-transcripts',
            'group_label' => __('Chatbot messages', 'aimogen'),
            'item_id'     => 'aimogen-chat-turn-' . $row['id'],
            'data'        => array(
                array('name' => __('Date', 'aimogen'), 'value' => $row['created']),
                array('name' => __('Question', 'aimogen'), 'value' => $row['question']),
                array('name' => __('Reply', 'aimogen'), 'value' => $row['answer']),
            ),
        );
    }
    return array('data' => $data, 'done' => count($rows) < $limit);
}

function aimogen_lite_transcripts_erase($email, $page = 1)
{
    global $wpdb;
    $user = get_user_by('email', $email);
    if (!$user || get_option('aimogen_chat_analytics_db') !== '1') {
        return array('items_removed' => false, 'items_retained' => false, 'messages' => array(), 'done' => true);
    }
    $removed = $wpdb->delete(aimogen_lite_transcripts_table(), array('user_id' => (int) $user->ID)); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    return array('items_removed' => (bool) $removed, 'items_retained' => false, 'messages' => array(), 'done' => true);
}
