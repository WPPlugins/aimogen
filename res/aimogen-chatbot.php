<?php
function aimogen_chat_settings_updated($old_value, $value, $option) 
{
    if (array_key_exists('remote_chat', $value) && (!isset($old_value['remote_chat']) || $value['remote_chat'] !== $old_value['remote_chat'])) 
    {
        $myop = get_option('aimogen_chat_page_id', false);
        if($myop !== false)
        {
            if(is_numeric($myop))
            {
                $myop = array($myop);
            }
            $changedone = false;
            foreach($myop as $mind => $marr)
            {
                $tp = get_post($marr);
                if($tp === null)
                {
                    unset($myop[$mind]);
                    $changedone = true;
                }
            }
            if($changedone == true)
            {
                aimogen_update_option('aimogen_chat_page_id', $myop);
            }
            if (!isset($value['remote_chat']) || trim($value['remote_chat']) != 'on')
            {
                foreach($myop as $mind => $marr)
                {
                    wp_delete_post($marr, true);
                    delete_option('aimogen_chat_page_id');
                }
            }
        }
    }
    else
    {
        if(!isset($value['remote_chat']))
        {
            $myop = get_option('aimogen_chat_page_id', false);
            if($myop !== false)
            {
                if(is_numeric($myop))
                {
                    $myop = array($myop);
                }
                foreach($myop as $mind => $marr)
                {
                    wp_delete_post($marr, true);
                    delete_option('aimogen_chat_page_id');
                }
            }
        }
    }
}
add_action('aimogen_update_option_aimogen_Chatbot_Settings', 'aimogen_chat_settings_updated', 10, 3);
function aimogen_chatbot_panel()
{
   $aimogen_Main_Settings = get_option('aimogen_Main_Settings', false);
   if (!isset($aimogen_Main_Settings['app_id']) || trim($aimogen_Main_Settings['app_id']) == '') 
   {
      ?>
<h1><?php echo esc_html__("You must add an OpenAI/AimogenAPI API Key into the plugin's 'Settings' menu before you can use this feature!", 'aimogen');?></h1>
<?php
return;
   }
   $mcp_servers = get_option('aimogen_mcp_servers', array());
   $all_models = aimogen_get_all_models(true);
   $all_assistants = aimogen_get_all_assistants(true);
   $aimogen_Chatbot_Settings = get_option('aimogen_Chatbot_Settings', false);
    if (isset($aimogen_Chatbot_Settings['font_size'])) {
        $font_size = $aimogen_Chatbot_Settings['font_size'];
    } else {
        $font_size = '';
    }
    if (isset($aimogen_Chatbot_Settings['show_header'])) {
        $show_header = $aimogen_Chatbot_Settings['show_header'];
    } else {
        $show_header = '';
    }
    if (isset($aimogen_Chatbot_Settings['bubble_width'])) {
        $bubble_width = $aimogen_Chatbot_Settings['bubble_width'];
    } else {
        $bubble_width = '';
    }
    if (isset($aimogen_Chatbot_Settings['bubble_alignment'])) {
        $bubble_alignment = $aimogen_Chatbot_Settings['bubble_alignment'];
    } else {
        $bubble_alignment = '';
    }
    if (isset($aimogen_Chatbot_Settings['bubble_user_alignment'])) {
        $bubble_user_alignment = $aimogen_Chatbot_Settings['bubble_user_alignment'];
    } else {
        $bubble_user_alignment = '';
    }
    if (isset($aimogen_Chatbot_Settings['show_ai_avatar'])) {
        $show_ai_avatar = $aimogen_Chatbot_Settings['show_ai_avatar'];
    } else {
        $show_ai_avatar = 'show';
    }
    if (isset($aimogen_Chatbot_Settings['show_user_avatar'])) {
        $show_user_avatar = $aimogen_Chatbot_Settings['show_user_avatar'];
    } else {
        $show_user_avatar = 'show';
    }
    if (isset($aimogen_Chatbot_Settings['user_account_avatar'])) {
        $user_account_avatar = $aimogen_Chatbot_Settings['user_account_avatar'];
    } else {
        $user_account_avatar = '';
    }
    if (isset($aimogen_Chatbot_Settings['chat_theme'])) {
        $chat_theme = $aimogen_Chatbot_Settings['chat_theme'];
    } else {
        $chat_theme = '';
    }
    if (isset($aimogen_Chatbot_Settings['show_dltxt'])) {
        $show_dltxt = $aimogen_Chatbot_Settings['show_dltxt'];
    } else {
        $show_dltxt = '';
    }
    if (isset($aimogen_Chatbot_Settings['show_mute'])) {
        $show_mute = $aimogen_Chatbot_Settings['show_mute'];
    } else {
        $show_mute = '';
    }
    if (isset($aimogen_Chatbot_Settings['show_internet'])) {
        $show_internet = $aimogen_Chatbot_Settings['show_internet'];
    } else {
        $show_internet = '';
    }
    if (isset($aimogen_Chatbot_Settings['show_internet_default'])) {
        $show_internet_default = $aimogen_Chatbot_Settings['show_internet_default'];
    } else {
        $show_internet_default = '';
    }
    if (isset($aimogen_Chatbot_Settings['show_clear'])) {
        $show_clear = $aimogen_Chatbot_Settings['show_clear'];
    } else {
        $show_clear = '';
    }
    if (isset($aimogen_Chatbot_Settings['width'])) {
        $width = $aimogen_Chatbot_Settings['width'];
    } else {
        $width = '';
    }
    if (isset($aimogen_Chatbot_Settings['height'])) {
        $height = $aimogen_Chatbot_Settings['height'];
    } else {
        $height = '';
    }
    if (isset($aimogen_Chatbot_Settings['minheight'])) {
        $minheight = $aimogen_Chatbot_Settings['minheight'];
    } else {
        $minheight = '';
    }
    if (isset($aimogen_Chatbot_Settings['topavatar_width'])) {
        $topavatar_width = $aimogen_Chatbot_Settings['topavatar_width'];
    } else {
        $topavatar_width = '';
    }
    if (isset($aimogen_Chatbot_Settings['topavatar_height'])) {
        $topavatar_height = $aimogen_Chatbot_Settings['topavatar_height'];
    } else {
        $topavatar_height = '';
    }
    if (isset($aimogen_Chatbot_Settings['convavatar_height'])) {
        $convavatar_height = $aimogen_Chatbot_Settings['convavatar_height'];
    } else {
        $convavatar_height = '';
    }
    if (isset($aimogen_Chatbot_Settings['convavatar_width'])) {
        $convavatar_width = $aimogen_Chatbot_Settings['convavatar_width'];
    } else {
        $convavatar_width = '';
    }
    if (isset($aimogen_Chatbot_Settings['custom_header'])) {
        $custom_header = $aimogen_Chatbot_Settings['custom_header'];
    } else {
        $custom_header = '';
    }
    if (isset($aimogen_Chatbot_Settings['custom_footer'])) {
        $custom_footer = $aimogen_Chatbot_Settings['custom_footer'];
    } else {
        $custom_footer = '';
    }
    if (isset($aimogen_Chatbot_Settings['custom_css'])) {
        $custom_css = $aimogen_Chatbot_Settings['custom_css'];
    } else {
        $custom_css = '';
    }
    if (isset($aimogen_Chatbot_Settings['placeholder'])) {
        $placeholder = $aimogen_Chatbot_Settings['placeholder'];
    } else {
        $placeholder = '';
    }
    if (isset($aimogen_Chatbot_Settings['submit'])) {
        $submit = $aimogen_Chatbot_Settings['submit'];
    } else {
        $submit = '';
    }
    if (isset($aimogen_Chatbot_Settings['submit_image'])) {
        $submit_image = $aimogen_Chatbot_Settings['submit_image'];
    } else {
        $submit_image = '';
    }
    if (isset($aimogen_Chatbot_Settings['submit_full'])) {
        $submit_full = $aimogen_Chatbot_Settings['submit_full'];
    } else {
        $submit_full = '';
    }
    if (isset($aimogen_Chatbot_Settings['compliance'])) {
        $compliance = $aimogen_Chatbot_Settings['compliance'];
    } else {
        $compliance = '';
    }
    if (isset($aimogen_Chatbot_Settings['select_prompt'])) {
        $select_prompt = $aimogen_Chatbot_Settings['select_prompt'];
    } else {
        $select_prompt = '';
    }
    if (isset($aimogen_Chatbot_Settings['background'])) {
        $background = $aimogen_Chatbot_Settings['background'];
    } else {
        $background = '#f7f7f9';
    }
    if (isset($aimogen_Chatbot_Settings['general_background'])) {
        $general_background = $aimogen_Chatbot_Settings['general_background'];
    } else {
        $general_background = '#ffffff';
    }
    if (isset($aimogen_Chatbot_Settings['user_font_color'])) {
        $user_font_color = $aimogen_Chatbot_Settings['user_font_color'];
    } else {
        $user_font_color = 'white';
    }
    if (isset($aimogen_Chatbot_Settings['user_background_color'])) {
        $user_background_color = $aimogen_Chatbot_Settings['user_background_color'];
    } else {
        $user_background_color = '#0084ff';
    }
    if (isset($aimogen_Chatbot_Settings['ai_font_color'])) {
        $ai_font_color = $aimogen_Chatbot_Settings['ai_font_color'];
    } else {
        $ai_font_color = 'black';
    }
    if (isset($aimogen_Chatbot_Settings['ai_background_color'])) {
        $ai_background_color = $aimogen_Chatbot_Settings['ai_background_color'];
    } else {
        $ai_background_color = '#f0f0f0';
    }
    if (isset($aimogen_Chatbot_Settings['input_border_color'])) {
        $input_border_color = $aimogen_Chatbot_Settings['input_border_color'];
    } else {
        $input_border_color = '#e1e3e6';
    }
    if (isset($aimogen_Chatbot_Settings['input_text_color'])) {
        $input_text_color = $aimogen_Chatbot_Settings['input_text_color'];
    } else {
        $input_text_color = '#000000';
    }
    if (isset($aimogen_Chatbot_Settings['persona_name_color'])) {
        $persona_name_color = $aimogen_Chatbot_Settings['persona_name_color'];
    } else {
        $persona_name_color = '#3c434a';
    }
    if (isset($aimogen_Chatbot_Settings['persona_role_color'])) {
        $persona_role_color = $aimogen_Chatbot_Settings['persona_role_color'];
    } else {
        $persona_role_color = '#728096';
    }
    if (isset($aimogen_Chatbot_Settings['input_placeholder_color'])) {
        $input_placeholder_color = $aimogen_Chatbot_Settings['input_placeholder_color'];
    } else {
        $input_placeholder_color = '#333333';
    }
    if (isset($aimogen_Chatbot_Settings['submit_color'])) {
        $submit_color = $aimogen_Chatbot_Settings['submit_color'];
    } else {
        $submit_color = '#55a7e2';
    }
    if (isset($aimogen_Chatbot_Settings['voice_color'])) {
        $voice_color = $aimogen_Chatbot_Settings['voice_color'];
    } else {
        $voice_color = '#55a7e2';
    }
    if (isset($aimogen_Chatbot_Settings['voice_color_activated'])) {
        $voice_color_activated = $aimogen_Chatbot_Settings['voice_color_activated'];
    } else {
        $voice_color_activated = '#55a7e2';
    }
    if (isset($aimogen_Chatbot_Settings['submit_text_color'])) {
        $submit_text_color = $aimogen_Chatbot_Settings['submit_text_color'];
    } else {
        $submit_text_color = '#ffffff';
    }
    if (isset($aimogen_Chatbot_Settings['instant_response'])) {
        $instant_response = $aimogen_Chatbot_Settings['instant_response'];
    } else {
        $instant_response = '';
    }
    if (isset($aimogen_Chatbot_Settings['auto_submit_voice'])) {
        $auto_submit_voice = $aimogen_Chatbot_Settings['auto_submit_voice'];
    } else {
        $auto_submit_voice = '';
    }
    if (isset($aimogen_Chatbot_Settings['chat_preppend_text'])) {
        $chat_preppend_text = $aimogen_Chatbot_Settings['chat_preppend_text'];
    } else {
        $chat_preppend_text = '';
    }
    if (isset($aimogen_Chatbot_Settings['user_message_preppend'])) {
        $user_message_preppend = $aimogen_Chatbot_Settings['user_message_preppend'];
    } else {
        $user_message_preppend = '';
    }
    if (isset($aimogen_Chatbot_Settings['ai_message_preppend'])) {
        $ai_message_preppend = $aimogen_Chatbot_Settings['ai_message_preppend'];
    } else {
        $ai_message_preppend = '';
    }
    if (isset($aimogen_Chatbot_Settings['ai_role'])) {
        $ai_role = $aimogen_Chatbot_Settings['ai_role'];
    } else {
        $ai_role = '';
    }
    if (isset($aimogen_Chatbot_Settings['ai_first_message'])) {
        $ai_first_message = $aimogen_Chatbot_Settings['ai_first_message'];
    } else {
        $ai_first_message = '';
    }
    if (isset($aimogen_Chatbot_Settings['ai_avatar'])) {
        $ai_avatar = $aimogen_Chatbot_Settings['ai_avatar'];
    } else {
        $ai_avatar = '';
    }
    if (isset($aimogen_Chatbot_Settings['user_avatar'])) {
        $user_avatar = $aimogen_Chatbot_Settings['user_avatar'];
    } else {
        $user_avatar = '';
    }
    if (isset($aimogen_Chatbot_Settings['chat_model'])) {
        $chat_model = $aimogen_Chatbot_Settings['chat_model'];
    } else {
        $chat_model = aimogen_get_default_model_name($aimogen_Main_Settings);
    }
    if (isset($aimogen_Chatbot_Settings['assistant_id'])) {
        $assistant_id = $aimogen_Chatbot_Settings['assistant_id'];
    } else {
        $assistant_id = '';
    }
    // The OpenAI Assistants API is retired: ignore a saved assistant so the model settings stay editable.
    $aimogen_assistants_retired = defined('AIMOGEN_ASSISTANTS_API_RETIRED') && AIMOGEN_ASSISTANTS_API_RETIRED;
    if ($aimogen_assistants_retired) {
        $assistant_id = '';
    }
    if (isset($aimogen_Chatbot_Settings['chatbot_icon'])) {
        $chatbot_icon = $aimogen_Chatbot_Settings['chatbot_icon'];
    } else {
        $chatbot_icon = '';
    }
    if (isset($aimogen_Chatbot_Settings['enable_file_uploads'])) {
        $enable_file_uploads = $aimogen_Chatbot_Settings['enable_file_uploads'];
    } else {
        $enable_file_uploads = 'off';
    }
    if (isset($aimogen_Chatbot_Settings['show_gdpr'])) {
        $show_gdpr = $aimogen_Chatbot_Settings['show_gdpr'];
    } else {
        $show_gdpr = '';
    }
    if (isset($aimogen_Chatbot_Settings['gdpr_notice'])) {
        $gdpr_notice = $aimogen_Chatbot_Settings['gdpr_notice'];
    } else {
        $gdpr_notice = "By using this chatbot, you consent to the collection and use of your data as outlined in our <a href='%%privacy_policy_url%%' target='_blank'>Privacy Policy</a>. Your data will only be used to assist with your inquiry.";
    }
    if (isset($aimogen_Chatbot_Settings['gdpr_checkbox'])) {
        $gdpr_checkbox = $aimogen_Chatbot_Settings['gdpr_checkbox'];
    } else {
        $gdpr_checkbox = "I agree to the terms.";
    }
    if (isset($aimogen_Chatbot_Settings['gdpr_button'])) {
        $gdpr_button = $aimogen_Chatbot_Settings['gdpr_button'];
    } else {
        $gdpr_button = "Start chatting";
    }
    if (isset($aimogen_Chatbot_Settings['god_preview'])) {
        $god_preview = $aimogen_Chatbot_Settings['god_preview'];
    } else {
        $god_preview = '';
    }
    if (isset($aimogen_Chatbot_Settings['enable_front_end'])) {
        $enable_front_end = $aimogen_Chatbot_Settings['enable_front_end'];
    } else {
        $enable_front_end = '';
    }
    if (isset($aimogen_Chatbot_Settings['window_location'])) {
        $window_location = $aimogen_Chatbot_Settings['window_location'];
    } else {
        $window_location = '';
    }
    if (isset($aimogen_Chatbot_Settings['window_width'])) {
        $window_width = $aimogen_Chatbot_Settings['window_width'];
    } else {
        $window_width = '';
    }
    if (isset($aimogen_Chatbot_Settings['chatbot_icon_html'])) {
        $chatbot_icon_html = $aimogen_Chatbot_Settings['chatbot_icon_html'];
    } else {
        $chatbot_icon_html = '';
    }
    if($assistant_id != '')
    {
        $assistant_found = false;
        if(is_array($all_assistants))
        {
            foreach($all_assistants as $myassistant)
            {
                if ($assistant_id == $myassistant->ID) 
                {
                    $assistant_found = true;
                }
            }
        }
        if($assistant_found === false)
        {
            $assistant_id = '';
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
               <?php esc_html_e( 'AI Chatbot', 'aimogen' ); ?>
            </div>
            <div class="aimogen-sidebar-nav">
               <nav class="nav-tab-wrapper">
                  <a href="#tab-0" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">⚙︎</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Bot Configuration", 'aimogen');?></span>
                  </a>
                  <a href="#tab-10" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">◉</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Bot Persona Manager", 'aimogen');?></span>
                  </a>
                  <a href="#tab-5" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">◍</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Global Chatbots", 'aimogen');?></span>
                  </a>
                  <a href="#tab-12" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">⧉</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("User Interface", 'aimogen');?></span>
                  </a>
                  <a href="#tab-1" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">◐</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Styling", 'aimogen');?></span>
                  </a>
                  <a href="#tab-3" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">⧖</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("More Settings", 'aimogen');?></span>
                  </a>
               </nav>
            </div>
            <div class="aimogen-sidebar-footer">
               <strong><?php esc_html_e( 'Need a quick start?', 'aimogen' ); ?></strong>
               <span><?php esc_html_e( '1. Set your chatbot from the settings.', 'aimogen' ); ?></span>
               <span><?php esc_html_e( '2. Enable "Global Chatbots" to show it on your entire site.', 'aimogen' ); ?></span>
               <span><?php esc_html_e( '3. Use the [aimogen-chat-form] shortcode to add it to specific pages.', 'aimogen' ); ?></span>
               <span>
                  <?php esc_html_e( 'Watch tutorials on', 'aimogen' ); ?>
                  <a href="https://www.youtube.com/channel/UCVLIksvzyk-D_oEdHab2Lgg" target="_blank" rel="noopener noreferrer">CodeRevolutionTV</a>
               </span>
            </div>
         </div>
      </aside>
      <div class="gs_popuptype_holder seo_pops aimogen-admin-main">
        <form autocomplete="off" id="myForm" method="post" action="<?php if(is_multisite() && is_network_admin()){echo '../options.php';}else{echo 'options.php';}?>">
        <div class="cr_autocomplete">
 <input type="password" id="PreventChromeAutocomplete" 
  name="PreventChromeAutocomplete" autocomplete="address-level4" />
