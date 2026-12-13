<?php
function aimogen_single_panel()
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
	$language_names = array(
		esc_html__("English", 'aimogen'),
		esc_html__("Spanish", 'aimogen'),
		esc_html__("French", 'aimogen'),
		esc_html__("Italian", 'aimogen'),
		esc_html__("Afrikaans", 'aimogen'),
		esc_html__("Albanian", 'aimogen'),
		esc_html__("Arabic", 'aimogen'),
		esc_html__("Amharic", 'aimogen'),
		esc_html__("Armenian", 'aimogen'),
		esc_html__("Belarusian", 'aimogen'),
		esc_html__("Bulgarian", 'aimogen'),
		esc_html__("Catalan", 'aimogen'),
		esc_html__("Chinese Simplified", 'aimogen'),
		esc_html__("Croatian", 'aimogen'),
		esc_html__("Czech", 'aimogen'),
		esc_html__("Danish", 'aimogen'),
		esc_html__("Dutch", 'aimogen'),
		esc_html__("Estonian", 'aimogen'),
		esc_html__("Filipino", 'aimogen'),
		esc_html__("Finnish", 'aimogen'),
		esc_html__("Galician", 'aimogen'),
		esc_html__("German", 'aimogen'),
		esc_html__("Greek", 'aimogen'),
		esc_html__("Hebrew", 'aimogen'),
		esc_html__("Hindi", 'aimogen'),
		esc_html__("Hungarian", 'aimogen'),
		esc_html__("Icelandic", 'aimogen'),
		esc_html__("Indonesian", 'aimogen'),
		esc_html__("Irish", 'aimogen'),
		esc_html__("Japanese", 'aimogen'),
		esc_html__("Korean", 'aimogen'),
		esc_html__("Latvian", 'aimogen'),
		esc_html__("Lithuanian", 'aimogen'),
		esc_html__("Norwegian", 'aimogen'),
		esc_html__("Macedonian", 'aimogen'),
		esc_html__("Malay", 'aimogen'),
		esc_html__("Maltese", 'aimogen'),
		esc_html__("Persian", 'aimogen'),
		esc_html__("Polish", 'aimogen'),
		esc_html__("Portuguese", 'aimogen'),
		esc_html__("Romanian", 'aimogen'),
		esc_html__("Russian", 'aimogen'),
		esc_html__("Serbian", 'aimogen'),
		esc_html__("Slovak", 'aimogen'),
		esc_html__("Slovenian", 'aimogen'),
		esc_html__("Swahili", 'aimogen'),
		esc_html__("Swedish", 'aimogen'),
		esc_html__("Thai", 'aimogen'),
		esc_html__("Turkish", 'aimogen'),
		esc_html__("Ukrainian", 'aimogen'),
		esc_html__("Vietnamese", 'aimogen'),
		esc_html__("Welsh", 'aimogen'),
		esc_html__("Yiddish", 'aimogen'),
		esc_html__("Tamil", 'aimogen'),
		esc_html__("Azerbaijani", 'aimogen'),
		esc_html__("Kannada", 'aimogen'),
		esc_html__("Basque", 'aimogen'),
		esc_html__("Bengali", 'aimogen'),
		esc_html__("Latin", 'aimogen'),
		esc_html__("Chinese Traditional", 'aimogen'),
		esc_html__("Esperanto", 'aimogen'),
		esc_html__("Georgian", 'aimogen'),
		esc_html__("Telugu", 'aimogen'),
		esc_html__("Gujarati", 'aimogen'),
		esc_html__("Haitian Creole", 'aimogen'),
		esc_html__("Urdu", 'aimogen'),
		esc_html__("Burmese", 'aimogen'),
		esc_html__("Bosnian", 'aimogen'),
		esc_html__("Cebuano", 'aimogen'),
		esc_html__("Chichewa", 'aimogen'),
		esc_html__("Corsican", 'aimogen'),
		esc_html__("Frisian", 'aimogen'),
		esc_html__("Scottish Gaelic", 'aimogen'),
		esc_html__("Hausa", 'aimogen'),
		esc_html__("Hawaian", 'aimogen'),
		esc_html__("Hmong", 'aimogen'),
		esc_html__("Igbo", 'aimogen'),
		esc_html__("Javanese", 'aimogen'),
		esc_html__("Kazakh", 'aimogen'),
		esc_html__("Khmer", 'aimogen'),
		esc_html__("Kurdish", 'aimogen'),
		esc_html__("Kyrgyz", 'aimogen'),
		esc_html__("Lao", 'aimogen'),
		esc_html__("Luxembourgish", 'aimogen'),
		esc_html__("Malagasy", 'aimogen'),
		esc_html__("Malayalam", 'aimogen'),
		esc_html__("Maori", 'aimogen'),
		esc_html__("Marathi", 'aimogen'),
		esc_html__("Mongolian", 'aimogen'),
		esc_html__("Nepali", 'aimogen'),
		esc_html__("Pashto", 'aimogen'),
		esc_html__("Punjabi", 'aimogen'),
		esc_html__("Samoan", 'aimogen'),
		esc_html__("Sesotho", 'aimogen'),
		esc_html__("Shona", 'aimogen'),
		esc_html__("Sindhi", 'aimogen'),
		esc_html__("Sinhala", 'aimogen'),
		esc_html__("Somali", 'aimogen'),
		esc_html__("Sundanese", 'aimogen'),
		esc_html__("Swahili", 'aimogen'),
		esc_html__("Tajik", 'aimogen'),
		esc_html__("Uzbek", 'aimogen'),
		esc_html__("Xhosa", 'aimogen'),
		esc_html__("Yoruba", 'aimogen'),
		esc_html__("Zulu", 'aimogen'),
		esc_html__("Assammese", 'aimogen'),
		esc_html__("Aymara", 'aimogen'),
		esc_html__("Bambara", 'aimogen'),
		esc_html__("Bhojpuri", 'aimogen'),
		esc_html__("Dhivehi", 'aimogen'),
		esc_html__("Dogri", 'aimogen'),
		esc_html__("Ewe", 'aimogen'),
		esc_html__("Guarani", 'aimogen'),
		esc_html__("Ilocano", 'aimogen'),
		esc_html__("Kinyarwanda", 'aimogen'),
		esc_html__("Konkani", 'aimogen'),
		esc_html__("Krio", 'aimogen'),
		esc_html__("Kurdish - Sorani", 'aimogen'),
		esc_html__("Lingala", 'aimogen'),
		esc_html__("Luganda", 'aimogen'),
		esc_html__("Maithili", 'aimogen'),
		esc_html__("Meiteilon", 'aimogen'),
		esc_html__("Mizo", 'aimogen'),
		esc_html__("Odia", 'aimogen'),
		esc_html__("Oromo", 'aimogen'),
		esc_html__("Quechua", 'aimogen'),
		esc_html__("Sanskrit", 'aimogen'),
		esc_html__("Sepedi", 'aimogen'),
		esc_html__("Tatar", 'aimogen'),
		esc_html__("Tigrinya", 'aimogen'),
		esc_html__("Tsonga", 'aimogen'),
		esc_html__("Turkmen", 'aimogen'),
		esc_html__("Twi", 'aimogen'),
		esc_html__("Uyghur", 'aimogen')
	);
