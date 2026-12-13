<?php
function aimogen_spinner_panel()
{
   $aimogen_Main_Settings = get_option('aimogen_Main_Settings', false);
   if (!isset($aimogen_Main_Settings['app_id']) || trim($aimogen_Main_Settings['app_id']) == '') 
   {
      ?>
<h1><?php echo esc_html__("You must add an OpenAI/AimogenAPI API Key into the plugin's 'Settings' menu before you can use this feature!", 'aimogen');?></h1>
<?php
return;
   }
   $all_models = aimogen_get_all_models(true);
   $all_assistants = aimogen_get_all_assistants(true);
   $all_edit_models = array_merge($all_models, AIMOGEN_EDIT_MODELS);
?>
<div class="wp-header-end"></div>
<?php
$temp_list = array(); 
$paged = 1; 
$posts_per_page = 100; 

do {
    $args = array(
        'post_type'      => 'aimogen_editor_temp',
        'posts_per_page' => $posts_per_page,     
        'paged'          => $paged,            
    );

    $the_query = new WP_Query($args);

    if ($the_query->have_posts()) {
        while ($the_query->have_posts()) {
            $the_query->the_post();
            $temp_list[get_the_ID()] = get_the_title(); 
        }
    }

    $paged++;
    wp_reset_postdata(); 
} while ($the_query->have_posts());
$max_execution = ini_get('max_execution_time');
if($max_execution != 0 && $max_execution < 1000)
{
    ?>
    <div class="notice notice-error">
        <p class="cr_darkred">
            <?php 
            /* translators: %1$s is the current max_execution_time value; %2$s is the link to the server-settings help page */
            echo sprintf( wp_kses( __( "Warning! Your PHP INI max_execution_time is less than 1000 seconds (%1\$s). This means that the plugin's execution will be forcefully stopped by your server after this amount of seconds. Please increase it to ensure that the plugin functions properly. Please check details on server settings, <a href='%2\$s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), esc_html($max_execution), esc_url( get_admin_url() . 'admin.php?page=aimogen_logs#tab-2' ) );?>
        </p>
    </div>
    <?php
}
?>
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
               <?php esc_html_e( 'AI Content Editor', 'aimogen' ); ?>
            </div>
            <div class="aimogen-sidebar-nav">
               <nav class="nav-tab-wrapper">
                  <a href="#tab-1" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">◈</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Editing Template Manager", 'aimogen');?></span>
                  </a>
                  <a href="#tab-3" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">⌘</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Automatic Content Editing", 'aimogen');?></span>
                  </a>
                  <a href="#tab-4" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">⎘</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Existing Content Editing", 'aimogen');?></span>
                  </a>
               </nav>
            </div>
            <div class="aimogen-sidebar-footer">
               <strong><?php esc_html_e( 'Need a quick start?', 'aimogen' ); ?></strong>
               <span><?php esc_html_e( '1. Set up an AI editing template.', 'aimogen' ); ?></span>
               <span><?php esc_html_e( '2. Auto edit published posts.', 'aimogen' ); ?></span>
               <span><?php esc_html_e( '3. Edit existing posts, in bulk.', 'aimogen' ); ?></span>
               <span>
                  <?php esc_html_e( 'Watch tutorials on', 'aimogen' ); ?>
                  <a href="https://www.youtube.com/channel/UCVLIksvzyk-D_oEdHab2Lgg" target="_blank" rel="noopener noreferrer">CodeRevolutionTV</a>
               </span>
            </div>
         </div>
      </aside>
      <div class="gs_popuptype_holder seo_pops aimogen-admin-main">
        <form id="myForm" method="post" action="<?php if(is_multisite() && is_network_admin()){echo '../options.php';}else{echo 'options.php';}?>">
        <div class="cr_autocomplete">
 <input type="password" id="PreventChromeAutocomplete" 
  name="PreventChromeAutocomplete" autocomplete="address-level4" />
</div>
<?php
    settings_fields('aimogen_option_group2');
    do_settings_sections('aimogen_option_group2');
    $aimogen_Spinner_Settings = get_option('aimogen_Spinner_Settings', false);
    if (isset($aimogen_Spinner_Settings['aimogen_spinning'])) {
        $aimogen_spinning = $aimogen_Spinner_Settings['aimogen_spinning'];
    } else {
        $aimogen_spinning = '';
    }
    if (isset($aimogen_Spinner_Settings['post_posts'])) {
        $post_posts = $aimogen_Spinner_Settings['post_posts'];
    } else {
        $post_posts = '';
    }
    if (isset($aimogen_Spinner_Settings['post_pages'])) {
        $post_pages = $aimogen_Spinner_Settings['post_pages'];
    } else {
        $post_pages = '';
    }
    if (isset($aimogen_Spinner_Settings['post_custom'])) {
        $post_custom = $aimogen_Spinner_Settings['post_custom'];
    } else {
        $post_custom = '';
    }
    if (isset($aimogen_Spinner_Settings['except_type'])) {
        $except_type = $aimogen_Spinner_Settings['except_type'];
    } else {
        $except_type = '';
    }
    if (isset($aimogen_Spinner_Settings['only_type'])) {
        $only_type = $aimogen_Spinner_Settings['only_type'];
    } else {
        $only_type = '';
    }
    if (isset($aimogen_Spinner_Settings['disable_tags'])) {
        $disable_tags = $aimogen_Spinner_Settings['disable_tags'];
    } else {
        $disable_tags = '';
    }
    if (isset($aimogen_Spinner_Settings['enable_tags'])) {
        $enable_tags = $aimogen_Spinner_Settings['enable_tags'];
    } else {
        $enable_tags = '';
    }
    if (isset($aimogen_Spinner_Settings['disable_users'])) {
        $disable_users = $aimogen_Spinner_Settings['disable_users'];
    } else {
        $disable_users = '';
    }
    if (isset($aimogen_Spinner_Settings['enable_users'])) {
        $enable_users = $aimogen_Spinner_Settings['enable_users'];
    } else {
        $enable_users = '';
    }
    if (isset($aimogen_Spinner_Settings['featured_status'])) {
        $featured_status = $aimogen_Spinner_Settings['featured_status'];
    } else {
        $featured_status = '';
    }
    if (isset($aimogen_Spinner_Settings['seo_status'])) {
        $seo_status = $aimogen_Spinner_Settings['seo_status'];
    } else {
        $seo_status = '';
    }
    if (isset($aimogen_Spinner_Settings['enable_field'])) {
        $enable_field = $aimogen_Spinner_Settings['enable_field'];
    } else {
        $enable_field = '';
    }
    if (isset($aimogen_Spinner_Settings['disable_field'])) {
        $disable_field = $aimogen_Spinner_Settings['disable_field'];
    } else {
        $disable_field = '';
    }
    if (isset($aimogen_Spinner_Settings['delay_post'])) {
        $delay_post = $aimogen_Spinner_Settings['delay_post'];
    } else {
        $delay_post = '';
    }
    if (isset($aimogen_Spinner_Settings['process_event'])) {
        $process_event = $aimogen_Spinner_Settings['process_event'];
    } else {
        $process_event = '';
    }
    if (isset($aimogen_Spinner_Settings['run_background'])) {
        $run_background = $aimogen_Spinner_Settings['run_background'];
    } else {
        $run_background = '';
    }
    if (isset($aimogen_Spinner_Settings['title_model'])) {
        $title_model = $aimogen_Spinner_Settings['title_model'];
    } else {
        $title_model = '';
    }
    if (isset($aimogen_Spinner_Settings['ai_rewriter'])) {
        $ai_rewriter = $aimogen_Spinner_Settings['ai_rewriter'];
    } else {
        $ai_rewriter = '';
    }
    if (isset($aimogen_Spinner_Settings['ai_instruction'])) {
        $ai_instruction = $aimogen_Spinner_Settings['ai_instruction'];
    } else {
        $ai_instruction = '';
    }
    if (isset($aimogen_Spinner_Settings['ai_instruction_title'])) {
        $ai_instruction_title = $aimogen_Spinner_Settings['ai_instruction_title'];
    } else {
        $ai_instruction_title = '';
    }
    if (isset($aimogen_Spinner_Settings['no_title'])) {
        $no_title = $aimogen_Spinner_Settings['no_title'];
    } else {
        $no_title = '';
    }
    if (isset($aimogen_Spinner_Settings['rewrite_url'])) {
        $rewrite_url = $aimogen_Spinner_Settings['rewrite_url'];
    } else {
        $rewrite_url = '';
    }
    if (isset($aimogen_Spinner_Settings['edit_model'])) {
        $edit_model = $aimogen_Spinner_Settings['edit_model'];
    } else {
        $edit_model = '';
    }
    if (isset($aimogen_Spinner_Settings['edit_assistant_id'])) {
        $edit_assistant_id = $aimogen_Spinner_Settings['edit_assistant_id'];
    } else {
        $edit_assistant_id = '';
    }
    // The OpenAI Assistants API is retired: ignore a saved assistant so the model settings stay editable.
    $aimogen_assistants_retired = defined('AIMOGEN_ASSISTANTS_API_RETIRED') && AIMOGEN_ASSISTANTS_API_RETIRED;
    if ($aimogen_assistants_retired) {
        $edit_assistant_id = '';
    }
    if (isset($aimogen_Spinner_Settings['no_content'])) {
        $no_content = $aimogen_Spinner_Settings['no_content'];
    } else {
        $no_content = '';
    }
    if (isset($aimogen_Spinner_Settings['tag_name'])) {
        $tag_name = $aimogen_Spinner_Settings['tag_name'];
    } else {
        $tag_name = '';
    }
    if (isset($aimogen_Spinner_Settings['post_id'])) {
        $post_id = $aimogen_Spinner_Settings['post_id'];
    } else {
        $post_id = '';
    }
    if (isset($aimogen_Spinner_Settings['post_name'])) {
        $post_name = $aimogen_Spinner_Settings['post_name'];
    } else {
        $post_name = '';
    }
    if (isset($aimogen_Spinner_Settings['page_id'])) {
        $page_id = $aimogen_Spinner_Settings['page_id'];
    } else {
        $page_id = '';
    }
    if (isset($aimogen_Spinner_Settings['post_parent'])) {
        $post_parent = $aimogen_Spinner_Settings['post_parent'];
    } else {
        $post_parent = '';
    }
    if (isset($aimogen_Spinner_Settings['post_status'])) {
        $post_status = $aimogen_Spinner_Settings['post_status'];
    } else {
        $post_status = '';
    }
    if (isset($aimogen_Spinner_Settings['type_post'])) {
        $type_post = $aimogen_Spinner_Settings['type_post'];
    } else {
        $type_post = '';
    }
    if (isset($aimogen_Spinner_Settings['pagename'])) {
        $pagename = $aimogen_Spinner_Settings['pagename'];
    } else {
        $pagename = '';
    }
    if (isset($aimogen_Spinner_Settings['search_offset'])) {
        $search_offset = $aimogen_Spinner_Settings['search_offset'];
    } else {
        $search_offset = '';
    }
    if (isset($aimogen_Spinner_Settings['search_query'])) {
        $search_query = $aimogen_Spinner_Settings['search_query'];
    } else {
        $search_query = '';
    }
    if (isset($aimogen_Spinner_Settings['meta_name'])) {
        $meta_name = $aimogen_Spinner_Settings['meta_name'];
    } else {
        $meta_name = '';
    }
    if (isset($aimogen_Spinner_Settings['meta_value'])) {
        $meta_value = $aimogen_Spinner_Settings['meta_value'];
    } else {
        $meta_value = '';
    }
    if (isset($aimogen_Spinner_Settings['year'])) {
        $year = $aimogen_Spinner_Settings['year'];
    } else {
        $year = '';
    }
    if (isset($aimogen_Spinner_Settings['month'])) {
        $month = $aimogen_Spinner_Settings['month'];
    } else {
        $month = '';
    }
    if (isset($aimogen_Spinner_Settings['day'])) {
        $day = $aimogen_Spinner_Settings['day'];
    } else {
        $day = '';
    }
    if (isset($aimogen_Spinner_Settings['order'])) {
        $order = $aimogen_Spinner_Settings['order'];
    } else {
        $order = '';
    }
    if (isset($aimogen_Spinner_Settings['orderby'])) {
        $orderby = $aimogen_Spinner_Settings['orderby'];
    } else {
        $orderby = '';
    }
    if (isset($aimogen_Spinner_Settings['featured_image'])) {
        $featured_image = $aimogen_Spinner_Settings['featured_image'];
    } else {
        $featured_image = '';
    }
    if (isset($aimogen_Spinner_Settings['max_posts'])) {
        $max_posts = $aimogen_Spinner_Settings['max_posts'];
    } else {
        $max_posts = '';
    }
    if (isset($aimogen_Spinner_Settings['category_name'])) {
        $category_name = $aimogen_Spinner_Settings['category_name'];
    } else {
        $category_name = '';
    }
    if (isset($aimogen_Spinner_Settings['author_id'])) {
        $author_id = $aimogen_Spinner_Settings['author_id'];
    } else {
        $author_id = '';
    }
    if (isset($aimogen_Spinner_Settings['author_name'])) {
        $author_name = $aimogen_Spinner_Settings['author_name'];
    } else {
        $author_name = '';
    }
    if (isset($aimogen_Spinner_Settings['max_nr'])) {
        $max_nr = $aimogen_Spinner_Settings['max_nr'];
    } else {
        $max_nr = '';
    }
    if (isset($aimogen_Spinner_Settings['delay_request'])) {
        $delay_request = $aimogen_Spinner_Settings['delay_request'];
    } else {
        $delay_request = '';
    }
    if (isset($aimogen_Spinner_Settings['secret_word'])) {
        $secret_word = $aimogen_Spinner_Settings['secret_word'];
    } else {
        $secret_word = '';
    }
    if (isset($aimogen_Spinner_Settings['use_template_manual'])) {
        $use_template_manual = $aimogen_Spinner_Settings['use_template_manual'];
    } else {
        $use_template_manual = '';
    }
    if (isset($aimogen_Spinner_Settings['auto_edit'])) {
        $auto_edit = $aimogen_Spinner_Settings['auto_edit'];
    } else {
        $auto_edit = 'disabled';
    }
    if (isset($aimogen_Spinner_Settings['auto_run_interval'])) {
        $auto_run_interval = $aimogen_Spinner_Settings['auto_run_interval'];
    } else {
        $auto_run_interval = 'No';
    }
    if (isset($aimogen_Spinner_Settings['no_twice'])) {
        $no_twice = $aimogen_Spinner_Settings['no_twice'];
    } else {
        $no_twice = '';
    }
    if (isset($aimogen_Spinner_Settings['custom_name'])) {
        $custom_name = $aimogen_Spinner_Settings['custom_name'];
    } else {
        $custom_name = 'aimogen_published';
    }
    if (isset($_GET['settings-updated'])) {// phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>
<div id="message" class="updated">
<p class="cr_saved_notif"><strong>&nbsp;<?php echo esc_html__('Settings saved.', 'aimogen');?></strong></p>
</div>
<?php
$get = get_option('aimogen_settings_changed', 0);
if($get == 1)
{
    delete_option('aimogen_settings_changed');
?>
<div id="message" class="updated">
<p class="cr_failed_notif"><strong>&nbsp;<?php echo esc_html__('Plugin registration failed!', 'aimogen');?></strong></p>
</div>
<?php 
}
elseif($get == 2)
{
        delete_option('aimogen_settings_changed');
?>
<div id="message" class="updated">
<p class="cr_saved_notif"><strong>&nbsp;<?php echo esc_html__('Plugin registration successful!', 'aimogen');?></strong></p>
</div>
<?php 
}
elseif($get != 0)
{
        delete_option('aimogen_settings_changed');
?>
<div id="message" class="updated">
<p class="cr_failed_notif"><strong>&nbsp;<?php echo esc_html($get);?></strong></p>
</div>
<?php 
}
    }
?>
<div class="aimogen_class">
<div id="tab-1" class="tab-content">
                    <table class="widefat">
                    
        <tr><td colspan="2"><h2><span class="gs-sub-heading"><b><?php echo esc_html__("Editing Template Settings:", 'aimogen');?></b>&nbsp;</span>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Configure the settings which will be applied for posts which are edited by the AI.", 'aimogen');
?>
                        </div>
                    </div></h2>
        </td></tr><tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("The plugin will rewrite the textual content of the post, using AI.", 'aimogen');
?>
                        </div>
                    </div>
                    <b class="cr_darkred"><?php echo esc_html__("Enable AI Content Rewriting:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select id="ai_rewriter" name="aimogen_Spinner_Settings[ai_rewriter]" onchange="mainChanged();" >
                              <option value="enabled"<?php
                                 if ($ai_rewriter == "enabled") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Enabled", 'aimogen');?></option>
                              <option value="disabled"<?php
                                 if ($ai_rewriter == "disabled") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Disabled", 'aimogen');?></option>
                           </select>
        </div>
        </td></tr>
            <tr class="hideMain"><td colspan="2"><hr/></td></tr>
            <tr class="hideMain">
            <td class="cr_min_width_200">
                    <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                        <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                            echo esc_html__("Do you want to enable post title editing?", 'aimogen');
                            ?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Enable Post Title Editing:", 'aimogen');?></b>
            </td>
            <td>
            <select name="aimogen_Spinner_Settings[no_title]" id="no_title" class="cr_width_full" onchange="titleChanged();">
                     <option value="yes"<?php
    if ($no_title == 'yes')
        echo ' selected ';
?>><?php echo esc_html__("Enable", 'aimogen');?></option>
                     <option value="on"<?php
    if ($no_title == 'on')
        echo ' selected ';
?>><?php echo esc_html__("Disable", 'aimogen');?></option>
                  </select>
            </td>
            </tr><tr class="hideTitle">
            <td class="cr_min_width_200">
                    <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                        <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                            echo esc_html__("Do you want to rewrite also post URL with the modified title?", 'aimogen');
                            ?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Rewrite Also Post URL With The Modified Title:", 'aimogen');?></b>
            </td>
            <td>
            <input type="checkbox" id="rewrite_url" name="aimogen_Spinner_Settings[rewrite_url]"<?php
    if ($rewrite_url == 'on')
        echo ' checked ';
?>>
            </td>
            </tr><tr class="hideTitle"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Instruction for the AI editor, to edit post title. Please specify your instruction without adding the %%post_title%% shortcode, as the content will be automatically added at processing time.  Nested shortcodes from other plugins also supported here. You can also use the following shortcodes: %%post_title%%, %%post_content%%, %%post_content_plain_text%%, %%post_excerpt%%, %%post_cats%%, %%post_tags%%, %%featured_image%%, %%blog_title%%, %%author_name%%, %%current_date_time%%, %%post_link%%, %%random_sentence%%, %%random_sentence2%%. You can also use custom fields (post meta) that it's assigned to posts using custom shortcodes in this format: %%!custom_field_slug!%%. You can also use custom user meta fields (user meta) which is assigned to users using custom shortcodes in this format: %%~custom_field_slug~%%. Example: if you wish to add data that is imported from the custom field post_data, you should use this shortcode: %%!post_data!%%. The length of this command should not be greater than the max token count set in the settings for the prompt command - Update: %%related_questions_KEYWORD%% is also supported, to get a list of PAA questions for the KEYWORD you want to use. Update: nested shortcodes also supported (shortcodes generated by rules from other plugins).", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Instructions to Send For the AI Editor (Title Editing):", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Spinner_Settings[ai_instruction_title]" placeholder="Please insert a title editor instruction"><?php
    echo esc_textarea($ai_instruction_title);
?></textarea>
        </div>
        </td></tr>
            <tr class="hideMain"><td colspan="2"><hr/></td></tr>
            <tr class="hideMain">
            <td class="cr_min_width_200">
                    <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                        <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                            echo esc_html__("Do you want to enable post content editing?", 'aimogen');
                            ?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Enable Post Content Editing:", 'aimogen');?></b>
            </td>
            <td>
            <select name="aimogen_Spinner_Settings[no_content]" id="no_content" class="cr_width_full" onchange="contentChanged();">
                     <option value="yes"<?php
    if ($no_content == 'yes')
        echo ' selected ';
?>><?php echo esc_html__("Enable", 'aimogen');?></option>
                     <option value="on"<?php
    if ($no_content == 'on')
        echo ' selected ';
?>><?php echo esc_html__("Disable", 'aimogen');?></option>
                  </select>
            </td>
            </tr><tr class="hideContent"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Instruction for the AI editor, to edit post content. Please specify your instruction without adding the %%post_content%% shortcode, as the content will be automatically added at processing time. Nested shortcodes from other plugins also supported here. You can also use the following shortcodes: %%post_title%%, %%post_content%%, %%post_content_plain_text%%, %%post_excerpt%%, %%post_cats%%, %%post_tags%%, %%featured_image%%, %%blog_title%%, %%author_name%%, %%current_date_time%%, %%post_link%%, %%random_sentence%%, %%random_sentence2%%. You can also use custom fields (post meta) that it's assigned to posts using custom shortcodes in this format: %%!custom_field_slug!%%. You can also use custom user meta fields (user meta) which is assigned to users using custom shortcodes in this format: %%~custom_field_slug~%%. Example: if you wish to add data that is imported from the custom field post_data, you should use this shortcode: %%!post_data!%%. The length of this command should not be greater than the max token count set in the settings for the prompt command - Update: %%related_questions_KEYWORD%% is also supported, to get a list of PAA questions for the KEYWORD you want to use. Update: nested shortcodes also supported (shortcodes generated by rules from other plugins).", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Instructions to Send For the AI Editor (Content Editing):", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Spinner_Settings[ai_instruction]" placeholder="Please insert a content editor instruction"><?php
    echo esc_textarea($ai_instruction);
?></textarea>
        </div>
        </td></tr>
            <tr class="hideMain"><td colspan="2"><hr/></td></tr>
        <tr class="hideMain">
        <td colspan="2">
        <h3><?php echo esc_html__("Advanced Editing Options:", 'aimogen');?></h3></td></tr>
<?php if ($aimogen_assistants_retired) { ?>
        <tr style="display:none"><td colspan="2"><input type="hidden" id="edit_assistant_id" name="aimogen_Spinner_Settings[edit_assistant_id]" value=""></td></tr>
<?php } else { ?>
        <tr class="hideMain">
        <td class="cr_min_width_200">
            <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                <div class="bws_hidden_help_text cr_min_260px">
                <?php
                    echo esc_html__("Select the AI Assistant to be used. This will disable the ability to select AI models, as the models assigned to the assistant will be used for content creation.", 'aimogen');
                    ?>
                </div>
            </div>
            <b><?php echo esc_html__("AI Assistant Name:", 'aimogen');?></b>
        </td>
        <td><select id="edit_assistant_id" name="aimogen_Spinner_Settings[edit_assistant_id]" class="cr_width_full" onchange="assistantSelected('edit_assistant_id', 'disableEdit');">
    <?php
if($all_assistants === false)
{
    echo '<option val="" selected disabled>' . esc_html__("Only OpenAI API is supported for Assistants API", 'aimogen') . '</option>';
}
else
{
    if(count($all_assistants) == 0)
    {
        echo '<option val="" selected disabled>' . esc_html__("No Assistans added, go to the plugin's 'AI Assistans' menu to add new assistants!", 'aimogen') . '</option>';
    }
    else
    {
        echo '<option value=""';
        if($edit_assistant_id == '')
        {
            echo ' selected';
        }
        echo '>' . esc_html__("Don't use assistants, use AI models instead", 'aimogen') . '</option>';
        foreach($all_assistants as $myassistant)
        {
            echo '<option value="' . esc_html($myassistant->ID) .'"';
            if($edit_assistant_id == $myassistant->ID)
            {
                echo ' selected';
            }
            echo '>' . esc_html($myassistant->post_title);
            echo '</option>';
        }
    }
}
?>
    </select>
        </td>
        </tr>
<?php } ?>
        <tr class="hideMain">
            <td class="cr_min_width_200">
                    <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                        <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                            echo esc_html__("Select the AI model to use for post content editing.", 'aimogen');
                            ?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("AI Model To Use For Post Content Editing:", 'aimogen');?></b>
            </td>
            <td>
            <select id="edit_model" name="aimogen_Spinner_Settings[edit_model]" <?php if($edit_assistant_id != ''){echo ' disabled';}?> class="disableEdit" onchange="visionSelectedAI();">
<?php
foreach($all_edit_models as $modelx)
{
   echo '<option value="' . esc_html($modelx) .'"';
   if ($edit_model == $modelx) 
   {
       echo " selected";
   }
   echo '>' . esc_html($modelx) . '</option>';
}
?>
            </select>
            </td>
            </tr>
        <tr class="hideMain">
            <td class="cr_min_width_200">
                    <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                        <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                            echo esc_html__("Select the AI model to use for post title editing.", 'aimogen');
                            ?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("AI Model To Use For Post Title Editing:", 'aimogen');?></b>
            </td>
            <td>
            <select id="title_model" name="aimogen_Spinner_Settings[title_model]" <?php if($edit_assistant_id != ''){echo ' disabled';}?> class="disableEdit" onchange="visionTitleSelectedAI();">
<?php
foreach($all_edit_models as $modelx)
{
   echo '<option value="' . esc_html($modelx) .'"';
   if ($title_model == $modelx) 
   {
       echo " selected";
   }
   echo '>' . esc_html($modelx) . '</option>';
}
?>
            </select>
            </td>
            </tr>
        </table>
        </div>
        <div id="tab-3" class="tab-content">            
    <table class="widefat">
    <tr>
    <td>
        <h2><span class="gs-sub-heading"><b><?php echo esc_html__("Automatic Post Editing:", 'aimogen');?></b>&nbsp;</span>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Enable or disable automatic post modifications every time you publish a new post (manually or automatically).", 'aimogen');
?>
                        </div>
                    </div></h2>
<br/>
<?php
    if($ai_rewriter == 'disabled')
    {
        echo '<span class="cr_darkred">' . esc_html__("Warning, to use this functionality, you need to enable post editing in the 'Editing Template Manager' tab!", 'aimogen') . '</span>';
    }
?>
                    </td>
                    <td class="cr_center">
                        <label class="aimogen-switch"><input type="checkbox" id="aimogen_spinning" onchange="toggleMain();" name="aimogen_Spinner_Settings[aimogen_spinning]"<?php
                     if ($aimogen_spinning == 'on')
                         echo ' checked ';
                     if($ai_rewriter == 'disabled')
                     { 
                         echo ' disabled title="' . esc_html__("Warning, to use this functionality, you need to enable post editing in the 'Editing Template Manager' tab!", 'aimogen') . '" ';
                     }  
                     ?>><span class="aimogen-slider round"<?php if($ai_rewriter == 'disabled')
                     { 
                         echo ' disabled title="' . esc_html__("Warning, to use this functionality, you need to enable post editing in the 'Editing Template Manager' tab!", 'aimogen') . '" ';
                     }  ?>></span></label>

                    </td>
                    </tr>
                    </table>
                    <hr/>
            <table class="hideAuto widefat">
            <tr><td colspan="2">
<?php
    echo esc_html__("INFO: You can change the way the posts are edited by changing settings in the 'Editing Template Manager' tab!", 'aimogen');
?>
</td></tr>
                    <tr><td colspan="2">
                    <h2><?php echo esc_html__("Posts Automatic Editing Options:", 'aimogen');?></h2>
                    </td></tr><tr><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select when do you want to automatically process posts.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Automatically Process Posts When They Are:", 'aimogen');?></b>
                    
                    </td><td>
                     <select id="process_event" name="aimogen_Spinner_Settings[process_event]" class="skip-from-processing">
                     <option value="publish"<?php
                        if ($process_event == "publish") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Published", 'aimogen');?></option>
                     <option value="draft"<?php
                        if ($process_event == "draft") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Drafted", 'aimogen');?></option>
                    <option value="pending"<?php
                        if ($process_event == "pending") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Pending", 'aimogen');?></option>
                     </select>
        </td></tr><tr><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Do you want delay automatic editing of the posted article with this amount of seconds from post publish? This will create a single cron job for each post (cron is a requirement for this to function). If you leave this field blank, posts will be automatically spun on post publish.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Delay Article Editing By (Seconds):", 'aimogen');?></b>
                    
                    </td><td>
                    <input type="number" min="0" step="1" id="delay_post" name="aimogen_Spinner_Settings[delay_post]" class="cr_450 skip-from-processing" value="<?php echo esc_html($delay_post);?>" placeholder="Delay editing by X seconds">
        </td></tr><tr class="hidethis"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("This option will allow you to select if you want to run posting in async mode. This means that each time you publish a post, the plugin will try to execute it's task in the background - it will no longer block new post posting, while it finishes it's job.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Use Async Posting Method:", 'aimogen');?></b>
                    
                    </td><td>
                    <input type="checkbox" id="run_background" name="aimogen_Spinner_Settings[run_background]" class="skip-from-processing"<?php
    if ($run_background == 'on')
        echo ' checked ';
?>>
        </td></tr>
        <tr><td colspan="3"><hr/></td></tr>
        <tr><td colspan="2">
        <h2><?php echo esc_html__("Legacy Automatic Content Editor Settings:", 'aimogen');?></h2>
        </td>
        </tr>
        <tr><td>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Do you want to enable the legacy automatic content editor of the plugin? This feature is kept for backwards compatibility with older versions of the plugin. Instead of this, it is recommended to use the moder content editor feature.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Enable The Legacy AI Content Editor:", 'aimogen');?></b>
                    </td><td>
                    <select name="aimogen_Spinner_Settings[enable_default]" id="enable_default" class="skip-from-processing cr_width_full">
                     <option value="yes" selected><?php echo esc_html__("Enable", 'aimogen');?></option>
                  </select>
        </td></tr>
        <tr class="hideDefault"><td>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Do you want to enable automatically editing of WordPress 'posts'?", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Enable Editing of 'Posts':", 'aimogen');?></b>
                    </td><td>
                    <select name="aimogen_Spinner_Settings[post_posts]" id="post_posts" class="skip-from-processing cr_width_full">
                     <option value="yes"<?php
    if ($post_posts == 'yes')
        echo ' selected ';
?>><?php echo esc_html__("Enable", 'aimogen');?></option>
                     <option value="on"<?php
    if ($post_posts == 'on')
        echo ' selected ';
?>><?php echo esc_html__("Disable", 'aimogen');?></option>
                  </select>
        </td></tr><tr class="hideDefault"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Do you want to enable automatically editing of WordPress 'pages'?", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Enable Editing of 'Pages':", 'aimogen');?></b>
                    
                    </td><td>
                    <select name="aimogen_Spinner_Settings[post_pages]" id="post_pages" class="skip-from-processing cr_width_full">
                     <option value="yes"<?php
    if ($post_pages == 'yes')
        echo ' selected ';