</div>
<?php
    settings_fields('aimogen_option_group4');
    do_settings_sections('aimogen_option_group4');
    if (isset($_GET['settings-updated'])) {// phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>
<div id="message" class="updated">
<p class="cr_saved_notif"><strong>&nbsp;<?php echo esc_html__('Settings saved.', 'aimogen');?></strong></p>
</div>
<?php
}
?>
<div class="aimogen_class">
<div id="tab-0" class="tab-content">
<table class="widefat">
<tr><td>
        <h2><?php echo esc_html__("Bot AI Model/Assistant Settings:", 'aimogen');?></h2>
        </td></tr>
<?php if ($aimogen_assistants_retired) { $assistant_model = ''; ?>
        <tr style="display:none"><td colspan="2"><input type="hidden" id="assistant_id" name="aimogen_Chatbot_Settings[assistant_id]" value=""></td></tr>
<?php } else { ?>
        <tr>
    <td>
        <div>
            <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                <div class="bws_hidden_help_text cr_min_260px">
                <?php
                    echo esc_html__("Select the assistant to be used for chatbot. The model used when creating the bot will be used to create the content.", 'aimogen');
                    ?>
                </div>
            </div>
            <b><?php echo esc_html__("Bot Assistant Name (Using This Disables Chatbot Personas):", 'aimogen');?></b>   
    </td>
    <td class="cr_min_width_200">
    <select id="assistant_id" name="aimogen_Chatbot_Settings[assistant_id]" class="cr_width_full" onchange="assistantChanged();">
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
        if ($assistant_id == '') 
        {
            echo " selected";
        }
        echo '>' . esc_html__("Don't use assistants, use AI models instead", 'aimogen') . '</option>';
        foreach($all_assistants as $myassistant)
        {
            echo '<option value="' . esc_html($myassistant->ID) .'"';
            if ($assistant_id == $myassistant->ID) 
            {
                echo " selected";
            }
            echo '>' . esc_html($myassistant->post_title);
            echo '</option>';
        }
    }
}
$assistant_model = '';
if ($assistant_id != '')
{
    $assist = get_post( $assistant_id );
    if($assist !== null)
    {
        $ai_message_preppend = $assist->post_title;
        $chat_preppend_text = $assist->post_content;
        $ai_role = $assist->post_excerpt;
        $ai_first_message = get_post_meta($assistant_id, '_assistant_first_message', true);
        $assistant_model = get_post_meta($assistant_id, '_assistant_model', true);
        if(!empty($assistant_model))
        {
            $chat_model = $assistant_model;
        }
        $ai_avatar = get_post_thumbnail_id($assistant_id);
        if(empty($ai_avatar))
        {
            $ai_avatar = '';
        }
    }
}
?>
    </select>
    </td>
    </tr>
<?php } ?>
    <tr class="hideAssist">
    <td>
        <div>
            <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                <div class="bws_hidden_help_text cr_min_260px">
                <?php
                    echo esc_html__("Select if you want to enable file upload for the chatbot. Note that to use this feature, you will need an AI model which supports file search. Supported file types: .c, .cs, .cpp, .doc, .docx, .html, .java, .json, .md, .pdf, .php, .pptx, .py, .rb, .tex, .txt, .css, .js, .sh, .ts", 'aimogen');
                    ?>
                </div>
            </div>
            <b><?php echo esc_html__("Enable File Uploads To The Bot (Using AI Assistants File Search):", 'aimogen');?></b>   
    </td>
    <td class="cr_min_width_200">
    <select autocomplete="off" id="enable_file_uploads" name="aimogen_Chatbot_Settings[enable_file_uploads]" <?php 
    if ($assistant_id != '')
    {
        if(!empty($assistant_model))
        {
            if(!aimogen_is_retrieval_model($assistant_model, ''))
            {
                echo 'disabled title="Disabled when using AI Assistants which use models which don\'t support AI Retrieval"';
            }
        }
        else
        {
            echo 'disabled title="No AI model added to this assistant"';
        }
    }
?>class="cr_width_full">
        <option value="on" <?php if($enable_file_uploads == 'on'){echo ' selected';}?> ><?php echo esc_html__("On", 'aimogen');?></option>
        <option value="off" <?php if($enable_file_uploads == 'off'){echo ' selected';}?> ><?php echo esc_html__("Off", 'aimogen');?></option>
    </select>
    </td>
    </tr>
