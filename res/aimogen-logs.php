<?php
   function aimogen_logs()
   {
       if(AIMOGEN_IS_DEBUG)
       {
            $upload = wp_upload_dir();
            $dir = trailingslashit( $upload['basedir'] ) . 'aimogen';
            if ( ! file_exists( $dir ) ) {
                wp_mkdir_p( $dir );
            }
            $log_file = trailingslashit( $dir ) . 'aimogen_info.log';
       }
       else
       {
            $log_file = trailingslashit(get_temp_dir()) . 'aimogen_info.log';
       }
       global $wp_filesystem;
       if ( ! is_a( $wp_filesystem, 'WP_Filesystem_Base') ){
           require_once ABSPATH . 'wp-admin/includes/file.php';
           $creds = request_filesystem_credentials( site_url() );
           wp_filesystem($creds);
       }
       if(isset($_POST['aimogen_delete']) && isset($_POST['aimogen_nonce']) && wp_verify_nonce( sanitize_text_field( wp_unslash ($_POST['aimogen_nonce'])), 'openai-secret-nonce'))
       {
           if($wp_filesystem->exists($log_file))
           {
               $wp_filesystem->delete($log_file);
           }
       }
   ?>
<div class="wp-header-end"></div>
<div class="aimogen-admin-shell">
<div class="aimogen-admin-hero">
      <div class="aimogen-admin-identity">
         <div class="aimogen-admin-logo">
            <img class="client-logo" src="<?php echo esc_url(plugins_url( '/../images/ai.png', __FILE__ )); ?>" alt="Aimogen" />
         </div>
         <div class="aimogen-admin-title">
            <div class="aimogen-admin-title-sub">
               <?php esc_html_e( 'AI Momentum Generator', 'aimogen' ); ?>
            </div>
            <div class="aimogen-admin-title-main">
               <?php esc_html_e( 'Aimogen - AI Writer, Editor, ChatBot & Toolkit', 'aimogen' ); ?>
               <span class="aimogen-version-pill">
                  <span class="aimogen-version-pill-dot"></span>
                  <?php esc_html_e( 'Version', 'aimogen' ); ?> <?php echo esc_html(aimogen_get_version());?>
               </span>
            </div>
         </div>
      </div>
      <div class="aimogen-admin-meta">
         <div class="aimogen-admin-meta-row">
            <span><?php esc_html_e( 'AI Live inside your dashboard', 'aimogen' ); ?></span>
         </div>
         <a class="aimogen-white" href="https://wpbay.com/product/aimogen-pro/" target="_blank">
            <div class="aimogen-admin-badge">
               <span class="aimogen-admin-badge-dot"></span><?php esc_html_e( 'Ready when your ideas are', 'aimogen' ); ?>
            </div>
         </a>
      </div>
   </div>
<div class="aimogen-admin-layout">
      <aside class="aimogen-admin-sidebar">
         <div class="aimogen-admin-sidebar-inner">
            <div class="aimogen-sidebar-heading">
               <?php esc_html_e( 'Logs & Info', 'aimogen' ); ?>
            </div>
            <div class="aimogen-sidebar-nav">
               <nav class="nav-tab-wrapper">
                  <a href="#tab-0" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">⌚︎</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Activity Logs", 'aimogen');?></span>
                  </a>
                  <a href="#tab-2" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">ⓘ</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("System Info", 'aimogen');?></span>
                  </a>
               </nav>
            </div>
            <div class="aimogen-sidebar-footer">
               <strong><?php esc_html_e( 'Need a quick start?', 'aimogen' ); ?></strong>
               <span><?php esc_html_e( '1. Check logs and follow the plugin\'s activity.', 'aimogen' ); ?></span>
               <span><?php esc_html_e( '2. Check system info to be sure your server is capable to optimally run the plugin.', 'aimogen' ); ?></span>
               <span>
                  <?php esc_html_e( 'Watch tutorials on', 'aimogen' ); ?>
                  <a href="https://www.youtube.com/channel/UCVLIksvzyk-D_oEdHab2Lgg" target="_blank" rel="noopener noreferrer">CodeRevolutionTV</a>
               </span>
            </div>
         </div>
      </aside>