?>
<div id="aimogen-dialog" class="hidden">
  <h3 class="aimogen-middle"><?php echo esc_html__("Post created as draft. Choose what to do next:", 'aimogen');?></h3>
  <p class="aimogen-middle"><button id="aimogen-success-button" adminurl="<?php echo esc_url(admin_url('post.php?post='));?>" postid=""><?php echo esc_html__("Edit Created Post", 'aimogen');?></button></p>
  <p class="aimogen-middle"><button id="aimogen-close-button" onclick="window.location='#';"><?php echo esc_html__("Continue Creating Posts With AI", 'aimogen');?></button></p>
</div>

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
               <?php esc_html_e( 'AI Content Creator', 'aimogen' ); ?>
            </div>
            <div class="aimogen-sidebar-nav">
               
<div id="postbox-container-1" class="postbox-container">
<div id="side-sortables" class="meta-box-sortables ui-sortable">

<div class="aimogen-sidebar-footer">
<div class="postbox-header"><h2 class="hndle ui-sortable-handle"><div class="tool" data-tip="Set the general topic based on which the content will be generated."><?php echo esc_html__("Topic", 'aimogen');?></div></h2>
</div><div class="inside">
<div class="submitbox" id="submitpost">

<div id="minor-publishing">


<p class="aimogen-middle"><?php echo esc_html__("To get started, you can enter a topic here and start generating the title & content!", 'aimogen');?></p>
	<div class="aimogen-minor-publishing-actions">
<textarea rows="5" id="aimogen_topics" onkeyup="aimogen_all_empty();" class="aimogen_gutenberg_input" placeholder="The main topic of the content"></textarea>
					<div class="clear"></div>
					<p><input type="button" name="generate_title" id="generate_title" class="aimogen_gutenberg_input button button-primary button-large" value="Generate Title"></p>
					<p><input type="button" name="generate_all" id="generate_all" class="aimogen_gutenberg_input button button-primary button-large" value="Generate All"></p>
					<div class="clear"></div>
	</div>

	<div class="clear"></div>
</div>
</div>
	</div>
</div>

<div class="aimogen-sidebar-footer">
<div class="postbox-header"><h2 class="hndle ui-sortable-handle"><div class="tool" data-tip="Set the general parameters for your generated content."><?php echo esc_html__("Post Options", 'aimogen');?>
                              </div></h2>
</div><div class="inside">
<div class="submitbox" id="otherpost">

<div id="other-publishing">


	<div class="aimogen-minor-publishing-actions">
	<div class="cr-align-left">
	<div class="tool" data-tip="Set the post type."><?php echo esc_html__("Post Type", 'aimogen');?>:
                              </div>
							</div>
							<select id="submit_type" name="submit_type" class="aimogen_gutenberg_input">
