"use strict";
function aimogenLoading2(btn){
    btn.attr('disabled','disabled');
    if(!btn.find('spinner').length){
        btn.append('<span class="spinner"></span>');
    }
    btn.find('.spinner').css('visibility','unset');
}
function aimogenRmLoading(btn)
{
    btn.removeAttr('disabled');
    btn.find('.spinner').remove();
}
jQuery(document).ready(function()
{
    jQuery('input#aimogen_media_clear_new').on('click', function(e) 
    {
        e.preventDefault();
        jQuery('input#aimogen_image_id_new').val('0');
        jQuery('#aimogen-preview-image-new').removeAttr('src');
        jQuery('#aimogen-preview-image-new').removeAttr('srcset');
        jQuery('#aimogen-preview-image-new').removeAttr('width');
        jQuery('#aimogen-preview-image-new').removeAttr('height');
        jQuery('#aimogen-preview-image-new').removeAttr('sizes');
        jQuery('#aimogen-preview-image-new').removeAttr('loading');
        jQuery('#aimogen-preview-image-new').removeAttr('decoding');
        jQuery('#aimogen-preview-image-new').removeAttr('alt');
        jQuery('#aimogen-preview-image-new').removeAttr('class');
    });
    jQuery('body').on('click', '#aimogen_media_clear_new-edit', function(e) 
    {
        e.preventDefault();
        jQuery('input#aimogen_image_id_new-edit').val('0');
        jQuery('#aimogen-preview-image-new-edit').removeAttr('src');
        jQuery('#aimogen-preview-image-new-edit').removeAttr('srcset');
        jQuery('#aimogen-preview-image-new-edit').removeAttr('width');
        jQuery('#aimogen-preview-image-new-edit').removeAttr('height');
        jQuery('#aimogen-preview-image-new-edit').removeAttr('sizes');
        jQuery('#aimogen-preview-image-new-edit').removeAttr('loading');
        jQuery('#aimogen-preview-image-new-edit').removeAttr('decoding');
        jQuery('#aimogen-preview-image-new-edit').removeAttr('alt');
        jQuery('#aimogen-preview-image-new-edit').removeAttr('class');
    });
    jQuery('input#aimogen_media_manager_new').on('click', function(e) {
        e.preventDefault();
        var image_frame;
        if(image_frame){
            image_frame.open();
        }
        image_frame = wp.media({
                title: 'Select Media',
                multiple : false,
                library : {
                    type : 'image',
                }
            });
        image_frame.on('close',function() {
        var selection =  image_frame.state().get('selection');
        var gallery_ids = new Array();
        var my_index = 0;
        selection.each(function(attachment) {
            gallery_ids[my_index] = attachment['id'];
            my_index++;
        });
        var ids = gallery_ids.join(",");
        if(ids.length === 0) return true;
        jQuery('input#aimogen_image_id_new').val(ids);
        Refresh_Image_New(ids);
        });
        image_frame.on('open',function() {
            var selection =  image_frame.state().get('selection');
            var ids = jQuery('input#aimogen_image_id_new').val().split(',');
            ids.forEach(function(id) {
                var attachment = wp.media.attachment(id);
                attachment.fetch();
                selection.add( attachment ? [ attachment ] : [] );
            });
        });
        image_frame.open();
    });
    jQuery('input#aimogen_media_manager_new-edit').on('click', function(e) {
        e.preventDefault();
        var image_frame;
        if(image_frame){
            image_frame.open();
        }
        image_frame = wp.media({
                title: 'Select Media',
                multiple : false,
                library : {
                    type : 'image',
                }
            });
        image_frame.on('close',function() {
            var selection =  image_frame.state().get('selection');
            var gallery_ids = new Array();
            var my_index = 0;
            selection.each(function(attachment) {
                gallery_ids[my_index] = attachment['id'];
                my_index++;
            });
            var ids = gallery_ids.join(",");
            if(ids.length === 0) return true;
            jQuery('input#aimogen_image_id_new-edit').val(ids);
            Refresh_Image_Edit(ids);
        });
        image_frame.on('open',function() {
            var selection =  image_frame.state().get('selection');
            var ids = jQuery('input#aimogen_image_id_new-edit').val().split(',');
            ids.forEach(function(id) {
                var attachment = wp.media.attachment(id);
                attachment.fetch();
                selection.add( attachment ? [ attachment ] : [] );
            });
        });
        image_frame.open();
    });
    function Refresh_Image_New(the_id){
       var data = {
           action: 'aimogen_get_image',
           id: the_id,
           nonce: aimogen_object.singlenonce
       };
       jQuery.get(ajaxurl, data, function(response) {
           if(response.success === true) {
               response.data.image = response.data.image.replace('aimogen-preview-image', 'aimogen-preview-image-new');
               jQuery('#aimogen-preview-image-new').replaceWith( response.data.image );
           }
       });
    }
    function Refresh_Image_Edit(the_id){
       var data = {
           action: 'aimogen_get_image',
           id: the_id,
           nonce: aimogen_object.singlenonce
       };
       jQuery.get(ajaxurl, data, function(response) {
           if(response.success === true) {
               response.data.image = response.data.image.replace('aimogen-preview-image', 'aimogen-preview-image-new-edit');
               jQuery('#aimogen-preview-image-new-edit').replaceWith( response.data.image );
           }
       });
    }
    function timeConverter(UNIX_timestamp){
        var a = new Date(UNIX_timestamp * 1000);
        var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        var year = a.getFullYear();
        var month = months[a.getMonth()];
        var date = a.getDate();
        var hour = a.getHours() < 10 ? '0' + a.getHours() : a.getHours();
        var min = a.getMinutes() < 10 ? '0' + a.getMinutes() : a.getMinutes();
        var sec = a.getSeconds() < 10 ? '0' + a.getSeconds() : a.getSeconds();
        var time = date + ' ' + month + ' ' + year + ' ' + hour + ':' + min + ':' + sec ;
        return time;
    }
    jQuery('body').on('click', '.aimogen_download_file', function() {
        var dataID = jQuery(this).attr('data-id');
        if(dataID != '')
        {
            var btn = jQuery(this);
            jQuery.ajax({
                url: aimogen_object.ajax_url,
                data: {action: 'aimogen_download_file', id: dataID, nonce: aimogen_object.nonce},
                type: 'POST',
                beforeSend: function () {
                    aimogenAjaxRunning = true;
                    aimogenLoading2(btn);
                },
                success: function (res) {
                    aimogenAjaxRunning = false;
                    aimogenRmLoading(btn);
                    if (res.status !== 'success') 
                    {
                        alert('Error in processing: ' + JSON.stringify(res));
                    }
                    else
                    {
                        var hiddenElement = document.createElement('a');
                        hiddenElement.href = 'data:attachment/text,' + encodeURI(res.data);
                        hiddenElement.target = '_blank';
                        hiddenElement.download = res.filename;
                        hiddenElement.click();
                    }
                },
                error: function (r, s, error) {
                    aimogenAjaxRunning = false;
                    aimogenRmLoading(btn);
                    alert('Error in processing file sync: ' + error);
                }
            });
        }
        else
        {
            alert('Empty data-id provided');
        }
    });
    jQuery('body').on('click', '.aimogen_delete_file', function() {
        var dataID = jQuery(this).attr('data-id');
        if(dataID != '')
        {
            var btn = jQuery(this);
            jQuery.ajax({
                url: aimogen_object.ajax_url,
                data: {action: 'aimogen_delete_assistant_file', id: dataID, nonce: aimogen_object.nonce},
                type: 'POST',
                beforeSend: function () {
                    aimogenAjaxRunning = true;
                    aimogenLoading2(btn);
                },
                success: function (res) {
                    aimogenAjaxRunning = false;
                    aimogenRmLoading(btn);
                    if (res.status !== 'success') 
                    {
                        alert('Error in processing: ' + JSON.stringify(res));
                    }
                    else
                    {
                        location.reload();
                    }
                },
                error: function (r, s, error) {
                    aimogenAjaxRunning = false;
                    aimogenRmLoading(btn);
                    alert('Error in processing file sync: ' + error);
                }
            });
        }
        else
        {
            alert('Empty data-id provided');
        }
    });
    jQuery('body').on('click', '#aimogen_file_button', function() {
        var aimogen_file_upload = jQuery('#aimogen_assistant_file_upload');
        if(aimogen_file_upload[0].files.length === 0){
            alert('Please select a file!');
        }
        else{
            var aimogen_max_file_size = aimogen_object.maxfilesize;
            var aimogen_max_size_in_mb = aimogen_object.maxfilesize / (1024 ** 2);
            var aimogen_progress = jQuery('.aimogen_progress');
            var aimogen_file_button = jQuery('#aimogen_file_button');
            var aimogen_file = aimogen_file_upload[0].files[0];
            var aimogen_upload_success = jQuery('.aimogen_upload_success');
            var aimogen_error_message = jQuery('.aimogen-error-msg');
            if(aimogen_file.size > aimogen_max_file_size){
                aimogen_file_upload.val('');
                alert('Dataset allowed maximum size (MB): '+ aimogen_max_size_in_mb)
            }
            else{
                var formData = new FormData();
                formData.append('action', 'aimogen_assistant_file_upload');
                formData.append('file', aimogen_file);
                formData.append('nonce', aimogen_object.nonce);
                jQuery.ajax({
                    url: aimogen_object.ajax_url,
                    type: 'POST',
                    dataType: 'JSON',
                    data: formData,
                    beforeSend: function (){
                        aimogen_progress.find('span').css('width','0');
                        aimogen_progress.show();
                        aimogenLoading2(aimogen_file_button);
                        aimogen_error_message.hide();
                        aimogen_upload_success.hide();
                    },
                    xhr: function() {
                        var xhr = jQuery.ajaxSettings.xhr();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = evt.loaded / evt.total;
                                aimogen_progress.find('span').css('width',(Math.round(percentComplete * 100))+'%');
                            }
                        }, false);
                        return xhr;
                    },
                    success: function(res) {
                        if(res.status === 'success'){
                            aimogenRmLoading(aimogen_file_button);
                            aimogen_progress.hide();
                            aimogen_file_upload.val('');
                            aimogen_upload_success.show();
                            location.reload();
                        }
                        else{
                            aimogenRmLoading(aimogen_file_button);
                            aimogen_progress.find('small').html('Error');
                            aimogen_progress.addClass('aimogen_error');
                            aimogen_error_message.html(res.msg);
                            aimogen_error_message.show();
                        }
                    },
                    cache: false,
                    contentType: false,
                    processData: false,
                    error: function (r, s, error){
                        aimogen_file_upload.val('');
                        aimogenRmLoading(aimogen_file_button);
                        aimogen_progress.addClass('aimogen_error');
                        aimogen_progress.find('small').html('Error');
                        alert('Error in processing finetune uploading: ' + error);
                        aimogen_error_message.show();
                    }
                });
            }
        }
    });
    var assistent_files = [];
    var aimogenAjaxRunning = false;
    jQuery('#aimogen_sync_assistant_files').on('click', function (e){
        e.preventDefault();
        jQuery("#aimogen-assistants-files > tbody").empty();
        var btn = jQuery(this);
        if(!aimogenAjaxRunning) {
            jQuery.ajax({
                url: aimogen_object.ajax_url,
                data: {action: 'aimogen_list_assistant_files', nonce: aimogen_object.nonce},
                dataType: 'JSON',
                type: 'POST',
                beforeSend: function () {
                    aimogenAjaxRunning = true;
                    aimogenLoading2(btn);
                },
                success: function (res) {
                    aimogenAjaxRunning = false;
                    aimogenRmLoading(btn);
                    if (res.status === 'success') 
                    {
                        assistent_files = res.data;
                        res.data.forEach(async (tfile) => {
                            var appendme = '<tr><td>' + tfile.id + '</td><td>' + tfile.bytes + '</td><td>' + tfile.purpose + '</td><td>' + timeConverter(tfile.created_at) + '</td><td>' + tfile.filename + '</td><td>' + tfile.status + '</td><td><button data-id="' + tfile.id + '" class="button button-small aimogen_download_file"';
                            if(tfile.purpose == 'assistants')
                            {
                                appendme += ' disabled';
                            }
                            appendme += '>Download</button><button data-id="' + tfile.id + '" class="button button-small button-link-delete aimogen_delete_file">Delete</button></td></tr>';
                            jQuery('#aimogen-assistants-files > tbody:last-child').append(appendme);
                        });
                        aimogen_refresh_options();
                    } else {
                        alert(res.msg);
                    }
                },
                error: function (r, s, error) {
                    aimogenAjaxRunning = false;
                    aimogenRmLoading(btn);
                    alert('Error in processing file sync: ' + error);
                }
            });
        }
    });
    jQuery( "#aimogen_sync_assistant_files" ).trigger( "click" );
    function aimogen_refresh_options()
    {
        assistent_files.forEach(async (tfile) => {
            jQuery("#aimogen-assistant-files").append(jQuery('<option>', {
                value: tfile.id,
                text: tfile.filename + ' (' + tfile.id + ')'
            }));
        });
        assistent_files.forEach(async (tfile) => {
            jQuery("#aimogen-assistant-files-edit").append(jQuery('<option>', {
                value: tfile.id,
                text: tfile.filename + ' (' + tfile.id + ')'
            }));
        });
    }
    jQuery(document).on('change', '#aimogen-assistant-model', function (e) {
        var model = jQuery('#aimogen-assistant-model').val();
        if(aimogen_object.retrival_models.includes(model))
        {
            jQuery('#aimogen-assistant-file_search').prop('disabled', false);
        }
        else
        {
            jQuery('#aimogen-assistant-file_search').prop('disabled', true);
            jQuery("#aimogen-assistant-file_search").prop("checked", false);
        }
    });
    jQuery(document).on('change', '#aimogen-assistant-model-edit', function (e) {
        var model = jQuery('#aimogen-assistant-model-edit').val();
        if(aimogen_object.retrival_models.includes(model))
        {
            jQuery('#aimogen-assistant-file_search-edit').prop('disabled', false);
        }
        else
        {
            jQuery('#aimogen-assistant-file_search-edit').prop('disabled', true);
            jQuery("#aimogen-assistant-file_search-edit").prop("checked", false);
        }
    });
    jQuery(document).on('change', '#aimogen-assistant-code-interpreter', function (e) {
        if(jQuery("#aimogen-assistant-code-interpreter").is(':checked') || jQuery("#aimogen-assistant-file_search").is(':checked'))
        {
            jQuery('#aimogen-assistant-files').prop('disabled', false);
        }
        else
        {
            jQuery('#aimogen-assistant-files').prop('disabled', true);
        }
    });
    jQuery(document).on('change', '#aimogen-assistant-file_search', function (e) {
        if(jQuery("#aimogen-assistant-code-interpreter").is(':checked') || jQuery("#aimogen-assistant-file_search").is(':checked'))
        {
            jQuery('#aimogen-assistant-files').prop('disabled', false);
        }
        else
        {
            jQuery('#aimogen-assistant-files').prop('disabled', true);
        }
    });
    jQuery(document).on('change', '#aimogen-assistant-code-interpreter-edit', function (e) {
        if(jQuery("#aimogen-assistant-code-interpreter-edit").is(':checked') || jQuery("#aimogen-assistant-file_search-edit").is(':checked'))
        {
            jQuery('#aimogen-assistant-files-edit').prop('disabled', false);
        }
        else
        {
            jQuery('#aimogen-assistant-files-edit').prop('disabled', true);
        }
    });
    jQuery(document).on('change', '#aimogen-assistant-file_search-edit', function (e) {
        if(jQuery("#aimogen-assistant-code-interpreter-edit").is(':checked') || jQuery("#aimogen-assistant-file_search-edit").is(':checked'))
        {
            jQuery('#aimogen-assistant-files-edit').prop('disabled', false);
        }
        else
        {
            jQuery('#aimogen-assistant-files-edit').prop('disabled', true);
        }
    });
    jQuery('#aimogen-assistant-model').trigger("change");
    jQuery('#aimogen-assistant-model-edit').trigger("change");
    jQuery('#aimogen_sync_assistants').on('click', function (e)
    {
        e.preventDefault();
        if(confirm('Are you sure you want to sync assistants with OpenAI?'))
        {
            var btn = jQuery(this);
            aimogenLoading2(btn);
            var data = {
                action: 'aimogen_sync_assistants',
                nonce: aimogen_object.nonce,
            };
            jQuery.ajax({
                url: aimogen_object.ajax_url,
                data: data,
                dataType: 'JSON',
                type: 'POST',
                success: function (res){
                    aimogenRmLoading(btn);
                    if(res.status === 'success'){
                        jQuery('.aimogen-assistants-success').show();
                        jQuery('.aimogen-assistants-content').val('');
                        setTimeout(function (){
                            jQuery('.aimogen-assistants-success').hide();
                        },2000);
                        location.reload();
                    }
                    else{
                        alert(res.msg);
                    }
                },
                error: function (r, s, error){
                    aimogenRmLoading(btn);
                    alert('Error in processing assistant sync: ' + error);
                }
            });
        }
    });
    jQuery('#aimogen_delete_selected_assistants').on('click', function (e){
        e.preventDefault();
        if(confirm('Are you sure you want to delete selected assistants?'))
        {
            var btn = jQuery(this);
            aimogenLoading2(btn);
            var ids = [];
            jQuery('.aimogen-select-assistant:checked').each(function (idx, item) {
                ids.push(jQuery(item).val())
            });
            if (ids.length) {
                var data = {
                    action: 'aimogen_delete_selected_assistants',
                    nonce: aimogen_object.nonce,
                    ids: ids
                };
                jQuery.ajax({
                    url: aimogen_object.ajax_url,
                    data: data,
                    dataType: 'JSON',
                    type: 'POST',
                    success: function (res){
                        aimogenRmLoading(btn);
                        if(res.status === 'success'){
                            jQuery('.aimogen-assistants-success').show();
                            jQuery('.aimogen-assistants-content').val('');
                            setTimeout(function (){
                                jQuery('.aimogen-assistants-success').hide();
                            },2000);
                            location.reload();
                        }
                        else{
                            alert(res.msg);
                        }
                    },
                    error: function (r, s, error){
                        aimogenRmLoading(btn);
                        alert('Error in processing assistant removal selected: ' + error);
                    }
                });
            } else {
                alert('No assistants selected');
                aimogenRmLoading(btn);
            }
        }
    });
    jQuery(".aimogen_edit_assistant").on('click', function(e) {
        e.preventDefault();
        var assistantid = jQuery(this).attr("edit-id");
        if(assistantid == '')
        {
            alert('Incorrect edit id submitted');
        }
        else
        {
            document.getElementById('mymodalfzr-edit').style.display = "block";
            jQuery('#assistant_id').val(assistantid);
            var data = {
                action: 'aimogen_get_assistant',
                assistantid: assistantid,
                nonce: aimogen_object.nonce,
            };
            jQuery.ajax({
                url: aimogen_object.ajax_url,
                data: data,
                dataType: 'JSON',
                type: 'POST',
                success: function (res){
                    if(res.status === 'success'){
                        if(res.data !== undefined)
                        {
                            if(res.data['vector_store_id'] != '')
                            {
                                jQuery('#aimogen-assistant-vector-store-edit').text('Vectore Store ID: ' + res.data['vector_store_id']);
                            }
                            jQuery('#aimogen-assistant-title-edit').val(res.data['post_title']);
                            jQuery('#aimogen-assistant-prompt-edit').val(res.data['post_content']);
                            jQuery('#aimogen-assistant-description-edit').val(res.data['post_excerpt']);
                            jQuery('#aimogen-assistant-temperature-edit').val(res.data['temperature']);
                            jQuery('#aimogen-assistant-topp-edit').val(res.data['topp']);
                            jQuery("#aimogen-assistant-model-edit").val(res.data['assistant_model']).change();
                            jQuery('#aimogen-assistant-first-message-edit').val(res.data['assistant_first_message']);
                            jQuery('#aimogen-assistant-files-edit').val(res.data['assistant_files']);
                            if(res.data['featured_image'] > 0)
                            {
                                jQuery('input#aimogen_image_id_new-edit').val(res.data['featured_image']);
                                Refresh_Image_Edit(res.data['featured_image']);
                            }
                            else
                            {
                                jQuery('input#aimogen_image_id_new-edit').val('');
                                Refresh_Image_Edit('');
                            }
                            var functions_str = JSON.stringify(res.data['functions'],null,2);
                            if(functions_str.includes('aimogen_wp_god_mode'))
                            {
                                jQuery("#function_god_mode-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_chart'))
                            {
                                jQuery("#function_chart-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_end'))
                            {
                                jQuery("#function_end-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_image'))
                            {
                                jQuery("#function_dalle-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_stable_image'))
                            {
                                jQuery("#function_stable-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_midjourney_image'))
                            {
                                jQuery("#function_midjourney-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_replicate_image'))
                            {
                                jQuery("#function_replicate-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_ideogram_image'))
                            {
                                jQuery("#function_ideogram-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_stable_video'))
                            {
                                jQuery("#function_stable_video-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_google_image'))
                            {
                                jQuery("#function_google_image-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_database'))
                            {
                                jQuery("#function_database-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_omniblock'))
                            {
                                jQuery("#function_omniblock-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_lead_capture'))
                            {
                                jQuery("#function_lead_capture-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_amazon_listing'))
                            {
                                jQuery("#function_amazon-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_amazon_product_details'))
                            {
                                jQuery("#function_amazon_details-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_booking'))
                            {
                                jQuery("#function_booking-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_website_scraper'))
                            {
                                jQuery("#function_scraper-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_rss_parser'))
                            {
                                jQuery("#function_rss-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_google_parser'))
                            {
                                jQuery("#function_google-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_royalty_free_image'))
                            {
                                jQuery("#function_royalty-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_youtube_captions'))
                            {
                                jQuery("#function_captions-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_youtube_search'))
                            {
                                jQuery("#function_youtube-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_send_email'))
                            {
                                jQuery("#function_email-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_webhook'))
                            {
                                jQuery("#function_webhook-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_toubiz'))
                            {
                                jQuery("#function_toubiz-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_generate_reasoning'))
                            {
                                jQuery("#function_ai-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_publish_facebook'))
                            {
                                jQuery("#function_facebook-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_publish_image_facebook'))
                            {
                                jQuery("#function_facebook_image-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_publish_twitter'))
                            {
                                jQuery("#function_twitter-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_publish_threads'))
                            {
                                jQuery("#function_threads-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_publish_instagram'))
                            {
                                jQuery("#function_instagram-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_publish_pinterest'))
                            {
                                jQuery("#function_pinterest-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_publish_google_my_business'))
                            {
                                jQuery("#function_business-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_publish_youtube_community'))
                            {
                                jQuery("#function_youtube_community-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_publish_reddit'))
                            {
                                jQuery("#function_reddit-edit").prop( "checked", true );
                            }
                            if(functions_str.includes('aimogen_publish_linkedin'))
                            {
                                jQuery("#function_linkedin-edit").prop( "checked", true );
                            }
                            jQuery('#aimogen-assistant-functions-edit').val(functions_str);
                            if(res.data['code_interpreter'] == true)
                            {
                                jQuery("#aimogen-assistant-code-interpreter-edit").prop( "checked", true );
                            }
                            else
                            {
                                jQuery("#aimogen-assistant-code-interpreter-edit").prop( "checked", false );
                            }
                            if(res.data['file_search'] == true)
                            {
                                jQuery("#aimogen-assistant-file_search-edit").prop( "checked", true );
                            }
                            else
                            {
                                jQuery("#aimogen-assistant-file_search-edit").prop( "checked", false );
                            }
                            jQuery('#aimogen-assistant-code-interpreter-edit').trigger("change");
                        }
                        else
                        {
                            alert('Incorrect response from the back end!');
                        }
                    }
                    else{
                        alert(res.msg);
                    }
                },
                error: function (r, s, error){
                    alert('Error in processing assistant editing: ' + error);
                }
            });
        }
    });
    jQuery(".aimogen_sync_assistant").on('click', function(e) {
        e.preventDefault();
        var assistantid = jQuery(this).attr("sync-id");
        if(assistantid == '')
        {
            alert('Incorrect sync id submitted');
        }
        else
        {
            var data = {
                action: 'aimogen_sync_assistant',
                assistantid: assistantid,
                nonce: aimogen_object.nonce,
            };
            jQuery.ajax({
                url: aimogen_object.ajax_url,
                data: data,
                dataType: 'JSON',
                type: 'POST',
                beforeSend: function (){
                    aimogenLoading2(jQuery('#aimogen_sync_assistant_' + assistantid));
                },
                success: function (res){
                    if(res.status === 'success'){
                        location.reload();
                    }
                    else{
                        alert(res.msg);
                    }
                },
                error: function (r, s, error){
                    alert('Error in processing assistant sync by id: ' + error);
                }
            });
        }
    });
    jQuery(".aimogen_delete_assistant").on('click', function(e) {
        e.preventDefault();
        if(confirm('Are you sure you want to delete this assistant?'))
        {
            var assistantid = jQuery(this).attr("delete-id");
            if(assistantid == '')
            {
                alert('Incorrect delete id submitted');
            }
            else
            {
                e.preventDefault();
                var data = {
                    action: 'aimogen_delete_assistant',
                    assistantid: assistantid,
                    nonce: aimogen_object.nonce,
                };
                jQuery.ajax({
                    url: aimogen_object.ajax_url,
                    data: data,
                    dataType: 'JSON',
                    type: 'POST',
                    beforeSend: function (){
                        aimogenLoading2(jQuery('#aimogen_delete_assistant_' + assistantid));
                    },
                    success: function (res){
                        if(res.status === 'success'){
                            location.reload();
                        }
                        else{
                            alert(res.msg);
                            location.reload();
                        }
                    },
                    error: function (r, s, error){
                        alert('Error in processing assistant deletion: ' + error);
                        location.reload();
                    }
                });
            }
        }
    });
    jQuery(".aimogen_convert_assistant").on('click', function(e) {
        e.preventDefault();
        if(confirm('Are you sure you want to convert this to persona?'))
        {
            var assistantid = jQuery(this).attr("conv-id");
            if(assistantid == '')
            {
                alert('Incorrect convert id submitted');
            }
            else
            {
                e.preventDefault();
                var data = {
                    action: 'aimogen_convert_assistant',
                    assistantid: assistantid,
                    nonce: aimogen_object.nonce,
                };
                jQuery.ajax({
                    url: aimogen_object.ajax_url,
                    data: data,
                    dataType: 'JSON',
                    type: 'POST',
                    beforeSend: function (){
                        aimogenLoading2(jQuery('#aimogen_convert_assistant_' + assistantid));
                    },
                    success: function (res){
                        if(res.status === 'success'){
                            aimogenRmLoading(jQuery('#aimogen_convert_assistant_' + assistantid));
                            alert('AI Assistant successfully converted to persona. Check the "Bot Persona Manager" tab in the "AI Chatbot" menu for details.')
                        }
                        else{
                            alert(res.msg);
                            location.reload();
                        }
                    },
                    error: function (r, s, error){
                        alert('Error in processing assistant conversion: ' + error);
                        location.reload();
                    }
                });
            }
        }
    });
    jQuery(".aimogen_duplicate_assistant").on('click', function(e) {
        e.preventDefault();
        if(confirm('Are you sure you want to duplicate this assistant?'))
        {
            var assistantid = jQuery(this).attr("dup-id");
            if(assistantid == '')
            {
                alert('Incorrect duplicate id submitted');
            }
            else
            {
                e.preventDefault();
                var data = {
                    action: 'aimogen_duplicate_assistant',
                    assistantid: assistantid,
                    nonce: aimogen_object.nonce,
                };
                jQuery.ajax({
                    url: aimogen_object.ajax_url,
                    data: data,
                    dataType: 'JSON',
                    type: 'POST',
                    beforeSend: function (){
                        aimogenLoading2(jQuery('#aimogen_duplicate_assistant_' + assistantid));
                    },
                    success: function (res){
                        if(res.status === 'success'){
                            location.reload();
                        }
                        else{
                            alert(res.msg);
                            location.reload();
                        }
                    },
                    error: function (r, s, error){
                        alert('Error in processing assistant duplication: ' + error);
                        location.reload();
                    }
                });
            }
        }
    });
    jQuery('#aimogen_deleteall_assistants').on('click', function (e){
        e.preventDefault();
        if(confirm('Are you sure you want to delete ALL assistants?'))
        {
            var btn = jQuery(this);
            aimogenLoading2(btn);
            var data = {
                action: 'aimogen_deleteall_assistants',
                nonce: aimogen_object.nonce,
            };
            jQuery.ajax({
                url: aimogen_object.ajax_url,
                data: data,
                dataType: 'JSON',
                type: 'POST',
                success: function (res){
                    aimogenRmLoading(btn);
                    if(res.status === 'success'){
                        jQuery('.aimogen-assistants-success').show();
                        jQuery('.aimogen-assistants-content').val('');
                        setTimeout(function (){
                            jQuery('.aimogen-assistants-success').hide();
                        },2000);
                        location.reload();
                    }
                    else{
                        alert(res.msg);
                    }
                },
                error: function (r, s, error){
                    aimogenRmLoading(btn);
                    alert('Error in processing assistant removal (all): ' + error);
                }
            });
        }
    });
    jQuery('#aimogen_assistants_form').on('submit', function (e)
    {
        e.preventDefault();
        var form = jQuery('#aimogen_assistants_form');
        var btn = form.find('#aimogen-assistants-save-button');
        var title = jQuery('#aimogen-assistant-title').val();
        if(title === ''){
            alert('Please insert all required values!');
        }
        else{
            var data = form.serialize();
            jQuery.ajax({
                url: aimogen_object.ajax_url,
                data: data,
                dataType: 'JSON',
                type: 'POST',
                beforeSend: function (){
                    aimogenLoading2(btn);
                },
                success: function (res){
                    aimogenRmLoading(btn);
                    if(res.status === 'success'){
                        jQuery('.aimogen-assistants-success').html("Assistant saved successfully!");
                        jQuery('.aimogen-assistants-success').show();
                        location.reload();
                    }
                    else{
                        alert(res.msg);
                    }
                },
                error: function (r, s, error){
                    aimogenRmLoading(btn);
                    alert('Error in processing assistant saving: ' + error);
                }
            });
        }
        return false;
    });
    
    jQuery('#aimogen_assistants_form-edit').on('submit', function (e)
    {
        e.preventDefault();
        var form = jQuery('#aimogen_assistants_form-edit');
        var btn = form.find('#aimogen-assistants-save-button-edit');
        var title = jQuery('#aimogen-assistant-title-edit').val();
        if(title === ''){
            alert('Please insert all required values!');
        }
        else{
            var data = form.serialize();
            jQuery.ajax({
                url: aimogen_object.ajax_url,
                data: data,
                dataType: 'JSON',
                type: 'POST',
                beforeSend: function (){
                    aimogenLoading2(btn);
                },
                success: function (res){
                    aimogenRmLoading(btn);
                    if(res.status === 'success'){
                        jQuery('.aimogen-assistants-success').html("Assistant updated successfully!");
                        jQuery('.aimogen-assistants-success').show();
                        location.reload();
                    }
                    else{
                        alert(res.msg);
                    }
                },
                error: function (r, s, error){
                    aimogenRmLoading(btn);
                    alert('Error in processing assistant saving: ' + error);
                }
            });
        }
        return false;
    });
    var aimogen_assistant_button = jQuery('#aimogen_assistant_button');
    aimogen_assistant_button.on('click', function (e){
        e.preventDefault();
        if(confirm('Are you sure you want to load assistants from file?'))
        {
            var aimogen_assistant_upload = jQuery('#aimogen_assistant_upload');
            if(jQuery("#aimogen_overwrite").is(':checked'))
            {
                var overwrite = '1';
            }
            else
            {
                var overwrite = '0';
            }
            if(aimogen_assistant_upload[0].files.length === 0){
                alert('Please select a file!');
            }
            else{
                var aimogen_progress = jQuery('.aimogen_progress');
                var aimogen_error_message = jQuery('.aimogen-error-msg');
                var aimogen_upload_success = jQuery('.aimogen_upload_success');
                var aimogen_max_file_size = aimogen_object.maxfilesize;
                var aimogen_max_size_in_mb = aimogen_object.maxfilesize / (1024 ** 2);
                var aimogen_assistant_file = aimogen_assistant_upload[0].files[0];
                var aimogen_assistant_file_extension = aimogen_assistant_file.name.substr( (aimogen_assistant_file.name.lastIndexOf('.') +1) );
                if(aimogen_assistant_file_extension !== 'json'){
                    aimogen_assistant_upload.val('');
                    alert('This feature only accepts JSON file type!');
                }
                else if(aimogen_assistant_file.size > aimogen_max_file_size){
                    aimogen_assistant_upload.val('');
                    alert('Dataset allowed maximum size (MB): '+ aimogen_max_size_in_mb)
                }
                else{
                    var formData = new FormData();
                    formData.append('action', 'aimogen_assistant_upload');
                    formData.append('nonce', aimogen_object.nonce);
                    formData.append('overwrite', overwrite);
                    formData.append('file', aimogen_assistant_file);
                    jQuery.ajax({
                        url: aimogen_object.ajax_url,
                        type: 'POST',
                        dataType: 'JSON',
                        data: formData,
                        beforeSend: function (){
                            aimogen_progress.find('span').css('width','0');
                            aimogen_progress.show();
                            aimogenLoading2(aimogen_assistant_button);
                            aimogen_error_message.hide();
                            aimogen_upload_success.hide();
                        },
                        xhr: function() {
                            var xhr = jQuery.ajaxSettings.xhr();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = evt.loaded / evt.total;
                                    aimogen_progress.find('span').css('width',(Math.round(percentComplete * 100))+'%');
                                }
                            }, false);
                            return xhr;
                        },
                        success: function(res) {
                            if(res.status === 'success'){
                                aimogenRmLoading(aimogen_assistant_button);
                                aimogen_progress.hide();
                                aimogen_assistant_upload.val('');
                                aimogen_upload_success.show();
                                location.reload();
                            }
                            else{
                                aimogenRmLoading(aimogen_assistant_button);
                                aimogen_progress.find('small').html('Error');
                                aimogen_progress.addClass('aimogen_error');
                                aimogen_error_message.html(res.msg);
                                aimogen_error_message.show();
                            }
                        },
                        cache: false,
                        contentType: false,
                        processData: false,
                        error: function (r, s, error){
                            aimogen_assistant_upload.val('');
                            aimogenRmLoading(aimogen_assistant_button);
                            aimogen_progress.addClass('aimogen_error');
                            aimogen_progress.find('small').html('Error');
                            alert('Error in processing assistants uploading: ' + error);
                            aimogen_error_message.show();
                        }
                    });
                }
            }
        }
    });
    jQuery("#checkedAll").on('change', function() {
        if (this.checked) {
            jQuery(".aimogen-select-assistant").each(function() {
                this.checked=true;
            });
        } else {
            jQuery(".aimogen-select-assistant").each(function() {
                this.checked=false;
            });
        }
    });
    var aimogen_assistant_buttonx = jQuery('#aimogen_assistant_default_button');
    aimogen_assistant_buttonx.on('click', function (e){
        e.preventDefault();
        if(confirm('Are you sure you want to load the default assistants which come bundled with the plugin?'))
        {
            var data = {
                action: 'aimogen_default_assistant',
                nonce: aimogen_object.nonce,
            };
            jQuery.ajax({
                url: aimogen_object.ajax_url,
                data: data,
                dataType: 'JSON',
                type: 'POST',
                beforeSend: function (){
                    aimogenLoading2(jQuery('#aimogen_assistant_default_button'));
                },
                success: function (res){
                    if(res.status === 'success'){
                        alert('Default assistants loaded successfully!');
                        location.reload();
                    }
                    else{
                        alert(res.msg);
                        location.reload();
                    }
                },
                error: function (r, s, error){
                    console.error("AJAX Error: ", r);
                    console.error("Status: ", s);
                    console.error("Error: ", error);
                    console.error('Detailed error: ' + r.responseText);
                    alert('Error in processing assistant loading: ' + error);
                    location.reload();
                }
            });
        }
    });
    var codemodalfzr = document.getElementById('mymodalfzr');
    var btn = document.getElementById("aimogen_manage_assistants");
    var span = document.getElementById("aimogen_close");
    if(btn != null)
    {
        btn.onclick = function(e) {
            e.preventDefault();
            codemodalfzr.style.display = "block";
        }
    }
    if(span != null)
    {
        span.onclick = function() {
            codemodalfzr.style.display = "none";
        }
    }
    
    var codemodalfzr_backup = document.getElementById('mymodalfzr_backup');
    var btn_backup = document.getElementById("aimogen_backup_assistants");
    var span_backup = document.getElementById("aimogen_close_backup");
    if(btn_backup != null)
    {
        btn_backup.onclick = function(e) {
            e.preventDefault();
            codemodalfzr_backup.style.display = "block";
        }
    }
    if(span_backup != null)
    {
        span_backup.onclick = function() {
            codemodalfzr_backup.style.display = "none";
        }
    }

    var codemodalfzr_edit = document.getElementById('mymodalfzr-edit');
    var span_edit = document.getElementById("aimogen_close-edit");
    if(span_edit != null)
    {
        span_edit.onclick = function() {
            codemodalfzr_edit.style.display = "none";
        }
    }
    window.onclick = function(event) {
        if (event.target == codemodalfzr_edit) {
            codemodalfzr_edit.style.display = "none";
        }
        if (event.target == codemodalfzr) {
            codemodalfzr.style.display = "none";
        }
        if (event.target == codemodalfzr_backup) {
            codemodalfzr_backup.style.display = "none";
        }
    }
});