<div class="gs_popuptype_holder seo_pops">
<div id="tab-2" class="tab-content">
      <h3>
         <?php echo esc_html__("General System Info:", 'aimogen');?> 
         <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
            <div class="bws_hidden_help_text cr_min_260px">
               <?php
                  echo esc_html__("Some general system information.", 'aimogen');
                  ?>
            </div>
         </div>
      </h3>
      <hr/>
      <table class="cr_server_stat">
         <tr class="cdr-dw-tr">
            <td class="cdr-dw-td"><?php echo esc_html__("Your User Agent:", 'aimogen');?></td>
<?php
            $ua_raw = '';

if ( isset( $_SERVER['HTTP_USER_AGENT'] ) ) {
    $ua_raw = wp_unslash( $_SERVER['HTTP_USER_AGENT'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
}

$ua = sanitize_text_field( $ua_raw );
?>
<td class="cdr-dw-td-value"><?php echo esc_html( $ua ); ?></td>
         </tr>
         <tr class="cdr-dw-tr">
            <td class="cdr-dw-td"><?php echo esc_html__("PHP Memory Limit:", 'aimogen');?></td>
            <td class="cdr-dw-td-value"><?php echo esc_html(ini_get('memory_limit')); ?></td>
         </tr>
         <tr class="cdr-dw-tr">
            <td class="cdr-dw-td"><?php echo esc_html__("PHP DateTime Class:", 'aimogen');?></td>
            <td class="cdr-dw-td-value"><?php echo (class_exists('DateTime') && class_exists('DateTimeZone')) ? '<span class="cdr-green">' . esc_html__('Available', 'aimogen') . '</span>' : '<span class="cdr-red">' . esc_html__('Not available', 'aimogen') . '</span> | <a href="http://php.net/manual/en/datetime.installation.php" target="_blank">more info&raquo;</a>'; ?> </td>
         </tr>
         <tr class="cdr-dw-tr">
            <td class="cdr-dw-td"><?php echo esc_html__("PHP Curl:", 'aimogen');?></td>
            <td class="cdr-dw-td-value"><?php echo (function_exists('curl_version')) ? '<span class="cdr-green">' . esc_html__('Available', 'aimogen') . '</span>' : '<span class="cdr-red">' . esc_html__('Not available', 'aimogen') . '</span>'; ?> </td>
         </tr>
      </table>
      <h3>
         <?php echo esc_html__("Detailed System Info:", 'aimogen');?> 
         <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
            <div class="bws_hidden_help_text cr_min_260px">
               <?php
                  echo esc_html__("More advanced and detailed system information.", 'aimogen');
                  ?>
            </div>
         </div>
      </h3>
      <hr/>
<h4 class="screen-reader-text"><?php esc_html_e( 'WordPress Environment', 'aimogen' ); ?></h4>
<table class="widefat" cellspacing="0">
    <thead>
    <tr>
        <th colspan="3" data-export-label="<?php echo esc_attr__( 'WordPress Environment', 'aimogen' ); ?>"><?php esc_html_e( 'WordPress Environment', 'aimogen' ); ?></th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td data-export-label="<?php echo esc_attr__( 'Home URL', 'aimogen' ); ?>"><?php esc_html_e( 'Home URL:', 'aimogen' ); ?></td>
        <td class="help">
			<?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The URL of your site\'s homepage.', 'aimogen' ) . '">[?]</a>'; ?>
		</td>
        <td><?php echo esc_url( home_url('/') ); ?></td>
    </tr>
    <tr>
        <td data-export-label="<?php echo esc_attr__( 'Site URL', 'aimogen' ); ?>"><?php esc_html_e( 'Site URL:', 'aimogen' ); ?></td>
        <td class="help"><?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The root URL of your site.', 'aimogen' ) . '">[?]</a>'; ?></td>
        <td><?php echo esc_url( site_url() ); ?></td>
    </tr>
    <tr>
        <td data-export-label="<?php echo esc_attr__( 'WP Version', 'aimogen' ); ?>"><?php esc_html_e( 'WP Version:', 'aimogen' ); ?></td>
        <td class="help">
			<?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The version of WordPress installed on your site.', 'aimogen' ) . '">[?]</a>'; ?></td>
        <td><?php echo esc_html( bloginfo( 'version' ) ); ?></td>
    </tr>
    <tr>
        <td data-export-label="<?php echo esc_attr__( 'WP Multisite', 'aimogen' ); ?>"><?php esc_html_e( 'WP Multisite:', 'aimogen' ); ?></td>
        <td class="help">
			<?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'Whether or not you have WordPress Multisite enabled.', 'aimogen' ) . '">[?]</a>'; ?>
		</td>
        <td><?php echo ( is_multisite() ) ? '&#10004;' : '&ndash;'; ?></td>
    </tr>
    <tr>
        <td data-export-label="<?php echo esc_attr__('WP Memory Limit', 'aimogen'); ?>"><?php esc_html_e( 'WP Memory Limit:', 'aimogen' ); ?></td>
        <td class="help">
			<?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The maximum amount of memory (RAM) that your site can use at one time.', 'aimogen' ) . '">[?]</a>'; ?>
		</td>
        <td>
			<?php
				$memory = aimogen_let_to_num( WP_MEMORY_LIMIT );
				if ( $memory < 64000000 ) {
                    /* translators: %1$s is the current memory limit; %2$s is the URL to the help article */
					echo '<mark class="error">' . sprintf( wp_kses_post( __( '%1$s - We recommend setting memory to at least <strong>64MB</strong>. To learn how, see: <a href="%2$s" target="_blank" rel="noopener noreferrer">Increasing memory allocated to PHP.</a>', 'aimogen' ) ), esc_html(size_format( $memory )), 'https://coderevolution.ro/knowledge-base/faq/my-allocated-wordpress-memory-is-too-low-how-do-i-increase-it/' ) . '</mark>';
				} else {
					echo '<mark class="yes">' . esc_html( size_format( $memory ) ) . '</mark>';
				}
			?>
        </td>
    </tr>
    <tr>
        <td data-export-label="<?php echo esc_attr__('WP Debug Mode','aimogen'); ?>"><?php esc_html_e( 'WP Debug Mode:', 'aimogen' ); ?></td>
        <td class="help">
			<?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'Displays whether or not WordPress is in Debug Mode.', 'aimogen' ) . '">[?]</a>'; ?>
		</td>
        <td>
			<?php if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) : ?>
                <mark class="yes">&#10004;</mark>
			<?php else : ?>
                <mark class="no">&ndash;</mark>
			<?php endif; ?>
        </td>
    </tr>
    <tr>
        <td data-export-label="<?php echo esc_attr__('Language', 'aimogen'); ?>"><?php esc_html_e( 'Language:', 'aimogen' ); ?></td>
        <td class="help">
			<?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The current language used by WordPress. Default = English', 'aimogen' ) . '">[?]</a>'; ?>
		</td>
        <td><?php echo esc_html(get_locale()); ?></td>
    </tr>
    </tbody>