?>><?php echo esc_html__("Enable", 'aimogen');?></option>
                     <option value="on"<?php
    if ($post_pages == 'on')
        echo ' selected ';
?>><?php echo esc_html__("Disable", 'aimogen');?></option>
                  </select>
        </td></tr><tr class="hideDefault"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Do you want to enable automatically editing of WordPress 'custom post types'?", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Enable Editing of 'Custom Post Types':", 'aimogen');?></b>
                    
                    </td><td>
                    <select name="aimogen_Spinner_Settings[post_custom]" onchange="toggleCustom();" id="post_custom" class="skip-from-processing cr_width_full">
                     <option value="yes"<?php
    if ($post_custom == 'yes')
        echo ' selected ';
?>><?php echo esc_html__("Enable", 'aimogen');?></option>
                     <option value="on"<?php
    if ($post_custom == 'on')
        echo ' selected ';
?>><?php echo esc_html__("Disable", 'aimogen');?></option>
                  </select>
        </td></tr><tr class="hideDefault hideCustom"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("If you checked the above checkbox to disable processing of custom post types, you can define here a comma separated list of posts types which should still be process (excepted from skipping).", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Excepting This Comma Separated List Of Custom Post Types:", 'aimogen');?></b>
                    
                    </td><td>
                    <input type="text" id="except_type" name="aimogen_Spinner_Settings[except_type]" class="skip-from-processing" value="<?php echo esc_html($except_type);?>" placeholder="Excepted custom post types">
        </td></tr><tr class="hideDefault hideCustomAlt"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("If you enabled custom post type processing and want to set a comma separated list of custom post types which should be processed, you can do it here.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Process Only This Comma Separated List Of Custom Post Types:", 'aimogen');?></b>
                    
                    </td><td>
                    <input type="text" id="only_type" name="aimogen_Spinner_Settings[only_type]" class="skip-from-processing" value="<?php echo esc_html($only_type);?>" placeholder="Process only these custom post types">
        </td></tr><tr class="hideDefault"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Do you want to disable automatically editing of WordPress categories?", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Disable Editing of Selected Post Categories:", 'aimogen');?></b>
                    </td><td>
                    <div id="hideCats" class="hideCats">
