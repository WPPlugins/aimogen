<?php
defined('ABSPATH') or die();  
function aimogen_admin_settings()
{
   if(!function_exists('is_plugin_active'))
   {
         require_once ABSPATH . 'wp-admin/includes/plugin.php';
   }
   ?>
<div class="wp-header-end"></div>
<div class="ai-display-grid aimogen-client-settings-wrapper">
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
               <?php esc_html_e( 'Aimogen Control Center', 'aimogen' ); ?>
            </div>
            <div class="aimogen-sidebar-nav">
               <nav class="nav-tab-wrapper">
                  <a href="#tab-1" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">❖</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Welcome", 'aimogen');?></span>
                  </a>
                  <a href="#tab-2" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">⚿</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("API Keys", 'aimogen');?></span>
                  </a>
                  <a href="#tab-7" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">⚙</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("General Settings", 'aimogen');?></span>
                  </a>
                  <?php if (function_exists('aimogen_lite_render_settings_nav')) { aimogen_lite_render_settings_nav(); } ?>
               </nav>
            </div>
            <div class="aimogen-sidebar-footer">
               <strong><?php esc_html_e( 'Need a quick start?', 'aimogen' ); ?></strong>
               <span><?php esc_html_e( '1. Connect your favorite AI.', 'aimogen' ); ?></span>
               <span><?php esc_html_e( '2. Tune general behavior.', 'aimogen' ); ?></span>
               <span><?php esc_html_e( '3. Start generating content.', 'aimogen' ); ?></span>
               <span>
                  <?php esc_html_e( 'Watch tutorials on', 'aimogen' ); ?>
                  <a href="https://www.youtube.com/channel/UCVLIksvzyk-D_oEdHab2Lgg" target="_blank" rel="noopener noreferrer">CodeRevolutionTV</a>
               </span>
            </div>
         </div>
      </aside>
      <section class="aimogen-admin-main">
<div class="aimogen-tab-content">
      <form id="myForm" method="post" class="form-table" action="<?php if(is_multisite() && is_network_admin()){echo '../options.php';}else{echo 'options.php';}?>">
      <div class="aimogen-inner-wrapper settings-dashboard">
         <div class="cr_autocomplete">
            <input type="password" id="PreventChromeAutocomplete" 
               name="PreventChromeAutocomplete" autocomplete="on" />
         </div>
         <?php
            settings_fields('aimogen_option_group');
            do_settings_sections('aimogen_option_group');
            $aimogen_Main_Settings = get_option('aimogen_Main_Settings', false);
            
            if (isset($aimogen_Main_Settings['enable_detailed_logging'])) {
                $enable_detailed_logging = $aimogen_Main_Settings['enable_detailed_logging'];
            } else {
                $enable_detailed_logging = '';
            }
            if (isset($aimogen_Main_Settings['enable_logging'])) {
                $enable_logging = $aimogen_Main_Settings['enable_logging'];
            } else {
                $enable_logging = '';
            }
            if (isset($aimogen_Main_Settings['app_id'])) {
                $app_id = $aimogen_Main_Settings['app_id'];
            } else {
                $app_id = '';
            }
            if (isset($aimogen_Main_Settings['stability_app_id'])) {
                $stability_app_id = $aimogen_Main_Settings['stability_app_id'];
            } else {
                $stability_app_id = '';
            }
            if (isset($aimogen_Main_Settings['midjourney_app_id'])) {
                $midjourney_app_id = $aimogen_Main_Settings['midjourney_app_id'];
            } else {
                $midjourney_app_id = '';
            }
            if (isset($aimogen_Main_Settings['replicate_app_id'])) {
                $replicate_app_id = $aimogen_Main_Settings['replicate_app_id'];
            } else {
                $replicate_app_id = '';
            }
            if (isset($aimogen_Main_Settings['ideogram_app_id'])) {
                $ideogram_app_id = $aimogen_Main_Settings['ideogram_app_id'];
            } else {
                $ideogram_app_id = '';
            }
            if (isset($aimogen_Main_Settings['azure_endpoint'])) {
                $azure_endpoint = $aimogen_Main_Settings['azure_endpoint'];
            } else {
                $azure_endpoint = '';
            }
            if (isset($aimogen_Main_Settings['azure_api_selector_embeddings'])) {
                $azure_api_selector_embeddings = $aimogen_Main_Settings['azure_api_selector_embeddings'];
            } else {
                $azure_api_selector_embeddings = '';
            }
            if (isset($aimogen_Main_Settings['azure_api_selector_dalle3'])) {
                $azure_api_selector_dalle3 = $aimogen_Main_Settings['azure_api_selector_dalle3'];
            } else {
                $azure_api_selector_dalle3 = '';
            }
            if (isset($aimogen_Main_Settings['azure_api_selector_assistants'])) {
                $azure_api_selector_assistants = $aimogen_Main_Settings['azure_api_selector_assistants'];
            } else {
                $azure_api_selector_assistants = '';
            }
            if (isset($aimogen_Main_Settings['azure_api_selector_batch'])) {
                $azure_api_selector_batch = $aimogen_Main_Settings['azure_api_selector_batch'];
            } else {
                $azure_api_selector_batch = '';
            }
            if (isset($aimogen_Main_Settings['azure_api_selector'])) {
                $azure_api_selector = $aimogen_Main_Settings['azure_api_selector'];
            } else {
                $azure_api_selector = '';
            }
            if (isset($aimogen_Main_Settings['app_id_claude'])) {
                $app_id_claude = $aimogen_Main_Settings['app_id_claude'];
            } else {
                $app_id_claude = '';
            }
            if (isset($aimogen_Main_Settings['custom_models'])) {
                $custom_models = $aimogen_Main_Settings['custom_models'];
            } else {
                $custom_models = '';
            }
            if (isset($aimogen_Main_Settings['app_id_groq'])) {
                $app_id_groq = $aimogen_Main_Settings['app_id_groq'];
            } else {
                $app_id_groq = '';
            }
            if (isset($aimogen_Main_Settings['app_id_nvidia'])) {
                $app_id_nvidia = $aimogen_Main_Settings['app_id_nvidia'];
            } else {
                $app_id_nvidia = '';
            }
            if (isset($aimogen_Main_Settings['app_id_xai'])) {
                $app_id_xai = $aimogen_Main_Settings['app_id_xai'];
            } else {
                $app_id_xai = '';
            }
            if (isset($aimogen_Main_Settings['custom_endpoint'])) {
                $custom_endpoint = $aimogen_Main_Settings['custom_endpoint'];
            } else {
                $custom_endpoint = '';
            }
            if (isset($aimogen_Main_Settings['openai_processing_region']) && in_array($aimogen_Main_Settings['openai_processing_region'], array('default', 'us', 'eu'), true)) {
                $openai_processing_region = $aimogen_Main_Settings['openai_processing_region'];
            } else {
                $openai_processing_region = 'default';
            }
            if (isset($aimogen_Main_Settings['openai_organization'])) {
                $openai_organization = $aimogen_Main_Settings['openai_organization'];
            } else {
                $openai_organization = '';
            }
            if (isset($aimogen_Main_Settings['app_id_google'])) {
                $app_id_google = $aimogen_Main_Settings['app_id_google'];
            } else {
                $app_id_google = '';
            }
            if (isset($aimogen_Main_Settings['app_id_openrouter'])) {
                $app_id_openrouter = $aimogen_Main_Settings['app_id_openrouter'];
            } else {
                $app_id_openrouter = '';
            }
            if (isset($aimogen_Main_Settings['app_id_huggingface'])) {
                $app_id_huggingface = $aimogen_Main_Settings['app_id_huggingface'];
            } else {
                $app_id_huggingface = '';
            }
            if (isset($aimogen_Main_Settings['ollama_url'])) {
                $ollama_url = $aimogen_Main_Settings['ollama_url'];
            } else {
                $ollama_url = '';
            }
            if (isset($aimogen_Main_Settings['app_id_perplexity'])) {
                $app_id_perplexity = $aimogen_Main_Settings['app_id_perplexity'];
            } else {
                $app_id_perplexity = '';
            }
            if (isset($aimogen_Main_Settings['multiple_key'])) {
                $multiple_key = $aimogen_Main_Settings['multiple_key'];
            } else {
                $multiple_key = '';
            }
            if (isset($aimogen_Main_Settings['api_selector'])) {
                $api_selector = $aimogen_Main_Settings['api_selector'];
            } else {
                $api_selector = 'openai';
            }
            if (isset($aimogen_Main_Settings['auto_clear_logs'])) {
                $auto_clear_logs = $aimogen_Main_Settings['auto_clear_logs'];
            } else {
                $auto_clear_logs = '';
            }
            if (isset($aimogen_Main_Settings['azure_model_deployments'])) {
                $azure_model_deployments = $aimogen_Main_Settings['azure_model_deployments'];
            } else {
                $azure_model_deployments = array();
            }
            if (isset($_GET['settings-updated'])) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            ?>
         <div id="message" class="updated">
            <p class="cr_saved_notif"><strong>&nbsp;<?php echo esc_html__('Settings saved.', 'aimogen');?></strong></p>
         </div>
         <?php
            }
            ?>
            <div id="tab-1" class="tab-content">
            <br/><table class="widefat">
