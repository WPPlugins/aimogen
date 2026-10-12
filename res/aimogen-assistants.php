<?php
if ( ! defined( 'ABSPATH' ) ) exit;
function aimogen_assistants_panel()
{
    if(!function_exists('is_plugin_active'))
    {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    $toubiz_active = false;
    if (is_plugin_active('aiomatic-extension-toubiz-api/aiomatic-extension-toubiz-api.php')) 
    {
        $toubiz_active = true;
    }
    $fbomatic_active = false;
    if (is_plugin_active('fbomatic-facebook-post-generator/fbomatic-facebook-post-generator.php')) 
    {
        $fbomatic_active = true;
    }
    $twitomatic_active = false;
    if (is_plugin_active('twitomatic-twitter-post-generator/twitomatic-twitter-post-generator.php')) 
    {
        $twitomatic_active = true;
    }
    $instamatic_active = false;
    if (is_plugin_active('instamatic-instagram-post-generator/instamatic-instagram-post-generator.php')) 
    {
        $instamatic_active = true;
    }
    $threadsomatic_active = false;
    if (is_plugin_active('threadsomatic-threads-auto-poster/threadsomatic-threads-auto-poster.php')) 
    {
        $threadsomatic_active = true;
    }
    $pinterestomatic_active = false;
    if (is_plugin_active('pinterestomatic-pinterest-post-generator/pinterestomatic-pinterest-post-generator.php')) 
    {
        $pinterestomatic_active = true;
    }
    $businessomatic_active = false;
    if (is_plugin_active('businessomatic-google-my-business-post-generator/businessomatic-google-my-business-post-generator.php')) 
    {
        $businessomatic_active = true;
    }
    $youtubomatic_active = false;
    if (is_plugin_active('youtubomatic-youtube-post-generator/youtubomatic-youtube-post-generator.php')) 
    {
        $youtubomatic_active = true;
    }
    $redditomatic_active = false;
    if (is_plugin_active('redditomatic-reddit-post-generator/redditomatic-reddit-post-generator.php')) 
    {
        $redditomatic_active = true;
    }
    $linkedinomatic_active = false;
    if (is_plugin_active('linkedinomatic-linkedin-post-generator/linkedinomatic-linkedin-post-generator.php')) 
    {
        $linkedinomatic_active = true;
    }
    $aimogen_Main_Settings = get_option('aimogen_Main_Settings', false);
    if (!isset($aimogen_Main_Settings['app_id']) || trim($aimogen_Main_Settings['app_id']) == '') 
    {
?>
<h1><?php echo esc_html__("You must add an OpenAI API Key into the plugin's 'Settings' menu before you can use this feature!", 'aimogen');?></h1>
<?php
return;
    }
    if (!aimogen_check_if_azure($aimogen_Main_Settings) && aimogen_check_if_azure_or_others($aimogen_Main_Settings)) 
    {
?>
<h1><?php echo esc_html__("This feature is currently not supported when using Azure/Claude API!", 'aimogen');?></h1>
<?php
    return;
    }
    $appids = preg_split('/\r\n|\r|\n/', trim($aimogen_Main_Settings['app_id']));
    $appids = array_filter($appids);
    if(count($appids) > 1)
    {
?>
<h1><?php echo esc_html__("This feature is currently supported only if you enter a single OpenAI API key in the plugin's 'Settings' menu.", 'aimogen');?></h1>
<?php
        return;
    }
    if(count($appids) == 0)
    {
?>
<h1><?php echo esc_html__("You need to add an API key in plugin settings for this to work.", 'aimogen');?></h1>
<?php
        return;
    }
    $token = $appids[array_rand($appids)];
    if(aimogen_is_aimogen_key($token))
    {
?>
<h1><?php echo esc_html__("This feature is currently supported only for OpenAI API keys.", 'aimogen');?></h1>
<?php
        return;
    }
?>
<div class="wp-header-end"></div>
<h1 class="cr_red"><?php echo esc_html__("OpenAI retired the Assistants API on 26th August 2026. New Assistant creation is disabled, and existing Assistant selections automatically use Aimogen's default model.", 'aimogen');?></h1>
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
               <?php esc_html_e( 'AI Assistants', 'aimogen' ); ?>
            </div>
            <div class="aimogen-sidebar-nav">
               <nav class="nav-tab-wrapper">
                  <a href="#tab-1" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">ⓘ</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Tutorial", 'aimogen');?></span>
                  </a>
                  <a href="#tab-6" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">◉</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Manage Assistants", 'aimogen');?></span>
                  </a>
                  <a href="#tab-2" class="aimogen-nav-tab">
                     <span class="aimogen-sidebar-icon">⧉</span>
                     <span class="aimogen-sidebar-label"><?php echo esc_html__("Manage Assistant Files", 'aimogen');?></span>
                  </a>
               </nav>
            </div>
            <div class="aimogen-sidebar-footer">
               <strong><?php esc_html_e( 'Need a quick start?', 'aimogen' ); ?></strong>
               <span><?php esc_html_e( '1. Create an AI Assistant focused on a specific task.', 'aimogen' ); ?></span>
               <span><?php esc_html_e( '2. Add also detailed knowledge to it.', 'aimogen' ); ?></span>
               <span><?php esc_html_e( '3. Use it for niche AI jobs, instead of general AI models.', 'aimogen' ); ?></span>
               <span>
                  <?php esc_html_e( 'Watch tutorials on', 'aimogen' ); ?>
                  <a href="https://www.youtube.com/channel/UCVLIksvzyk-D_oEdHab2Lgg" target="_blank" rel="noopener noreferrer">CodeRevolutionTV</a>
               </span>
            </div>
         </div>
      </aside>
      <div class="gs_popuptype_holder seo_pops aimogen-admin-main">
<div class="gs_popuptype_holder seo_pops">
<div>
        <div id="tab-1" class="tab-content">
        <br/>