</table>

<h3 class="screen-reader-text"><?php esc_html_e( 'Server Environment', 'aimogen' ); ?></h3>
<table class="widefat" cellspacing="0">
    <thead>
    <tr>
        <th colspan="3" data-export-label="<?php echo esc_attr__('Server Environment', 'aimogen'); ?>"><?php esc_html_e( 'Server Environment', 'aimogen' ); ?></th>
    </tr>
    </thead>
    <tbody>
    <tr>
        <td data-export-label="<?php echo esc_attr__('PHP Version', 'aimogen'); ?>"><?php esc_html_e( 'PHP Version:', 'aimogen' ); ?></td>
        <td class="help"><?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The version of PHP installed on your hosting server.', 'aimogen' ) . '">[?]</a>'; ?></td>
        <td><?php if ( function_exists( 'phpversion' ) ) {
				echo esc_html( phpversion() );
		} ?></td>
    </tr>

	<?php if ( function_exists( 'ini_get' ) ) : ?>
        <tr>
            <td data-export-label="<?php echo esc_attr__('PHP Post Max Size', 'aimogen'); ?>"><?php esc_html_e( 'PHP Post Max Size:', 'aimogen' ); ?></td>
            <td class="help"><?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The largest file size that can be contained in one post.', 'aimogen' ) . '">[?]</a>'; ?></td>
            <td><?php echo esc_html(size_format( aimogen_let_to_num( ini_get( 'post_max_size' ) ) )); ?></td>
        </tr>
        <tr>
            <td data-export-label="<?php echo esc_attr__('PHP Time Limit', 'aimogen'); ?>"><?php esc_html_e( 'PHP Time Limit:', 'aimogen' ); ?></td>
            <td class="help"><?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The amount of time (in seconds) that your site will spend on a single operation before timing out (to avoid server lockups)', 'aimogen' ) . '">[?]</a>'; ?></td>
            <td>
				<?php
					$time_limit = ini_get( 'max_execution_time' );
					if ( 600 > $time_limit && 0 != $time_limit ) {
                    /* translators: %1$s is the current max execution time; %2$s is the URL to the help article */
						echo '<mark class="error">' . sprintf( wp_kses_post( __( '%1$s - We recommend setting max execution time to at least 600. <br /> To generate long articles, <strong>1000</strong> seconds of max execution time is recommended.<br />See: <a href="%2$s" target="_blank" rel="noopener noreferrer">Increasing max execution to PHP</a>', 'aimogen' ) ), esc_html($time_limit), 'https://coderevolution.ro/knowledge-base/faq/how-to-increase-the-max_execution_time-settings-on-your-server/' ) . '</mark>';
					} else {
						echo '<mark class="yes">' . esc_html( $time_limit ) . '</mark>';
						if ( 1000 > $time_limit && 0 != $time_limit ) {
                            /* translators: %1$s is the current max execution time; %2$s is the link to the documentation page */
							echo '<br /><mark class="error">' . sprintf( wp_kses_post( __( '%1$s - We recommend setting max execution time to at least 600. <br /> To generate long articles, <strong>1000</strong> seconds of max execution time is recommended.<br />See: <a href="%2$s" target="_blank" rel="noopener noreferrer">Increasing max execution to PHP</a>', 'aimogen' ) ), esc_html($time_limit), 'https://coderevolution.ro/knowledge-base/faq/how-to-increase-the-max_execution_time-settings-on-your-server/' ) . '</mark>';
						}
					}
				?>
            </td>
        </tr>
        <tr>
            <td data-export-label="<?php echo esc_attr__('PHP Max Input Vars', 'aimogen'); ?>"><?php esc_html_e( 'PHP Max Input Vars (optional):', 'aimogen' ); ?></td>
            <td class="help">
				<?php echo 	'<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The maximum number of variables your server can use for a single function to avoid overloads. This is an optional settings, as the plugin can handle also cases when this is lower than the required value.', 'aimogen' ) . '">[?]</a>'; ?>
			</td>
			<?php
				$registered_navs  = get_nav_menu_locations();
				$menu_items_count = array( '0' => '0' );
				foreach ( $registered_navs as $handle => $registered_nav ) {
					$menu = wp_get_nav_menu_object( $registered_nav );
					if ( $menu ) {
						$menu_items_count[] = $menu->count;
					}
				}
				$max_items = max( $menu_items_count );
				$required_input_vars = $max_items * 12;
			?>
            <td>
				<?php
					$max_input_vars      = ini_get( 'max_input_vars' );
					$required_input_vars = $required_input_vars + ( 500 + 1000 );
					if ( $max_input_vars < $required_input_vars ) {
                        /* translators: %1$s is the current input vars; %2$s is the URL to the help article */
						echo '<mark class="error">' . sprintf( wp_kses_post( __( '%1$s - Recommended Value: %2$s.<br />Max input vars limitation will truncate POST data such as menus. See: <a href="%3$s" target="_blank" rel="noopener noreferrer">Increasing max input vars limit.</a>', 'aimogen' ) ), esc_html($max_input_vars), '<strong>' . esc_html($required_input_vars) . '</strong>', 'http://sevenspark.com/docs/ubermenu-3/faqs/menu-item-limit' ) . '</mark>';
					} else {
						echo '<mark class="yes">' . esc_html( $max_input_vars ) . '</mark>';
					}
				?>
            </td>
        </tr>
        <tr>
            <td data-export-label="<?php echo esc_attr__('SUHOSIN Installed', 'aimogen'); ?>"><?php esc_html_e( 'SUHOSIN Installed:', 'aimogen' ); ?></td>
            <td class="help"><?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'Suhosin is an advanced protection system for PHP installations. It was designed to protect your servers on the one hand against a number of well known problems in PHP applications and on the other hand against potential unknown vulnerabilities within these applications or the PHP core itself.
		If enabled on your server, Suhosin may need to be configured to increase its data submission limits.', 'aimogen' ) . '">[?]</a>';?></td>
            <td><?php echo extension_loaded( 'suhosin' ) ? '&#10004;' : '&ndash;'; ?></td>
        </tr>
		<?php if ( extension_loaded( 'suhosin' ) ) : ?>
            <tr>
                <td data-export-label="<?php echo esc_attr__('Suhosin Post Max Vars', 'aimogen'); ?>"><?php esc_html_e( 'Suhosin Post Max Vars:', 'aimogen' ); ?></td>
                <td class="help"><?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The maximum number of variables your server can use for a single function to avoid overloads.', 'aimogen' ) . '">[?]</a>'; ?></td>
				<?php
					$registered_navs  = get_nav_menu_locations();
					$menu_items_count = array( '0' => '0' );
					foreach ( $registered_navs as $handle => $registered_nav ) {
						$menu = wp_get_nav_menu_object( $registered_nav );
						if ( $menu ) {
							$menu_items_count[] = $menu->count;
						}
					}
					$max_items = max( $menu_items_count );
					
					$required_input_vars = $max_items * 12;
				?>
                <td>
					<?php
						$max_input_vars      = ini_get( 'suhosin.post.max_vars' );
						$required_input_vars = $required_input_vars + ( 500 + 1000 );
						if ( $max_input_vars < $required_input_vars ) {
                            /* translators: %1$s is the current max vars; %2$s is the URL to the help article */
							echo '<mark class="error">' . sprintf( wp_kses_post( __( '%1$s - Recommended Value: %2$s.<br />Max input vars limitation will truncate POST data such as menus. See: <a href="%3$s" target="_blank" rel="noopener noreferrer">Increasing max input vars limit.</a>', 'aimogen' ) ), esc_html($max_input_vars), '<strong>' . esc_html($required_input_vars) . '</strong>', 'http://sevenspark.com/docs/ubermenu-3/faqs/menu-item-limit' ) . '</mark>';
						} else {
							echo '<mark class="yes">' . esc_html( $max_input_vars ) . '</mark>';
						}
					?>
                </td>
            </tr>
            <tr>
                <td data-export-label="<?php echo esc_attr__( 'Suhosin Request Max Vars', 'aimogen' ); ?>"><?php esc_html_e( 'Suhosin Request Max Vars:', 'aimogen' ); ?></td>
                <td class="help"><?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The maximum number of variables your server can use for a single function to avoid overloads.', 'aimogen' ) . '">[?]</a>', 'aimogen'; ?></td>
				<?php
					$registered_navs  = get_nav_menu_locations();
					$menu_items_count = array( '0' => '0' );
					foreach ( $registered_navs as $handle => $registered_nav ) {
						$menu = wp_get_nav_menu_object( $registered_nav );
						if ( $menu ) {
							$menu_items_count[] = $menu->count;
						}
					}
					$max_items = max( $menu_items_count );
					
					$required_input_vars = ini_get( 'suhosin.request.max_vars' );
				?>
                <td>
					<?php
						$max_input_vars      = ini_get( 'suhosin.request.max_vars' );
						$required_input_vars = $required_input_vars + ( 500 + 1000 );
						if ( $max_input_vars < $required_input_vars ) {
                            /* translators: %1$s is the current value; %2$s is the URL to the help article */
							echo '<mark class="error">' . sprintf( wp_kses_post( __( '%1$s - Recommended Value: %2$s.<br />Max input vars limitation will truncate POST data such as menus. See: <a href="%3$s" target="_blank" rel="noopener noreferrer">Increasing max input vars limit.</a>', 'aimogen' ) ), esc_html($max_input_vars), '<strong>' . esc_html($required_input_vars + ( 500 + 1000 )) . '</strong>', 'http://sevenspark.com/docs/ubermenu-3/faqs/menu-item-limit' ) . '</mark>';
						} else {
							echo '<mark class="yes">' . esc_html( $max_input_vars ) . '</mark>';
						}
					?>
                </td>
            </tr>
            <tr>
                <td data-export-label="<?php echo esc_attr__( 'Suhosin Post Max Value Length', 'aimogen' ); ?>"><?php esc_html_e( 'Suhosin Post Max Value Length:', 'aimogen' ); ?></td>
                <td class="help"><?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'Defines the maximum length of a variable that is registered through a POST request.', 'aimogen' ) . '">[?]</a>'; ?></td>
                <td><?php
						$suhosin_max_value_length     = ini_get( 'suhosin.post.max_value_length' );
						$recommended_max_value_length = 2000000;
						if ( $suhosin_max_value_length < $recommended_max_value_length ) {
                            /* translators: %1$s is the current value; %2$s is the URL to the help article */
							echo '<mark class="error">' . sprintf( wp_kses_post( __( '%1$s - Recommended Value: %2$s.<br />Post Max Value Length limitation may prohibit the Theme Options data from being saved to your database. See: <a href="%3$s" target="_blank" rel="noopener noreferrer">Suhosin Configuration Info</a>.', 'aimogen' ) ), esc_html($suhosin_max_value_length), '<strong>' . esc_html($recommended_max_value_length) . '</strong>', 'http://suhosin.org/stories/configuration.html' ) . '</mark>';
						} else {
							echo '<mark class="yes">' . esc_html( $suhosin_max_value_length ) . '</mark>';
						}
					?></td>
            </tr>
		<?php endif; ?><?php endif; ?>
    <tr>
        <td data-export-label="<?php echo esc_attr__( 'MySQL Version', 'aimogen' ); ?>"><?php esc_html_e( 'MySQL Version:', 'aimogen' ); ?></td>
        <td class="help"><?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The version of MySQL installed on your hosting server.', 'aimogen' ) . '">[?]</a>'; ?></td>
        <td>
			<?php global $wpdb; ?><?php echo esc_html( $wpdb->db_version() ); ?>
        </td>
    </tr>
    <tr>
        <td data-export-label="<?php echo esc_attr__('WP Max Upload Size', 'aimogen'); ?>"><?php esc_html_e( 'WP Max Upload Size:', 'aimogen' ); ?></td>
        <td class="help"><?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'The largest file size that can be uploaded to your WordPress installation.', 'aimogen' ) . '">[?]</a>'; ?></td>
        <td><?php echo esc_html(size_format( wp_max_upload_size() )); ?></td>
    </tr>
    <tr>
        <td data-export-label="<?php echo esc_attr__('DOMDocument', 'aimogen'); ?>"><?php esc_html_e( 'DOMDocument:', 'aimogen' ); ?></td>
        <td class="help"><?php echo '<a href="#" class="help_tip" data-tip="' . esc_attr__( 'DOMDocument is required for the Fusion Builder plugin to properly function.', 'aimogen' ) . '">[?]</a>'; ?></td>
        <td><?php echo class_exists( 'DOMDocument' ) ? '<mark class="yes">&#10004;</mark>' : '<mark class="error">DOMDocument is not installed on your server, but is required if you need to use the Fusion Page Builder.</mark>'; ?></td>
    </tr>
    <tr>
        <td data-export-label="<?php echo esc_attr__('GD Library', 'aimogen'); ?>"><?php esc_html_e( 'GD Library:', 'aimogen' ); ?></td>
        <td class="help"><?php echo'<a href="#" class="help_tip" data-tip="' . esc_attr__( 'Aimogen uses this library to resize images and speed up your site\'s loading time', 'aimogen' ) . '">[?]</a>'; ?></td>
        <td>
			<?php
				$info = esc_attr__( 'Not Installed', 'aimogen' );
				if ( extension_loaded( 'gd' ) && function_exists( 'gd_info' ) ) {
					$info    = esc_attr__( 'Installed', 'aimogen' );
					$gd_info = gd_info();
					if ( isset( $gd_info['GD Version'] ) ) {
						$info = $gd_info['GD Version'];
					}
				}
				echo esc_html( $info );
			?>
        </td>
    </tr>
    </tbody>