<tr>
<td>
<h3><?php echo esc_html__('Welcome to Aimogen!', 'aimogen'); ?></h3>

<p><?php echo esc_html__('Hello, my name is', 'aimogen'); ?> <a href="https://coderevolution.ro/our-story/" target="_blank">Szabi</a>, <?php echo esc_html__('I am the developer of the', 'aimogen'); ?> <a href="https://wordpress.org/plugins/aimogen/" target="_blank">Aimogen <?php echo esc_html__('plugin', 'aimogen'); ?></a>. <?php echo esc_html__('I am really excited to have you on board as a user!', 'aimogen'); ?></p>

<p><?php echo esc_html__('Aimogen helps you generate high-quality, AI-created content directly inside WordPress using OpenAI or AimogenAPI. It\'s a perfect starting point if you want to automate your content creation process for free.', 'aimogen'); ?></p>

<p><?php echo esc_html__('The free version includes the core AI content generation and editing features, with simplified tools that let you easily experiment with AI-generated posts, titles, and ideas for your WordPress site.', 'aimogen'); ?></p>


<p><?php echo esc_html__('You\'ll need to add your', 'aimogen'); ?> <a href="https://platform.openai.com/account/api-keys" target="_blank">OpenAI</a> <?php echo esc_html__('API key or', 'aimogen'); ?> <a href="https://aiomaticapi.com/" target="_blank">AimogenAPI</a> <?php echo esc_html__('API key in the plugin\'s settings (depending on the service you use). You can do this from the "API Keys" tab.', 'aimogen'); ?></p>

<p><?php echo esc_html__('Once your API key is set, hover over the Aimogen menu in your WordPress dashboard. From there, you can start generating AI content, create single posts, or explore the bulk post generator. Aimogen lets you experience how AI-driven automation works before upgrading to the full version.', 'aimogen'); ?></p>

<br/>
<table class="widefat"><tr class="aimogen-title-holder"><td><h2 class="aimogen-inner-title"><?php echo esc_html__('Want more features?', 'aimogen'); ?></h2></td></tr></table>

<p><?php echo esc_html__('The premium version of Aimogen unlocks powerful tools such as Bulk AI Post Creators, Advanced AI Content Editor, AI embeddings, AI chatbots, AI model training, AI image generation, and detailed API usage statistics.', 'aimogen'); ?></p>

<p class="cr_center">
   <a href="https://wpbay.com/product/aimogen-pro/" target="_blank" class="aimogen-upgrade-cta">
      <span class="aimogen-upgrade-cta-icon">⚡</span>
      <span class="aimogen-upgrade-cta-label">
         <span><?php echo esc_html__('Unlock full AI power', 'aimogen'); ?></span>
         <span><?php echo esc_html__('Upgrade to Aimogen Pro', 'aimogen'); ?></span>
      </span>
   </a>
</p>

<br/>
<table class="widefat"><tr class="aimogen-title-holder"><td><h2 class="aimogen-inner-title"><?php echo esc_html__('Setting up your API key', 'aimogen'); ?></h2></td></tr></table>

<ul>
<li><?php echo esc_html__('Visit', 'aimogen'); ?> <a href="https://platform.openai.com/account/api-keys" target="_blank">OpenAI</a> <?php echo esc_html__('or', 'aimogen'); ?> <a href="https://aiomaticapi.com/" target="_blank">AimogenAPI</a> <?php echo esc_html__('and create your API key.', 'aimogen'); ?></li>
<li><?php echo esc_html__('Go to the "API Keys" tab in the Aimogen settings.', 'aimogen'); ?></li>
<li><?php echo esc_html__('Paste your key into the "OpenAI / AimogenAPI API Keys" field and save.', 'aimogen'); ?></li>
<li><?php echo esc_html__('You\'re all set!', 'aimogen'); ?></li>
</ul>

<br/>
<table class="widefat"><tr class="aimogen-title-holder"><td><h2 class="aimogen-inner-title"><?php echo esc_html__('Need help?', 'aimogen'); ?></h2></td></tr></table>

<p><?php echo esc_html__('For tutorials and guides, visit', 'aimogen'); ?> <a href="https://www.youtube.com/channel/UCVLIksvzyk-D_oEdHab2Lgg" target="_blank">CodeRevolutionTV on YouTube</a> <?php echo esc_html__('for videos that explain how to get the most out of Aimogen and Premium.', 'aimogen'); ?></p>

<br/>
<table class="widefat"><tr class="aimogen-title-holder"><td><h2 class="aimogen-inner-title"><?php echo esc_html__('Now go have some fun using Aimogen!', 'aimogen'); ?></h2></td></tr></table>