<?php
foreach ( get_post_types( '', 'names' ) as $post_type ) {
   if(strstr($post_type, 'aimogen_'))
   {
      continue;
   }
   echo '<option value="' . esc_attr($post_type) . '"';
   echo '>' . esc_html($post_type) . '</option>';
}
?>
							</select> 
					<div class="clear"></div>
	<div class="cr-align-left">
	<div class="tool" data-tip="Set the post status."><?php echo esc_html__("Status", 'aimogen');?>:
                              </div>
							</div>
							<select id="submit_status" name="submit_status" class="aimogen_gutenberg_input">
							<option value="draft" selected><?php echo esc_html__("Draft", 'aimogen');?></option>
							<option value="pending"><?php echo esc_html__("Pending", 'aimogen');?></option>
							<option value="publish"><?php echo esc_html__("Published", 'aimogen');?></option>
							<option value="private"><?php echo esc_html__("Private", 'aimogen');?></option>
							<option value="trash"><?php echo esc_html__("Trash", 'aimogen');?></option>
							</select> 
					<div class="clear"></div>
					<div class="cr-align-left">
	<div class="tool" data-tip="Stick this post to the front page."><?php echo esc_html__("Sticky", 'aimogen');?>:
                              </div>
							</div>
							<select id="post_sticky" name="post_sticky" class="aimogen_gutenberg_input">
							<option value="no"><?php echo esc_html__("No", 'aimogen');?></option>
							<option value="yes"><?php echo esc_html__("Yes", 'aimogen');?></option>
							</select> 
					<div class="clear"></div>
					<div class="cr-align-left">
	<div class="tool" data-tip="Set the post author."><?php echo esc_html__("Author", 'aimogen');?>:
                              </div>
							</div>
<?php
	$curruser = get_current_user_id();
    wp_dropdown_users(['class' => 'aimogen_gutenberg_input', 'id' => 'post_author', 'name' => 'post_author', 'selected' => $curruser, 'role__in' => array('administrator', 'editor', 'author', 'contributor')]);
?>
					<div class="clear"></div>
					<div class="cr-align-left">
	<div class="tool" data-tip="Set the post publish date."><?php echo esc_html__("Publish Date", 'aimogen');?>:
                              </div>
							</div>
<?php
$date1x = new DateTime('now', aimogen_get_blog_timezone());
?>
							<input type="datetime-local" id="post_date" name="post_date" value="<?php echo esc_attr( $date1x->format('Y-m-d\TH:i:s') ); ?>" class="aimogen_gutenberg_input" />
					<div class="clear"></div>
					<div class="cr-align-left">
	<div class="tool" data-tip="Set the post categories."><?php echo esc_html__("Post Categories", 'aimogen');?>:
                              </div>
							</div>
							<?php
$default_category = get_option('default_category');
$args = array(
	'orderby'          => 'name',
	'hide_empty'       => 0,
	'echo'             => 0,
	'class'            => 'aimogen_gutenberg_input',
	'id'               => 'post_category',
	'name'             => 'post_category',
	'selected'         => $default_category
);
$select_cats = wp_dropdown_categories($args);
$select_cats = str_replace( "name='post_category'", "name='post_category[]' multiple='multiple'", $select_cats );
$select_cats = str_replace( 'name="post_category"', 'name="post_category[]" multiple="multiple"', $select_cats );
// ignore, as it is a safe output
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $select_cats;
?>
					<div class="clear"></div><div class="cr-align-left">
	<div class="tool" data-tip="Set the post tags."><?php echo esc_html__("Post Tags", 'aimogen');?>:
                              </div>
							</div>
							<input id="post_tags" name="post_tags" type="text" list="post_tags_list" class="aimogen_gutenberg_input" value="" placeholder="Tag list"/>
							<datalist id="post_tags_list">
<?php
$xtags = get_tags(array(
  'hide_empty' => false
));
if(!is_wp_error($xtags))
{
	foreach ($xtags as $tag) {
		echo '<option>' . esc_html($tag->name) . '</option>';
	}
}
?>
							</datalist>
<small class="cr-align-left aimogen_gutenberg_input"><?php echo esc_html__("Separate tags with commas", 'aimogen');?></small>
					<div class="clear"></div>
	</div>

	<div class="clear"></div>
</div>
</div>
	</div>
</div>

<div class="aimogen-sidebar-footer">
<div class="postbox-header"><h2 class="hndle ui-sortable-handle"><div class="tool" data-tip="Set the featured image of the created post."><?php echo esc_html__("Featured Image", 'aimogen');?></div></h2>
</div><div class="inside">
<div class="submitbox" id="submitpost">

<div id="minor-publishing">
	<div class="aimogen-minor-publishing-actions">
<?php
echo '<div class="aimogen_gutenberg_input"><img id="aimogen-preview-image"/></div>';?>
 <input type="hidden" name="aimogen_image_id" id="aimogen_image_id" value="" class="regular-text" />
 <input type='button' class="button-primary" value="<?php esc_attr_e( 'Select an image', 'aimogen' ); ?>" id="aimogen_media_manager"/>


	<div class="clear"></div>
	</div>

	<div class="clear"></div>