<?php
    $cat_args   = array(
        'orderby' => 'name',
        'hide_empty' => 0,
        'order' => 'ASC'
    );
?>
<select name="aimogen_Spinner_Settings[disabled_categories][]" multiple class="ai_resize_vertical skip-from-processing">
<?php
    $categories = get_categories($cat_args);
    foreach ($categories as $category) {
        $selected = '';
        if (isset($aimogen_Spinner_Settings['disabled_categories']) && !empty($aimogen_Spinner_Settings['disabled_categories'])) {
            $selected = in_array($category->term_id, $aimogen_Spinner_Settings['disabled_categories']) ? 'selected' : '';
        }
?>
<option value="<?php echo esc_html($category->term_id); ?>" <?php echo esc_html($selected); ?>>
    <?php echo esc_html(sanitize_text_field($category->name)); ?>
</option>
<?php
    }
?>
</select>
        </div>
        </td></tr><tr class="hideDefault"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Input the tags for which you want to disable editing. You can enter more tags, separated by comma. Ex: cars, vehicles, red, luxury. To disable this feature, leave this field blank.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Disable Editing of Selected Post Tags:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Spinner_Settings[disable_tags]" class="skip-from-processing" placeholder="Please insert the tags for which you want to disable editing"><?php
    echo esc_textarea($disable_tags);