<h3><?php echo esc_html__("What are AI Assistants?", 'aimogen');?></h3>
<p><?php echo esc_html__('The Assistants API (or AI GPTs) is a cool feature that lets you create AI helpers in your applications, like your WordPress site. These assistants can do a bunch of stuff like run code, find information, and even call functions to get things done. Right now, it works with a few handy tools, and there\'s more coming soon.', 'aimogen');?></p>
<h3><?php echo esc_html__("To add an Assistants to your WordPress site, you'll follow steps like these:", 'aimogen');?></h3>
<h4><?php echo esc_html__("Step 1a: Set Up Your Assistant", 'aimogen');?></h3>
<p><?php echo esc_html__("Go to the 'Manage Assistants' tab and click the 'Add New Assistant' button. Fill out an intuitive name for the assistant, select an AI model, add a description and in the 'Assistant Context Prompt' settings field, be sure to add any information that the Assistant should be aware of. Here you can teach it about its name, role and purpose. You can also enable advanced features like 'Code Interpreter' and 'File Search', add your own functions or even upload files for the assistant to process and to extract content from them. Finally, you can assign also an avatar for the Assistant, which will be used for the chatbot, when this assistant is used.", 'aimogen');?></p>
<h4><?php echo esc_html__("Step 1b: Set Up Your Assistant", 'aimogen');?></h3>
<p><?php echo esc_html__("If you already have assistants created on OpenAI's platform, you can import these assistants, using the 'Import Assistants From OpenAI' button. All create assistants will appear in the plugin and will be able to be used.", 'aimogen');?></p>
<h4><?php echo esc_html__("Step 2: Select The Assistants To Be Used In Plugin Settings", 'aimogen');?></h3>
<p><?php echo esc_html__("The bulk of the work is done, now you can go to the part of the plugin where you want to use assistants and select the assistant instead of the AI model (usually, you will find an 'AI Assistant Name' settings field, where you will be able to select the imported assistants.", 'aimogen');?></p>
<p><?php echo esc_html__("That's it! You've successfully set up an AI-powered Assistant on your WordPress website using the Aimogen plugin. This Assistant can be a valuable tool for engaging with your website visitors, answering frequently asked questions, and providing personalized assistance, or even create content for your site which is highly focused on your specific needs.", 'aimogen');?></p>
</div>
<div id="tab-2" class="tab-content">
<br/>
<?php
$aimogenMaxFileSize = wp_max_upload_size();
?>
<hr/>
<h3 class="margin5"><?php echo esc_html__("Upload A New Assistant File", 'aimogen');?></h3>
<div class="aimogen_form_upload_file">
    <table class="form-table">
        <tbody>
        <tr>
            <th scope="row"><?php echo esc_html__("Select A File To Upload", 'aimogen');?></th>
            <td>
                <input type="file" id="aimogen_assistant_file_upload">
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div class="aimogen_upload_success aimogen_none margin5 colorgr"><?php echo esc_html__("File uploaded successfully!", 'aimogen');?></div>
                <div class="aimogen_progress aimogen_none"><span></span><small><?php echo esc_html__("Uploading", 'aimogen');?></small></div>
                <div class="aimogen-error-msg"></div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <button class="button button-primary aimogen_block_input" id="aimogen_file_button"><?php echo esc_html__("Upload to OpenAI", 'aimogen');?></button><br>
                <p class="cr_center"><?php echo esc_html__("Maximum upload file size:", 'aimogen');?> <?php echo esc_html(size_format($aimogenMaxFileSize));?>
                <?php
                if(wp_max_upload_size() < 104857600){
                    ?>
                    <?php echo esc_html__("(Please increase this value if you want to upload larger files)", 'aimogen');?>
                    <?php
                }
                ?></p>
            </td>
        </tr>
        </tbody>
    </table>
</div>
<hr/>
<h3 class="margin5"><?php echo esc_html__("Manage Uploaded Assistant Files", 'aimogen');?></h3>
<br/><br/>
<button href="javascript:void(0)" id="aimogen_sync_assistant_files" class="page-title-action aimogen_sync_assistant_files button-primary"><?php echo esc_html__("Sync Files", 'aimogen');?></button>&nbsp;
<a href="https://platform.openai.com/storage" target="_blank" id="aimogen_view_storage" class="page-title-action aimogen_view_storage button-primary"><?php echo esc_html__("View Files On OpenAI", 'aimogen');?></a>
<table class="wp-list-table widefat fixed striped table-view-list comments" id="aimogen-assistants-files">
    <thead>
    <tr>
        <th><?php echo esc_html__("ID", 'aimogen');?></th>
        <th class="width50p"><?php echo esc_html__("Size", 'aimogen');?></th>
        <th><?php echo esc_html__("Purpose", 'aimogen');?></th>
        <th><?php echo esc_html__("Created At", 'aimogen');?></th>
        <th><?php echo esc_html__("Filename", 'aimogen');?></th>
        <th><?php echo esc_html__("Status", 'aimogen');?></th>
        <th><?php echo esc_html__("Action", 'aimogen');?></th>
    </tr>
    </thead>
    <tbody>
    </tbody>
</table>
        </div>
        <div id="tab-6" class="tab-content">
        <h2><?php echo esc_html__("Manage Assistants:", 'aimogen');?></h2>
<br/>
        <button href="#" id="aimogen_sync_assistants" class="page-title-action button-primary"><?php
        echo esc_html__("Import Assistants From OpenAI", 'aimogen');
        ?></button>
        <button id="aimogen_manage_assistants" class="page-title-action button-primary" disabled aria-disabled="true" title="<?php echo esc_attr__('OpenAI retired the Assistants API. New Assistant creation is disabled.', 'aimogen'); ?>"><?php
        echo esc_html__("Assistant Creation Disabled", 'aimogen');
        ?></button>
        <button id="aimogen_backup_assistants" class="page-title-action button-primary"><?php
        echo esc_html__("Backup/Restore Assistants", 'aimogen');
        ?></button>
        <a href="https://platform.openai.com/assistants" target="_blank" class="page-title-action button-primary"><?php
        echo esc_html__("Check On OpenAI", 'aimogen');
        ?></a>
        <button href="#" id="aimogen_delete_selected_assistants" class="page-title-action button-primary"><?php
        echo esc_html__("Delete Selected Assistants", 'aimogen');
        ?></button>
<?php
$orderby = 'date';
$order = 'DESC';

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( isset( $_GET['order'] ) && in_array( strtolower( wp_unslash( $_GET['order'] ) ), array( 'asc', 'desc' ), true ) ) {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $order = strtoupper( sanitize_text_field( wp_unslash( $_GET['order'] ) ) );
}

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( isset( $_GET['orderby'] ) && in_array( strtolower( wp_unslash( $_GET['orderby'] ) ), array( 'title', 'date' ), true ) ) {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $orderby = strtolower( sanitize_text_field( wp_unslash( $_GET['orderby'] ) ) );
}

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$aimogen_assistant_page =
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
    ( isset( $_GET['wpage'] ) && $_GET['wpage'] !== '' )
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        ? sanitize_text_field( wp_unslash( $_GET['wpage'] ) )
        : 1;