</div>
</div>
	</div>
</div>

<div class="aimogen-sidebar-footer">
<div class="postbox-header"><h2 class="hndle ui-sortable-handle"><div class="tool" data-tip="Set the general parameters for your generated content."><?php echo esc_html__("Content Parameters", 'aimogen');?>
                              </div></h2>
</div><div class="inside">
<div class="submitbox" id="otherpost">

<div id="other-publishing">


	<div class="aimogen-minor-publishing-actions">
	<div class="cr-align-left">
	<div class="tool" data-tip="Set the language of the created content."><?php echo esc_html__("Language", 'aimogen');?>:
                              </div>
							</div>
							<input id="language" name="language" type="text" list="languages" class="aimogen_gutenberg_input" value="English" placeholder="Language"/>
							<datalist id="languages">
<?php
foreach($language_names as $ln)
{
	echo '<option>' . esc_html($ln) . '</option>';
}
?>
							</datalist>
					<div class="clear"></div>
					<div class="cr-align-left">
	<div class="tool" data-tip="Set the writing style for the created content."><?php echo esc_html__("Writing Style", 'aimogen');?>:
                              </div>
							</div>
							<input id="writing_style" name="writing_style" type="text" list="writing_styles" class="aimogen_gutenberg_input" value="Creative" placeholder="Style"/>
							<datalist id="writing_styles">
							<option>Informative</option>
							<option>Academic</option>
							<option>Descriptive</option>
							<option>Detailed</option>
							<option>Dramative</option>
							<option>Fiction</option>
							<option>Expository</option>
							<option>Historical</option>
							<option>Dialogue</option>
							<option>Creative</option>
							<option>Critical</option>
							<option>Narrative</option>
							<option>Persuasive</option>
							<option>Reflective</option>
							<option>Argumentative</option>
							<option>Analytical</option>
							<option>Blog</option>
							<option>News</option>
							<option>Casual</option>
							<option>Pastoral</option>
							<option>Personal</option>
							<option>Poetic</option>
							<option>Satirical</option>
							<option>Sensory</option>
							<option>Articulate</option>
							<option>Monologue</option>
							<option>Colloquial</option>
							<option>Comparative</option>
							<option>Concise</option>
							<option>Biographical</option>
							<option>Anecdotal</option>
							<option>Evaluative</option>
							<option>Letter</option>
							<option>Lyrical</option>
							<option>Simple</option>
							<option>Vivid</option>
							<option>Journalistic</option>
							<option>Technical</option>
							<option>Direct</option>
							<option>Emotional</option>
							<option>Metaphorical</option>
							<option>Objective</option>
							<option>Rhetorical</option>
							<option>Theoretical</option>
							<option>Business</option>
							<option>Report</option>
							<option>Research</option>
							</datalist>
					<div class="clear"></div>
					<div class="cr-align-left">
	<div class="tool" data-tip="Set the writing tone for the created content."><?php echo esc_html__("Writing Tone", 'aimogen');?>:
                              </div>
							</div>
							<input id="writing_tone" name="writing_tone" type="text" list="writing_tones" class="aimogen_gutenberg_input" value="Neutral" placeholder="Tone"/>
							<datalist id="writing_tones">
							<option>Neutral</option>
							<option>Formal</option>
							<option>Assertive</option>
							<option>Cheerful</option>
							<option>Humorous</option>
							<option>Informal</option>
							<option>Inspirational</option>
							<option>Professional</option>
							<option>Emotional</option>
							<option>Persuasive</option>
							<option>Supportive</option>
							<option>Sarcastic</option>
							<option>Condescending</option>
							<option>Skeptical</option>
							<option>Narrative</option>
							<option>Journalistic</option>
							<option>Conversational</option>
							<option>Factual</option>
							<option>Friendly</option>
							<option>Polite</option>
							<option>Scientific</option>
							<option>Sensitive</option>
							<option>Sincere</option>
							<option>Curious</option>
							<option>Dissapointed</option>
							<option>Encouraging</option>
							<option>Optimistic</option>
							<option>Surprised</option>
							<option>Worried</option>
							<option>Confident</option>
							<option>Authoritative</option>
							<option>Nostalgic</option>
							<option>Sympathetic</option>
							<option>Suspenseful</option>
							<option>Romantic</option>
							<option>Serious</option>
							</datalist>
					<div class="clear"></div>
	</div>

	<div class="clear"></div>
</div>
</div>
	</div>
</div>

<div class="aimogen-sidebar-footer">
<div class="postbox-header"><h2 class="hndle ui-sortable-handle"><div class="tool" data-tip="General settings which will change the text generator behaviour."><?php echo esc_html__("Model Settings", 'aimogen');?>