?></textarea>
        </div>
        </td></tr><tr class="hideDefault"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Input the tags for which you want to enable editing. You can enter more tags, separated by comma. Ex: cars, vehicles, red, luxury. To disable this feature, leave this field blank.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Enable Editing of Selected Post Tags:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Spinner_Settings[enable_tags]" class="skip-from-processing" placeholder="Please insert the tags for which you want to enable editing"><?php
    echo esc_textarea($enable_tags);
?></textarea>
        </div>
        </td></tr><tr class="hideDefault"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Input the author user IDs for which you want to disable editing. You can enter more user IDs, separated by comma. To disable this feature, leave this field blank.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Disable Editing Of Posts By Author User IDs:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Spinner_Settings[disable_users]" class="skip-from-processing" placeholder="Please insert the user IDs for which you want to disable editing"><?php
    echo esc_textarea($disable_users);
?></textarea>
        </div>
        </td></tr><tr class="hideDefault"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Input the author user IDs for which you want to enable editing. You can enter more user IDs, separated by comma. To disable this feature, leave this field blank.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Enable Editing Of Posts By Author User IDs:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Spinner_Settings[enable_users]" class="skip-from-processing" placeholder="Please insert the user IDs for which you want to enable editing"><?php
    echo esc_textarea($enable_users);