$aimogen_assistants = new WP_Query(array(
    'post_type' => 'aimogen_assistants',
    'posts_per_page' => 40,
    'paged' => $aimogen_assistant_page,
    'order' => $order,
    'orderby' => $orderby,
    'post_status' => 'any'
));
if($aimogen_assistants->have_posts()){
    echo '<br><br>' . esc_html__('All assistants', 'aimogen') . ' (' . esc_html($aimogen_assistants->found_posts) . ')<br>';
}
$current_order = filter_input(INPUT_GET, 'order', FILTER_DEFAULT) === 'asc' ? 'desc' : 'asc';
$req_uri = isset($_SERVER['REQUEST_URI'])
    ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) )
    : '';

$title_url = add_query_arg(
    [
        'orderby' => 'title',
        'order'   => $current_order,
    ],
    $req_uri
);

$date_url = add_query_arg(
    [
        'orderby' => 'date',
        'order'   => $current_order,
    ],
    $req_uri
);
?>
<table class="wp-list-table widefat fixed striped table-view-list posts">
    <thead>
    <tr>
        <th class="manage-column column-cb check-column aimogen-tdcol" scope="col"><input class="aimogen-chk" type="checkbox" id="checkedAll"></th>
        <th scope="col"><a href="<?php echo esc_html($title_url); ?>"><?php
        echo esc_html__("Name", 'aimogen');
        ?><span class="dashicons <?php 
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if(!isset($_GET['order'])){echo 'cr_none';}else{echo $order === 'ASC' ? 'dashicons-arrow-down' : 'dashicons-arrow-up';} ?>"></span></a></th>
        <th scope="col"><?php
        echo esc_html__("Description", 'aimogen');
        ?></th>
        <th scope="col"><?php
        echo esc_html__("Avatar", 'aimogen');
        ?></th>
        <th scope="col"><?php
        echo esc_html__("Assistant Local ID", 'aimogen');
        ?></th>
        <th scope="col"><?php
        echo esc_html__("Assistant OpenAI ID", 'aimogen');
        ?></th>
        <th scope="col"><a href="<?php echo esc_html($date_url); ?>"><?php
        echo esc_html__("Date", 'aimogen');
        ?><span class="dashicons <?php 
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        if(!isset($_GET['order'])){echo 'cr_none';}else{echo $order === 'ASC' ? 'dashicons-arrow-down' : 'dashicons-arrow-up';} ?>"></span></a></th>
        <th scope="col"><?php
        echo esc_html__("Manage", 'aimogen');
        ?></th>
    </tr>
    </thead>
    <tbody>
    <?php
    if($aimogen_assistants->have_posts())
    {
        foreach ($aimogen_assistants->posts as $aimogen_assistant)
        {
            ?>
            <tr>
                <td><input class="aimogen-select-assistant" id="aimogen-select-<?php echo esc_html($aimogen_assistant->ID);?>" type="checkbox" name="ids[]" value="<?php echo esc_html($aimogen_assistant->ID);?>"></td>
                <td><?php echo esc_html($aimogen_assistant->post_title);?></td>
                <td><?php echo esc_html($aimogen_assistant->post_excerpt);?></td>
                <td><?php $avatar = get_the_post_thumbnail_url($aimogen_assistant->ID, 'thumbnail'); if($avatar === false){echo 'N/A';}else{echo '<img class="openai-chat-avatar" src="' . esc_url($avatar) . '" alt="avatar"/>';}?></td>
                <td><?php echo esc_html($aimogen_assistant->ID);?></td>
                <td><?php $ass_id = get_post_meta($aimogen_assistant->ID, '_assistant_id', true); echo esc_html($ass_id);?></td>
                <td><?php echo esc_html($aimogen_assistant->post_date)?></td>
                <td>
                <div class="cr_center">
                <?php
                if(!empty($ass_id))
                {
                ?>
                <a class="button button-small" href="https://platform.openai.com/playground/assistants?assistant=<?php echo esc_html($ass_id);?>" target="_blank"><?php echo esc_html__("Test", 'aimogen');?></a>
                <?php
                }
                ?>
                <button class="button button-small aimogen_sync_assistant" id="aimogen_sync_assistant_<?php echo esc_html($aimogen_assistant->ID);?>" sync-id="<?php echo esc_html($aimogen_assistant->ID);?>"><?php echo esc_html__("Sync", 'aimogen');?></button>
                <button class="button button-small aimogen_duplicate_assistant" id="aimogen_duplicate_assistant_<?php echo esc_html($aimogen_assistant->ID);?>" dup-id="<?php echo esc_html($aimogen_assistant->ID);?>" disabled aria-disabled="true" title="<?php echo esc_attr__('Duplicating would create a new Assistant, which is disabled.', 'aimogen'); ?>"><?php echo esc_html__("Duplicate Disabled", 'aimogen');?></button>
                <button class="button button-small aimogen_edit_assistant" id="aimogen_edit_assistant_<?php echo esc_html($aimogen_assistant->ID);?>" edit-id="<?php echo esc_html($aimogen_assistant->ID);?>"><?php echo esc_html__("Edit", 'aimogen');?></button>
                <button class="button button-small button-link-delete aimogen_delete_assistant" id="aimogen_delete_assistant_<?php echo esc_html($aimogen_assistant->ID);?>" delete-id="<?php echo esc_html($aimogen_assistant->ID);?>"><?php echo esc_html__("Delete", 'aimogen');?></button>
                <button class="button button-small aimogen_convert_assistant" id="aimogen_convert_assistant_<?php echo esc_html($aimogen_assistant->ID);?>" conv-id="<?php echo esc_html($aimogen_assistant->ID);?>"><?php echo esc_html__("Convert To Persona", 'aimogen');?></button>
                </div>
            </td>
            </tr>
            <?php
        }
    }
    else
    {
        echo '<tr><td colspan="8">' . esc_html__("No assistants added. You can add more using the 'Add New Assistant' button from above.", 'aimogen') . '</td></tr>';
    }
    ?>
    </tbody>