</div></h2><div class="paddings_cr"><input type="button" name="aimogen_toggle_model" id="aimogen_toggle_model" onclick="aimogen_call_func()" class="button button-primary button-large" value="Show"></div>
</div><div id="model_holder" class="inside cr_display_none">
<div class="submitbox" id="otherpost">

<div id="other-publishing">


	<div class="aimogen-minor-publishing-actions">
	<div class="cr-align-left">
	<div class="tool" data-tip="Higher values means the model will take more risks. Between 0 and 1."><?php echo esc_html__("Temperature", 'aimogen');?>:
                              </div>
							</div>
	<input type="number" min="0" max="2" step="0.01" name="temperature" id="temperature" class="aimogen_gutenberg_input" value="1" placeholder="Temperature">
					<div class="clear"></div>
					<div class="cr-align-left">
	<div class="tool" data-tip="Higher values means the model will generate more content. Accepted ranges vary based on selected AI model max token count."><?php echo esc_html__("Max Tokens", 'aimogen');?>:
                              </div>
							</div>
	<input type="number" min="1" step="1" name="max_tokens" id="max_tokens" class="aimogen_gutenberg_input" value="4000" placeholder="Max Tokens">
   <div class="clear"></div>
<?php if (defined('AIMOGEN_ASSISTANTS_API_RETIRED') && AIMOGEN_ASSISTANTS_API_RETIRED) { ?>
					<input type="hidden" id="assistant_id_single" name="assistant_id_single" value="">
<?php } else { ?>
					<div class="cr-align-left">
	<div class="tool" data-tip="Select the AI Assistant you wish to use for the content creator."><?php echo esc_html__("Model", 'aimogen');?>:
                              </div>
							</div>
							<select id="assistant_id_single" name="assistant_id_single" onchange="singleAssistantChanged();" class="aimogen_gutenberg_input">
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
        echo '<option value="" selected';
        echo '>' . esc_html__("Don't use assistants, use AI models instead", 'aimogen') . '</option>';
        foreach($all_assistants as $myassistant)
        {
            echo '<option value="' . esc_html($myassistant->ID) .'"';
            echo '>' . esc_html($myassistant->post_title);
            echo '</option>';
        }
    }
}
?>
    </select>
<?php } ?>
                  <div class="clear"></div>
					<div class="cr-align-left">
	<div class="tool" data-tip="Select the AI model you wish to use for the content creator."><?php echo esc_html__("Model", 'aimogen');?>:
                              </div>
							</div>
							<select id="model" name="model" class="disableAssistantsDynamic aimogen_gutenberg_input">
<?php
foreach($all_models as $modelx)
{
   echo '<option value="' . esc_html($modelx) .'"';
   echo '>' . esc_html($modelx) . esc_html(aimogen_get_model_provider($modelx)) . '</option>';
}
?>
						</select>
					<div class="clear"></div>
	</div>

	<div class="clear"></div>
</div>
</div>
	</div>
</div>

<div class="aimogen-sidebar-footer">
<div class="postbox-header"><h2 class="hndle ui-sortable-handle"><div class="tool" data-tip="Enter your prompts, based on which each part of the content will be edited."><?php echo esc_html__("Prompts", 'aimogen');?>
                              </div></h2><div class="paddings_cr"><input type="button" name="aimogen_toggle_prompt" id="aimogen_toggle_prompt" onclick="aimogen_prompt_func()" class="button button-primary button-large" value="Show"></div>
</div><div id="prompt_holder" class="inside cr_display_none">
<div class="submitbox" id="submitpost">

<div id="prompt-publishing">


	<div class="aimogen-minor-publishing-actions">
	<div class="cr-align-left">
	<div class="tool" data-tip="Prompt to be used for the Post Title. You can use the following shortcodes: %%topic%%, %%language%%, %%writing_style%%, %%writing_tone%%"><b><?php echo esc_html__("Title", 'aimogen');?></b> <?php echo esc_html__("Prompt", 'aimogen');?>:
                              </div>
							</div>
<textarea rows="6" id="prompt_title" placeholder="The prompt to be used for the title generator" class="aimogen_gutenberg_input">Write a title for an article about "%%topic%%" in %%language%%. Style: %%writing_style%%. Tone: %%writing_tone%%. Must be between 40 and 60 characters.</textarea>
					<div class="clear"></div>
	</div>

	<div class="aimogen-minor-publishing-actions">
	<div class="cr-align-left">
	<div class="tool" data-tip="Prompt to be used for the Post Sections. You can use the following shortcodes: %%title%%, %%language%%, %%writing_style%%, %%writing_tone%%, %%sections_count%%"><b><?php echo esc_html__("Sections", 'aimogen');?></b> <?php echo esc_html__("Prompt", 'aimogen');?>:
                              </div>
							</div>