?></textarea>
        </div>
        </td></tr><tr class="hideDefault"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Edit only posts with this custom field value. Syntax: custom_field_name => custom_field_value. To accept any value, add a * in the value field. You can add more custom fields, each on a new line. To disable this feature, leave this field blank.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Enable Editing If Custom Field Has Value:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Spinner_Settings[enable_field]" class="skip-from-processing" placeholder="custom_field_name => custom_field_value"><?php
    echo esc_textarea($enable_field);
?></textarea>
        </div>
        </td></tr><tr class="hideDefault"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Do not edit posts with this custom field value. Syntax: custom_field_name => custom_field_value. To accept any value, add a * in the value field. To disable this feature, leave this field blank.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Disable Editing If Custom Field Has Value:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Spinner_Settings[disable_field]" class="skip-from-processing" placeholder="custom_field_name => custom_field_value"><?php
    echo esc_textarea($disable_field);
?></textarea>
        </div>
        </td></tr><tr class="hideDefault"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the featured image status of edited posts.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Featured Image Status:", 'aimogen');?></b>
                    
                    </td><td>
                    <select name="aimogen_Spinner_Settings[featured_status]" id="featured_status" class="skip-from-processing cr_width_full">
                     <option value="any"<?php
    if (empty($featured_status) || $featured_status == 'any')
        echo ' selected ';