<?php
if ($assistant_id != '')
{
    echo '<tr><td colspan="2"><p class="cr_red">' . esc_html__("An AI Assistant is selected for the chatbot. In this case, the below settings are loaded directly from the Assistant configuration. You can manage these settings in the AI Assistant settings.", 'aimogen') . '</p></td></tr>';
}
?>
<tr>
    <td>
        <div>
            <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                <div class="bws_hidden_help_text cr_min_260px">
                <?php
                    echo esc_html__("Select the model to be used for chatbot.", 'aimogen');
                    ?>
                </div>
            </div>
            <b><?php echo esc_html__("Bot Model:", 'aimogen');?></b>   
    </td>
    <td class="cr_min_width_200">
    <select id="chat_model" name="aimogen_Chatbot_Settings[chat_model]" class="hideAssistantIDMain cr_width_full" <?php if ($assistant_id != ''){echo 'disabled title="Disabled when using AI Assistants"';}?> onchange="aimogen_check_vision();">
    <?php
$all_tool_models = aimogen_get_all_models_function();
foreach($all_models as $modelx)
{
echo '<option value="' . esc_html($modelx) .'"';
if ($chat_model == $modelx) 
{
echo " selected";
}
echo '>' . esc_html($modelx);
if(aimogen_is_vision_model($modelx, ''))
{
    echo esc_html__(" [Vision]", 'aimogen');
}
if(in_array($modelx, $all_tool_models))
{
    echo esc_html__(" [Tools]", 'aimogen');
}
echo esc_html(aimogen_get_model_provider($modelx));
echo '</option>';
}
?>
    </select>  
    </td>
    </tr>
    <tr><td colspan="2">
    <h2><?php echo esc_html__("Bot Configuration:", 'aimogen');?></h2>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the name of the bot. This will be prepended to each AI message. This is useful to teach the AI chatbot about its role and name. List of supported shortcodes: %%post_title%%, %%post_content%%, %%post_content_plain_text%%, %%post_excerpt%%, %%post_cats%%, %%post_tags%%, %%featured_image%%, %%blog_title%%, %%author_name%%, %%current_date_time%%, %%post_link%%, %%random_sentence%%, %%random_sentence2%%, %%user_name%%, %%user_email%%, %%user_display_name%%, %%user_role%%, %%user_id%%, %%user_firstname%%, %%user_lastname%%, %%user_url%%, %%user_description%%. You can also use custom fields (post meta) that it's assigned to posts using custom shortcodes in this format: %%!custom_field_slug!%%. You can also use custom user meta fields (user meta) which is assigned to users using custom shortcodes in this format: %%~custom_field_slug~%%. Example: if you wish to add data that is imported from the custom field post_data, you should use this shortcode: %%!post_data!%%. The length of this command should not be greater than the max token count set in the settings for the seed command - Update: %%related_questions_KEYWORD%% is also supported, to get a list of PAA questions for the KEYWORD you want to use. Update: nested shortcodes also supported (shortcodes generated by rules from other plugins).", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Bot Name:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea class="hideAssistantIDMain" <?php if ($assistant_id != ''){echo 'disabled title="Disabled when using Assistants" ';}else{echo 'name="aimogen_Chatbot_Settings[ai_message_preppend]" ';}?>id="ai_name" rows="2" placeholder="AI"><?php
    echo esc_textarea($ai_message_preppend);
?></textarea>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the role of the bot. This info is only informative, will appear only in the chatbot interface, is not sent to the AI writer. Be sure to add the role in the 'Chatbot Context' settings field, for it to take effect in the AI writer.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Bot Description:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea class="hideAssistantIDMain" <?php if ($assistant_id != ''){echo 'disabled title="Disabled when using Assistants" ';}else{echo 'name="aimogen_Chatbot_Settings[ai_role]" ';}?>id="ai_role" rows="2" placeholder="Bot description"><?php
    echo esc_textarea($ai_role);
?></textarea>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Add a context to the AI chatbot, so it knows how to act and how to respond to customers. You can define here the language, tone of voice and role of the bot. Any other settings will also be able to be defined here. This text will be preppended to each conversation, to teach the AI some additional info about you or its behavior. This text will not be displayed to users, it will be only sent to the chatbot. You can also use shortcodes in this field. List of supported shortcodes: %%post_title%%, %%post_content%%, %%post_content_plain_text%%, %%post_excerpt%%, %%post_cats%%, %%post_tags%%, %%featured_image%%, %%blog_title%%, %%author_name%%, %%current_date_time%%, %%post_link%%, %%random_sentence%%, %%random_sentence2%%, %%user_name%%, %%user_email%%, %%user_display_name%%, %%user_language%%, %%user_role%%, %%user_id%%, %%user_firstname%%, %%user_lastname%%, %%user_url%%, %%user_description%%. You can also use custom fields (post meta) that it's assigned to posts using custom shortcodes in this format: %%!custom_field_slug!%%. You can also use custom user meta fields (user meta) which is assigned to users using custom shortcodes in this format: %%~custom_field_slug~%%. Example: if you wish to add data that is imported from the custom field post_data, you should use this shortcode: %%!post_data!%%. The length of this command should not be greater than the max token count set in the settings for the seed command - Update: %%related_questions_KEYWORD%% is also supported, to get a list of PAA questions for the KEYWORD you want to use. Update: nested shortcodes also supported (shortcodes generated by rules from other plugins). Example of prompt to pretain the AI --- Article: \"%%post_content%%\" \n\n Discussion: \n\n", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Bot Context:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea class="hideAssistantIDMain" <?php if ($assistant_id != ''){echo 'disabled title="Disabled when using Assistants" ';}else{echo 'name="aimogen_Chatbot_Settings[chat_preppend_text]" ';}?>id="preppend_text" rows="6" placeholder="Example: Converse as if you were a Marketing Agency Assistant. Be friendly, creative. Respond only in English."><?php
    echo esc_textarea($chat_preppend_text);
?></textarea>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the name of the AI. This will be prepended to each AI message. This is useful to teach the AI chatbot about its role and name. List of supported shortcodes: %%post_title%%, %%post_content%%, %%post_content_plain_text%%, %%post_excerpt%%, %%post_cats%%, %%post_tags%%, %%featured_image%%, %%blog_title%%, %%author_name%%, %%current_date_time%%, %%post_link%%, %%random_sentence%%, %%random_sentence2%%, %%user_name%%, %%user_email%%, %%user_display_name%%, %%user_role%%, %%user_id%%, %%user_firstname%%, %%user_lastname%%, %%user_url%%, %%user_description%%. You can also use custom fields (post meta) that it's assigned to posts using custom shortcodes in this format: %%!custom_field_slug!%%. You can also use custom user meta fields (user meta) which is assigned to users using custom shortcodes in this format: %%~custom_field_slug~%%. Example: if you wish to add data that is imported from the custom field post_data, you should use this shortcode: %%!post_data!%%. The length of this command should not be greater than the max token count set in the settings for the seed command - Update: %%related_questions_KEYWORD%% is also supported, to get a list of PAA questions for the KEYWORD you want to use. Update: nested shortcodes also supported (shortcodes generated by rules from other plugins).", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Bot Initial Messages (One Per Line):", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea class="hideAssistantIDMain" <?php if ($assistant_id != ''){echo 'disabled title="Disabled when using Assistants" ';}else{echo 'name="aimogen_Chatbot_Settings[ai_first_message]" ';}?>rows="2" id="first_message_ai" placeholder="Hi! How can I help you?"><?php
    echo esc_textarea($ai_first_message);
?></textarea>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the avatar image of the AI. This will be shown in the chatbot interface.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Bot Avatar Image:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
<?php
$add_src = '';
if(is_numeric($ai_avatar))
{
    $att_src = wp_get_attachment_image_src( $ai_avatar, 'thumbnail', false );
    if ( $att_src && $att_src[0] != false )
    {
        $add_src = ' src="' . esc_url($att_src[0]) . '"';
    }
}
$image = '<div class="aimogen_gutenberg_input"><img id="aimogen-preview-image"' . $add_src . '/></div>';
echo wp_kses_post($image);?>
            <input type="hidden" <?php if ($assistant_id == ''){echo 'name="aimogen_Chatbot_Settings[ai_avatar]"';}?> id="aimogen_image_id" value="<?php echo esc_html($ai_avatar);?>" class="regular-text" />
            <input <?php if ($assistant_id != ''){echo 'disabled title="Disabled when using Assistants" ';}?>type='button' class="hideAssistantIDMain button-primary" value="<?php esc_attr_e( 'Select an avatar', 'aimogen' ); ?>" id="aimogen_media_manager"/>
            <input <?php if ($assistant_id != ''){echo 'disabled title="Disabled when using Assistants" ';}?>type='button' class="hideAssistantIDMain button-primary" value="<?php esc_attr_e( 'Clear avatar', 'aimogen' ); ?>" id="aimogen_media_clear"/>
                        
        </div>
        </td></tr>
        <tr><td colspan="2">
            <hr/>
        <h2><?php echo esc_html__("Select A Chatbot Persona: ", 'aimogen');?>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Click the persona you want to use in your chatbot and it will be selected and its values will be automatically filled in the settings fields from above. All you have to do afterwards, is to save settings and the chatbot persona will be applied to the chatbot!", 'aimogen');
?>
                        </div>
                    </div></h2><br/>
</td></tr>
<?php
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$aimogen_persona_page = isset($_GET['wpage']) && !empty($_GET['wpage']) ? sanitize_text_field( wp_unslash($_GET['wpage'])) : 1;
$aimogen_personas = new WP_Query(array(
    'post_type' => 'aimogen_personas',
    'posts_per_page' => 12,
    'paged' => $aimogen_persona_page,
    'order' => 'DESC',
    'orderby' => 'date',
    'post_status' => 'any'
));
if ($assistant_id != '')
{
    echo '<tr><td colspan="2">' . esc_html__("Chatbot personas are not available when AI Assistants are used, as in this case, the persona configuration is loaded from the AI Assistant configuration. To use AI Personas, disable AI Assistants in the 'Bot Assistant Name' settings field.", 'aimogen') . '</td></tr>';
}
else
{
?>
<tr><td colspan="2">
<div class="row" id="aimogen-templates-panel">
<?php
if(!$aimogen_personas->have_posts())
{
    echo '&nbsp;&nbsp;&nbsp;' . esc_html__("No chatbot personas added. Add them in the 'Manage Chatbot Personas' tab.", 'aimogen');
}
else
{
    foreach ($aimogen_personas->posts as $aimogen_persona)
    {
        echo '<div class="aimogen-col-lg-3"><div class="aimogen-chat-boxes aimogen-text-center"><div class="aimogen-card" onclick="aimogen_select_persona(' . esc_html($aimogen_persona->ID) . ');"><div class="aimogen-card-body">';
        $att_src = get_the_post_thumbnail_url( $aimogen_persona->ID, 'thumbnail' );
        if ( $att_src )
        {
            echo '<div class="aimogen-widget-user-image"><img alt="User Avatar" class="ai-user-avatar aimogen-rounded-circle" src="' . esc_url($att_src) . '"></div>';
        }
        else
        {
            echo '<div class="aimogen-widget-user-image">' . esc_html__("No avatar added", 'aimogen') . '</div>';
        }
        echo '<div class="aimogen-template-title"><h6 class="aimogen-number-font">' . esc_html($aimogen_persona->post_title) . '</h6></div><div class="aimogen-template-info"><p class="aimogen-text-muted">' . esc_html($aimogen_persona->post_excerpt) . '</p></div>';
        echo '</div></div></div></div>';
    }
}
?>
</div>
<?php
if($aimogen_personas->have_posts() && $aimogen_personas->max_num_pages > 1)
{
?>
<div class="aimogen-paginate">
    <?php
    echo esc_html__("Page: ", 'aimogen') . wp_kses_post(paginate_links( array(
        'base'         => admin_url('admin.php?page=aimogen_chatbot_panel&wpage=%#%'),
        'total'        => $aimogen_personas->max_num_pages,
        'current'      => $aimogen_persona_page,
        'format'       => '?wpage=%#%',
        'show_all'     => false,
        'prev_next'    => true,
        'add_args'     => false,
    )));
    ?>
</div>
<?php
}
?>
</td>
</tr>
<?php
}
?>
</table>
</div>
<div id="tab-5" class="tab-content">
<table class="widefat">
    <tr><td colspan="2">
    <h2><?php echo esc_html__("Global Chatbots Settings:", 'aimogen');?></h2>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to inject the chatbot globally, to the entire front end and/or back end of your site.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Inject Chatbot Globally To Your Site:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
