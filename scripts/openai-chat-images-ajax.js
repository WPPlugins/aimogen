"use strict";
jQuery(document).ready(function($) 
{
    $('.aimogen-chat-holder').each(function( ) 
    {
        var instance = $(this).attr("instance");
        initChatbotAimogen(instance);
        if(window["aimogen_chat_image_ajax_object" + instance].autoload == '1')
        {
            if(window["aimogen_chat_image_ajax_object" + instance].autoload == '1')
            {
                const delay = parseInt(window["aimogen_chat_image_ajax_object" + instance].autoload_delay);
                if (!isNaN(delay)) 
                {
                    setTimeout(function () {
                        $('#aimogen-open-button' + instance).click();
                    }, delay);
                } 
                else 
                {
                    $('#aimogen-open-button' + instance).click();
                }
            }
        }
    });
});
function aimogenEscapeHtml(text) {
    var map = {
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}
function initChatbotAimogen(instance)
{
    var aimogen_chat_image_ajax_object = window["aimogen_chat_image_ajax_object" + instance];
    jQuery(document).on('click', '#ai-export-txt' + instance, function (event) 
    {
        event.preventDefault();
        ai_chat_download();
    });
    jQuery(document).on('click', '#ai-clear-chat' + instance, function (event) 
    {
        event.preventDefault();
        jQuery('#aimogen_chat_history' + instance).html('');
    });
    jQuery(document).on('click', '#aiimagechatsubmitbut' + instance, function (event) 
    {
        event.preventDefault();
        openaiimagechatfunct().catch(console.error);
    });
    String.prototype.aitrim = function() {
        return this.replace(/^\s+|\s+$/g, "");
    };
    var input = document.getElementById("aimogen_chat_input" + instance);
        input.addEventListener("keydown", function (e) {
        if (e.key === "Enter" && !e.shiftKey) { 
            e.preventDefault(); 
            openaiimagechatfunct().catch(console.error);
            return false;
        }
    });
    function ai_chat_download() 
    {
        if(aimogen_chat_image_ajax_object.chat_download_format == 'txt')
        {
            var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
            var text = x_input_text.replace(/<div class="ai-wrapper"><div class="ai-bubble ai-other">([\s\S]*?)<\/div><\/div>/g, "$1\n");
            text = text.replace(/<div class="ai-wrapper"><div class="ai-bubble ai-mine">([\s\S]*?)<\/div><\/div>/g, "$1\n");
            text = text.replace(/<div class="ai-avatar ai-mine"><\/div>/g, "");
            text = text.replace(/<div class="ai-avatar ai-other"><\/div>/g, "");
            text = text.replace(/<div class="ai-speech">([\s\S]*?)<\/div>/g, '');
            text = text.aitrim();
            var element = document.createElement('a');
            element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
            element.setAttribute('download', 'chat.txt');
            element.style.display = 'none';
            document.body.appendChild(element);
            element.click();
            document.body.removeChild(element);
        }
        else
        {
            var element = document.querySelector('#aimogen_chat_history' + instance);
            var originalStyle = element.getAttribute('style');
            element.style.height = 'auto';
            element.style.maxHeight = 'none';
            element.style.overflow = 'visible';
            html2canvas(element, {
                scrollY: -window.scrollY,
                useCORS: true,
                windowWidth: element.scrollWidth,
                windowHeight: element.scrollHeight
            }).then(canvas => 
            {
                const imgData = canvas.toDataURL('image/png');
                const { jsPDF } = window.jspdf;
                const pdf = new jsPDF({
                    orientation: 'landscape',
                    unit: 'px',
                    format: [canvas.width, canvas.height]
                });
                var pageHeight = pdf.internal.pageSize.height;
                var imgHeight = canvas.height;
                var heightLeft = imgHeight;
                var position = 0;
                pdf.addImage(imgData, 'PNG', 0, position, canvas.width, canvas.height);
                heightLeft -= pageHeight;
                while (heightLeft >= 0) 
                {
                    position = heightLeft - imgHeight;
                    pdf.addImage(imgData, 'PNG', 0, position, canvas.width, canvas.height);
                    heightLeft -= pageHeight;
                }
                pdf.save('chat.pdf');
                element.setAttribute('style', originalStyle);
            });
        }
    }
    function aimogenLoading(btn){
        btn.attr('disabled','disabled');
        if(!btn.find('aimogen-jumping-dots').length){
            btn.append('<span class="aimogen-jumping-dots">&nbsp;<span class="aimogen-dot-1">.</span><span class="aimogen-dot-2">.</span><span class="aimogen-dot-3">.</span></span>');
        }
        btn.find('.aimogen-jumping-dots').css('visibility','unset');
    }
    function aimogenRmLoading(btn){
        btn.removeAttr('disabled');
        btn.find('.aimogen-jumping-dots').remove();
    }
    async function openaiimagechatfunct() {
        jQuery('#aiimagechatsubmitbut' + instance).attr('disabled', true);
        var input_textj = jQuery('#aimogen_chat_input' + instance);
        var input_text = '';
        input_text = input_textj.val();
        var chatbut = jQuery('#aiimagechatsubmitbut' + instance);
        aimogenLoading(chatbut);
        if(aimogen_chat_image_ajax_object.no_empty == '1' && input_text == '')
        {
            aimogenRmLoading(chatbut);
            jQuery('#aiimagechatsubmitbut' + instance).attr('disabled', false);
            jQuery('#openai-image-chat-response' + instance).html('<div class="text-primary highlight-text-fail" role="status">You need to enter a message to speak to the chatbot.</div>');
            return;
        }
        input_text = aimogenEscapeHtml(input_text);
        input_textj.val('');
        if(aimogen_chat_image_ajax_object.enable_moderation == '1')
        {
            var isflagged = false;
            await jQuery.ajax({
                type: 'POST',
                url: aimogen_chat_image_ajax_object.ajax_url,
                data: {
                    action: 'aimogen_moderate_text',
                    text: input_text,
                    nonce: aimogen_chat_image_ajax_object.moderation_nonce,
                    model: aimogen_chat_image_ajax_object.moderation_model
                },
                success: function(response) {
                    if(typeof response === 'string' || response instanceof String)
                    {
                        try {
                            var responset = JSON.parse(response);
                            response = responset;
                        } catch (error) {
                            console.error("An error occurred while parsing the JSON: " + error + ' Json: ' + response);
                        }
                    }
                    if(response.status == 'success')
                    {
                        try {
                            const resp = JSON.parse(response.data);
                            if(resp.results[0].flagged != undefined)
                            {
                                if(resp.results[0].flagged == true)
                                {
                                    jQuery('#aiimagechatsubmitbut' + instance).attr('disabled', false);
                                    jQuery('#openai-image-chat-response' + instance).html('<div class="text-primary highlight-text-fail" role="status">' + aimogen_chat_image_ajax_object.flagged_message + '</div>');
                                    isflagged = true;
                                }
                            }
                            else
                            {
                                console.log('Invalid response from moderation ' + response);
                            }
                        } catch (error) {
                            console.error("Invalid response from moderation error " + error);
                        }
                    }
                    else
                    {
                        if(typeof response.msg !== 'undefined')
                        {
                            console.log('Moderation returned an error: ' + response.msg);
                        }
                        else
                        {
                            console.log('Moderation returned an error: ' + response);
                        }
                    }
                },
                error: function(error) {
                    console.log('Moderation failed: ' + error.responseText);
                },
            });
            if(isflagged == true)
            {
                aimogenRmLoading(chatbut);
                return;
            }
        }
        var user_token_cap_per_day = aimogen_chat_image_ajax_object.user_token_cap_per_day;
        var user_id = aimogen_chat_image_ajax_object.user_id;
        var persistent = aimogen_chat_image_ajax_object.persistent;
        if(input_text == '')
        {
            jQuery('#aiimagechatsubmitbut' + instance).attr('disabled', false);
            jQuery('#openai-image-chat-response' + instance).html('<div class="text-primary highlight-text-fail" role="status">Please add a text in the input field.</div>');
            console.log('Instruction cannot be empty.');
            aimogenRmLoading(chatbut);
            return;
        }
        var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
        if(input_text.aitrim() != '')
        {
            var appendx = '<div class="ai-wrapper">';
            if(aimogen_chat_image_ajax_object.bubble_user_alignment != 'right' && aimogen_chat_image_ajax_object.avatar_url_user != '' && aimogen_chat_image_ajax_object.show_user_avatar == 'show')
            {
                appendx += '<div class="ai-avatar ai-mine"></div>';
            }
            appendx += '<div class="ai-bubble ai-mine">' + input_text + '</div>';
            if(aimogen_chat_image_ajax_object.bubble_user_alignment == 'right' && aimogen_chat_image_ajax_object.avatar_url_user != '' && aimogen_chat_image_ajax_object.show_user_avatar == 'show')
            {
                appendx += '<div class="ai-avatar ai-mine"></div>';
            }
            appendx += '</div>';
            jQuery('#aimogen_chat_history' + instance).html(x_input_text + appendx);
        }
        
        jQuery.ajax({
            type: 'POST',
            url: aimogen_chat_image_ajax_object.ajax_url,
            data: {
                action: 'aimogen_image_chat_submit',
                input_text: input_text,
                user_token_cap_per_day: user_token_cap_per_day,
                nonce: aimogen_chat_image_ajax_object.nonce,
                user_id: user_id
            },
            success: function(response) {
                if(typeof response === 'string' || response instanceof String)
                {
                    try {
                        var responset = JSON.parse(response);
                        response = responset;
                    } catch (error) {
                        console.error("An error occurred while parsing the JSON: " + error + ' Json: ' + response);
                    }
                }
                if(response.status == 'success')
                {
                    if(response.data == '')
                    {
                        jQuery('#openai-image-chat-response' + instance).html('<div class="text-primary highlight-text-fail" role="status">No image was generated. Please try using a different text input.</div>');
                    }
                    else
                    {
                        var appendx = '<div class="ai-wrapper">';
                        if(aimogen_chat_image_ajax_object.bubble_alignment != 'right' && aimogen_chat_image_ajax_object.avatar_url != '' && aimogen_chat_image_ajax_object.show_ai_avatar == 'show')
                        {
                            appendx += '<div class="ai-avatar ai-other"></div>';
                        }
                        appendx += '<div class="ai-bubble ai-other">' + response.data + '</div>';
                        if(aimogen_chat_image_ajax_object.bubble_alignment == 'right' && aimogen_chat_image_ajax_object.avatar_url != '' && aimogen_chat_image_ajax_object.show_ai_avatar == 'show')
                        {
                            appendx += '<div class="ai-avatar ai-other"></div>';
                        }
                        appendx += '</div>';
                        var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
                        if((persistent == 'on' || persistent == 'logs' || persistent == '1') && user_id != '0')
                        {
                            jQuery.ajax({
                                type: 'POST',
                                url: aimogen_chat_image_ajax_object.ajax_url,
                                data: {
                                    action: 'aimogen_user_meta_save',
                                    nonce: aimogen_chat_image_ajax_object.persistentnonce,
                                    persistent: persistent,
                                    x_input_text: x_input_text + appendx,
                                    user_id: user_id,
                                    saving_index: ''
                                },
                                success: function() {
                                },
                                error: function(error) {
                                    console.log('Error while saving persistent user log: ' + error.responseText);
                                },
                            });
                        }
                        jQuery('#aimogen_chat_history' + instance).html(x_input_text + appendx);
                        // Clear the response container
                        jQuery('#openai-image-chat-response' + instance).html('&nbsp;');
                        // Enable the submit button
                        jQuery('#aiimagechatsubmitbut' + instance).attr('disabled', false);
                    }
                    aimogenRmLoading(chatbut);
                }
                else
                {
                    if(typeof response.msg !== 'undefined')
                    {
                        jQuery('#openai-image-chat-response' + instance).html('<div class="text-primary highlight-text-fail" role="status">' + response.msg + '</div>');
                    }
                    else
                    {
                        console.log('Error: ' + response);
                        jQuery('#openai-image-chat-response' + instance).html('<div class="text-primary highlight-text-fail" role="status">Processing failed, please try again</div>');
                    }
                    aimogenRmLoading(chatbut);
                }
                jQuery('#aiimagechatsubmitbut' + instance).attr('disabled', false);
            },
            error: function(error) {
                console.log('Error: ' + error.responseText);
                // Clear the response container
                jQuery('#openai-image-chat-response' + instance).html('<div class="text-primary highlight-text-fail" role="status">Failed to generate content, try again later.</div>');
                // Enable the submit button
                jQuery('#aiimagechatsubmitbut' + instance).attr('disabled', false);
                aimogenRmLoading(chatbut);
            },
        });
    }
    var recognition;
    var recognizing = false;
    jQuery(document).ready(function() {
        
        if(aimogen_chat_image_ajax_object.scroll_bot == 'on')
        {
            var targetNode = document.querySelector('#aimogen_chat_history' + instance);
            var observer = new MutationObserver(function(mutationsList, observer) {
                var psconsole = jQuery('#aimogen_chat_history' + instance);
                if(psconsole.length) {
                    psconsole.scrollTop(psconsole[0].scrollHeight - psconsole.height());
                }
            });
            var config = { childList: true, subtree: true };
            if (targetNode) {
                observer.observe(targetNode, config);
            }
        }
        if(jQuery('#aimogen_image_chat_templates' + instance).length)
        {
            jQuery('#aimogen_image_chat_templates' + instance).on('change', function()
            {
                jQuery('#aimogen_chat_input' + instance).val(jQuery( "#aimogen_image_chat_templates" + instance ).val());
            });
        }
        else
        {
            // Check if the browser supports the Web Speech API
            if ('webkitSpeechRecognition' in window) {
                recognition = new webkitSpeechRecognition();
                recognition.continuous = true;
                recognition.interimResults = true;

                // Start the speech recognition when the button is clicked
                jQuery('#openai-chat-speech-button' + instance).on('click', function() {
                    if (recognizing) {
                        recognition.stop();
                        recognizing = false;
                    } else {
                        recognition.start();
                        recognizing = true;
                    }
                });

                // Handle the speech recognition results
                recognition.onresult = function(event) {
                    for (var i = event.resultIndex; i < event.results.length; ++i) {
                        if (event.results[i].isFinal) {
                            jQuery('#aimogen_chat_input' + instance).val(jQuery('#aimogen_chat_input' + instance).val() + " " + event.results[i][0].transcript);
                        }
                    }
                    
                };
            }
        }
    });
}