</table>
<?php
if($aimogen_assistants->have_posts() && $aimogen_assistants->max_num_pages > 1)
{
?>
<div class="aimogen-paginate">
    <?php
    echo esc_html__("Page: ", 'aimogen') . wp_kses_post(paginate_links( array(
        'base'         => admin_url('admin.php?page=aimogen_assistants_panel&wpage=%#%'),
        'total'        => $aimogen_assistants->max_num_pages,
        'current'      => $aimogen_assistant_page,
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
    </div>

    <div id="mymodalfzr_backup" class="codemodalfzr">
    <div class="codemodalfzr-content">
        <div class="codemodalfzr-header">
            <span id="aimogen_close_backup" class="codeclosefzr">&times;</span>
            <h2><span class="cr_color_white"><?php echo esc_html__("Backup/Restore Assistants", 'aimogen');?></span></h2>
        </div>
        <div class="codemodalfzr-body">
        <div class="table-responsive">
        <br/>
<?php
$aimogenMaxFileSize = wp_max_upload_size();
?>
<hr/>
<div class="aimogen-loader-bubble">
<h3 class="margin5"><?php echo esc_html__("Restore Assistants From File", 'aimogen');?>:
<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
    <div class="bws_hidden_help_text cr_min_260px">
        <?php
        echo esc_html__("Hit this button and you can restore assistants from file.", 'aimogen');
        ?>
    </div>
</div></h3>
<div class="aimogen_assistant_upload_form">
    <table class="form-table">
        <tbody>
        <tr>
            <th scope="row"><?php
        echo esc_html__("Backup File (*.json)", 'aimogen');
        ?></th>
            <td>
                <input type="file" id="aimogen_assistant_upload" accept=".json">
            </td>
        </tr>
        <tr>
            <th scope="row"><?php
        echo esc_html__("Overwrite Existing", 'aimogen');
        ?></th>
            <td>
                <input type="checkbox" id="aimogen_overwrite" value="1">
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div class="aimogen_upload_success aimogen_none margin5 colorgr"><?php
        echo esc_html__("File uploaded successfully you can view it in the assistant listing tab.", 'aimogen');
        ?></div>
                <div class="aimogen_progress aimogen_none"><span></span><small><?php
        echo esc_html__("Uploading", 'aimogen');
        ?></small></div>
                <div class="aimogen-error-msg"></div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <button class="button button-primary aimogen_block_input" id="aimogen_assistant_button" disabled aria-disabled="true" title="<?php echo esc_attr__('Restoring Assistants would call the retired Assistants API.', 'aimogen'); ?>"><?php echo esc_html__("Assistant Restore Disabled", 'aimogen');?></button><br>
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
               <?php echo esc_html__('Backup Current Assistants To File:', 'aimogen');?>
               <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
                  <div class="bws_hidden_help_text cr_min_260px">
                     <?php
                        echo esc_html__("Hit this button and you can backup the current assistants to file.", 'aimogen');
                        ?>
                  </div>
               </div>
            </h3>
            <form method="post" onsubmit="return confirm('Are you sure you want to download assistants to file?');"><input name="aimogen_nonce" type="hidden" value="<?php echo esc_html(wp_create_nonce('aimogen_assistants'));?>"><input name="aimogen_download_assistants_to_file" type="submit" class="button button-primary aimogen_block_input" value="Backup Assistants To File"></form>
         </div>
</div>
<br/>
<hr/>
<div class="aimogen-loader-bubble">
<h3 class="margin5"><?php echo esc_html__("Import Default Assistants (This Can Take For A While)", 'aimogen');?>:
<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
    <div class="bws_hidden_help_text cr_min_260px">
        <?php
        echo esc_html__("Hit this button and the plugin will create the default assistants which come bundled with the plugin.", 'aimogen');
        ?>
    </div>
</div></h3>
<table class="form-table">
        <tbody>
        <tr>
            <td colspan="2">
                <button class="button button-primary aimogen_block_input" id="aimogen_assistant_default_button" disabled aria-disabled="true" title="<?php echo esc_attr__('Importing defaults would create new Assistants, which is disabled.', 'aimogen'); ?>"><?php echo esc_html__("Default Assistant Import Disabled", 'aimogen');?></button><br>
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


<div id="mymodalfzr" class="codemodalfzr">
    <div class="codemodalfzr-content">
        <div class="codemodalfzr-header">
            <span id="aimogen_close" class="codeclosefzr">&times;</span>
            <h2><span class="cr_color_white"><?php echo esc_html__("Add New Assistant", 'aimogen');?></span></h2>
        </div>
        <div class="codemodalfzr-body">
        <div class="table-responsive">
        <form action="#" method="post" id="aimogen_assistants_form">
            <br/>
            <input type="hidden" name="action" value="aimogen_assistants">
            <input type="hidden" name="nonce" value="<?php echo esc_html(wp_create_nonce('aimogen_assistants'));?>">
            <h4><?php echo esc_html__("Assistant Name*", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the name of this assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
            <textarea rows="1" id="aimogen-assistant-title" name="aimogen-assistant-title" class="aimogen-full-size" placeholder="Assistant name" required></textarea>
            <br/>
            <h4><?php echo esc_html__("Assistant Model*", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the AI model of this assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <select autocomplete="off" id="aimogen-assistant-model" name="aimogen-assistant-model" class="aimogen-full-size">
<?php
if(aimogen_check_if_azure($aimogen_Main_Settings))
{
    $assist_mods = aimogen_get_assistant_models();
}
else
{
    $assist_mods = array_merge(aimogen_get_assistant_models(), get_option('aimogen_custom_models', array()));
}
foreach($assist_mods as $modelx)
{
    echo '<option value="' . esc_html($modelx) .'"';
    echo '>' . esc_html($modelx);
    if(aimogen_is_vision_model($modelx, ''))
    {
        echo esc_html__(" (Vision)", 'aimogen');
    }
    echo '</option>';
}
?>
        </select>
        <br/>
            <h4><?php echo esc_html__("Model Temperature", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("What sampling temperature to use, between 0 and 2. Higher values like 0.8 will make the output more random, while lower values like 0.2 will make it more focused and deterministic.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <input type="number" min="0" step="0.01" max="2" id="aimogen-assistant-temperature" name="aimogen-assistant-temperature" value="" placeholder="Model temperature" class="cr_width_full">
        <br/>
            <h4><?php echo esc_html__("Model Top_p", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("An alternative to sampling with temperature, called nucleus sampling, where the model considers the results of the tokens with top_p probability mass. So 0.1 means only the tokens comprising the top 10% probability mass are considered.", 'aimogen');
            ?>
        </div>
        </div></h4>
            <input type="number" min="0" max="1" step="0.01" id="aimogen-assistant-topp" name="aimogen-assistant-topp" value="" placeholder="Model top_p" class="cr_width_full">
            <br/>
            <h4><?php echo esc_html__("Assistant Description", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the description of this assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
            <textarea rows="1" id="aimogen-assistant-description" name="aimogen-assistant-description" class="aimogen-full-size" placeholder="Assistant description"></textarea>
            <br/>
            <h4><?php echo esc_html__("Assistant Context Prompt", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the prompt which will be sent to the AI. Add a context to the AI chatbot, so it knows how to act and how to respond to customers. You can define here the language, tone of voice and role of the AI assistant. Any other settings will also be able to be defined here. This text will be preppended to each conversation, to teach the AI some additional info about you or its behavior. This text will not be displayed to users, it will be only sent to the chatbot. You can also use shortcodes in this field. List of supported shortcodes: %%post_title%%, %%post_content%%, %%post_content_plain_text%%, %%post_excerpt%%, %%post_cats%%, %%post_tags%%, %%featured_image%%, %%blog_title%%, %%author_name%%, %%current_date_time%%, %%post_link%%, %%random_sentence%%, %%random_sentence2%%, %%user_name%%, %%user_email%%, %%user_display_name%%, %%user_role%%, %%user_id%%, %%user_firstname%%, %%user_lastname%%, %%user_url%%, %%user_description%%. You can also use custom fields (post meta) that it's assigned to posts using custom shortcodes in this format: %%!custom_field_slug!%%. You can also use custom user meta fields (user meta) which is assigned to users using custom shortcodes in this format: %%~custom_field_slug~%%. Example: if you wish to add data that is imported from the custom field post_data, you should use this shortcode: %%!post_data!%%. The length of this command should not be greater than the max token count set in the settings for the seed command - Update: %%related_questions_KEYWORD%% is also supported, to get a list of PAA questions for the KEYWORD you want to use. Update: nested shortcodes also supported (shortcodes generated by rules from other plugins).", 'aimogen');
            ?>
        </div>
        </div></h4>
        <textarea rows="4"  id="aimogen-assistant-prompt" name="aimogen-assistant-prompt" class="aimogen-full-size" placeholder="Assistant context prompt"></textarea>
            <br/>
            <h4><?php echo esc_html__("Assistant First Message", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the first message of this assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <textarea rows="4"  id="aimogen-assistant-first-message" name="aimogen-assistant-first-message" class="aimogen-full-size" placeholder="Assistant first message"></textarea>
        <br/>
        <h4><?php echo esc_html__("Code Interpreter", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Code Interpreter enables the assistant to write and run code. This tool can process files with diverse data and formatting, and generate files such as graphs. This feature supports a maximum of 20 files.", 'aimogen');
            ?>
        </div>
        </div>&nbsp;&nbsp;<input id="aimogen-assistant-code-interpreter" value="on" type="checkbox" name="aimogen-assistant-code-interpreter"></h4>
        <h4><?php echo esc_html__("File Search", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("File Search enables the assistant with knowledge from files that you or your users upload. Once a file is uploaded, the assistant automatically decides when to retrieve content based on user requests. To enable this functionality, a newer model is needed, version 1106 or newer.", 'aimogen');
            ?>
        </div>
        </div>&nbsp;&nbsp;<input id="aimogen-assistant-file_search" value="on" type="checkbox" name="aimogen-assistant-file_search"></h4>
        <h4><?php echo esc_html__("Assistant Files", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Select the files which will be available for the assistant. You can add more files in the 'Manage Assistant Files' menu. To enable this functionality, code interpreter or file_search needs to be enabled for this assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <select autocomplete="off" id="aimogen-assistant-files" multiple name="aimogen-assistant-files[]" class="aimogen-full-size resize_vertical" disabled>
            
        </select>
        <br/>
            <h4><?php echo esc_html__("Assistant Functions", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the function or an array of functions, which the assistant will be able to call You need to respect the required function format, for this to work.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <textarea rows="4"  id="aimogen-assistant-functions" name="aimogen-assistant-functions" class="aimogen-full-size" placeholder="{
    &quot;name&quot;: &quot;get_weather&quot;,
    &quot;description&quot;: &quot;Determine weather in my location&quot;,
    &quot;parameters&quot;: {
    &quot;type&quot;: &quot;object&quot;,
    &quot;properties&quot;: {
      &quot;location&quot;: {
        &quot;type&quot;: &quot;string&quot;,
        &quot;description&quot;: &quot;The city and state e.g. San Francisco, CA&quot;
      },
      &quot;unit&quot;: {
        &quot;type&quot;: &quot;string&quot;,
        &quot;enum&quot;: [
          &quot;c&quot;,
          &quot;f&quot;
        ]
      }
    },
    &quot;required&quot;: [
      &quot;location&quot;
    ]
  }
}"></textarea>
        <br/>
        <input type='button' class="button-primary" value="<?php esc_attr_e( 'Disable Functions', 'aimogen' ); ?>" id="aimogen_god_mode_new_disable"/>
        <br/>
        <input type='checkbox' class="god_mode-checkbox" id="function_ai"/><label for="function_ai"><?php echo esc_html__( 'AI Generate Reasoning', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_end"/><label for="function_end"><?php echo esc_html__( 'End Conversation', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_dalle"/><label for="function_dalle"><?php echo esc_html__( 'OpenAI AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_stable"/><label for="function_stable"><?php echo esc_html__( 'Stable Diffusion AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_midjourney"/><label for="function_midjourney"><?php echo esc_html__( 'Midjourney AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_replicate"/><label for="function_replicate"><?php echo esc_html__( 'Replicate AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_ideogram"/><label for="function_ideogram"><?php echo esc_html__( 'Ideogram AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_google_image"/><label for="function_google_image"><?php echo esc_html__( 'Google AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_stable_video"/><label for="function_stable_video"><?php echo esc_html__( 'Stable Diffusion AI Videos', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_lead_capture"/><label for="function_lead_capture"><?php echo esc_html__( 'Lead Capture', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_amazon"/><label for="function_amazon"><?php echo esc_html__( 'Amazon Product Listing', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_amazon_details"/><label for="function_amazon_details"><?php echo esc_html__( 'Amazon Product Details', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_booking"/><label for="function_booking"><?php echo esc_html__( 'Booking Calendar Integration', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_scraper"/><label for="function_scraper"><?php echo esc_html__( 'Website Scraper', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_rss"/><label for="function_rss"><?php echo esc_html__( 'RSS Parser', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_google"/><label for="function_google"><?php echo esc_html__( 'Google SERP Parser', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_youtube"/><label for="function_youtube"><?php echo esc_html__( 'YouTube Video Search', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_captions"/><label for="function_captions"><?php echo esc_html__( 'YouTube Video Captions Scraper', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_royalty"/><label for="function_royalty"><?php echo esc_html__( 'Royalty Free Image Search', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_email"/><label for="function_email"><?php echo esc_html__( 'Email Sending', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_webhook"/><label for="function_webhook"><?php echo esc_html__( 'Webhook Calling', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_omniblock"/><label for="function_omniblock"><?php echo esc_html__( 'OmniBlock Rule Trigger', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_database"/><label for="function_database"><?php echo esc_html__( 'Database Query (WordPress Database Access)', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_god_mode"/><label for="function_god_mode"><?php echo esc_html__( 'God Mode (WordPress Function Calling)', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_toubiz"<?php if(!$toubiz_active){echo ' disabled title="Required plugin (Aimogen Extension Toubiz API) not activated"';}?>/><label for="function_toubiz"><?php echo esc_html__( 'Toubiz API Integration', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_facebook"<?php if(!$fbomatic_active){echo ' disabled title="Required plugin (F-omatic) not activated"';}?>/><label for="function_facebook"><?php echo esc_html__( 'Facebook Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_facebook_image"<?php if(!$fbomatic_active){echo ' disabled title="Required plugin (F-omatic) not activated"';}?>/><label for="function_facebook_image"><?php echo esc_html__( 'Facebook Image Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_twitter"<?php if(!$twitomatic_active){echo ' disabled title="Required plugin (Twitomatic) not activated"';}?>/><label for="function_twitter"><?php echo esc_html__( 'Twitter Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_threads"<?php if(!$threadsomatic_active){echo ' disabled title="Required plugin (Threadsomatic) not activated"';}?>/><label for="function_threads"><?php echo esc_html__( 'Threads Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_instagram"<?php if(!$instamatic_active){echo ' disabled title="Required plugin (iMediamatic) not activated"';}?>/><label for="function_instagram"><?php echo esc_html__( 'Instagram Image Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_pinterest"<?php if(!$pinterestomatic_active){echo ' disabled title="Required plugin (Pinterestomatic) not activated"';}?>/><label for="function_pinterest"><?php echo esc_html__( 'Pinterest Image Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_business"<?php if(!$businessomatic_active){echo ' disabled title="Required plugin (Businessomatic) not activated"';}?>/><label for="function_business"><?php echo esc_html__( 'Google My Business Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_youtube_community"<?php if(!$youtubomatic_active){echo ' disabled title="Required plugin (Youtubomatic) not activated"';}?>/><label for="function_youtube_community"><?php echo esc_html__( 'YouTube Community Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_reddit"<?php if(!$redditomatic_active){echo ' disabled title="Required plugin (Redditomatic) not activated"';}?>/><label for="function_reddit"><?php echo esc_html__( 'Reddit Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-checkbox" id="function_linkedin"<?php if(!$linkedinomatic_active){echo ' disabled title="Required plugin (Linkedinomatic) not activated"';}?>/><label for="function_linkedin"><?php echo esc_html__( 'LinkedIn Posting', 'aimogen' ); ?></label>&nbsp;
        <h4><?php echo esc_html__("Assistant Avatar", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the avatar of the chatbot assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <div class="aimogen_gutenberg_input"><img id="aimogen-preview-image-new"/></div>
            <input type="hidden" name="aimogen-assistant-avatar" id="aimogen_image_id_new" value="" />
            <input type='button' class="button-primary" value="<?php esc_attr_e( 'Select an avatar', 'aimogen' ); ?>" id="aimogen_media_manager_new"/>&nbsp;
            <input type='button' class="button-primary" value="<?php esc_attr_e( 'Clear avatar', 'aimogen' ); ?>" id="aimogen_media_clear_new"/>
      <br/><br/>
<hr/>
      <button id="aimogen-assistants-save-button" class="button button-primary"><?php echo esc_html__("Save", 'aimogen');?></button>
   <div class="aimogen-assistants-success"></div>
   <br/>
</form>
            </div>
        </div>  
    </div>
</div>

<div id="mymodalfzr-edit" class="codemodalfzr">
    <div class="codemodalfzr-content">
        <div class="codemodalfzr-header">
            <span id="aimogen_close-edit" class="codeclosefzr">&times;</span>
            <h2><span class="cr_color_white"><?php echo esc_html__("Edit Assistant", 'aimogen');?></span></h2>
        </div>
        <div class="codemodalfzr-body">
        <div class="table-responsive">
        <form action="#" method="post" id="aimogen_assistants_form-edit">
            <br/>
            <input type="hidden" name="action" value="aimogen_assistants_edit">
            <input type="hidden" name="nonce" value="<?php echo esc_html(wp_create_nonce('aimogen_assistants'));?>">
            <input type="hidden" name="assistant_id" id="assistant_id" value="">
            <h4><?php echo esc_html__("Assistant Name*", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the name of this assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
            <textarea rows="1" id="aimogen-assistant-title-edit" name="aimogen-assistant-title" class="aimogen-full-size" placeholder="Assistant name" required></textarea>
            <br/>
            <h4><?php echo esc_html__("Assistant Model*", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the AI model of this assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <select autocomplete="off" id="aimogen-assistant-model-edit" name="aimogen-assistant-model" class="aimogen-full-size">
<?php
if(aimogen_check_if_azure($aimogen_Main_Settings))
{
    $assist_mods = aimogen_get_assistant_models();
}
else
{
    $assist_mods = array_merge(aimogen_get_assistant_models(), get_option('aimogen_custom_models', array()));
}
foreach($assist_mods as $modelx)
{
    echo '<option value="' . esc_html($modelx) .'"';
    echo '>' . esc_html($modelx);
    if(aimogen_is_vision_model($modelx, ''))
    {
        echo esc_html__(" (Vision)", 'aimogen');
    }
    echo '</option>';
}
?>
        </select> 
            <br/>
            <h4><?php echo esc_html__("Model Temperature", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("What sampling temperature to use, between 0 and 2. Higher values like 0.8 will make the output more random, while lower values like 0.2 will make it more focused and deterministic.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <input type="number" min="0" step="0.01" max="2" id="aimogen-assistant-temperature-edit" name="aimogen-assistant-temperature" value="" placeholder="Model temperature" class="cr_width_full">
        <br/>
            <h4><?php echo esc_html__("Model Top_p", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("An alternative to sampling with temperature, called nucleus sampling, where the model considers the results of the tokens with top_p probability mass. So 0.1 means only the tokens comprising the top 10% probability mass are considered.", 'aimogen');
            ?>
        </div>
        </div></h4>
            <input type="number" min="0" max="1" step="0.01" id="aimogen-assistant-topp-edit" name="aimogen-assistant-topp" value="" placeholder="Model top_p" class="cr_width_full">
            <br/>
            <h4><?php echo esc_html__("Assistant Description", 'aimogen');?>:<div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the description of this assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
            <textarea rows="1" id="aimogen-assistant-description-edit" name="aimogen-assistant-description" class="aimogen-full-size" placeholder="Assistant description"></textarea>
            <br/>
            <h4><?php echo esc_html__("Assistant Context Prompt", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the prompt which will be sent to the AI. Add a context to the AI chatbot, so it knows how to act and how to respond to customers. You can define here the language, tone of voice and role of the AI assistant. Any other settings will also be able to be defined here. This text will be preppended to each conversation, to teach the AI some additional info about you or its behavior. This text will not be displayed to users, it will be only sent to the chatbot. You can also use shortcodes in this field. List of supported shortcodes: %%post_title%%, %%post_content%%, %%post_content_plain_text%%, %%post_excerpt%%, %%post_cats%%, %%post_tags%%, %%featured_image%%, %%blog_title%%, %%author_name%%, %%current_date_time%%, %%post_link%%, %%random_sentence%%, %%random_sentence2%%, %%user_name%%, %%user_email%%, %%user_display_name%%, %%user_role%%, %%user_id%%, %%user_firstname%%, %%user_lastname%%, %%user_url%%, %%user_description%%. You can also use custom fields (post meta) that it's assigned to posts using custom shortcodes in this format: %%!custom_field_slug!%%. You can also use custom user meta fields (user meta) which is assigned to users using custom shortcodes in this format: %%~custom_field_slug~%%. Example: if you wish to add data that is imported from the custom field post_data, you should use this shortcode: %%!post_data!%%. The length of this command should not be greater than the max token count set in the settings for the seed command - Update: %%related_questions_KEYWORD%% is also supported, to get a list of PAA questions for the KEYWORD you want to use. Update: nested shortcodes also supported (shortcodes generated by rules from other plugins).", 'aimogen');
            ?>
        </div>
        </div></h4>
        <textarea rows="4"  id="aimogen-assistant-prompt-edit" name="aimogen-assistant-prompt" class="aimogen-full-size" placeholder="Assistant context prompt"></textarea>
            <br/>
            <h4><?php echo esc_html__("Assistant First Message", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the first message of this assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <textarea rows="4"  id="aimogen-assistant-first-message-edit" name="aimogen-assistant-first-message" class="aimogen-full-size" placeholder="Assistant first message"></textarea>
        <br/>
        <h4><?php echo esc_html__("Code Interpreter", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Code Interpreter enables the assistant to write and run code. This tool can process files with diverse data and formatting, and generate files such as graphs. This feature supports a maximum of 20 files.", 'aimogen');
            ?>
        </div>
        </div>&nbsp;&nbsp;<input id="aimogen-assistant-code-interpreter-edit" value="on" type="checkbox" name="aimogen-assistant-code-interpreter"></h4>
        <h4><?php echo esc_html__("File Search", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("File Search enables the assistant with knowledge from files that you or your users upload. Once a file is uploaded, the assistant automatically decides when to retrieve content based on user requests. To enable this functionality, a newer model is needed, version 1106 or newer.", 'aimogen');
            ?>
        </div>
        </div>&nbsp;&nbsp;<input id="aimogen-assistant-file_search-edit" value="on" type="checkbox" name="aimogen-assistant-file_search">&nbsp;&nbsp;<span id="aimogen-assistant-vector-store-edit"></span></h4>
        <h4><?php echo esc_html__("Assistant Files", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Select the files which will be available for the assistant. You can add more files in the 'Manage Assistant Files' menu. To enable this functionality, code interpreter or file_search needs to be enabled for this assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <select autocomplete="off" id="aimogen-assistant-files-edit" multiple name="aimogen-assistant-files[]" class="aimogen-full-size resize_vertical" disabled>
            
        </select>
        <br/>
            <h4><?php echo esc_html__("Assistant Functions", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the function or an array of functions, which the assistant will be able to call You need to respect the required function format, for this to work.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <textarea rows="4"  id="aimogen-assistant-functions-edit" name="aimogen-assistant-functions" class="aimogen-full-size" placeholder="{
    &quot;name&quot;: &quot;get_weather&quot;,
    &quot;description&quot;: &quot;Determine weather in my location&quot;,
    &quot;parameters&quot;: {
    &quot;type&quot;: &quot;object&quot;,
    &quot;properties&quot;: {
      &quot;location&quot;: {
        &quot;type&quot;: &quot;string&quot;,
        &quot;description&quot;: &quot;The city and state e.g. San Francisco, CA&quot;
      },
      &quot;unit&quot;: {
        &quot;type&quot;: &quot;string&quot;,
        &quot;enum&quot;: [
          &quot;c&quot;,
          &quot;f&quot;
        ]
      }
    },
    &quot;required&quot;: [
      &quot;location&quot;
    ]
  }
}"></textarea>
        <br/>
        <input type='button' class="button-primary" value="<?php esc_attr_e( 'Disable Functions', 'aimogen' ); ?>" id="aimogen_god_mode_new_disable-edit"/>
        <br/>
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_ai-edit"/><label for="function_ai-edit"><?php echo esc_html__( 'AI Generate Reasoning', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_end-edit"/><label for="function_end-edit"><?php echo esc_html__( 'End Conversation', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_dalle-edit"/><label for="function_dalle-edit"><?php echo esc_html__( 'OpenAI AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_stable-edit"/><label for="function_stable-edit"><?php echo esc_html__( 'Stable Diffusion AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_midjourney-edit"/><label for="function_midjourney-edit"><?php echo esc_html__( 'Midjourney AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_replicate-edit"/><label for="function_replicate-edit"><?php echo esc_html__( 'Replicate AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_ideogram-edit"/><label for="function_ideogram-edit"><?php echo esc_html__( 'Ideogram AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_google_image-edit"/><label for="function_google_image-edit"><?php echo esc_html__( 'Google AI Images', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_stable_video-edit"/><label for="function_stable_video-edit"><?php echo esc_html__( 'Stable Diffusion AI Videos', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_lead_capture-edit"/><label for="function_lead_capture-edit"><?php echo esc_html__( 'Lead Capture', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_amazon-edit"/><label for="function_amazon-edit"><?php echo esc_html__( 'Amazon Product Listing', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_amazon_details-edit"/><label for="function_amazon_details-edit"><?php echo esc_html__( 'Amazon Product Details', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_booking-edit"/><label for="function_booking-edit"><?php echo esc_html__( 'Booking Calendar Integration', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_scraper-edit"/><label for="function_scraper-edit"><?php echo esc_html__( 'Website Scraper', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_rss-edit"/><label for="function_rss-edit"><?php echo esc_html__( 'RSS Parser', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_google-edit"/><label for="function_google-edit"><?php echo esc_html__( 'Google SERP Parser', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_youtube-edit"/><label for="function_youtube-edit"><?php echo esc_html__( 'YouTube Video Search', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_captions-edit"/><label for="function_captions-edit"><?php echo esc_html__( 'YouTube Video Captions Scraper', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_royalty-edit"/><label for="function_royalty-edit"><?php echo esc_html__( 'Royalty Free Image Search', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_email-edit"/><label for="function_email-edit"><?php echo esc_html__( 'Email Sending', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_webhook-edit"/><label for="function_webhook-edit"><?php echo esc_html__( 'Webhook Calling', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_omniblock-edit"/><label for="function_omniblock-edit"><?php echo esc_html__( 'OmniBlock Rule Trigger', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_database-edit"/><label for="function_database-edit"><?php echo esc_html__( 'Database Query (WordPress Database Access)', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_god_mode-edit"/><label for="function_god_mode-edit"><?php echo esc_html__( 'God Mode (WordPress Function Calling)', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_toubiz-edit"<?php if(!$toubiz_active){echo ' disabled title="Required plugin (Aimogen Extension Toubiz API) not activated"';}?>/><label for="function_toubiz-edit"><?php echo esc_html__( 'Toubiz API Integration', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_facebook-edit"<?php if(!$fbomatic_active){echo ' disabled title="Required plugin (FAimogen-omatic) not activated"';}?>/><label for="function_facebook-edit"><?php echo esc_html__( 'Facebook Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_facebook_image-edit"<?php if(!$fbomatic_active){echo ' disabled title="Required plugin (F-omatic) not activated"';}?>/><label for="function_facebook_image-edit"><?php echo esc_html__( 'Facebook Image Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_twitter-edit"<?php if(!$twitomatic_active){echo ' disabled title="Required plugin (Twitomatic) not activated"';}?>/><label for="function_twitter-edit"><?php echo esc_html__( 'Twitter Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_threads-edit"<?php if(!$threadsomatic_active){echo ' disabled title="Required plugin (Threadsomatic) not activated"';}?>/><label for="function_threads-edit"><?php echo esc_html__( 'Threads Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_instagram-edit"<?php if(!$instamatic_active){echo ' disabled title="Required plugin (iMediamatic) not activated"';}?>/><label for="function_instagram-edit"><?php echo esc_html__( 'Instagram Image Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_pinterest-edit"<?php if(!$pinterestomatic_active){echo ' disabled title="Required plugin (Pinterestomatic) not activated"';}?>/><label for="function_pinterest-edit"><?php echo esc_html__( 'Pinterest Image Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_business-edit"<?php if(!$businessomatic_active){echo ' disabled title="Required plugin (Businessomatic) not activated"';}?>/><label for="function_business-edit"><?php echo esc_html__( 'Google My Business Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_youtube_community-edit"<?php if(!$youtubomatic_active){echo ' disabled title="Required plugin (Youtubomatic) not activated"';}?>/><label for="function_youtube_community-edit"><?php echo esc_html__( 'YouTube Community Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_reddit-edit"<?php if(!$redditomatic_active){echo ' disabled title="Required plugin (Redditomatic) not activated"';}?>/><label for="function_reddit-edit"><?php echo esc_html__( 'Reddit Posting', 'aimogen' ); ?></label>&nbsp;
        <input type='checkbox' class="god_mode-edit-checkbox" id="function_linkedin-edit"<?php if(!$linkedinomatic_active){echo ' disabled title="Required plugin (Linkedinomatic) not activated"';}?>/><label for="function_linkedin-edit"><?php echo esc_html__( 'LinkedIn Posting', 'aimogen' ); ?></label>&nbsp;
        <h4><?php echo esc_html__("Assistant Avatar", 'aimogen');?>:
        <div class="bws_help_box bws_help_box_right dashicons dashicons-editor-help cr_align_middle">
        <div class="bws_hidden_help_text cr_min_260px">
        <?php
            echo esc_html__("Set the avatar of the chatbot assistant.", 'aimogen');
            ?>
        </div>
        </div></h4>
        <div class="aimogen_gutenberg_input"><img id="aimogen-preview-image-new-edit"/></div>
            <input type="hidden" name="aimogen-assistant-avatar" id="aimogen_image_id_new-edit" value="" />
            <input type='button' class="button-primary" value="<?php esc_attr_e( 'Select an avatar', 'aimogen' ); ?>" id="aimogen_media_manager_new-edit"/>&nbsp;
            <input type='button' class="button-primary" value="<?php esc_attr_e( 'Clear avatar', 'aimogen' ); ?>" id="aimogen_media_clear_new-edit"/>
      <br/><br/>
<hr/>
      <button id="aimogen-assistants-save-button-edit" class="button button-primary"><?php echo esc_html__("Save", 'aimogen');?></button>
   <div class="aimogen-assistants-success"></div>
   <br/>
</form>
            </div>
        </div>  
    </div>
</div>
</div>
</div>
</div>
<?php
}
?>