<select id="enable_front_end" onchange="aimogen_global_changed();" name="aimogen_Chatbot_Settings[enable_front_end]" >
<?php
echo '<option' . ($enable_front_end == 'off' ? ' selected': '') . ' value="off">Off</option>';
echo '<option' . ($enable_front_end == 'front' ? ' selected': '') . ' value="front">Front End</option>';
echo '<option' . ($enable_front_end == 'back' ? ' selected': '') . ' value="back">Back End</option>';
echo '<option' . ($enable_front_end == 'both' ? ' selected': '') . ' value="both">Front End & Back End</option>';
?>
</select>
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select where you want to show the embedded chatbot.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chatbot Location:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
<select id="window_location" name="aimogen_Chatbot_Settings[window_location]" >
<?php
echo '<option' . ($window_location == 'bottom-right' ? ' selected': '') . ' value="bottom-right">Bottom Right</option>';
echo '<option' . ($window_location == 'bottom-left' ? ' selected': '') . ' value="bottom-left">Bottom Left</option>';
echo '<option' . ($window_location == 'top-right' ? ' selected': '') . ' value="top-right">Top Right</option>';
echo '<option' . ($window_location == 'top-left' ? ' selected': '') . ' value="top-left">Top Left</option>';
?>
</select>
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the width of the chatbot form embedded. Default is 460px", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chatbot Width:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
<input type="text" id="window_width" name="aimogen_Chatbot_Settings[window_width]" class="cr_width_full" value="<?php echo esc_html($window_width);?>" placeholder="400px">
        </div>
        </td></tr>
        <tr class="hideInject"><td colspan="2">
    <h2><?php echo esc_html__("Chatbot Icon Settings:", 'aimogen');?></h2>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set a icon which will open the chatbot.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chatbot Open Icon:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
    <input type="radio" name="aimogen_Chatbot_Settings[chatbot_icon]" value="0"<?php
    if ($chatbot_icon == '0')
        echo ' checked ';
?>><img src="<?php echo esc_url(plugins_url('icons/0.png', __FILE__));?>" width="32" height="32"><br>
    <input type="radio" name="aimogen_Chatbot_Settings[chatbot_icon]" value="1"<?php
    if ($chatbot_icon == '1')
        echo ' checked ';
?>><img src="<?php echo esc_url(plugins_url('icons/1.png', __FILE__));?>" width="32" height="32"><br>
    <input type="radio" name="aimogen_Chatbot_Settings[chatbot_icon]" value="2"<?php
    if ($chatbot_icon == '2')
        echo ' checked ';
?>><img src="<?php echo esc_url(plugins_url('icons/2.png', __FILE__));?>" width="32" height="32"><br>
    <input type="radio" name="aimogen_Chatbot_Settings[chatbot_icon]" value="3"<?php
    if ($chatbot_icon == '3')
        echo ' checked ';
?>><img src="<?php echo esc_url(plugins_url('icons/3.png', __FILE__));?>" width="32" height="32"><br>
    <input type="radio" name="aimogen_Chatbot_Settings[chatbot_icon]" value="4"<?php
    if ($chatbot_icon == '4')
        echo ' checked ';
?>><img src="<?php echo esc_url(plugins_url('icons/4.png', __FILE__));?>" width="32" height="32"><br>
    <input type="radio" name="aimogen_Chatbot_Settings[chatbot_icon]" value="5"<?php
    if ($chatbot_icon == '5')
        echo ' checked ';
?>><img src="<?php echo esc_url(plugins_url('icons/5.png', __FILE__));?>" width="32" height="32"><br>
    <input type="radio" name="aimogen_Chatbot_Settings[chatbot_icon]" value="6"<?php
    if ($chatbot_icon == '6')
        echo ' checked ';
?>><img src="<?php echo esc_url(plugins_url('icons/6.png', __FILE__));?>" width="32" height="32"><br>
    <input type="radio" name="aimogen_Chatbot_Settings[chatbot_icon]" value="7"<?php
    if ($chatbot_icon == '7')
        echo ' checked ';
?>><img src="<?php echo esc_url(plugins_url('icons/7.png', __FILE__));?>" width="32" height="32"><br>
    <input type="radio" name="aimogen_Chatbot_Settings[chatbot_icon]" value="8"<?php
    if ($chatbot_icon == '8')
        echo ' checked ';
?>><img src="<?php echo esc_url(plugins_url('icons/8.png', __FILE__));?>" width="32" height="32"><br>
    <input type="radio" name="aimogen_Chatbot_Settings[chatbot_icon]" value="9"<?php
    if ($chatbot_icon == '9')
        echo ' checked ';
?>><img src="<?php echo esc_url(plugins_url('icons/9.png', __FILE__));?>" width="32" height="32"><br>
    <input type="radio" name="aimogen_Chatbot_Settings[chatbot_icon]" value="x"<?php
    if ($chatbot_icon == 'x')
        echo ' checked ';
?>><?php echo esc_html__("Your Own HTML Or Image URL:", 'aimogen');?><input type="text" value="<?php echo esc_attr($chatbot_icon_html);?>" placeholder="Your HTML content" name="aimogen_Chatbot_Settings[chatbot_icon_html]" />
        </div>
        </td></tr>
</table>
</div>
<div id="tab-12" class="tab-content">
<table class="widefat">
<tr><td>
        <h2><?php echo esc_html__("User Related Settings:", 'aimogen');?></h2>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the name of the user. This will be prepended to each user message. This is useful to teach the AI chatbot about its role and name. List of supported shortcodes: %%post_title%%, %%post_content%%, %%post_content_plain_text%%, %%post_excerpt%%, %%post_cats%%, %%post_tags%%, %%featured_image%%, %%blog_title%%, %%author_name%%, %%current_date_time%%, %%post_link%%, %%random_sentence%%, %%random_sentence2%%, %%user_name%%, %%user_email%%, %%user_display_name%%, %%user_role%%, %%user_id%%, %%user_firstname%%, %%user_lastname%%, %%user_url%%, %%user_description%%. You can also use custom fields (post meta) that it's assigned to posts using custom shortcodes in this format: %%!custom_field_slug!%%. You can also use custom user meta fields (user meta) which is assigned to users using custom shortcodes in this format: %%~custom_field_slug~%%. Example: if you wish to add data that is imported from the custom field post_data, you should use this shortcode: %%!post_data!%%. The length of this command should not be greater than the max token count set in the settings for the seed command - Update: %%related_questions_KEYWORD%% is also supported, to get a list of PAA questions for the KEYWORD you want to use. Update: nested shortcodes also supported (shortcodes generated by rules from other plugins).", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("User Name:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="2" name="aimogen_Chatbot_Settings[user_message_preppend]" placeholder="User"><?php
    echo esc_textarea($user_message_preppend);