<textarea rows="6" id="prompt_sections" placeholder="The prompt to be used for the sections generator" class="aimogen_gutenberg_input">Write %%sections_count%% consecutive headings for an article about "%%title%%", in %%language%%. Style: %%writing_style%%. Tone: %%writing_tone%%.</textarea>
					<div class="clear"></div>
	</div>

	<div class="aimogen-minor-publishing-actions">
	<div class="cr-align-left">
	<div class="tool" data-tip="Prompt to be used for the Post Content. You can use the following shortcodes: %%title%%, %%language%%, %%writing_style%%, %%writing_tone%%, %%sections%%, %%paragraphs_per_section%%"><b><?php echo esc_html__("Content", 'aimogen');?></b> <?php echo esc_html__("Prompt", 'aimogen');?>:
                              </div>
							</div>
<textarea rows="6" id="prompt_content" placeholder="The prompt to be used for the content generator" class="aimogen_gutenberg_input">Write an article about "%%title%%" in %%language%%. The article is organized by the following headings:

%%sections%%

Write %%paragraphs_per_section%% paragraphs per heading.

Use HTML for formatting, include h2 tags, h3 tags, lists and bold. When applicable, add also HTML tables with WordPress styling (you can use WordPress table classes). Table data must be relevant, creative, short and simple.

Add an introduction and a conclusion.

Style: %%writing_style%%. Tone: %%writing_tone%%.</textarea>
					<div class="clear"></div>
	</div>

	<div class="aimogen-minor-publishing-actions">
	<div class="cr-align-left">
	<div class="tool" data-tip="Select if you want to run the above prompt for each section separately or only once for the entire content. Note that changing this settings will automatically change the value of the 'Content Prompt' settings field from above."><?php echo esc_html__("Run The Content Prompt Separately For Each Section", 'aimogen');?>:
                              </div>
							</div>
			<select id="content_gen_type" name="content_gen_type" onchange="content_gen_changed();" class="aimogen_gutenberg_input">
			<option value="no"><?php echo esc_html__("No", 'aimogen');?></option>
			<option value="yes"><?php echo esc_html__("Yes", 'aimogen');?></option>
			</select> 
					<div class="clear"></div>
	</div>

	<div class="aimogen-minor-publishing-actions">
	<div class="cr-align-left">
	<div class="tool" data-tip="Prompt to be used for the Post Excerpt. You can use the following shortcodes: %%title%%, %%language%%, %%writing_style%%, %%writing_tone%%, %%sections%%"><b><?php echo esc_html__("Excerpt", 'aimogen');?></b> <?php echo esc_html__("Prompt", 'aimogen');?>:
                              </div>
							</div>
<textarea rows="6" id="prompt_excerpt" placeholder="The prompt to be used for the excerpt generator" class="aimogen_gutenberg_input">Write an excerpt for an article about "%%title%%" in %%language%%. Style: %%writing_style%%. Tone: %%writing_tone%%. Must be between 150 and 250 characters.</textarea>
					<div class="clear"></div>
	</div>

<div class="aimogen-minor-publishing-actions">
<div class="cr-align-left">
<div class="tool" data-tip="Prompt to be used for the Post Custom Fields. You can use the following shortcodes: %%meta_title%%, %%title%%, %%language%%, %%writing_style%%, %%writing_tone%%, %%sections%%"><b><?php echo esc_html__("Custom Fields", 'aimogen');?></b> <?php echo esc_html__("Prompt", 'aimogen');?>:
                           </div>
                  </div>
<textarea rows="6" id="prompt_custom" placeholder="The prompt to be used for the custom field generator" class="aimogen_gutenberg_input">Write the content of a WordPress custom field with title: "%%meta_title%%" in %%language%%. Style: %%writing_style%%. Tone: %%writing_tone%%. Must be between 150 and 250 characters.</textarea>
            <div class="clear"></div>
</div>

	<div class="clear"></div>
</div>
</div>
	</div>
</div>

</div></div>
            </div>
            <div class="aimogen-sidebar-footer">
               <strong><?php esc_html_e( 'Need a quick start?', 'aimogen' ); ?></strong>
               <span><?php esc_html_e( '1. Add a topic.', 'aimogen' ); ?></span>
               <span><?php esc_html_e( '2. Click \'Generate All\'.', 'aimogen' ); ?></span>
               <span><?php esc_html_e( '3. Edit and publish created post.', 'aimogen' ); ?></span>
               <span>
                  <?php esc_html_e( 'Watch tutorials on', 'aimogen' ); ?>
                  <a href="https://www.youtube.com/channel/UCVLIksvzyk-D_oEdHab2Lgg" target="_blank" rel="noopener noreferrer">CodeRevolutionTV</a>
               </span>
            </div>
         </div>
      </aside>
<div class="gs_popuptype_holder seo_pops aimogen-admin-main">
<hr class="wp-header-end">
<?php
$max_execution = ini_get('max_execution_time');
if($max_execution != 0 && $max_execution < 1000)
{
    ?>
    <div class="notice notice-error">
        <p class="cr_red">
            <?php 
			/* translators: %1$s is the current max_execution_time value; %2$s is the link to the server-settings help page */
			echo sprintf( wp_kses( __( "Warning! Your PHP INI max_execution_time is less than 1000 seconds (%1\$s). This means that the plugin's execution will be forcefully stopped by your server after this amount of seconds. Please increase it to ensure that the plugin functions properly. Please check details on server settings, <a href='%2\$s' target='_blank'>here</a>.", 'aimogen'), array(  'a' => array( 'href' => array(), 'target' => array() ) ) ), esc_html($max_execution), esc_url( get_admin_url() . 'admin.php?page=aimogen_logs#tab-2' ) );?>
        </p>
    </div>
    <?php
}
?>
<form name="aimogen-single-post" action="<?php $host = isset($_SERVER['HTTP_HOST']) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
$uri  = isset($_SERVER['REQUEST_URI']) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';