?>><?php echo esc_html__("Don't Check", 'aimogen');?></option>
                     <option value="yes"<?php
    if ($featured_status == 'yes')
        echo ' selected ';
?>><?php echo esc_html__("Has Featured Image", 'aimogen');?></option>
                     <option value="no"<?php
    if ($featured_status == 'no')
        echo ' selected ';
?>><?php echo esc_html__("Does Not Have Featured Image", 'aimogen');?></option>
                  </select>
        </td></tr><tr class="hideDefault"><td>
                    <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the SEO Meta Description status of edited posts.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("SEO Meta Description Status:", 'aimogen');?></b>
                    
                    </td><td>
                    <select name="aimogen_Spinner_Settings[seo_status]" id="seo_status" class="skip-from-processing cr_width_full">
                     <option value="any"<?php
    if (empty($seo_status) || $seo_status == 'any')
        echo ' selected ';
?>><?php echo esc_html__("Don't Check", 'aimogen');?></option>
                     <option value="yes"<?php
    if ($seo_status == 'yes')
        echo ' selected ';
?>><?php echo esc_html__("Has SEO Description", 'aimogen');?></option>
                     <option value="no"<?php
    if ($seo_status == 'no')
        echo ' selected ';
?>><?php echo esc_html__("Does Not Have SEO Description", 'aimogen');?></option>
                  </select>
        </td></tr>
        <tr><td colspan="2"><hr/></td></tr>
                    </table>
</div>
        <div id="tab-4" class="tab-content">            
        <table class="widefat">
                  <tr>
                     <td colspan="3">
                        <h2>
                        <?php echo esc_html__("Existing Content Editing:", 'aimogen');?>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set up how the content which is published on your site will be automatically edited by AI.", 'aimogen');
?>
                        </div>
                    </div></h2>             
                        <div><?php 
    if($ai_rewriter == 'disabled')
    {
        echo '<span class="cr_darkred">' . esc_html__("Warning, to use this functionality, you need to enable post editing in the 'Editing Template Manager' tab!", 'aimogen') . '</span>';
    }
    else
    {
        echo esc_html__('Bulk post editing might consume a large number of AI model tokens to complete! Be sure you check', 'aimogen') . '&nbsp;<a href="https://openai.com/pricing" target="_blank">' .  esc_html__('token pricing', 'aimogen') . '</a>&nbsp;' .  esc_html__('before you continue. You can filter which posts you need edited. Doing a general site backup is also recommended before doing bulk content editing.', 'aimogen');
    }
?></div>
                     </td>
                  </tr>
                  <tr><td colspan="3">
<?php
    echo esc_html__("INFO: You can change the way the posts are edited by changing settings in the 'Editing Template Manager' tab! Also, be sure to save settings before running bulk post editing!", 'aimogen');
?>
</td></tr>
                  <tr>
                     <td>
                        <div>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Do you want to run manual post editing, now? Please check configuration from below before clicking 'Run Post Editing'.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Manually Run Post Editing Now:", 'aimogen');?></b>
                     </td>
                     <td class="cr_min_100 cr_center">
                     <img id="run_img" src="<?php echo esc_url(plugin_dir_url(dirname(__FILE__)) . 'images/running.gif');?>" alt="Running" class="cr_hidden cr_align_middle" title="status">
                     </td>
                     <td class="aimogen_right">
                     <div class="codemainfzr aimogen_max_200">
                     <select id="actions" class="actions" name="aimogen_bulk_actions" onchange="actionsChangedManual(this.value);" onfocus="this.selectedIndex = 0;" <?php 
                     if($ai_rewriter == 'disabled')
                     { 
                         echo ' disabled title="' . esc_html__("Warning, to use this functionality, you need to enable post editing in the 'Editing Template Manager' tab!", 'aimogen') . '" ';
                     }  ?> >
                     <option value="select" disabled selected><?php echo esc_html__("Select an Action", 'aimogen');?></option>
                     <option value="run"><?php echo esc_html__("Run Post Editing", 'aimogen');?></option>
                     <option value="test"><?php echo esc_html__("Simulate Post Editing", 'aimogen');?></option>
                     </select>
                     </div>
                     </td>
                  </tr>
                  <tr>
                     <td colspan="3">
                        <div id="results_shower">
                        </div>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <div>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Select the way you want to schedule automatic editing of existing posts from your site, using the below settings.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Automatic Editing Of Existing Posts:", 'aimogen');?></b>
                     </td>
                     <td></td>
                     <td colspan="2">
                     <select id="auto_edit" class="cr_width_full skip-from-processing" onchange="aimogen_edit_changed();" name="aimogen_Spinner_Settings[auto_edit]" <?php 
                     if($ai_rewriter == 'disabled')
                     { 
                         echo ' disabled title="' . esc_html__("Warning, to use this functionality, you need to enable post editing in the 'Editing Template Manager' tab!", 'aimogen') . '" ';
                     }  ?> >
                     <option value="disabled"<?php
                        if ($auto_edit == "disabled") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Disabled", 'aimogen');?></option>
                     <option value="wp"<?php
                        if ($auto_edit == "wp") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("WordPress Cron Job", 'aimogen');?></option>
                     <option value="external"<?php
                        if ($auto_edit == "external") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("External Cron Job", 'aimogen');?></option>
                     </select> 
                     </td>
                  </tr>
                  <tr class="hidewp">
                     <td>
                        <div>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Choose how often you want to automatically check for old posts. This will change the cron scheduling time.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Plugin Autorun Interval:", 'aimogen');?></b>
                        </div>
                     </td>
                     <td></td>
                     <td colspan="2">
                        <div >
                           <select class="cr_width_full skip-from-processing" id="auto_run_interval" name="aimogen_Spinner_Settings[auto_run_interval]" >
                              <option value="No"<?php
                                 if ($auto_run_interval == "No") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Disabled", 'aimogen');?></option>
                              <option value="monthly"<?php
                                 if ($auto_run_interval == "monthly") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Once a month", 'aimogen');?></option>
                              <option value="weekly"<?php
                                 if ($auto_run_interval == "weekly") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Once a week", 'aimogen');?></option>
                              <option value="daily"<?php
                                 if ($auto_run_interval == "daily") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Once a day", 'aimogen');?></option>
                              <option value="twicedaily"<?php
                                 if ($auto_run_interval == "twicedaily") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Twice a day", 'aimogen');?></option>
                              <option value="hourly"<?php
                                 if ($auto_run_interval == "hourly") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Once an hour", 'aimogen');?></option>
                              <option value="aimogen_cron_half"<?php
                                 if ($auto_run_interval == "aimogen_cron_half") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Once 30 minutes", 'aimogen');?></option>
                              <option value="aimogen_cron_sfert"<?php
                                 if ($auto_run_interval == "aimogen_cron_sfert") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Once 15 minutes", 'aimogen');?></option>
                              <option value="aimogen_cron_ten"<?php
                                 if ($auto_run_interval == "aimogen_cron_ten") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Once 10 minutes", 'aimogen');?></option>
                           </select>
                        </div>
                     </td>
                  </tr>
                    <tr class="hideexternal">
                        <td>
                        <div>
                            <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                <div class="bws_hidden_help_text cr_min_260px">
                                    <?php
                                    echo esc_html__("Select a secret word that will be used when you run the post editing part of the plugin manually by URL/by cron. See details about this below.", 'aimogen');
                                    ?>
                                </div>
                            </div>
                            <b><?php echo esc_html__("Secret Word Used For Cron Running (Optional):", 'aimogen');?></b>
                        </td>
                     <td></td>
                        <td colspan="2">
                        <input type="text" id="secret_word" name="aimogen_Spinner_Settings[secret_word]" class="skip-from-processing" value="<?php echo esc_html($secret_word);?>" placeholder="<?php echo esc_html__("Input a secret word", 'aimogen');?>">
                        </td>
                    </tr>
                    <tr class="hideexternal">
                        <td colspan="3">
                        <div>
                            <br/><b><?php echo esc_html__("If you want to schedule the cron event manually in your server, to allow recurring editing of existing posts on your site, you should schedule this address:", 'aimogen');?> <span class="cr_darkred"><?php if($secret_word != '') { echo esc_url(get_site_url() . '/?run_aimogen_edit=' . urlencode($secret_word));} else { echo esc_html__('You must enter a secret word above, to use this feature.', 'aimogen'); }?></span><br/><?php if($secret_word != '') { echo esc_html__("Example:", 'aimogen') . '&nbsp;<span class="cr_darkred">15,45****wget -q -O /dev/null ' . esc_url(get_site_url() . '/?run_aimogen_edit=' . urlencode($secret_word)) . '</span>';}?></b>
                        </div>
                        <br/><br/>
                        </td>
                    </tr>
               </table>
               <br/>
               <table class="widefat">
                  <tr>
                     <td colspan="2">
                        <h2>
                        <?php echo esc_html__("Bulk AI Editing Settings:", 'aimogen');?></h3>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <div>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Set the maximum number of posts to be processed at each run.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Maximum Number Of Posts To Process:", 'aimogen');?></b>
                        </div>
                     </td>
                     <td>
                        <div>
                           <input type="number" id="max_nr" step="1" min="1" placeholder="Maximum Post Count" name="aimogen_Spinner_Settings[max_nr]" class="skip-from-processing" value="<?php echo esc_html($max_nr);?>"/>
                        </div>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <div>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Set a delay to wait after each request. This is useful for rate limiting purposes. This is optional. To disable this feature, leave it blank.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Delay Between Requests (Milliseconds):", 'aimogen');?></b>
                        </div>
                     </td>
                     <td>
                        <div>
                           <input type="number" id="delay_request" step="1" min="1" placeholder="Delay (ms)" name="aimogen_Spinner_Settings[delay_request]" class="skip-from-processing" value="<?php echo esc_html($delay_request);?>"/>
                        </div>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <div>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Select if you don't want to process the same post twice using bulk post editing.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Don't Process Same Post Twice:", 'aimogen');?></b>
                        </div>
                     </td>
                     <td>
                        <div>
                        <input type="checkbox" onchange="sameChanged();" id="no_twice" name="aimogen_Spinner_Settings[no_twice]" class="skip-from-processing"<?php
    if ($no_twice == 'on')
        echo ' checked ';