</table>
<h3 class="screen-reader-text"><?php esc_html_e( 'More Info', 'aimogen' ); ?></h3>
<?php
$loaded_extensions      = get_loaded_extensions();
$extensions             = array();
$extensions['dom']      = in_array( 'dom', $loaded_extensions ) ? '<mark class="yes">dom</mark>' : '<mark class="no">dom</mark>';
$extensions['xml']      = in_array( 'xml', $loaded_extensions ) ? '<mark class="yes">xml</mark>' : '<mark class="no">xml</mark>';
$extensions['mbstring'] = in_array( 'mbstring', $loaded_extensions ) ? '<mark class="yes">mbstring</mark>' : '<mark class="no">mbstring</mark>';
$extensions['curl'] = in_array( 'curl', $loaded_extensions ) ? '<mark class="yes">curl</mark>' : '<mark class="no">curl</mark>';
$information = array();

$information['mysql_version'] = array(
	'label' => __( 'MySQL Detailed version', 'aimogen' ),
	'value' => $wpdb->get_var( "SELECT VERSION() AS version" ),// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
);

$information['curl_version'] = array(
	'label' => __( 'cURL version', 'aimogen' ),
	'value' => function_exists( 'curl_version' ) ? curl_version()['version'] : '',
);

$information['curlssl_version'] = array(
	'label' => __( 'cURL SSL version', 'aimogen' ),
	'value' => function_exists( 'curl_version' ) ? curl_version()['ssl_version'] : '',
);