$action = ( aimogen_isSecure() ? 'https://' : 'http://' ) . $host . $uri;

echo esc_url( $action );?>" method="post" id="aimogen-single-post">
<div id="poststuff">
<div class="metabox-holder columns-2">
<div>

<div id="titlediv">
<div id="titlewrap">
	<h2 class="top_heading"><?php echo esc_html__("Post Title", 'aimogen'); ?></h2>
	<input type="text" name="post_title" size="30" value="" id="title" spellcheck="true" autocomplete="off" placeholder="Post title" onkeyup="aimogen_title_empty();">
</div>
	<div class="inside">
			</div></div><!-- /titlediv -->

	<div id="gendiv">
<div id="genwrap">
<hr/>
<h2 class="top_heading"><?php echo esc_html__("Post Sections", 'aimogen'); ?></h2>
<div class="aimogen-minor-publishing-actions">
<?php echo esc_html__("Number of created sections:", 'aimogen'); ?>&nbsp;
<select name="section_count" id="section_count" class="postform">
	<option value="1">1</option>
	<option value="2" selected>2</option>
	<option value="3">3</option>
	<option value="4">4</option>
	<option value="5">5</option>
	<option value="6">6</option>
	<option value="7">7</option>
	<option value="8">8</option>
	<option value="9">9</option>
	<option value="10">10</option>
	<option value="11">11</option>
	<option value="12">12</option>
	<option value="13">13</option>
	<option value="14">14</option>
	<option value="15">15</option>
	<option value="16">16</option>
	<option value="17">17</option>
	<option value="18">18</option>
	<option value="19">19</option>
	<option value="20">20</option>
</select>&nbsp;
<br/>
<input type="button" name="generate_sections" id="generate_sections" class="button button-primary button-large" value="Generate Sections">
</div>
	<textarea rows="5" name="post_sections" size="30" value="" id="post_sections" spellcheck="true" autocomplete="off" placeholder="Post Sections" class="aimogen_gutenberg_input"></textarea>
</div>
	<div class="inside">
		<div id="gen-slug-box" class="hide-if-no-js">
				</div>
			</div></div><!-- /gendiv -->
			<hr/>
			<h2 class="top_heading"><?php echo esc_html__("Post Content", 'aimogen'); ?></h2>
			<div class="aimogen-minor-publishing-actions">
<?php echo esc_html__("Number of paragraphs per section:", 'aimogen'); ?>&nbsp;
<select name="paragraph_count" id="paragraph_count" class="postform">
	<option value="1">1</option>
	<option value="2">2</option>
	<option value="3" selected>3</option>
	<option value="4">4</option>
	<option value="5">5</option>
	<option value="6">6</option>
	<option value="7">7</option>
	<option value="8">8</option>
	<option value="9">9</option>
	<option value="10">10</option>
	<option value="11">11</option>
	<option value="12">12</option>
	<option value="13">13</option>
	<option value="14">14</option>
	<option value="15">15</option>
	<option value="16">16</option>
	<option value="17">17</option>
	<option value="18">18</option>
	<option value="19">19</option>
	<option value="20">20</option>
	<option value="21">21</option>
	<option value="22">22</option>
	<option value="23">23</option>
	<option value="24">24</option>
	<option value="25">25</option>
	<option value="26">26</option>
	<option value="27">27</option>
	<option value="28">28</option>
	<option value="29">29</option>
	<option value="30">30</option>
</select>&nbsp;
<br/>
<input type="button" name="generate_paragraphs" id="generate_paragraphs" class="button button-primary button-large" value="Generate Content">
</div>
	<?php
          $settings = array(
            'textarea_name' => 'post_content',
            'media_buttons' => true,
            'quicktags' => true,
            'tabindex' => '4'
          );
          wp_editor( '', 'post_content', $settings );
		  wp_nonce_field( 'create_post', 'create_post_nonce' );
        ?>

<div id="excdiv">
<div id="excwrap">
<hr/>
<h2 class="top_heading"><?php echo esc_html__("Post Excerpt", 'aimogen'); ?></h2>
<div class="aimogen-minor-publishing-actions">
<input type="button" name="generate_excerpt" id="generate_excerpt" class="button button-primary button-large" value="Generate Excerpt">
</div>
	<textarea rows="5" name="post_excerpt" size="30" value="" id="post_excerpt" spellcheck="true" autocomplete="off" placeholder="Post Excerpt" class="aimogen_gutenberg_input"></textarea>