?>>
                        </div>
                     </td>
                  </tr>
                  <tr class="hideField">
                     <td>
                        <div>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Set the name of the custom field which will be set to posts which were already edited. Changing this can be useful if you want to reedit already edited posts. The default is: aimogen_published - You can also use this shortcode here: %%current_date%%", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Duplicate Checking Custom Field Name (Optional):", 'aimogen');?></b>
                        </div>
                     </td>
                     <td>
                        <div>
                     <input type="text" id="custom_name" name="aimogen_Spinner_Settings[custom_name]" class="skip-from-processing" value="<?php echo esc_html($custom_name);?>" placeholder="Optional">
                        </div>
                     </td>
                  </tr>
                  <tr>
                     <td>
                        <hr/>
                     </td>
                     <td>
                        <hr/>
                     </td>
                  </tr>
                  <tr>
                     <td colspan="2">
                        <h3><?php echo esc_html__("Which Posts Should Bulk AI Editing Affect:", 'aimogen');?></h3>
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(int,int,int) - use author id [use minus (-) to exclude authors by ID ex. -1,-2,-3]", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Author IDs:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="text" id="author_id" name="aimogen_Spinner_Settings[author_id]" class="skip-from-processing" value="<?php echo esc_html($author_id);?>" placeholder="Author IDs">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(string) - use 'user_nicename' (NOT name)", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Author Names:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="text" id="author_name" list="author_name_suggestions" name="aimogen_Spinner_Settings[author_name]" class="skip-from-processing" value="<?php echo esc_html($author_name);?>" placeholder="Author names">
<?php
$xusers = get_users([
    'number' => 1000,
    'fields' => ['display_name'], 
]);
?>
                    <datalist id="author_name_suggestions">
<?php foreach ($xusers as $user) : ?>
        <option value="<?php echo esc_attr($user->display_name); ?>">
<?php endforeach; ?>
                    </datalist>
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(string,string) - use category slugs instead of names. ", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Category Slugs:", 'aimogen');?></b>
                     </td>
                     <td>
<?php
$categories = get_terms([
    'taxonomy'   => 'category',
    'hide_empty' => false, 
    'number'     => 1000, 
    'fields'     => 'names', 
]);
?>
                     <input type="text" id="category_name" list="category_name_suggestions" name="aimogen_Spinner_Settings[category_name]" class="skip-from-processing" value="<?php echo esc_html($category_name);?>" placeholder="Category names">
                     <datalist id="category_name_suggestions">
    <?php foreach ($categories as $category) : ?>
        <option value="<?php echo esc_attr($category); ?>">
    <?php endforeach; ?>
</datalist>
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(string,string) - use tag slugs instead of names. ", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Tag Slugs:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="text" id="tag_name" name="aimogen_Spinner_Settings[tag_name]" class="skip-from-processing" value="<?php echo esc_html($tag_name);?>" placeholder="Tag names">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Comma separated list of post IDs to edit.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Post IDs:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="text" id="post_id" name="aimogen_Spinner_Settings[post_id]" class="skip-from-processing" value="<?php echo esc_html($post_id);?>" placeholder="Post ID">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(string) - use post slug.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Post Name:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="text" id="post_name" name="aimogen_Spinner_Settings[post_name]" class="skip-from-processing" value="<?php echo esc_html($post_name);?>" placeholder="Post name">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(int) - use page id.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Page ID:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="text" id="page_id" name="aimogen_Spinner_Settings[page_id]" class="skip-from-processing" value="<?php echo esc_html($page_id);?>" placeholder="Page ID">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(string) - use page slug.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Page Name:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="text" id="pagename" name="aimogen_Spinner_Settings[pagename]" class="skip-from-processing" value="<?php echo esc_html($pagename);?>" placeholder="Page name">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(int) - use page id. Return just the child Pages.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Post Parent:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="text" id="post_parent" name="aimogen_Spinner_Settings[post_parent]" class="skip-from-processing" value="<?php echo esc_html($post_parent);?>" placeholder="Post parent ID">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(string,string) - The post types to return. Valid values are: post, page, revision, attachment, other-custom-post-types. To match any post type enter the keyword: any. The default is post (if left empty).", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Post Type:", 'aimogen');?></b>
                     </td>
                     <td>