<p><?php echo esc_html__('Thank you for choosing Aimogen. Enjoy automating your WordPress content creation process with AI!', 'aimogen'); ?></p>

</td>
</tr>
</table>

            </div>
                     <div id="tab-2" class="tab-content">
            <h3><?php echo esc_html__('API Key Settings', 'aimogen');?></h3>
            <p class="aimogen-settings-desc"><?php
                                    echo esc_html__("The 'API Keys' menu allows you to manage and configure unique keys essential for integrating and authenticating external AI services with the Aimogen plugin.", 'aimogen');
?></p>
                        <table class="widefat">
               <tr class="aimogen-title-holder"><td colspan="2"><h2 class="aimogen-inner-title"><?php echo esc_html__("Main AI API Settings:", 'aimogen');?></h2></td></tr>
               <tr>
                     <th>
                        <div>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Select the AI API service to use to generate content in the plugin using the gpt-3.5/gpt-4 models.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Main API Service Provider Selector:", 'aimogen');?></b>
                        </div>
                     </th>
                     <td>
                        <div>
                           <select id="api_selector" name="aimogen_Main_Settings[api_selector]"  class="cr_width_full">
                              <option value="openai"<?php
                                 if ($api_selector == "openai") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("OpenAI / AimogenAPI", 'aimogen');?></option>
                              <option value="azure"<?php
                                 if ($api_selector == "azure") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Microsoft Azure", 'aimogen');?></option>  
                              <option value="custom"<?php
                                 if ($api_selector == "custom") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Custom OpenAI Compatible API", 'aimogen');?></option>                        
                           </select>
                        </div>
                     </td>
                  </tr>
                  <tr class="openai-processing-region-row">
                     <th>
                        <div>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php echo esc_html__("Select an OpenAI regional processing endpoint for this plugin's requests. This does not use a location API or automatically detect the visitor's location.", 'aimogen');?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("OpenAI Processing Region:", 'aimogen');?></b>
                        </div>
                     </th>
                     <td>
                        <select id="openai_processing_region" name="aimogen_Main_Settings[openai_processing_region]" class="cr_width_full">
                           <option value="default"<?php selected($openai_processing_region, 'default');?>><?php echo esc_html__("Default (standard OpenAI endpoint)", 'aimogen');?></option>
                           <option value="us"<?php selected($openai_processing_region, 'us');?>><?php echo esc_html__("United States (us.api.openai.com)", 'aimogen');?></option>
                           <option value="eu"<?php selected($openai_processing_region, 'eu');?>><?php echo esc_html__("Europe - EEA and Switzerland (eu.api.openai.com)", 'aimogen');?></option>
                        </select>
                        <p class="description">
                           <?php echo esc_html__("Default preserves the existing behavior. US/EU processing requires an eligible Global-geography OpenAI project and supported services/models; EU access also requires approved data controls such as Modified Abuse Monitoring or Zero Data Retention. Regional pricing can apply. In the EU region, Aimogen will not send store=true to Chat Completions.", 'aimogen');?>
                        </p>
                     </td>
                  </tr>
                  <tr class="customhide aimogen-title-holder"><td colspan="2"><h2><?php echo esc_html__("Custom OpenAI Compatible API Settings", 'aimogen');?></h2></td></tr>
            <tr class="customhide">
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           echo esc_html__("Insert a custom OpnAI Compatible API Base URL which will be used for API calls.", 'aimogen');
                           ?>
                     </div>
                  </div>
                  <b><?php echo esc_html__("OpenAI Compabible API Base URL:", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
                  <input type="url" class="cr_width_full" autocomplete="off" id="custom_endpoint" name="aimogen_Main_Settings[custom_endpoint]" placeholder="https://api.openai.com" value="<?php echo esc_attr($custom_endpoint);?>">
               </div>
            </td>
            </tr>
                  <tr class="azurehide">
            <td colspan="2">
               <span class="cr_darkred">&#8252;&nbsp;
<?php 
/* translators: %1$s is the URL to the written tutorial; %2$s is the URL to the video tutorial */
echo sprintf( wp_kses( __( "Check <a href='%1\$s' target='_blank'>this detailed step-by-step tutorial</a> and also <a href='%2\$s' target='_blank'>this tutorial video</a> for info on setup and usage of Microsoft Azure OpenAI API in Aimogen.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://coderevolution.ro/knowledge-base/faq/how-to-setup-microsoft-azure-api-in-aimogen/', 'https://www.youtube.com/watch?v=56ZHp2B4qgY' );?>
   &nbsp;&#8252;</span></td>
                              </tr>
                              <tr class="azurehide aimogen-title-holder"><td colspan="2"><h2><?php echo esc_html__("Azure API Key Settings", 'aimogen');?></h2></td></tr>
          <tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the OpenAI API-key URL; %2$s is the AimogenAPI key URL; %3$s is the Azure key URL */
                           echo sprintf( wp_kses( __( "Insert your API Keys (one per line). For OpenAI API, get your API key <a href='%s' target='_blank'>here</a>. For AimogenAPI, get your API key <a href='%1\$s' target='_blank'>here</a>. For Azure, get your API key <a href='%2\$s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://platform.openai.com/api-keys', 'https://aiomaticapi.com/pricing/', 'https://portal.azure.com/?microsoft_azure_marketplace_ItemHideKey=microsoft_openai_tip#home' );
                           ?>
                     </div>
                  </div>
                  <b class="cr_darkred"><span id="apilinks"><a href='https://platform.openai.com/api-keys' target='_blank'>OpenAI</a>&nbsp;/&nbsp;<a href='https://aiomaticapi.com/api-keys/' target='_blank'>AimogenAPI</a></span>&nbsp;<?php echo esc_html__("API Keys (One Per Line) - *Required:", 'aimogen');?></b>   
<?php
$token = '';
$appids = preg_split('/\r\n|\r|\n/', trim($aimogen_Main_Settings['app_id']));
$appids = array_filter($appids);
if(count($appids) == 1)
{
   $token = $appids[array_rand($appids)];
   if(aimogen_is_aimogen_key($token))
   {
      $call_count = get_transient('aimogenapi_tokens');
      if($token != '' && $call_count !== false)
      {
         echo esc_html__("Remaining API Tokens: ", 'aimogen') . '<b>' . esc_html($call_count) . '</b>';
      }
   }
}

?>
               </div>
            </th>
            <td>
                  <textarea rows="1" id="app_id" onkeyup="keyUpdated();" class="cr_textarea_pass cr_width_full" name="aimogen_Main_Settings[app_id]" placeholder="<?php echo esc_html__("Please insert your OpenAI/AimogenAPI API Key", 'aimogen');?>"><?php
                     echo esc_textarea($app_id);
                     ?></textarea>
            </td>
            </tr>
            <tr class="customhide">
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           echo esc_html__("Insert a list of AI models which will be available for use in this custom AI service provider. Add each model on a new line.", 'aimogen');
                           ?>
                     </div>
                  </div>
                  <b><?php echo esc_html__("Additional AI Model List (One Per Line):", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" id="custom_models" class="cr_width_full" name="aimogen_Main_Settings[custom_models]" placeholder="<?php echo esc_html__("Additional Custom AI Models List", 'aimogen');?>"><?php
                     echo esc_textarea($custom_models);
                     ?></textarea>
               </div>
            </td>
            </tr>
            <tr class="azurehide">
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the URL to the Azure Services panel */
                           echo sprintf( wp_kses( __( "Insert your Azure OpenAI API endpoint. Get one in the <a href='%s' target='_blank'>Microsoft Azure Services panel</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://portal.azure.com/?microsoft_azure_marketplace_ItemHideKey=microsoft_openai_tip#home' );
                           ?>
                     </div>
                  </div>
                  <b><?php echo esc_html__("Azure OpenAI Endpoint:", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
                  <input type="url" class="cr_width_full" autocomplete="off" id="azure_endpoint" name="aimogen_Main_Settings[azure_endpoint]" placeholder="<?php echo esc_html__("Azure Endpoint", 'aimogen');?>" value="<?php echo esc_attr($azure_endpoint);?>">
               </div>
            </td>
            </tr>
<?php
function aimogen_azure_api_options($azure_api_selector_var)
{
?>
   <option value="default"<?php
      if ($azure_api_selector_var == "default") {
            echo " selected";
      }
      ?>><?php echo esc_html__("Default", 'aimogen');?></option>
   <option value="2022-12-01"<?php
      if ($azure_api_selector_var == "2022-12-01") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2022-12-01", 'aimogen');?></option>
   <option value="2023-05-15"<?php
      if ($azure_api_selector_var == "2023-05-15") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2023-05-15", 'aimogen');?></option>
      <option value="2024-02-01"<?php
      if ($azure_api_selector_var == "2024-02-01") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-02-01", 'aimogen');?></option>
      <option value="2024-06-01"<?php
      if ($azure_api_selector_var == "2024-06-01") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-06-01", 'aimogen');?></option>
      <option value="2024-10-21"<?php
      if ($azure_api_selector_var == "2024-10-21") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-10-21", 'aimogen');?></option>
      <option value="2024-12-01"<?php
      if ($azure_api_selector_var == "2024-12-01") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-12-01", 'aimogen');?></option>
      <option value="2022-03-01-preview"<?php
      if ($azure_api_selector_var == "2022-03-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2022-03-01-preview", 'aimogen');?></option>
      <option value="2022-06-01-preview"<?php
      if ($azure_api_selector_var == "2022-06-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2022-06-01-preview", 'aimogen');?></option>
      <option value="2023-03-15-preview"<?php
      if ($azure_api_selector_var == "2023-03-15-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2023-03-15-preview", 'aimogen');?></option>
      <option value="2023-06-01-preview"<?php
      if ($azure_api_selector_var == "2023-06-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2023-06-01-preview", 'aimogen');?></option>
      <option value="2023-07-01-preview"<?php
      if ($azure_api_selector_var == "2023-07-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2023-07-01-preview", 'aimogen');?></option>
      <option value="2023-08-01-preview"<?php
      if ($azure_api_selector_var == "2023-08-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2023-08-01-preview", 'aimogen');?></option>
      <option value="2023-09-01-preview"<?php
      if ($azure_api_selector_var == "2023-09-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2023-09-01-preview", 'aimogen');?></option>
      <option value="2023-10-01-preview"<?php
      if ($azure_api_selector_var == "2023-10-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2023-10-01-preview", 'aimogen');?></option>
      <option value="2023-12-01-preview"<?php
      if ($azure_api_selector_var == "2023-12-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2023-12-01-preview", 'aimogen');?></option>
      <option value="2024-02-15-preview"<?php
      if ($azure_api_selector_var == "2024-02-15-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-02-15-preview", 'aimogen');?></option>
      <option value="2024-03-01-preview"<?php
      if ($azure_api_selector_var == "2024-03-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-03-01-preview", 'aimogen');?></option>
      <option value="2024-04-01-preview"<?php
      if ($azure_api_selector_var == "2024-04-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-04-01-preview", 'aimogen');?></option>
      <option value="2024-05-01-preview"<?php
      if ($azure_api_selector_var == "2024-05-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-05-01-preview", 'aimogen');?></option>
      <option value="2024-07-01-preview"<?php
      if ($azure_api_selector_var == "2024-07-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-07-01-preview", 'aimogen');?></option>
      <option value="2024-08-01-preview"<?php
      if ($azure_api_selector_var == "2024-08-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-08-01-preview", 'aimogen');?></option>
      <option value="2024-09-01-preview"<?php
      if ($azure_api_selector_var == "2024-09-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-09-01-preview", 'aimogen');?></option>
      <option value="2024-10-01-preview"<?php
      if ($azure_api_selector_var == "2024-10-01-preview") {
            echo " selected";
      }
      ?>><?php echo esc_html__("2024-10-01-preview", 'aimogen');?></option>
<?php
}
?>
            <tr class="azurehide">
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the URL to the Azure OpenAI API version documentation */
                           echo sprintf( wp_kses( __( "Select the API version you want to use for Azure OpenAI API. Check details <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://learn.microsoft.com/en-us/azure/ai-services/openai/api-version-deprecation' );
                           ?>
                     </div>
                  </div>
                  <b><?php echo esc_html__("Azure OpenAI API Version (Textual AI Models):", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
               <select id="azure_api_selector" name="aimogen_Main_Settings[azure_api_selector]"  class="cr_width_full">
                     <?php aimogen_azure_api_options($azure_api_selector);?>
                  </select>
               </div>
            </td>
            </tr>
            <tr class="azurehide">
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the URL to the Azure OpenAI API version documentation */
                           echo sprintf( wp_kses( __( "Select the API version you want to use for Azure OpenAI API. Check details <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://learn.microsoft.com/en-us/azure/ai-services/openai/api-version-deprecation' );
                           ?>
                     </div>
                  </div>
                  <b><?php echo esc_html__("Azure OpenAI API Version (Embeddings):", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
               <select id="azure_api_selector_embeddings" name="aimogen_Main_Settings[azure_api_selector_embeddings]"  class="cr_width_full">
                     <?php aimogen_azure_api_options($azure_api_selector_embeddings);?>
                  </select>
               </div>
            </td>
            </tr>
            <tr class="azurehide">
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the Azure OpenAI API version documentation */
                           echo sprintf( wp_kses( __( "Select the API version you want to use for Azure OpenAI API. Check details <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://learn.microsoft.com/en-us/azure/ai-services/openai/api-version-deprecation' );
                           ?>
                     </div>
                  </div>
                  <b><?php echo esc_html__("Azure OpenAI API Version (Images):", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
               <select id="azure_api_selector_dalle3" name="aimogen_Main_Settings[azure_api_selector_dalle3]"  class="cr_width_full">
                     <?php aimogen_azure_api_options($azure_api_selector_dalle3);?>
                  </select>
               </div>
            </td>
            </tr>
            <tr class="azurehide">
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the Azure OpenAI API-version documentation */
                           echo sprintf( wp_kses( __( "Select the API version you want to use for Azure OpenAI API. Check details <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://learn.microsoft.com/en-us/azure/ai-services/openai/api-version-deprecation' );
                           ?>
                     </div>
                  </div>
                  <b><?php echo esc_html__("Azure OpenAI API Version (Assistants):", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
               <select id="azure_api_selector_assistants" name="aimogen_Main_Settings[azure_api_selector_assistants]"  class="cr_width_full">
                     <?php aimogen_azure_api_options($azure_api_selector_assistants);?>
                  </select>
               </div>
            </td>
            </tr>
            <tr class="azurehide">
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the Azure OpenAI API version documentation */
                           echo sprintf( wp_kses( __( "Select the API version you want to use for Azure OpenAI API. Check details <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://learn.microsoft.com/en-us/azure/ai-services/openai/api-version-deprecation' );
                           ?>
                     </div>
                  </div>
                  <b><?php echo esc_html__("Azure OpenAI API Version (Batch API):", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
               <select id="azure_api_selector_batch" name="aimogen_Main_Settings[azure_api_selector_batch]"  class="cr_width_full">
                     <?php aimogen_azure_api_options($azure_api_selector_batch);?>
                  </select>
               </div>
            </td>
            </tr>
            <tr class="azurehide aimogen-title-holder"><td colspan="2"><h2><?php echo esc_html__("Azure AI Model Deployments List", 'aimogen');?></h2></td></tr>
<?php
foreach (AIMOGEN_AZURE_MODELS as $model) {
   ?>
   <tr class="azurehide">
       <th>
           <div>
               <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                   <div class="bws_hidden_help_text cr_min_260px">
                       <?php
                       /* translators: %1$s is the model name; %2$s is the link to the Azure Services panel */
                       echo sprintf( wp_kses( __( "Insert your Azure OpenAI API deployment name for %1\$s model. Create one in the <a href='%2\$s' target='_blank'>Microsoft Azure Services panel</a>.", 'aimogen'), array( 'a' => array( 'href' => array(), 'target' => array() ) ) ), esc_html($model), 'https://portal.azure.com/?microsoft_azure_marketplace_ItemHideKey=microsoft_openai_tip#home' );
                       ?>
                   </div>
               </div>
               <b><?php echo esc_html__("Azure OpenAI Deployment Name For '", 'aimogen') . esc_html($model) . "':";?></b>   
           </div>
       </th>
       <td>
           <div>
               <input type="text" class="cr_width_full" autocomplete="off" id="azure_model_deployments_<?php echo esc_attr($model); ?>" name="aimogen_Main_Settings[azure_model_deployments][<?php echo esc_attr($model); ?>]" placeholder="<?php echo esc_html__("Azure deployment name for ", 'aimogen') . esc_html($model);?>" value="<?php echo esc_attr( isset($azure_model_deployments[$model]) ? $azure_model_deployments[$model] : '' );?>">
           </div>
       </td>
   </tr>
   <?php
}
?>
<tr class="azurehide">
       <th>
           <div>
               <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                   <div class="bws_hidden_help_text cr_min_260px">
                       <?php
                       /* translators: %1$s is the model name; %2$s is the link to the Azure Services panel */
                       echo sprintf( wp_kses( __( "Insert your Azure OpenAI API deployment name for %1\$s model. Create one in the <a href='%2\$s' target='_blank'>Microsoft Azure Services panel</a>.", 'aimogen'), array( 'a' => array( 'href' => array(), 'target' => array() ) ) ), esc_html('gpt-image-1'), 'https://portal.azure.com/?microsoft_azure_marketplace_ItemHideKey=microsoft_openai_tip#home' );
                       ?>
                   </div>
               </div>
               <b><?php echo esc_html__("Azure OpenAI Deployment Name For '", 'aimogen') . 'gpt-image-1' . "':";?></b>   
           </div>
       </th>
       <td>
           <div>
               <input type="text" class="cr_width_full" autocomplete="off" id="azure_model_deployments_gpt-image-1" name="aimogen_Main_Settings[azure_model_deployments][gpt-image-1]" placeholder="<?php echo esc_html__("Azure deployment name for ", 'aimogen') . 'gpt-image-1';?>" value="<?php echo esc_attr( isset($azure_model_deployments['gpt-image-1']) ? $azure_model_deployments['gpt-image-1'] : '' );?>">
           </div>
       </td>
   </tr>
<tr class="azurehide">
       <th>
           <div>
               <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                   <div class="bws_hidden_help_text cr_min_260px">
                       <?php
                       /* translators: %1$s is the model name; %2$s is the link to the Azure Services panel */
                       echo sprintf( wp_kses( __( "Insert your Azure OpenAI API deployment name for %1\$s model. Create one in the <a href='%2\$s' target='_blank'>Microsoft Azure Services panel</a>.", 'aimogen'), array( 'a' => array( 'href' => array(), 'target' => array() ) ) ), esc_html('gpt-image-1-mini'), 'https://portal.azure.com/?microsoft_azure_marketplace_ItemHideKey=microsoft_openai_tip#home' );
                       ?>
                   </div>
               </div>
               <b><?php echo esc_html__("Azure OpenAI Deployment Name For '", 'aimogen') . 'gpt-image-1-mini' . "':";?></b>   
           </div>
       </th>
       <td>
           <div>
               <input type="text" class="cr_width_full" autocomplete="off" id="azure_model_deployments_gpt-image-1-mini" name="aimogen_Main_Settings[azure_model_deployments][gpt-image-1-mini]" placeholder="<?php echo esc_html__("Azure deployment name for ", 'aimogen') . 'gpt-image-1-mini';?>" value="<?php echo esc_attr( isset($azure_model_deployments['gpt-image-1-mini']) ? $azure_model_deployments['gpt-image-1-mini'] : '' );?>">
           </div>
       </td>
   </tr>
<?php
foreach (array('gpt-image-1.5', 'gpt-image-2', 'gpt-image-2.5-sunburst', 'gpt-image-2.5-flare', 'gpt-image-2.6-sunburst', 'gpt-image-2.6-flare') as $azure_image_model) {
   ?>
   <tr class="azurehide">
       <th>
           <div>
               <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                   <div class="bws_hidden_help_text cr_min_260px">
                       <?php
                       /* translators: %1$s is the model name; %2$s is the link to the Azure Services panel */
                       echo sprintf( wp_kses( __( "Insert your Azure OpenAI API deployment name for %1\$s model. Create one in the <a href='%2\$s' target='_blank'>Microsoft Azure Services panel</a>.", 'aimogen'), array( 'a' => array( 'href' => array(), 'target' => array() ) ) ), esc_html($azure_image_model), 'https://portal.azure.com/?microsoft_azure_marketplace_ItemHideKey=microsoft_openai_tip#home' );
                       ?>
                   </div>
               </div>
               <b><?php echo esc_html__("Azure OpenAI Deployment Name For '", 'aimogen') . esc_html($azure_image_model) . "':";?></b>   
           </div>
       </th>
       <td>
           <div>
               <input type="text" class="cr_width_full" autocomplete="off" id="azure_model_deployments_<?php echo esc_attr($azure_image_model); ?>" name="aimogen_Main_Settings[azure_model_deployments][<?php echo esc_attr($azure_image_model); ?>]" placeholder="<?php echo esc_html__("Azure deployment name for ", 'aimogen') . esc_html($azure_image_model);?>" value="<?php echo esc_attr( isset($azure_model_deployments[$azure_image_model]) ? $azure_model_deployments[$azure_image_model] : '' );?>">
           </div>
       </td>
   </tr>
   <?php
}
?>
            <tr class="openhide">
                    <th>
                       <div>
                          <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                             <div class="bws_hidden_help_text cr_min_260px">
                                <?php
                                   echo esc_html__("For users who belong to multiple organizations, you can pass a header to specify which organization is used for an API request. Usage from these API requests will count as usage for the specified organization. This field is optional.", 'aimogen');
                                   ?>
                             </div>
                          </div>
                          <b><?php echo esc_html__("OpenAI Organization ID (Optional)", 'aimogen');?>:</b>
                       </div>
                    </th>
                    <td>
                       <div>
                          <input type="text" autocomplete="off" id="openai_organization" placeholder="<?php echo esc_html__("OpenAI Organization ID (optional)", 'aimogen');?>" class="cr_width_full" name="aimogen_Main_Settings[openai_organization]" value="<?php
                             echo esc_html($openai_organization);
                             ?>"/>
                       </div>
                    </td>
                 </tr>
<tr class="aimogen-title-holder"><td colspan="2"><h2 class="aimogen-inner-title"><?php echo esc_html__("Additional AI API Settings:", 'aimogen');?></h2></td></tr>
<tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the xAI API-key page */
                           echo sprintf( wp_kses( __( "Adding your xAI (Grok) AI API key in this settings field, will make the xAI models to appear in all model selector boxes from the plugin. To make it work, insert your xAI API Keys (one per line). Get your API key <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://accounts.x.ai/sign-in?redirect=cloud-console' );
                           ?>
                     </div>
                  </div>
                  <b class="cr_darkred"><span id="apilinksxai"><a href='https://accounts.x.ai/sign-in?redirect=cloud-console' target='_blank'>xAI</a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></span></b>
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" id="app_id_xai" class="cr_textarea_pass cr_width_full" name="aimogen_Main_Settings[app_id_xai]" placeholder="<?php echo esc_html__("Please insert your xAI API Key", 'aimogen');?>"><?php
                     echo esc_textarea($app_id_xai);
                     ?></textarea>
               </div>
            </td>
            </tr>
<tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the API-key page */
                           echo sprintf( wp_kses( __( "Adding your Anthropic Claude API key in this settings field, will make the Anthropic Claude models to appear in all model selector boxes from the plugin. To make it work, insert your Anthropic Claude API Keys (one per line). Get your API key <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://console.anthropic.com/account/keys' );
                           ?>
                     </div>
                  </div>
                  <b class="cr_darkred"><span id="apilinksClaude"><a href='https://console.anthropic.com/account/keys' target='_blank'>Anthropic Claude</a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></span></b>
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" id="app_id_claude" class="cr_textarea_pass cr_width_full" name="aimogen_Main_Settings[app_id_claude]" placeholder="<?php echo esc_html__("Please insert your Anthropic Claude API Key", 'aimogen');?>"><?php
                     echo esc_textarea($app_id_claude);
                     ?></textarea>
               </div>
            </td>
            </tr>
<tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the API-key page */
                           echo sprintf( wp_kses( __( "Adding your Google AI Studio API key in this settings field, will make the Google AI Studio AI models to appear in all model selector boxes from the plugin. To make it work, insert your Google AI Studio AI API Keys (one per line). Get your API key <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://aistudio.google.com/app/apikey' );
                           ?>
                     </div>
                  </div>
                  <b class="cr_darkred"><span id="apilinksGoogle"><a href='https://aistudio.google.com/app/apikey' target='_blank'>Google AI Studio AI</a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></span></b>
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" id="app_id_google" class="cr_textarea_pass cr_width_full" name="aimogen_Main_Settings[app_id_google]" placeholder="<?php echo esc_html__("Please insert your Google AI Studio AI API Key", 'aimogen');?>"><?php
                     echo esc_textarea($app_id_google);
                     ?></textarea>
               </div>
            </td>
            </tr>
<tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the API-key page */
                           echo sprintf( wp_kses( __( "Adding your Perplexity key in this settings field, will make the Perplexity AI models to appear in all model selector boxes from the plugin. To make it work, insert your Perplexity AI API Keys (one per line). Get your API key <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://www.perplexity.ai/settings/api' );
                           ?>
                     </div>
                  </div>
                  <b class="cr_darkred"><span id="apilinksPerplexity"><a href='https://www.perplexity.ai/settings/api' target='_blank'>Perplexity AI</a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></span></b>
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" id="app_id_perplexity" class="cr_textarea_pass cr_width_full" name="aimogen_Main_Settings[app_id_perplexity]" placeholder="<?php echo esc_html__("Please insert your Perplexity AI API Key", 'aimogen');?>"><?php
                     echo esc_textarea($app_id_perplexity);
                     ?></textarea>
               </div>
            </td>
            </tr>
<tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the API-key page */
                           echo sprintf( wp_kses( __( "Adding your Groq AI API key in this settings field, will make the Groq AI models to appear in all model selector boxes from the plugin. To make it work, insert your Groq AI API Keys (one per line). Get your API key <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://console.groq.com/keys' );
                           ?>
                     </div>
                  </div>
                  <b class="cr_darkred"><span id="apilinksGroq"><a href='https://console.groq.com/keys' target='_blank'>Groq AI</a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></span></b>
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" id="app_id_groq" class="cr_textarea_pass cr_width_full" name="aimogen_Main_Settings[app_id_groq]" placeholder="<?php echo esc_html__("Please insert your Groq AI API Key", 'aimogen');?>"><?php
                     echo esc_textarea($app_id_groq);
                     ?></textarea>
               </div>
            </td>
            </tr>
<tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the API-key page */
                           echo sprintf( wp_kses( __( "Adding your Nvidia AI API key in this settings field, will make the Nvidia AI models to appear in all model selector boxes from the plugin. To make it work, insert your Nvidia AI API Keys (one per line). Get your API key <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://build.nvidia.com/nvidia' );
                           ?>
                     </div>
                  </div>
                  <b class="cr_darkred"><span id="apilinksNvidia"><a href='https://build.nvidia.com/nvidia' target='_blank'>Nvidia AI</a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></span></b>
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" id="app_id_nvidia" class="cr_textarea_pass cr_width_full" name="aimogen_Main_Settings[app_id_nvidia]" placeholder="<?php echo esc_html__("Please insert your Nvidia AI API Key", 'aimogen');?>"><?php
                     echo esc_textarea($app_id_nvidia);
                     ?></textarea>
               </div>
            </td>
            </tr>
<tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the API-key page */
                           echo sprintf( wp_kses( __( "Adding your OpenRouter key in this settings field, will make the OpenRouter AI models to appear in all model selector boxes from the plugin. To make it work, insert your OpenRouter AI API Keys (one per line). Get your API key <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://openrouter.ai/keys' );
                           ?>
                     </div>
                  </div>
                  <b class="cr_darkred"><span id="apilinksOpenrouter"><a href='https://openrouter.ai/keys' target='_blank'>OpenRouter AI</a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></span></b>
<?php
if(!empty($app_id_openrouter))
{
?>
<br/><a id="routerButton" href="#" onclick="aimogenRefreshOpenRouter();" class="button"><?php echo esc_html__('Refresh Open Router Model List', 'aimogen');?></a>
<?php
}
?>
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" id="app_id_openrouter" class="cr_textarea_pass cr_width_full" name="aimogen_Main_Settings[app_id_openrouter]" placeholder="<?php echo esc_html__("Please insert your OpenRouter AI API Key", 'aimogen');?>"><?php
                     echo esc_textarea($app_id_openrouter);
                     ?></textarea>
               </div>
            </td>
            </tr>
            <tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the API-key page */
                           echo sprintf( wp_kses( __( "Adding your HuggingFace key in this settings field, will make the HuggingFace AI models to appear in all model selector boxes from the plugin. To make it work, insert your HuggingFace AI API Keys (one per line). Get your API key <a href='%s' target='_blank'>here</a>. After you added your API key, go to the 'Advanced AI Settings' tab and add the list of the HuggingFace models you want to use.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://huggingface.co/settings/tokens' );
                           ?>
                     </div>
                  </div>
                  <b class="cr_darkred"><span id="apilinksHuggingFace"><a href='https://huggingface.co/settings/tokens' target='_blank'>HuggingFace AI</a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></span></b>
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" id="app_id_huggingface" class="cr_textarea_pass cr_width_full" name="aimogen_Main_Settings[app_id_huggingface]" placeholder="<?php echo esc_html__("Please insert your HuggingFace AI API Key", 'aimogen');?>"><?php
                     echo esc_textarea($app_id_huggingface);
                     ?></textarea>
               </div>
            </td>
            </tr>
            <tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the default local Ollama URL; %2$s is the Ollama download link; %3$s is the local installation tutorial link; %4$s is the remote installation tutorial link */
                           echo sprintf( wp_kses( __( "Add your Ollama Server URL. This can be the local installation of Ollama, from your server.  If you are running Ollama locally, the default IP address + port will be %1\$s - You can download the installation files of Ollama, <a href='%2\$s' target='_blank'>here</a>. Check <a href='%3\$s' target='_blank'>this tutorial video</a> for details on installing Ollama locally. Check <a href='%4\$s' target='_blank'>this other tutorial video</a> for details on installing Ollama remotely on Digital Ocean droplets.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'http://localhost:11434', 'https://ollama.com/download', 'https://youtu.be/cRn4feaz0po', 'https://youtu.be/SOOx6TSEh3k' );
                           ?>
                     </div>
                  </div>
                  <b class="cr_darkred"><span id="apilinksOllama"><a href='https://ollama.com/download' target='_blank'>Ollama</a>&nbsp;<?php echo esc_html__("Server URL (One Per Line):", 'aimogen');?></span></b>          
<?php
if($ollama_url != '')
{
   $phchecked = get_transient('aimogen_ollama_check');
   if($phchecked === false)
   {
      $ollama = aimogen_testOllama();
      if($ollama === 0)
      {
         echo '<br/><span class="cr_red12"><b>' . esc_html__('INFO: Ollama not found - please install it and set it up correctly!', 'aimogen') . '</b> <a href=\'https://ollama.com/\' target=\'_blank\'>' . esc_html__('Download and install Ollama', 'aimogen') . '</a></span>';
      }
      elseif($ollama === 1)
      {
         echo '<br/><span class="cr_green12"><b>' . esc_html__('INFO: Ollama Test Successful', 'aimogen') . '</b></span>';
         set_transient('aimogen_ollama_check', '1', 2592000);
      }
   }
   else
   {
      echo '<br/><span class="cr_green12"><b>' . esc_html__('INFO: Ollama OK', 'aimogen') . '</b></span><br/><a id="ollamaButton" href="#" onclick="aimogenRefreshOllama();" class="button">' . esc_html__('Refresh Ollama Model List', 'aimogen') . '</a>';   
   }
}
else
{
   delete_option('aimogen_ollama_models');
}
?>
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" id="ollama_url" class="cr_textarea_pass cr_width_full" name="aimogen_Main_Settings[ollama_url]" placeholder="<?php echo esc_html__("Please insert your Ollama Server URL", 'aimogen');?>"><?php
                     echo esc_textarea($ollama_url);
                     ?></textarea>
               </div>
            </td>
            </tr>
            <tr>
               <td colspan="2">
                  <hr/>
               </td>
            </tr>
            <tr class="multiplehide">
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           echo esc_html__("Select if you want to use the same API key when creating posts, or do you want to select a new API key for each API request.", 'aimogen');
                           ?>
                     </div>
                  </div>
                  <b><?php echo esc_html__("Use Multiple API Keys When Creating The Same Post:", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
                     <label class="aimogen-switch"><input type="checkbox" id="multiple_key" name="aimogen_Main_Settings[multiple_key]"<?php
                        if ($multiple_key == 'on')
                            echo ' checked ';
                        ?>><span class="aimogen-slider round"></span></label>
               </div>
            </td>
            </tr>
            <tr class="aimogen-title-holder"><td colspan="2"><h2 class="aimogen-inner-title"><?php echo esc_html__("Alternative AI Image Generator API Settings:", 'aimogen');?></h2></td></tr>
               <tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the API-key page */
                           echo sprintf( wp_kses( __( "Insert your Stability.AI API Keys (one per line). For Stability.AI API, get your Stability.AI key <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://beta.dreamstudio.ai/membership?tab=apiKeys' );
                           ?>
                     </div>
                  </div>
                  <b><a href='https://beta.dreamstudio.ai/membership?tab=apiKeys' target='_blank'><?php echo esc_html__("Stability.AI", 'aimogen');?></a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" class="cr_textarea_pass cr_width_full" autocomplete="off" id="stability_app_id" name="aimogen_Main_Settings[stability_app_id]" placeholder="<?php echo esc_html__("Please insert your Stability.AI API Key", 'aimogen');?>"><?php
                     echo esc_textarea($stability_app_id);
                     ?></textarea>
               </div>
            </td>
            </tr><tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the API-key page */
                           echo sprintf( wp_kses( __( "Insert your GoAPI API Keys (one per line). This is used to generate Midjourney images. Get your GoAPI key <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://dashboard.goapi.ai/key' );
                           ?>
                     </div>
                  </div>
                  <b><a href='https://dashboard.goapi.ai/key' target='_blank'><?php echo esc_html__("GoAPI.AI (Midjourney)", 'aimogen');?></a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" class="cr_textarea_pass cr_width_full" autocomplete="off" id="midjourney_app_id" name="aimogen_Main_Settings[midjourney_app_id]" placeholder="<?php echo esc_html__("Please insert your GoAPI API Key", 'aimogen');?>"><?php
                     echo esc_textarea($midjourney_app_id);
                     ?></textarea>
               </div>
            </td>
            </tr><tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the API-key page */
                           echo sprintf( wp_kses( __( "Insert your Replicate API Keys (one per line). This is used to generate images. Get your GoAPI key <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://replicate.com/account/api-tokens' );
                           ?>
                     </div>
                  </div>
                  <b><a href='https://replicate.com/account/api-tokens' target='_blank'><?php echo esc_html__("Replicate", 'aimogen');?></a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" class="cr_textarea_pass cr_width_full" autocomplete="off" id="replicate_app_id" name="aimogen_Main_Settings[replicate_app_id]" placeholder="<?php echo esc_html__("Please insert your Replicate API Key", 'aimogen');?>"><?php
                     echo esc_textarea($replicate_app_id);
                     ?></textarea>
               </div>
            </td>
            </tr><tr>
            <th>
               <div>
                  <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                     <div class="bws_hidden_help_text cr_min_260px">
                        <?php
                           /* translators: %1$s is the link to the API-key page */
                           echo sprintf( wp_kses( __( "Insert your Ideogram API Keys (one per line). This is used to generate images. Get your GoAPI key <a href='%s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), 'https://ideogram.ai/manage-api' );
                           ?>
                     </div>
                  </div>
                  <b><a href='https://ideogram.ai/manage-api' target='_blank'><?php echo esc_html__("Ideogram", 'aimogen');?></a>&nbsp;<?php echo esc_html__("API Keys (One Per Line):", 'aimogen');?></b>   
               </div>
            </th>
            <td>
               <div>
                  <textarea rows="1" class="cr_textarea_pass cr_width_full" autocomplete="off" id="ideogram_app_id" name="aimogen_Main_Settings[ideogram_app_id]" placeholder="<?php echo esc_html__("Please insert your Ideogram API Key", 'aimogen');?>"><?php
                     echo esc_textarea($ideogram_app_id);
                     ?></textarea>
               </div>
            </td>
            </tr>
                                   </table>     
        </div>
        <div id="tab-7" class="tab-content">
<h3><?php echo esc_html__('Plugin General Settings', 'aimogen');?></h3>
    <p class="aimogen-settings-desc"><?php
                            echo esc_html__("The 'General Settings' tab allows you to configure advanced options and preferences that affect the overall operation of the plugin.", 'aimogen');
?></p>
        <table class="widefat">
            <tr class="aimogen-title-holder"><td colspan="2"><h2 class="aimogen-inner-title"><?php echo esc_html__("Basic Settings:", 'aimogen');?></h2></td></tr>
                  <tr>
                     <th>
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Do you want to enable logging for rules?", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Enable Logging for Rules:", 'aimogen');?></b>
                     </th>
                     <td>
                  <label class="aimogen-switch"><input type="checkbox" id="enable_logging" onclick="mainChanged();" name="aimogen_Main_Settings[enable_logging]"<?php
                     if ($enable_logging == 'on')
                         echo ' checked ';
                     ?>><span class="aimogen-slider round"></span></label>
                     </td>
                  </tr>
                  <tr>
                     <th>
                        <div class="hideLog">
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Do you want to enable detailed logging for rules? Note that this will dramatically increase the size of the log this plugin generates.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Enable Detailed Logging for Rules:", 'aimogen');?></b>
                        </div>
                     </th>
                     <td>
                        <div class="hideLog">
                  <label class="aimogen-switch"><input type="checkbox" id="enable_detailed_logging" name="aimogen_Main_Settings[enable_detailed_logging]"<?php
                     if ($enable_detailed_logging == 'on')
                         echo ' checked ';
                     ?>><span class="aimogen-slider round"></span></label>
                        </div>
                     </td>
                  </tr>
                  <tr>
                     <th>
                        <div class="hideLog">
                           <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                              <div class="bws_hidden_help_text cr_min_260px">
                                 <?php
                                    echo esc_html__("Choose if you want to automatically clear logs after a period of time.", 'aimogen');
                                    ?>
                              </div>
                           </div>
                           <b><?php echo esc_html__("Automatically Clear Logs After:", 'aimogen');?></b>
                        </div>
                     </th>
                     <td>
                        <div class="hideLog">
                           <select id="auto_clear_logs" name="aimogen_Main_Settings[auto_clear_logs]" class="cr_width_full">
                              <option value="No"<?php
                                 if ($auto_clear_logs == "No") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Disabled", 'aimogen');?></option>
                              <option value="monthly"<?php
                                 if ($auto_clear_logs == "monthly") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Once a month", 'aimogen');?></option>
                              <option value="weekly"<?php
                                 if ($auto_clear_logs == "weekly") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Once a week", 'aimogen');?></option>
                              <option value="daily"<?php
                                 if ($auto_clear_logs == "daily") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Once a day", 'aimogen');?></option>
                              <option value="twicedaily"<?php
                                 if ($auto_clear_logs == "twicedaily") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Twice a day", 'aimogen');?></option>
                              <option value="hourly"<?php
                                 if ($auto_clear_logs == "hourly") {
                                     echo " selected";
                                 }
                                 ?>><?php echo esc_html__("Once an hour", 'aimogen');?></option>
                           </select>
                        </div>
                     </td>
                  </tr>
               </table>
        </div>
        <?php if (function_exists('aimogen_lite_render_settings_tabs')) { aimogen_lite_render_settings_tabs($aimogen_Main_Settings); } ?>
   <hr/>
   <table><tr class="aimogen-float-option">
      <th class="aimogen-save-section dashboard">
      <p class="crsubmit"><input type="submit" name="btnSubmit" id="btnSubmit" class="button button-primary" onclick="unsaved = false;" value="<?php echo esc_html__("Save Settings", 'aimogen');?>"/></p>
      </th>
      </tr></table>
   <input name="aimogen_nonce" type="hidden" value="<?php echo esc_html(wp_create_nonce('openai-secret-nonce'));?>">
      </div>
   </form>
</div><!-- .aimogen-tab-content -->
      </section><!-- .aimogen-admin-main -->
   </div><!-- .aimogen-admin-layout -->
</div><!-- .aimogen-admin-shell -->
</div><!-- .aimogen-client-settings-wrapper -->
<?php
}
?>