$information['cron_url'] = array(
	'label' => __( 'WP-Cron url', 'aimogen' ),
	'value' => site_url( 'wp-cron.php' ),
);
// Document root
$docroot_raw = '';
if ( isset( $_SERVER['DOCUMENT_ROOT'] ) ) {
    $docroot_raw = wp_unslash( $_SERVER['DOCUMENT_ROOT'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
}
$information['docroot'] = array(
    'label' => __( 'Document root', 'aimogen' ),
    'value' => sanitize_text_field( $docroot_raw ),
);

// Server software
$server_raw = '';
if ( isset( $_SERVER['SERVER_SOFTWARE'] ) ) {
    $server_raw = wp_unslash( $_SERVER['SERVER_SOFTWARE'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
}
$information['server'] = array(
    'label' => __( 'SERVER', 'aimogen' ),
    'value' => sanitize_text_field( $server_raw ),
);

$information['os'] = array(
	'label' => __( 'Operating System', 'aimogen' ),
	'value' => PHP_OS,
);

$information['maxexectime'] = array(
	'label' => __( 'Maximum execution time', 'aimogen' ),
    /* translators: %s is the number of seconds */
	'value' => sprintf( __( '%s seconds', 'aimogen' ), ini_get( 'max_execution_time' ) ),
);

$information['language'] = array(
	'label' => __( 'Language', 'aimogen' ),
	'value' => get_bloginfo( 'language' ),
);

$information['mysql_encoding'] = array(
	'label' => __( 'MySQL Client encoding', 'aimogen' ),
	'value' => ! empty( DB_CHARSET ) ? DB_CHARSET : '-',
);

$information['max_upload'] = array(
	'label' => __( 'PHP Max Upload Size', 'aimogen' ),
	'value' => ini_get( 'memory_limit' ),
);

$information['remote_post'] = array(
	'label' => __( 'Remote Post', 'aimogen' ),
	'value' => aimogen_test_post_reponse() ? 'ON' : 'OFF',
);

$information['remote_get'] = array(
	'label' => __( 'Remote Get', 'aimogen' ),
	'value' => aimogen_test_get_reponse() ? 'ON' : 'OFF',
);
global $wpdb;

$cron_status = aimogen_check_cron_status();
$information['cron_running'] = array(
	'label' => __( 'Is CRON running', 'aimogen' ),
	'value' => is_wp_error($cron_status)? 'No '.esc_html($cron_status->get_error_message()): 'Yes' ,
);


$information['loaded_extensions']   = array(
	'label' => __( 'Loaded PHP Extensions', 'aimogen' ),
	'value' => implode( ', ', $loaded_extensions ),
);
$information['required_extensions'] = array(
	'label' => __( 'Required PHP Extensions', 'aimogen' ),
	'value' => implode( ', ', $extensions ),
);
?>


	<table class="wp-list-table widefat fixed" cellspacing="0">
		<thead>
		<tr>
			<th colspan="2"><h4><?php esc_html_e( 'System Information', 'aimogen' ) ?></h4></th>
		</tr>
		<tr>
			<th width="35%"><?php esc_html_e( 'Setting', 'aimogen' ) ?></th>
			<th><?php esc_html_e( 'Value', 'aimogen' ) ?></th>
		</tr>
		</thead>
		<tbody>

		<?php foreach ( $information as $info ) { ?>
			<tr>
				<td><?php echo esc_html($info['label']); ?></td>
				<td><?php echo esc_html($info['value']); ?></td>
			</tr>
		<?php } ?>

		</tbody>
	</table>

   <h3 class="screen-reader-text"><?php esc_html_e( 'Active Plugins', 'aimogen' ); ?></h3>
<table class="widefat" cellspacing="0" id="status">
    <thead>
    <tr>
        <th colspan="3" data-export-label="<?php echo esc_attr__('Active Plugins', 'aimogen'); ?> (<?php echo count( (array) get_option( 'active_plugins' ) ); ?>)"><?php esc_html_e( 'Active Plugins', 'aimogen' ); ?>
            (<?php echo count( (array) get_option( 'active_plugins' ) ); ?>)
        </th>
    </tr>
    </thead>
    <tbody>
	<?php
		$active_plugins = (array) get_option( 'active_plugins', array() );
		if ( is_multisite() ) {
			$active_plugins = array_merge( $active_plugins, get_site_option( 'active_sitewide_plugins', array() ) );
		}
		foreach ( $active_plugins as $plugin ) {
			$plugin_data    = get_plugin_data( WP_PLUGIN_DIR . '/' . $plugin );
			if ( ! empty( $plugin_data['Name'] ) ) {
				// Link the plugin name to the plugin url if available.
				$plugin_name = esc_html( $plugin_data['Name'] );
				if ( ! empty( $plugin_data['PluginURI'] ) ) {
					$plugin_name = '<a href="' . esc_url( $plugin_data['PluginURI'] ) . '" title="' . esc_html__( 'Visit plugin homepage', 'aimogen' ) . '">' . $plugin_name . '</a>';
				}
				?>
                <tr>
                    <td><?php echo wp_kses_post( $plugin_name ); ?></td>
                    <td class="help">&nbsp;</td>
                    <td><?php echo esc_html__( 'by', 'aimogen' ) . '&nbsp;' . esc_html($plugin_data['Author']) . ' &ndash; ' . esc_html( $plugin_data['Version'] ) ; ?></td>
                </tr>
				<?php
			}
		}
	?>
    </tbody>
</table>
      </div>
   <div id="tab-0" class="tab-content">
         <hr class="cr_special_hr"/>
         <h3>
            <?php echo esc_html__('Activity Log:', 'aimogen');?>
            <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
               <div class="bws_hidden_help_text cr_min_260px">
                  <?php
                     echo esc_html__('This is the main log of your plugin. Here will be listed every single instance of the rules you run or are automatically run by schedule jobs (if you enable logging, in the plugin configuration). Log location: ', 'aimogen') . esc_html($log_file);
                     ?>
               </div>
            </div>
         </h3>
      <hr/>
      <form method="post" onsubmit="return confirm('<?php echo esc_html__('Are you sure you want to delete all logs?', 'aimogen');?>');">
         <input name="aimogen_delete" class="button-primary" type="submit" value="<?php echo esc_html__('Delete Logs', 'aimogen');?>">
         <input name="aimogen_nonce" type="hidden" value="<?php echo esc_html(wp_create_nonce('openai-secret-nonce'));?>">
      </form>
      <hr/>
         <div>
            <?php
               if($wp_filesystem->exists($log_file))
               {
                    $log = $wp_filesystem->get_contents($log_file);
                    $log = esc_html($log);$log = str_replace('&lt;br/&gt;', '<br/>', $log);echo wp_kses_post($log);
               }
               else
               {
                   echo esc_html__('Log empty', 'aimogen');
               }
               ?>
         </div>
      </div>
</div>
</div>
</div>
<?php
   }
   ?>