<?php
$post_types = get_post_types(
    [
        'public' => true,
    ],
    'names'
);
?>
                     <input type="text" id="type_post" list="post_type_suggestions" name="aimogen_Spinner_Settings[type_post]" class="skip-from-processing" value="<?php echo esc_html($type_post);?>" placeholder="Post type">
                     <datalist id="post_type_suggestions">
    <?php foreach ($post_types as $post_type) : ?>
        <option value="<?php echo esc_attr($post_type); ?>">
    <?php endforeach; ?>
</datalist>
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(string) - The post status to return. Valid values are:  publish, pending, draft, auto-draft, future, private, inherit, trash, other-custom-post-statuses", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Post Status:", 'aimogen');?></b>
                     </td>
                     <td>
<?php
$post_statuses = get_post_statuses();
?>
                     <input type="text" list="post_status_suggestions" id="post_status" name="aimogen_Spinner_Settings[post_status]" class="skip-from-processing" value="<?php echo esc_html($post_status);?>" placeholder="Post status">
                     <datalist id="post_status_suggestions">
    <?php foreach ($post_statuses as $status_key => $status_label) : ?>
        <option value="<?php echo esc_attr($status_key); ?>"><?php echo esc_html($status_label); ?></option>
    <?php endforeach; ?>
</datalist>
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(int) - number of post to alter. Use 'posts_per_page'=-1 to alter all posts.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Maximum Posts To Query For Processing:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="number" min="-1" step="1" id="max_posts" name="aimogen_Spinner_Settings[max_posts]" class="skip-from-processing" value="<?php echo esc_html($max_posts);?>" placeholder="Max posts">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(int) - number of post to displace or pass over.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Search Offset:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="number" min="-1" step="1" id="search_offset" name="aimogen_Spinner_Settings[search_offset]" class="skip-from-processing" value="<?php echo esc_html($search_offset);?>" placeholder="Post offset">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(string) - Custom field key.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Meta Key Name:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="text" id="meta_name" name="aimogen_Spinner_Settings[meta_name]" class="skip-from-processing" value="<?php echo esc_html($meta_name);?>" placeholder="Meta Key Name">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(string) - Custom field value.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Meta Key Value:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="text" id="meta_value" name="aimogen_Spinner_Settings[meta_value]" class="skip-from-processing" value="<?php echo esc_html($meta_value);?>" placeholder="Meta Key Value">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo sprintf( wp_kses( __( "(string) - Passes along the query string variable from a search.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ) );
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Search Query:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="text" id="search_query" name="aimogen_Spinner_Settings[search_query]" class="skip-from-processing" value="<?php echo esc_html($search_query);?>" placeholder="Search query">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(int) - 4 digit year (e.g. 2011).", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Year Query:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="number" min="0" step="1" id="year" name="aimogen_Spinner_Settings[year]" class="skip-from-processing" value="<?php echo esc_html($year);?>" placeholder="Year">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(int) - Month number (from 1 to 12).", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Month Query:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="number" min="1" max="12" step="1" id="month" name="aimogen_Spinner_Settings[month]" class="skip-from-processing" value="<?php echo esc_html($month);?>" placeholder="Month">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(int) - Day of the month (from 1 to 31).", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Day Query:", 'aimogen');?></b>
                     </td>
                     <td>
                     <input type="number" min="1" max="31" step="1" id="day" name="aimogen_Spinner_Settings[day]" class="skip-from-processing" value="<?php echo esc_html($day);?>" placeholder="Day">
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Select which posts should be processed - posts with or without featured images.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Featured Image Status:", 'aimogen');?></b>
                     </td>
                     <td>
                     <select id="featured_image" name="aimogen_Spinner_Settings[featured_image]" class="skip-from-processing">
                     <option value="any"<?php
                        if ($featured_image == "any") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Any", 'aimogen');?></option>
                     <option value="with"<?php
                        if ($featured_image == "with") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("With Featured Images", 'aimogen');?></option>
                     <option value="without"<?php
                        if ($featured_image == "without") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Without Featured Images", 'aimogen');?></option>
                     </select> 
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(string) - Designates the ascending or descending order of the 'orderby' parameter. Defaultto 'DESC'.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Order Results:", 'aimogen');?></b>
                     </td>
                     <td>
                     <select id="order" name="aimogen_Spinner_Settings[order]" class="skip-from-processing">
                     <option value="default"<?php
                        if ($order == "default") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Default", 'aimogen');?></option>
                     <option value="DESC"<?php
                        if ($order == "DESC") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Descendent", 'aimogen');?></option>
                     <option value="ASC"<?php
                        if ($order == "ASC") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Ascendent", 'aimogen');?></option>
                     </select> 
                     </td>
                  </tr>
                  <tr>
                     <td>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("(string) - Sort retrieved posts by parameter. Defaults to 'date'.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Order Results By:", 'aimogen');?></b>
                     </td>
                     <td>
                     <select id="orderby" name="aimogen_Spinner_Settings[orderby]" class="skip-from-processing">
                     <option value="default"<?php
                        if ($orderby == "default") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Default", 'aimogen');?></option>
                     <option value="date"<?php
                        if ($orderby == "date") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Date", 'aimogen');?></option>
                     <option value="none"<?php
                        if ($orderby == "none") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("None", 'aimogen');?></option>
                     <option value="ID"<?php
                        if ($orderby == "ID") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("ID", 'aimogen');?></option>
                     <option value="author"<?php
                        if ($orderby == "author") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Author", 'aimogen');?></option>
                     <option value="title"<?php
                        if ($orderby == "title") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Title", 'aimogen');?></option>
                     <option value="date"<?php
                        if ($orderby == "date") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Date", 'aimogen');?></option>
                     <option value="modified"<?php
                        if ($orderby == "modified") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Modified", 'aimogen');?></option>
                     <option value="parent"<?php
                        if ($orderby == "parent") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Parent", 'aimogen');?></option>
                     <option value="rand"<?php
                        if ($orderby == "rand") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Random", 'aimogen');?></option>
                     <option value="comment_count"<?php
                        if ($orderby == "comment_count") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Comment Count", 'aimogen');?></option>
                     <option value="menu_order"<?php
                        if ($orderby == "menu_order") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Menu Order", 'aimogen');?></option>
                     <option value="meta_value"<?php
                        if ($orderby == "meta_value") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Meta Value", 'aimogen');?></option>
                     <option value="meta_value_num"<?php
                        if ($orderby == "meta_value_num") {
                            echo " selected";
                        }
                        ?>><?php echo esc_html__("Meta Value Number", 'aimogen');?></option>
                     </select> 
                     </td>
                  </tr>
               </table>
</div>
    <div><p class="crsubmit"><input type="submit" name="btnSubmit" id="btnSubmit" class="button button-primary" onclick="unsaved = false;" value="<?php echo esc_html__("Save Settings", 'aimogen');?>"/></p></div>
    </form>
    </div>
    <div id="running_status_ai"></div>
    </div>
    </div>
<?php
}
?>