?></textarea>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the avatar image of the User. This will be shown in the chatbot interface.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("User Avatar Image:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
<?php
$add_src = '';
if(is_numeric($user_avatar))
{
    $att_src = wp_get_attachment_image_src( $user_avatar, 'thumbnail', false );
    if ( $att_src && $att_src[0] != false )
    {
        $add_src = ' src="' . esc_url($att_src[0]) . '"';
    }
}
        $image = '<div class="aimogen_gutenberg_input"><img id="aimogen-preview-image-user"' . $add_src . '/></div>';
        echo wp_kses_post($image); ?>
            <input type="hidden" name="aimogen_Chatbot_Settings[user_avatar]" id="aimogen_image_id_user" value="<?php echo esc_html($user_avatar);?>" class="regular-text" />
            <input type='button' class="button-primary" value="<?php esc_attr_e( 'Select an avatar', 'aimogen' ); ?>" id="aimogen_media_manager_user"/>
            <input type='button' class="button-primary" value="<?php esc_attr_e( 'Clear avatar', 'aimogen' ); ?>" id="aimogen_media_clear_user"/>
                        
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to use the user's avatar if a logged in user is found to be using the chatbot.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Use User Avatar If A Logged In User Using The Chatbot:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                <input type="checkbox" id="user_account_avatar" name="aimogen_Chatbot_Settings[user_account_avatar]"<?php
    if ($user_account_avatar == 'on')
    {
        echo ' checked ';
    }
?>>
        </div>
        </td></tr>
<tr><td colspan="2">
    <h2><?php echo esc_html__("Chatbot Interface:", 'aimogen');?></h2>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the placeholder text of the chat input. The default is: empty.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Input Placeholder:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Chatbot_Settings[placeholder]" placeholder="Enter your chat message here"><?php
    echo esc_textarea($placeholder);
?></textarea>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the text of the submit button. The default is: Submit", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Input Submit Button Text:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Chatbot_Settings[submit]" placeholder="Submit"><?php
    echo esc_textarea($submit);
?></textarea>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the image URL which will be used for the submit button. Note that if you set this, it will overwrite the submit button text, which instead will be used as image alt tag and title.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Input Submit Button Image URL:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="url" name="aimogen_Chatbot_Settings[submit_image]" placeholder="Submit button image URL" value="<?php echo esc_html($submit_image);?>" />
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set if you want to show full width buttons.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Full Width Buttons:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
<input type="checkbox" id="submit_full" name="aimogen_Chatbot_Settings[submit_full]"<?php
    if ($submit_full == 'on')
    {
        echo ' checked ';
    }
?>>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the text of the prompt selection placeholder. The default is: Please select a prompt", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Text For Prompt Templates Selection:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Chatbot_Settings[select_prompt]" placeholder="Please select a prompt"><?php
    echo esc_textarea($select_prompt);
?></textarea>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the compliance text which will be shown at the bottom of the chatbot (default is empty)", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Compliance Text:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <textarea rows="1" name="aimogen_Chatbot_Settings[compliance]" placeholder="Compliance text"><?php
    echo esc_textarea($compliance);
?></textarea>
        </div>
        </td></tr>
        </table>
</div>
<div id="tab-10" class="tab-content">
<h2><?php echo esc_html__("Manage Chatbot Personas:", 'aimogen');?></h2>
<br/>
        <button href="#" id="aimogen_sync_personas" class="page-title-action button-primary"><?php
        echo esc_html__("Sync Personas", 'aimogen');
        ?></button>
        <button id="aimogen_manage_personas" class="page-title-action button-primary"><?php
        echo esc_html__("Add New Persona", 'aimogen');
        ?></button>
        <button id="aimogen_backup_personas" class="page-title-action button-primary"><?php
        echo esc_html__("Backup/Restore Personas", 'aimogen');
        ?></button>
        <button href="#" id="aimogen_delete_selected_personas" class="page-title-action button-primary"><?php
        echo esc_html__("Delete Selected Personas", 'aimogen');
        ?></button>
        <button href="#" id="aimogen_deleteall_personas" class="page-title-action button-primary"><?php
        echo esc_html__("Delete All Personas", 'aimogen');
        ?></button>
        <?php
if($aimogen_personas->have_posts()){
    echo '<br><br>' . esc_html__('All personas', 'aimogen') . ' (' . esc_html($aimogen_personas->found_posts) . ')<br>';
}
?>
<table class="wp-list-table widefat fixed striped table-view-list posts">
    <thead>
    <tr>
        <th class="manage-column column-cb check-column aimogen-tdcol" scope="col"><input class="aimogen-chk" type="checkbox" id="checkedAll"></th>
        <th scope="col"><?php
        echo esc_html__("Name", 'aimogen');
        ?></th>
        <th scope="col"><?php
        echo esc_html__("Role", 'aimogen');
        ?></th>
        <th scope="col"><?php
        echo esc_html__("Avatar", 'aimogen');
        ?></th>
        <th scope="col"><?php
        echo esc_html__("ID", 'aimogen');
        ?></th>
        <th scope="col"><?php
        echo esc_html__("Date", 'aimogen');
        ?></th>
        <th scope="col"><?php
        echo esc_html__("Manage", 'aimogen');
        ?></th>
    </tr>
    </thead>
    <tbody>
    <?php
    if($aimogen_personas->have_posts())
    {
        foreach ($aimogen_personas->posts as $aimogen_persona)
        {
            ?>
            <tr>
                <td><input class="aimogen-select-persona" id="aimogen-select-<?php echo esc_html($aimogen_persona->ID);?>" type="checkbox" name="ids[]" value="<?php echo esc_html($aimogen_persona->ID);?>"></td>
                <td><a href="<?php echo esc_url(get_edit_post_link($aimogen_persona->ID));?>" class="aimogen-persona-content"><?php echo esc_html($aimogen_persona->post_title);?></a></td>
                <td><?php echo esc_html($aimogen_persona->post_excerpt);?></td>
                <td><?php $avatar = get_the_post_thumbnail_url($aimogen_persona->ID, 'thumbnail'); if($avatar === false){echo 'N/A';}else{echo '<img class="openai-chat-avatar" src="' . esc_url($avatar) . '" alt="avatar"/>';}?></td>
                <td><?php echo esc_html($aimogen_persona->ID);?></td>
                <td><?php echo esc_html($aimogen_persona->post_date)?></td>
                <td>
                <div class="cr_center">
                <a class="button button-small" href="<?php echo esc_url(get_edit_post_link($aimogen_persona->ID));?>"><?php echo esc_html__("Edit", 'aimogen');?></a>
                <button class="button button-small aimogen_duplicate_persona" id="aimogen_duplicate_persona_<?php echo esc_html($aimogen_persona->ID);?>" data-id="<?php echo esc_html($aimogen_persona->ID);?>"><?php echo esc_html__("Duplicate", 'aimogen');?></button>
                <button class="button button-small button-link-delete aimogen_delete_persona" id="aimogen_delete_persona_<?php echo esc_html($aimogen_persona->ID);?>" delete-id="<?php echo esc_html($aimogen_persona->ID);?>"><?php echo esc_html__("Delete", 'aimogen');?></button>
                <button class="button button-small aimogen_convert_persona" id="aimogen_convert_persona_<?php echo esc_html($aimogen_persona->ID);?>" data-id="<?php echo esc_html($aimogen_persona->ID);?>" disabled aria-disabled="true" title="<?php echo esc_attr__('Converting would create a new Assistant, which is disabled.', 'aimogen'); ?>"><?php echo esc_html__("Convert to Assistant Disabled", 'aimogen');?></button>
                </div>
            </td>
            </tr>
            <?php
        }
    }
    else
    {
        echo '<tr><td colspan="7">' . esc_html__("No chatbot personas added. You can add more using the 'Add New Persona' button from above.", 'aimogen') . '</td></tr>';
    }
    ?>
    </tbody>
</table>
<?php
if($aimogen_personas->have_posts() && $aimogen_personas->max_num_pages > 1)
{
?>
<div class="aimogen-paginate">
    <?php
    echo esc_html__("Page: ", 'aimogen') . wp_kses_post(paginate_links( array(
        'base'         => admin_url('admin.php?page=aimogen_chatbot_panel&wpage=%#%'),
        'total'        => $aimogen_personas->max_num_pages,
        'current'      => $aimogen_persona_page,
        'format'       => '?wpage=%#%',
        'show_all'     => false,
        'prev_next'    => true,
        'add_args'     => false,
    )));
    ?>
</div>
<?php
}
?>
<br/></hr/><br/>
</div>
<div id="tab-1" class="tab-content">
    <table class="widefat">
    <tr><td colspan="2">
    <h2><?php echo esc_html__("AI Chatbot Default Styling Options:", 'aimogen');?></h2>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to show the chatbot header.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Show Chatbot Header:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select id="show_header" name="aimogen_Chatbot_Settings[show_header]" onchange="headerChanged();" >
<?php
echo '<option'.($show_header == 'show' ? ' selected': '').' value="show">Show</option>';
echo '<option'.($show_header == 'hide' ? ' selected': '').' value="hide">Hide</option>';
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to show the Chat Log TXT or PDF File Download Button.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Show Chat Log File Download Button:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select id="show_dltxt" name="aimogen_Chatbot_Settings[show_dltxt]" onchange="txtbutChanged();" >
<?php
echo '<option'.($show_dltxt == 'show' ? ' selected': '').' value="show">Show</option>';
echo '<option'.($show_dltxt == 'hide' ? ' selected': '').' value="hide">Hide</option>';
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to show the Text-To-Speech Mute Button.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Show Text-To-Speech Mute Button:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select
<?php 
if (!isset($aimogen_Chatbot_Settings['chatbot_text_speech']) || $aimogen_Chatbot_Settings['chatbot_text_speech'] == 'off' || $aimogen_Chatbot_Settings['chatbot_text_speech'] == '' ) 
{
    echo ' disabled title="' . esc_html__("Text-To-Speech feature needs to be active for this feature to work", 'aimogen') . '"';
}
?> id="show_mute" name="aimogen_Chatbot_Settings[show_mute]" onchange="mutebutChanged();" >
<?php
echo '<option'.($show_mute == 'show' ? ' selected': '').' value="show">Show</option>';
echo '<option'.($show_mute == 'hide' ? ' selected': '').' value="hide">Hide</option>';
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to show the Disable Internet Access Button.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Show Disable Internet Access Button:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select
<?php 
if(!isset($aimogen_Main_Settings['internet_chat_short']) || $aimogen_Main_Settings['internet_chat_short'] != 'on')
{
    echo ' disabled title="' . esc_html__("You need to enable Internet Access For Chatbots for this to work", 'aimogen') . '"';
}
?> id="show_internet" name="aimogen_Chatbot_Settings[show_internet]" onchange="internetChanged();" >
<?php
echo '<option'.($show_internet == 'show' ? ' selected': '').' value="show">Show</option>';
echo '<option'.($show_internet == 'hide' ? ' selected': '').' value="hide">Hide</option>';
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the default Disable Internet Access Button Default State.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Disable Internet Access Button Default State:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select
<?php 
if(!isset($aimogen_Main_Settings['internet_chat_short']) || $aimogen_Main_Settings['internet_chat_short'] != 'on')
{
    echo ' disabled title="' . esc_html__("You need to enable Internet Access For Chatbots for this to work", 'aimogen') . '"';
}
?> id="show_internet_default" name="aimogen_Chatbot_Settings[show_internet_default]">
<?php
echo '<option'.($show_internet_default == 'on' ? ' selected': '').' value="on">On</option>';
echo '<option'.($show_internet_default == 'off' ? ' selected': '').' value="off">Off</option>';
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to show the Chat Clearing Button.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Show Chat Clearing Button:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select id="show_clear" name="aimogen_Chatbot_Settings[show_clear]" onchange="clearbutChanged();" >
<?php
echo '<option'.($show_clear == 'show' ? ' selected': '').' value="show">Show</option>';
echo '<option'.($show_clear == 'hide' ? ' selected': '').' value="hide">Hide</option>';
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the chat font size of the chatbot form. Default is 1em", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Font Size:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select id="font_size" name="aimogen_Chatbot_Settings[font_size]" onchange="fontSizeChanged();" >
<?php
echo '<option'.($font_size == '1em' ? ' selected': '').' value="1em">1em</option>';
for($i = 10; $i <= 30; $i++){
    echo '<option'.($font_size == $i . 'px' ? ' selected': '').' value="'.esc_html($i).'px">'.esc_html($i).'px</option>';
}
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the width of the chatbot form. For full width, you can set 100% (default value). You can also set values in pixels, like: 400px", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Form Width:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="text" id="width" name="aimogen_Chatbot_Settings[width]" value="<?php echo esc_html($width);?>" placeholder="100%" onchange="widthChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the height of the chatbot form. Default is auto. You can set values in pixels, like: 400px", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Form Height:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="text" id="height" name="aimogen_Chatbot_Settings[height]" value="<?php echo esc_html($height);?>" placeholder="auto" onchange="heightChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the min-height of the chatbot form (when the form is resized, this is the minimum height it will be allowed to get. Default is 250px. You can set values in pixels, like: 400px", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Form Min-Height:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="text" id="minheight" name="aimogen_Chatbot_Settings[minheight]" value="<?php echo esc_html($minheight);?>" placeholder="250px" onchange="minheightChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the width of the chatbot top avatar.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Top Avatar Width:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="text" id="topavatar_width" name="aimogen_Chatbot_Settings[topavatar_width]" value="<?php echo esc_html($topavatar_width);?>" placeholder="44px">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the height of the chatbot top avatar.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Top Avatar Height:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="text" id="topavatar_height" name="aimogen_Chatbot_Settings[topavatar_height]" value="<?php echo esc_html($topavatar_height);?>" placeholder="44px">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the width of the chatbot conversation avatar.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Conversation Avatar Width:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="text" id="convavatar_width" name="aimogen_Chatbot_Settings[convavatar_width]" value="<?php echo esc_html($convavatar_width);?>" placeholder="40px">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the height of the chatbot conversation avatar.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Conversation Avatar Height:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="text" id="convavatar_height" name="aimogen_Chatbot_Settings[convavatar_height]" value="<?php echo esc_html($convavatar_height);?>" placeholder="40px">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the width of the chatbot bubbles.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chat Bubble Width:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select id="bubble_width" name="aimogen_Chatbot_Settings[bubble_width]" class="cr_width_full" onchange="bubbleChanged()">
<?php
echo '<option' . (($bubble_width == 'full' || empty($bubble_width)) ? ' selected': '') . ' value="full">' . esc_html__("Full Width", 'aimogen') . '</option>';
echo '<option' . ($bubble_width == 'auto' ? ' selected': '') . ' value="auto">' . esc_html__("Resize To Text Width", 'aimogen') . '</option>';
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the alignment of the chatbot bubbles.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Bot Avatar/Chat Bubble Alignment:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select id="bubble_alignment" name="aimogen_Chatbot_Settings[bubble_alignment]" class="cr_width_full" onchange="bubbleAlignChanged()">
<?php
echo '<option' . (($bubble_alignment == 'left' || empty($bubble_alignment)) ? ' selected': '') . ' value="left">' . esc_html__("Left", 'aimogen') . '</option>';
echo '<option' . ($bubble_alignment == 'right' ? ' selected': '') . ' value="right">' . esc_html__("Right", 'aimogen') . '</option>';
echo '<option' . ($bubble_alignment == 'center' ? ' selected': '') . ' value="center">' . esc_html__("Center", 'aimogen') . '</option>';
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the alignment of the user bubbles.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("User Avatar/Chat Bubble Alignment:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select id="bubble_user_alignment" name="aimogen_Chatbot_Settings[bubble_user_alignment]" class="cr_width_full" onchange="bubbleUserAlignChanged()">
<?php
echo '<option' . (($bubble_user_alignment == 'left' || empty($bubble_user_alignment)) ? ' selected': '') . ' value="left">' . esc_html__("Left", 'aimogen') . '</option>';
echo '<option' . ($bubble_user_alignment == 'right' ? ' selected': '') . ' value="right">' . esc_html__("Right", 'aimogen') . '</option>';
echo '<option' . ($bubble_user_alignment == 'center' ? ' selected': '') . ' value="center">' . esc_html__("Center", 'aimogen') . '</option>';
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to show the chatbot avatar in the conversation?", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Show AI Chatbot Avatar In Conversation:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select id="show_ai_avatar" name="aimogen_Chatbot_Settings[show_ai_avatar]" class="cr_width_full" onchange="showAiAvatarChanged();" >
<?php
echo '<option'.($show_ai_avatar == 'show' ? ' selected': '').' value="show">Show</option>';
echo '<option'.($show_ai_avatar == 'hide' ? ' selected': '').' value="hide">Hide</option>';
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to show the chatbot avatar in the conversation?", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Show User Chatbot Avatar In Conversation:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <select id="show_user_avatar" name="aimogen_Chatbot_Settings[show_user_avatar]" class="cr_width_full" onchange="showUserAvatarChanged();" >
<?php
echo '<option'.($show_user_avatar == 'show' ? ' selected': '').' value="show">Show</option>';
echo '<option'.($show_user_avatar == 'hide' ? ' selected': '').' value="hide">Hide</option>';
?>
                    </select>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set your own custom header text for the chatbot.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chatbot Custom Header Text:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
<?php
          $settings = array(
            'textarea_name' => 'aimogen_Chatbot_Settings[custom_header]',
            'media_buttons' => true,
            'quicktags' => true,
            'tabindex' => '4',
            'editor_height' => 80,
            'teeny' => false
          );
          wp_editor( $custom_header, 'custom_header', $settings );
?>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set your own custom footer text for the chatbot.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chatbot Custom Footer Text:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
<?php
          $settings = array(
            'textarea_name' => 'aimogen_Chatbot_Settings[custom_footer]',
            'media_buttons' => true,
            'quicktags' => true,
            'tabindex' => '4',
            'editor_height' => 80,
            'teeny' => false
          );
          wp_editor( $custom_footer, 'custom_footer', $settings );
?>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set your own custom CSS code for the chatbot.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chatbot Custom CSS Code:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
<?php
          $settings = array(
            'textarea_name' => 'aimogen_Chatbot_Settings[custom_css]',
            'media_buttons' => true,
            'quicktags' => true,
            'tabindex' => '4',
            'editor_height' => 80,
            'teeny' => false
          );
          wp_editor( $custom_css, 'custom_css', $settings );
?>
        </div>
        </td></tr>
        <tr><td colspan="2"><h2><?php echo esc_html__("AI Chatbot Coloring Options:", 'aimogen');?></h2></td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the background color of the chatbot form. Default is #f7f7f9", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Form Background Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="general_background" name="aimogen_Chatbot_Settings[general_background]" value="<?php echo esc_html($general_background);?>" onchange="backgroundChanged2()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the background color of the chatbot form. Default is #f7f7f9", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Input Background Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="background" name="aimogen_Chatbot_Settings[background]" value="<?php echo esc_html($background);?>" onchange="backgroundChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the font color of the user chatbot form. Default is white", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("User Font Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="user_font_color" name="aimogen_Chatbot_Settings[user_font_color]" value="<?php echo esc_html($user_font_color);?>" onchange="userfontcolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the font color of the user baloon chatbot form. Default is #0084ff", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("User Baloon Background Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="user_background_color" name="aimogen_Chatbot_Settings[user_background_color]" value="<?php echo esc_html($user_background_color);?>" onchange="userbackgroundcolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the font color of the AI chatbot form. Default is black", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("AI Font Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="ai_font_color" name="aimogen_Chatbot_Settings[ai_font_color]" value="<?php echo esc_html($ai_font_color);?>" onchange="aifontcolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the font color of the AI baloon chatbot form. Default is #f0f0f0", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("AI Baloon Background Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="ai_background_color" name="aimogen_Chatbot_Settings[ai_background_color]" value="<?php echo esc_html($ai_background_color);?>" onchange="aibackgroundcolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the border color for the input field. Default is #e1e3e6", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Input Border Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="input_border_color" name="aimogen_Chatbot_Settings[input_border_color]" value="<?php echo esc_html($input_border_color);?>" onchange="bordercolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the text color for the input field. Default is #e1e3e6", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Input Text Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="input_text_color" name="aimogen_Chatbot_Settings[input_text_color]" value="<?php echo esc_html($input_text_color);?>" onchange="inputtextcolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the placeholder color for the input field. Default is #e1e3e6", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Input Placeholder Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="input_placeholder_color" name="aimogen_Chatbot_Settings[input_placeholder_color]" value="<?php echo esc_html($input_placeholder_color);?>" onchange="inputplaceholdercolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the persona name color for the input field. Default is #3c434a", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Persona Name Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="persona_name_color" name="aimogen_Chatbot_Settings[persona_name_color]" value="<?php echo esc_html($persona_name_color);?>" onchange="personanamecolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the persona role color for the input field. Default is #3c434a", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Persona Role Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="persona_role_color" name="aimogen_Chatbot_Settings[persona_role_color]" value="<?php echo esc_html($persona_role_color);?>" onchange="personarolecolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the color of the submit button. Default is #55a7e2", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Submit Button Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="submit_color" name="aimogen_Chatbot_Settings[submit_color]" value="<?php echo esc_html($submit_color);?>" onchange="submitcolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the text color of the submit button. Default is #55a7e2", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Submit Button Text Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="submit_text_color" name="aimogen_Chatbot_Settings[submit_text_color]" value="<?php echo esc_html($submit_text_color);?>" onchange="submittextcolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the color of the voice button. Default is #55a7e2", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Voice Button Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="voice_color" name="aimogen_Chatbot_Settings[voice_color]" value="<?php echo esc_html($voice_color);?>" onchange="voicecolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the color of the voice button when activated. Default is #55a7e2", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Voice Button Activated Color:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="color" id="voice_color_activated" name="aimogen_Chatbot_Settings[voice_color_activated]" value="<?php echo esc_html($voice_color_activated);?>" onchange="voicecolorChanged()">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select the looks of your chatbot.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Chatbot Theme:", 'aimogen');?></b><br/>
                    </div>
                    </td><td>
                    <div>
                    <select id="chat_theme" name="aimogen_Chatbot_Settings[chat_theme]" onchange="themeChanged();" class="cr_width_full">
<?php
$paged = 1;
$posts_per_page = 100; 
do {
    $args = array(
        'post_type'      => 'aimogen_themes', 
        'posts_per_page' => $posts_per_page,  
        'order'          => 'DESC',         
        'orderby'        => 'date',        
        'post_status'    => 'any',          
        'paged'          => $paged,          
    );
    $aimogen_themes = new WP_Query($args);
    if ($aimogen_themes->have_posts()) {
        foreach ($aimogen_themes->posts as $aimogen_theme) {
            echo '<option' . ($chat_theme == $aimogen_theme->ID ? ' selected' : '') . 
                ' value="' . esc_html($aimogen_theme->ID) . '">' . 
                esc_html($aimogen_theme->post_title) . '</option>';
        }
    }
    $paged++; 
    wp_reset_postdata(); 
} while ($aimogen_themes->have_posts());
echo '<option'.($chat_theme == '' ? ' selected': '').' value="">No Change</option>';
echo '<option'.($chat_theme == 'light' ? ' selected': '').' value="light">Light</option>';
echo '<option'.($chat_theme == 'dark' ? ' selected': '').' value="dark">Dark</option>';
echo '<option'.($chat_theme == 'midnight' ? ' selected': '').' value="midnight">Midnight</option>';
echo '<option'.($chat_theme == 'sunrise' ? ' selected': '').' value="sunrise">Sunrise</option>';
echo '<option'.($chat_theme == 'ocean' ? ' selected': '').' value="ocean">Ocean</option>';
echo '<option'.($chat_theme == 'forest' ? ' selected': '').' value="forest">Forest</option>';
echo '<option'.($chat_theme == 'winter' ? ' selected': '').' value="winter">Winter</option>';
echo '<option'.($chat_theme == 'twilight' ? ' selected': '').' value="twilight">Twilight</option>';
echo '<option'.($chat_theme == 'desert' ? ' selected': '').' value="desert">Desert</option>';
echo '<option'.($chat_theme == 'cosmic' ? ' selected': '').' value="cosmic">Cosmic</option>';
echo '<option'.($chat_theme == 'rose' ? ' selected': '').' value="rose">Rose</option>';
echo '<option'.($chat_theme == 'tropical' ? ' selected': '').' value="tropical">Tropical</option>';
echo '<option'.($chat_theme == 'facebook' ? ' selected': '').' value="facebook">Facebook</option>';
echo '<option'.($chat_theme == 'twitter' ? ' selected': '').' value="twitter">Twitter</option>';
echo '<option'.($chat_theme == 'instagram' ? ' selected': '').' value="instagram">Instagram</option>';
echo '<option'.($chat_theme == 'whatsapp' ? ' selected': '').' value="whatsapp">WhatsApp</option>';
echo '<option'.($chat_theme == 'linkedin' ? ' selected': '').' value="linkedin">LinkedIn</option>';
if($aimogen_themes->have_posts())
{
    foreach ($aimogen_themes->posts as $aimogen_theme)
    {
        echo '<option'.($chat_theme == $aimogen_theme->ID ? ' selected': '').' value="' . esc_attr($aimogen_theme->ID) . '">'. esc_html($aimogen_theme->post_title) . '</option>';
    }
}
?>
                    </select>
        </div>
        </td></tr>
        <tr><td colspan="2">
    <h2><?php echo esc_html__("Chatbot Theme Management:", 'aimogen');?></h2>
        </td></tr>
        <tr><td>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Save new color themes from current color settings.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Save New Theme From Current Colors:", 'aimogen');?></b></td>
        <td>
                    <button href="#" id="aimogen_save_theme" class="page-title-action button-primary"><?php
        echo esc_html__("Save New Theme", 'aimogen');
        ?></button>
        </td></tr>
        <tr><td>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Delete an existing theme from the listed themes.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Delete Existing Theme:", 'aimogen');?></b></td>
        <td>
<?php     
if($aimogen_themes->have_posts())
{
    echo '<select id="chat_theme_delete" class="cr_width_60p">';
    echo '<option value="" selected disabled>'. esc_html__("Select a theme to delete", 'aimogen') . '</option>';
    foreach ($aimogen_themes->posts as $aimogen_theme)
    {
        echo '<option value="' . esc_attr($aimogen_theme->ID) . '">'. esc_html($aimogen_theme->post_title) . '</option>';
    }
    echo '</select>';
}
else
{
    echo '<select id="chat_theme_delete" class="cr_width_60p">';
    echo '<option value="" selected disabled>'. esc_html__("No saved themes available", 'aimogen') . '</option>';
    echo '</select>';
}
?>
    <button href="#"<?php if(!$aimogen_themes->have_posts()){ echo ' disabled';}?> id="aimogen_delete_theme button-primary" class="cr_float_right page-title-action"><?php
        echo esc_html__("Delete Selected Theme", 'aimogen');
        ?></button>
        </td></tr>
    </table>
</div>
<div id="tab-3" class="tab-content">
<table class="widefat">
    <tr><td colspan="2">
    <h2><?php echo esc_html__("AI Chatbot Settings:", 'aimogen');?></h2>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to make the chatbot respond with full text or do you want to enable response streaming, which is the recommended method to be used. In this case, the response will appear in real time, as it is generated by the AI (similar to ChatGPT). You can also use a typing effect, so text will appear gradually, but in this case, the response will start to appear only after the AI sent the full response to the plugin. This is also required for the text-to-speech feature of the plugin.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Enable Chatbot Instant Responses:", 'aimogen');?></b>
<?php
if(aimogen_starts_with($chat_model, 'gpt-5-pro') && $instant_response == 'stream')
{
    echo '<span class="cr_red"> ' . esc_html__("Note: GPT-5-Pro models do not support response streaming. Please select another option.", 'aimogen') . '</span>';
}
?>
                    </div>
                    </td><td>
                    <div>
        <select id="instant_response" name="aimogen_Chatbot_Settings[instant_response]" class="cr_width_full" onchange="instantResponseChanged();">
    <?php
echo '<option' . ($instant_response == 'on' ? ' selected': '') . ' value="on">'. esc_html__("Instant Response", 'aimogen') . '</option>';
if (!isset($aimogen_Main_Settings['app_id'])) 
{
    $aimogen_Main_Settings['app_id'] = '';
}
$appids = preg_split('/\r\n|\r|\n/', trim($aimogen_Main_Settings['app_id']));
$appids = array_filter($appids);
if(empty($appids))
{
$token = '';
}
else
{
$token = $appids[array_rand($appids)];
}
//echo '<option' . ($instant_response == 'stream' ? ' selected': '') . ' value="stream">'. esc_html__("Response Streaming (Recommended)", 'aimogen') . '</option>';
echo '<option' . ($instant_response == 'off' ? ' selected': '') . ' value="off">'. esc_html__("Typewriter Effect", 'aimogen') . '</option>';
?>
    </select>  
        </div>
        </td></tr>
        <tr class="hideVoice"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to automatically submit form after speech recognition is complete.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Enable Chat Auto-Submit On Voice Input Completion:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                <input type="checkbox" id="auto_submit_voice" name="aimogen_Chatbot_Settings[auto_submit_voice]"<?php
    if ($auto_submit_voice == 'on')
        echo ' checked ';
?>>
        </div>
        </td></tr>
    <tr><td colspan="2">
    <h2><?php echo esc_html__("GDPR Settings:", 'aimogen');?></h2>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Select if you want to show a GDPR data protection overlay on chatbots before users can start using them.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Require GDPR Consent Before Users Can Access The Chatbot:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                <input type="checkbox" id="show_gdpr" name="aimogen_Chatbot_Settings[show_gdpr]"<?php
    if ($show_gdpr == 'on')
        echo ' checked ';
?>>
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the chatbot consent text. You can use the following shortcode here: %%privacy_policy_url%% - the default is: By using this chatbot, you consent to the collection and use of your data as outlined in our <a href='%%privacy_policy_url%%' target='_blank'>Privacy Policy</a>. Your data will only be used to assist with your inquiry.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Privacy Policy Notice:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="text" id="gdpr_notice" name="aimogen_Chatbot_Settings[gdpr_notice]" class="cr_width_full" value="<?php echo esc_html($gdpr_notice);?>" placeholder="Privacy policy notice">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the chatbot consent checkbox label. The default is: I agree to the terms.", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Privacy Policy Consent Checkbox Label:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="text" id="gdpr_checkbox" name="aimogen_Chatbot_Settings[gdpr_checkbox]" class="cr_width_full" value="<?php echo esc_html($gdpr_checkbox);?>" placeholder="Privacy policy checkbox label">
        </div>
        </td></tr>
        <tr><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">
<?php
    echo esc_html__("Set the chatbot consent button text. The default is: Start chatting", 'aimogen');
?>
                        </div>
                    </div>
                    <b><?php echo esc_html__("Privacy Policy Consent Button Text:", 'aimogen');?></b>
                    </div>
                    </td><td>
                    <div>
                    <input type="text" id="gdpr_button" name="aimogen_Chatbot_Settings[gdpr_button]" class="cr_width_full" value="<?php echo esc_html($gdpr_button);?>" placeholder="Privacy policy button text">
        </div>
        </td></tr>
</table>
</div>
</div>
    <div><p class="crsubmit"><input type="submit" name="btnSubmit" id="btnSubmit" class="button button-primary" onclick="if(hasRedBorder()){event.preventDefault();alert('Bot Workflow Configuration String contains errors, please fix it in the \'Bot Workflows\' tab!');}else{unsaved = false;}" value="<?php echo esc_html__("Save Settings", 'aimogen');?>"/></p></div>
    </form>
</div>
</div>
</div>
<div id="mymodalfzr" class="codemodalfzr">
    <div class="codemodalfzr-content">
        <div class="codemodalfzr-header">
            <span id="aimogen_close" class="codeclosefzr">&times;</span>
            <h2><span class="cr_color_white"><?php echo esc_html__("Add New Persona", 'aimogen');?></span></h2>
        </div>
        <div class="codemodalfzr-body">
        <div class="table-responsive">
        <form action="#" method="post" autocomplete="off" id="aimogen_personas_form">
            <br/>
            <input type="hidden" name="action" value="aimogen_personas">
            <input type="hidden" name="nonce" value="<?php echo esc_html(wp_create_nonce('aimogen_personas'));?>">
            <h1><strong><?php echo esc_html__("Add New Persona:", 'aimogen');?></strong></h1>
            <h4><?php echo esc_html__("Persona Name*", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the name of this persona.", 'aimogen');
            ?>
        </div>
        </div></h4>
            <textarea rows="1" id="aimogen-persona-title" name="aimogen-persona-title" class="aimogen-full-size" placeholder="Persona name" required></textarea>
            <br/>
            <h4><?php echo esc_html__("Persona Role", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the role of this persona.", 'aimogen');
            ?>
        </div>
        </div></h4>
            <textarea rows="1" id="aimogen-persona-description" name="aimogen-persona-description" class="aimogen-full-size" placeholder="Persona role"></textarea>
            <br/>
            <h4><?php echo esc_html__("Persona Context Prompt*", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the prompt which will be sent to the AI. Add a context to the AI chatbot, so it knows how to act and how to respond to customers. You can define here the language, tone of voice and role of the AI persona. Any other settings will also be able to be defined here. This text will be preppended to each conversation, to teach the AI some additional info about you or its behavior. This text will not be displayed to users, it will be only sent to the chatbot. You can also use shortcodes in this field. List of supported shortcodes: %%post_title%%, %%post_content%%, %%post_content_plain_text%%, %%post_excerpt%%, %%post_cats%%, %%post_tags%%, %%featured_image%%, %%blog_title%%, %%author_name%%, %%current_date_time%%, %%post_link%%, %%random_sentence%%, %%random_sentence2%%, %%user_name%%, %%user_email%%, %%user_display_name%%, %%user_role%%, %%user_id%%, %%user_firstname%%, %%user_lastname%%, %%user_url%%, %%user_description%%. You can also use custom fields (post meta) that it's assigned to posts using custom shortcodes in this format: %%!custom_field_slug!%%. You can also use custom user meta fields (user meta) which is assigned to users using custom shortcodes in this format: %%~custom_field_slug~%%. Example: if you wish to add data that is imported from the custom field post_data, you should use this shortcode: %%!post_data!%%. The length of this command should not be greater than the max token count set in the settings for the seed command - Update: %%related_questions_KEYWORD%% is also supported, to get a list of PAA questions for the KEYWORD you want to use. Update: nested shortcodes also supported (shortcodes generated by rules from other plugins).", 'aimogen');
            ?>
        </div>
        </div></h4>
        <textarea rows="4"  id="aimogen-persona-prompt" name="aimogen-persona-prompt" class="aimogen-full-size" placeholder="Persona context prompt" required></textarea>
            <br/>
            <h4><?php echo esc_html__("Persona First Message", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the first message of this persona.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <textarea rows="4"  id="aimogen-persona-first-message" name="aimogen-persona-first-message" class="aimogen-full-size" placeholder="Persona first message"></textarea>
        <br/>
            <h4><?php echo esc_html__("Persona AI Model", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the AI model to be used by the persona.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <select id="aimogen-persona-model" name="aimogen-persona-model" class="aimogen-full-size">
    <?php
foreach($all_models as $modelx)
{
echo '<option value="' . esc_html($modelx) .'"';
echo '>' . esc_html($modelx);
if(aimogen_is_vision_model($modelx, ''))
{
    echo esc_html__(" (Vision)", 'aimogen');
}
echo esc_html(aimogen_get_model_provider($modelx));
echo '</option>';
}
?>
    </select>
            <br/>
            <h4><?php echo esc_html__("Persona Avatar", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the avatar of the chatbot persona.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <div class="aimogen_gutenberg_input"><img id="aimogen-preview-image-new"/></div>
            <input type="hidden" name="aimogen-persona-avatar" id="aimogen_image_id_new" value="" />
            <input type='button' class="button-primary" value="<?php esc_attr_e( 'Select an avatar', 'aimogen' ); ?>" id="aimogen_media_manager_new"/>
            <input type='button' class="button-primary" value="<?php esc_attr_e( 'Clear avatar', 'aimogen' ); ?>" id="aimogen_media_clear_new"/>
      <br/><br/>
<hr/>
      <button id="aimogen-personas-save-button" class="button button-primary"><?php echo esc_html__("Save", 'aimogen');?></button>
   <div class="aimogen-personas-success"></div>
   <br/>
</form>
            </div>
        </div>  
    </div>
</div>

<div id="mymodalfzr_backup" class="codemodalfzr">
    <div class="codemodalfzr-content">
        <div class="codemodalfzr-header">
            <span id="aimogen_close_backup" class="codeclosefzr">&times;</span>
            <h2><span class="cr_color_white"><?php echo esc_html__("Backup/Restore Personas", 'aimogen');?></span></h2>
        </div>
        <div class="codemodalfzr-body">
        <div class="table-responsive">
        <br/>
<?php
$aimogenMaxFileSize = wp_max_upload_size();
?>
<hr/>
<div class="aimogen-loader-bubble">
<h3 class="margin5"><?php echo esc_html__("Restore Personas From File", 'aimogen');?>:
<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
    <div class="bws_hidden_help_text cr_min_260px">
        <?php
        echo esc_html__("Hit this button and you can restore personas from file.", 'aimogen');
        ?>
    </div>
</div></h3>
<div class="aimogen_persona_upload_form">
    <table class="form-table">
        <tbody>
        <tr>
            <th scope="row"><?php
        echo esc_html__("Backup File (*.json)", 'aimogen');
        ?></th>
            <td>
                <input type="file" id="aimogen_persona_upload" accept=".json">
            </td>
        </tr>
        <tr>
            <th scope="row"><?php
        echo esc_html__("Overwrite Existing", 'aimogen');
        ?></th>
            <td>
                <input type="checkbox" id="aimogen_overwrite" value="on">
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div class="aimogen_upload_success aimogen_none margin5 colorgr"><?php
        echo esc_html__("File uploaded successfully you can view it in the persona listing tab.", 'aimogen');
        ?></div>
                <div class="aimogen_progress aimogen_none"><span></span><small><?php
        echo esc_html__("Uploading", 'aimogen');
        ?></small></div>
                <div class="aimogen-error-msg"></div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <button class="button button-primary aimogen_block_input" id="aimogen_persona_button"><?php echo esc_html__("Import Personas From File", 'aimogen');?></button><br>
                <p class="cr_center"><?php
        echo esc_html__("Maximum upload file size", 'aimogen');
        ?>: <?php echo esc_html(size_format($aimogenMaxFileSize));?>
                </p>
            </td>
        </tr>
        </tbody>
    </table>
</div>
</div>
<br/>
<hr/>
<div class="aimogen-loader-bubble">
    <div>
            <h3>
               <?php echo esc_html__('Backup Current Personas To File:', 'aimogen');?>
               <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                  <div class="bws_hidden_help_text cr_min_260px">
                     <?php
                        echo esc_html__("Hit this button and you can backup the current personas to file.", 'aimogen');
                        ?>
                  </div>
               </div>
            </h3>
            <form method="post" onsubmit="return confirm('Are you sure you want to download personas to file?');"><input name="aimogen_nonce" type="hidden" value="<?php echo esc_html(wp_create_nonce('aimogen_personas'));?>"><input name="aimogen_download_personas_to_file" type="submit" class="button button-primary aimogen_block_input" value="Backup Personas To File"></form>
         </div>
</div>
<br/>
<hr/>
<div class="aimogen-loader-bubble">
<h3 class="margin5"><?php echo esc_html__("Import Default Personas (This Can Take For A While)", 'aimogen');?>:
<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
    <div class="bws_hidden_help_text cr_min_260px">
        <?php
        echo esc_html__("Hit this button and the plugin will create the default personas which come bundled with the plugin.", 'aimogen');
        ?>
    </div>
</div></h3>
<table class="form-table">
        <tbody>
        <tr>
            <td colspan="2">
                <button class="button button-primary aimogen_block_input" id="aimogen_persona_default_button"><?php echo esc_html__("Import Default Personas", 'aimogen');?></button><br>
            </td>
        </tr>
        </tbody>
</table>
</div>
    <hr/>
            </div>
        </div>  
    </div>
</div>
<hr/>
    <div class="wrap">
    <h2 class="cr_image_center"><?php echo esc_html__("Chatbot Preview", 'aimogen');?></h2>
<?php
$preview_settings = array( 'live_preview' => 'yes', 'temperature' => '', 'top_p' => '', 'presence_penalty' => '', 'frequency_penalty' => '', 'model' => '', 'instant_response' => '', 'show_in_window' => 'off' );
if($god_preview == 'on')
{
    $preview_settings['enable_god_mode'] = 'yes';
}
// ignore, as it is a safe shortcode
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo aimogen_chat_shortcode($preview_settings);
?>
    </div>
    <br/><br/>
    <hr/>
    <div class="cr_image_center"><?php echo esc_html__("To add the chat bot to your website, please include the shortcode [aimogen-chat-form] in the desired location on your site.", 'aimogen');?></div>
<?php
}
function aimogen_expand_chatbot_rules($aimogen_chat_json)
{
    $rules  = json_decode($aimogen_chat_json);
    if($rules == false)
    {
        return '';
    }
    $output = '';
    $cont   = 0;
    if (!empty($rules)) {
        foreach ($rules as $dataid => $value) 
        {
            $uniqum = $value->index;
            $data = $value->data;
            $uniq = uniqid();
            if(empty($data->rule_description))
            {
                $data->rule_description = $uniqum;
            }
            $output .= '<div class="cr_center aiuniq-' . esc_html($uniq) . '"><input type="text" id="' . $uniqum . 'rule_description" onchange="anyNewChatChanged();" placeholder="Rule ID" value="' . esc_html($data->rule_description) . '" class="cr_width_full"/></div>
                        <div class="cr_center aiuniq-' . esc_html($uniq) . '"><textarea rows="1" data-id="' . $value->index . '" id="' . $uniqum . 'shortcode" onchange="anyNewChatChanged();" placeholder="' . esc_html__('Input the chatbot shortcode which will be embedded globally to your site', 'aimogen') . '" class="chatbotShortcodeImportant cr_width_full" required>' . esc_textarea(stripslashes($data->shortcode)) . '</textarea></div>
                        <div class="cr_center aiuniq-' . esc_html($uniq) . '">
                              <input type="button" id="mybtnchatfzr' . esc_html($cont) . '" value="Settings" onclick="document.getElementById(\'mymodalchatfzr' . esc_html($cont) . '\').style.display = \'block\';">
                              <div id="mymodalchatfzr' . esc_html($cont) . '" class="codemodalfzr">
                                 <div class="codemodalfzr-content">
                                    <div class="codemodalfzr-header">
                                       <span id="aimogen_chat_close' . esc_html($cont) . '" class="codeclosefzr" onclick="document.getElementById(\'mymodalchatfzr' . esc_html($cont) . '\').style.display = \'none\';">&times;</span>
                                       <h2><span class="cr_color_white">' . esc_html__("Rule ID ", 'aimogen') . esc_html(stripslashes($dataid)) . '</span>&nbsp;' . esc_html__("Advanced Settings", 'aimogen') . '</h2>
                                    </div>
                                    <div class="codemodalfzr-body">
                                       <div class="table-responsive">
                                          <table class="responsive table cr_main_table_nowr">
                                             
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Set a list of URL where to not show the chatbot. You can enter multiple URLs, each on a new line.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Do Not Show The Chatbot On These URLs:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                        <textarea rows="2" id="' . $uniqum . 'not_show_urls" onchange="anyNewChatChanged();" placeholder="URL list, each on a new line">' . esc_textarea($data->not_show_urls) . '</textarea>
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Set a list of URL only where to show the chatbot. You can enter multiple URLs, each on a new line. If you enter a list of URLs, the chatbot will be shown only on these URls and not on any other URLs from your site.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Show The Chatbot Only On These URLs:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                        <textarea rows="2" id="' . $uniqum . 'only_show_urls" onchange="anyNewChatChanged();" placeholder="URL list, each on a new line">' . esc_textarea($data->only_show_urls) . '</textarea>
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Set the hour period of each day, when you want to show the chatbot embedded on your site. Your current server time is: ", 'aimogen') . gmdate("h:i A") . '
                        </div>
                    </div>
                    <b>' . esc_html__("Show The Chatbot Between Specific Hours Each Day:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <input type="time" id="' . $uniqum . 'min_time" onchange="anyNewChatChanged();" value="' . esc_attr($data->min_time) . '" placeholder="Show the Chatbot Only After This Hour"> - <input type="time" id="' . $uniqum . 'max_time" value="' . esc_attr($data->max_time) . '" placeholder="Show the Chatbot Only Before This Hour">
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Set the days of the week, when you want to always show the chatbot (regardless of the above hour limitations).", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Days When To Always Show The Chatbot:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'always_show" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">' . 
'<option' . (in_array('Monday', $data->always_show) ? ' selected': '') . ' value="Monday">Monday</option>' . 
'<option' . (in_array('Tuesday', $data->always_show) ? ' selected': '') . ' value="Tuesday">Tuesday</option>' .
'<option' . (in_array('Wednesday', $data->always_show) ? ' selected': '') . ' value="Wednesday">Wednesday</option>' . 
'<option' . (in_array('Thursday', $data->always_show) ? ' selected': '') . ' value="Thursday">Thursday</option>' .
'<option' . (in_array('Friday', $data->always_show) ? ' selected': '') . ' value="Friday">Friday</option>' .
'<option' . (in_array('Saturday', $data->always_show) ? ' selected': '') . ' value="Saturday">Saturday</option>' .
'<option' . (in_array('Sunday', $data->always_show) ? ' selected': '') . ' value="Sunday">Sunday</option>' .
'</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Set the days of the week, when you want to never show the chatbot.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Days When To Never Show The Chatbot:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'never_show" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">' . 
'<option' . (in_array('Monday', $data->never_show) ? ' selected': '') . ' value="Monday">Monday</option>' .
'<option' . (in_array('Tuesday', $data->never_show) ? ' selected': '') . ' value="Tuesday">Tuesday</option>' .
'<option' . (in_array('Wednesday', $data->never_show) ? ' selected': '') . ' value="Wednesday">Wednesday</option>' .
'<option' . (in_array('Thursday', $data->never_show) ? ' selected': '') . ' value="Thursday">Thursday</option>' .
'<option' . (in_array('Friday', $data->never_show) ? ' selected': '') . ' value="Friday">Friday</option>' .
'<option' . (in_array('Saturday', $data->never_show) ? ' selected': '') . ' value="Saturday">Saturday</option>' .
'<option' . (in_array('Sunday', $data->never_show) ? ' selected': '') . ' value="Sunday">Sunday</option>' .
'</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the WordPress content where to not show the chatbot.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Do Not Show The Chatbot On This WordPress Content:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple  id="' . $uniqum . 'no_show_content_wp" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->no_show_content_wp ) ? $data->no_show_content_wp : [ '*' ];
$output .= aimogen_get_wordpress_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the WordPress content only where to show the chatbot.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Show The Chatbot Only On This WordPress Content:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'show_content_wp" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->show_content_wp ) ? $data->show_content_wp : [ '*' ];
$output .= aimogen_get_wordpress_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the languages for which the chatbot will not be shown.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Do Not Show The Chatbot For These Languages:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'no_show_locales" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->no_show_locales ) ? $data->no_show_locales : [ '' ];
$output .= aimogen_get_locales_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the languages for only which the chatbot will be shown.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Show The Chatbot Only For These Languages:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'show_locales" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->show_locales ) ? $data->show_locales : [ '' ];
$output .= aimogen_get_locales_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the user roles for which the chatbot will not be shown.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Do Not Show The Chatbot For These User Roles:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'no_show_roles" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->no_show_roles ) ? $data->no_show_roles : [ '' ];
$output .= aimogen_get_user_roles_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the user roles for only which the chatbot will be shown.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Show The Chatbot Only For These User Roles:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'show_roles" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->show_roles ) ? $data->show_roles : [ '' ];
$output .= aimogen_get_user_roles_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the devices for which the chatbot will not be shown.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Do Not Show The Chatbot For These Devices:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'no_show_devices" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->no_show_devices ) ? $data->no_show_devices : [ '' ];
$output .= aimogen_get_devices_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the devices for only which the chatbot will be shown.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Show The Chatbot Only For These Devices:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'show_devices" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->show_devices ) ? $data->show_devices : [ '' ];
$output .= aimogen_get_devices_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the Operating Systems for which the chatbot will not be shown.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Do Not Show The Chatbot For These Operating Systems:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'no_show_oses" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->no_show_oses ) ? $data->no_show_oses : [ '' ];
$output .= aimogen_get_oses_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the Operating Systems for only which the chatbot will be shown.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Show The Chatbot Only For These Operating Systems:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'show_oses" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->show_oses ) ? $data->show_oses : [ '' ];
$output .= aimogen_get_oses_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the Browsers for which the chatbot will not be shown.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Do Not Show The Chatbot For These Browsers:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'no_show_browsers" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->no_show_browsers ) ? $data->no_show_browsers : [ '' ];
$output .= aimogen_get_browsers_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the Browsers for only which the chatbot will be shown.", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Show The Chatbot Only For These Browsers:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div>
                    <select multiple id="' . $uniqum . 'show_browsers" onchange="anyNewChatChanged();" class="resize_vertical cr_width_full">';
$selected = is_array( $data->show_browsers ) ? $data->show_browsers : [ '' ];
$output .= aimogen_get_browsers_content($selected);
$output .= '</select>  
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the IP Addresses for which the chatbot will not be shown. List of IP addresses or IP ranges. Examples: 46.33.233.31, 46.0-46.1", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Do Not Show The Chatbot For These IP Addresses:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div><textarea rows="2" id="' . $uniqum . 'no_show_ips" onchange="anyNewChatChanged();" placeholder="' . esc_html__("IP Addresses / Ranges", 'aimogen') . '">' . esc_textarea($data->no_show_ips) . '</textarea>
        </div>
        </td></tr>
        <tr class="hideInject"><td>
        <div>
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                                        <div class="bws_hidden_help_text cr_min_260px">' . esc_html__("Select the IP Addresses for only which the chatbot will be shown. List of IP addresses or IP ranges. Examples: 46.33.233.31, 46.0-46.1", 'aimogen') . '
                        </div>
                    </div>
                    <b>' . esc_html__("Show The Chatbot Only For These IP Addresses:", 'aimogen') . '</b>
                    </div>
                    </td><td>
                    <div><textarea rows="2" id="' . $uniqum . 'show_ips" onchange="anyNewChatChanged();" placeholder="' . esc_html__("IP Addresses / Ranges", 'aimogen') . '">' . esc_textarea($data->show_ips) . '</textarea>
        </div>
        </td></tr>
                                            </table>
                                        </div>
                                    </div>
                            <div class="codemodalfzr-footer">
                                <br/>
                                <h3 class="cr_inline">Aimogen Chatbot Injection</h3><span id="aimogen_chat_ok' . esc_html($cont) . '" class="codeokfzr cr_inline" onclick="document.getElementById(\'mymodalchatfzr' . esc_html($cont) . '\').style.display = \'none\';">OK&nbsp;</span>
                                <br/><br/>
                            </div>
                                 </div>
                                </div>
                            </div>
                        <div class="cr_center aiuniq-' . esc_html($uniq) . '"><span data-id="' . esc_html($uniq) . '" class="wpaimogen-delete">X</span></div>';
            $cont++;
        }
    }
    return $output;
}
?>