</div>
	<div class="inside">
		<div id="exc-slug-box" class="hide-if-no-js">
				</div>
			</div></div><!-- /excdiv -->

<div id="postcustom" class="postbox-aimogen">
<div class="postbox-header"><h2 class="top_heading"><?php echo esc_html__("Custom Fields", 'aimogen');?></h2>
</div><div class="inside">
<div id="postcustomstuff">
<div id="ajax-response"></div>
<table id="list-table-added">
	<thead>
	<tr>
		<th class="left"><?php echo esc_html__("Name", 'aimogen');?></th>
		<th><?php echo esc_html__("Value", 'aimogen');?></th>
	</tr>
	</thead>
	<tbody >
   </tbody>
</table>

<table id="list-table" class="cr_none">
	<thead>
	<tr>
		<th class="left"><?php echo esc_html__("Name", 'aimogen');?></th>
		<th><?php echo esc_html__("Value", 'aimogen');?></th>
	</tr>
	</thead>
	<tbody>
	<tr><td></td></tr>
	</tbody>
</table><p><strong><?php echo esc_html__("Add New Custom Field:", 'aimogen');?></strong></p>
<table id="newmeta">
<thead>
<tr>
<th class="left"><label for="metakeyinput"><?php echo esc_html__("Name", 'aimogen');?></label></th>
<th><label for="metavalue"><?php echo esc_html__("Value", 'aimogen');?></label></th>
</tr>
</thead>

<tbody>
<tr>
<td id="newmetaleft" class="left">
<input type="text" id="metakeyinput" name="metakeyinput" value="" aria-label="<?php echo esc_html__("New custom field name", 'aimogen');?>">
</td>
<td><textarea id="metavalue" name="metavalue" rows="1" cols="25"></textarea></td>
</tr>
</tbody>
</table>
<div class="add-custom-field">
	<input type="button" name="addmeta" id="newmeta-submit" class="button" value="<?php echo esc_html__("Add Custom Field", 'aimogen');?>" onclick="addAiCustomField();">&nbsp;
   <input type="button" name="addmeta" id="generate_custom" class="generate_custom button cr_right" value="<?php echo esc_html__("Generate AI Content", 'aimogen');?>" onclick="addAiCustomFieldContent('');"></div>
	</div>
	</div>
</div>    <!-- /postcustom -->     

<div id="publishdiv">
<div id="publishwrap">
<hr/>
<div id="major-publishing-actions">
	<div class="aimogen_gutenberg_input" id="publishing-action">
		<span class="spinner"></span>
					<input type="submit" name="publish" id="post_publish" class="aimogen_gutenberg_input button button-primary button-large" value="Create Post" disabled>				</div>
					
	<div class="clear"></div>
</div>
</div>
	<div class="inside">
		<div id="publish-slug-box" class="hide-if-no-js">
				</div>
			</div></div><!-- /publishdiv -->

<br/><br/>
			<div id="templdiv">
<div id="templwrap">
<hr/>
<h2 class="top_heading"><div class="tool" data-tip="Save or load your templates for content creation. These templates will be stored and accessible only from your user account."><?php echo esc_html__("Express Content Templates", 'aimogen'); ?></div></h2>
<div class="aimogen-minor-publishing-actions">
<input type="button" name="save_template" id="save_template" onclick="aimogen_save_template()" class="button button-primary button-large" value="Save New Template">&nbsp;
<input type="button" name="load_template" id="load_template" onclick="aimogen_load_template()" class="button button-primary button-large" value="Load Selected Template">&nbsp;
<input type="button" name="delete_template" id="delete_template" onclick="aimogen_delete_template()" class="button button-primary button-large" value="Delete Selected Template">&nbsp;
<input type="button" name="import_template" id="import_template" onclick="aimogen_import_template()" class="button button-primary button-large" value="Import Templates From File">&nbsp;
<input type="button" name="export_template" id="export_template" onclick="aimogen_export_template()" class="button button-primary button-large" value="Export Templates To File">&nbsp;
<input type="file" id="import_template_file" name="import_template_file" class="cr_none" accept=".json" />
</div>
	<select class="aimogen_gutenberg_input" id="template_manager">
		<option value="Default Template"><?php echo esc_html__("Default Template", 'aimogen');?></option>
<?php
$user_id = get_current_user_id(); 
if($user_id == 0)
{
	aimogen_log_to_file('No user logged in, cannot find templates!');
}
else
{
	$key = 'aimogen_templates'; 
	$single = true; 
	$aimogen_templates = get_user_meta( $user_id, $key, $single );
	if(is_array($aimogen_templates))
	{
		foreach($aimogen_templates as $tn => $template_name)
		{
			echo '<option value="' . esc_html($tn) . '">' . esc_html($tn) . '</option>';
		}
	}
}
?>
	</select>
</div>
</div><!-- /templdiv -->			

	</div><!-- /post-body-content -->

</div><!-- /post-body -->
<br class="clear">
</div></form><!-- /poststuff -->

</div>
</div>
</div>
<?php
}
?>