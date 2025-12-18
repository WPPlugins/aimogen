"use strict";
function aimogenGetOrCreateUserId() {
    let userId = localStorage.getItem('chatbot_user_id');
    if (!userId) {
        userId = aimogenGenerateUniqueId();
        localStorage.setItem('chatbot_user_id', userId);
    }
    return userId;
}

function aimogenGenerateUniqueId() {
    return 'xxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
        let r = Math.random() * 16 | 0,
            v = c === 'x' ? r : (r & 0x3 | 0x8);
        return v.toString(16);
    });
}

function aimogenWait(time) 
{
    return new Promise(resolve => setTimeout(resolve, time));
}

function aimogenparseDelay(delayStr) {
    if (typeof delayStr === 'number') {
        return delayStr * 1000;
    } else if (typeof delayStr === 'string') {
        if (delayStr.includes('-')) {
            const [minStr, maxStr] = delayStr.split('-');
            const min = parseFloat(minStr.trim());
            const max = parseFloat(maxStr.trim());
            if (!isNaN(min) && !isNaN(max)) {
                const delaySec = Math.random() * (max - min) + min;
                return delaySec * 1000;
            }
        } else {
            const delaySec = parseFloat(delayStr.trim());
            if (!isNaN(delaySec)) {
                return delaySec * 1000;
            }
        }
    }
    return 0;
}
let func_call_var = '';
let function_call_name = '';
let function_call_id = '';
let userStates = {};

function aimogenGetUserState(userId) {
    if (!userStates[userId]) {
        userStates[userId] = {
            messageCount: 0,
            variables: {},
            prompt: "",
            conversationEnded: false,
            processedWorkflows: {},
            actionPerformed: false,
            currentWorkflow: null,
            currentActionIndex: 0,
            messageHistory: []
        };
    }
    return userStates[userId];
}

function aimogenEvaluateTrigger(trigger, message, userState, aimogen_chat_ajax_object) {
    if (trigger.operator) {
        const { operator, conditions } = trigger;
        switch (operator) {
            case 'AND':
                return conditions.every(condition => aimogenEvaluateTrigger(condition, message, userState, aimogen_chat_ajax_object));
            case 'OR':
                return conditions.some(condition => aimogenEvaluateTrigger(condition, message, userState, aimogen_chat_ajax_object));
            case 'NOT':
                return !aimogenEvaluateTrigger(conditions[0], message, userState, aimogen_chat_ajax_object);
            default:
                return false;
        }
    } else {
        var messageHistory = userState.messageHistory;
        switch (trigger.type) {
            case 'message_contains':
                return message.includes(trigger.value);
            case 'message_not_contains':
                return !message.includes(trigger.value);
            case 'message_matches_regex':
                return new RegExp(trigger.value).test(message);
            case 'message_not_matches_regex':
                return !new RegExp(trigger.value).test(message);
            case 'message_is':
                return message === trigger.value;
            case 'any_message_contains':
                return messageHistory.some(msg => msg.includes(trigger.value));
            case 'previous_message_is':
                if (messageHistory.length >= 2) {
                    const previousMessage = messageHistory[messageHistory.length - 2];
                    return previousMessage === trigger.value;
                }
                return false;
            case 'nth_message':
                return userState.messageCount == trigger.value;
            case 'nth_or_larger_message':
                return userState.messageCount >= trigger.value;
            case 'nth_or_smaller_message':
                return userState.messageCount <= trigger.value;
            case 'on_post_id':
                return aimogen_chat_ajax_object.current_post_id == trigger.value;
            case 'on_post_category_id':
                const categoryIds = aimogen_chat_ajax_object.current_post_categories.map(category => category.id);
                return Array.isArray(categoryIds) && categoryIds.includes(parseInt(trigger.value, 10));
            case 'on_post_type':
                return aimogen_chat_ajax_object.current_post_type == trigger.value;
            case 'user_logged_in':
                return aimogen_chat_ajax_object.is_logged_in == 1;
            case 'user_not_logged_in':
                return aimogen_chat_ajax_object.is_logged_in == 0;
            case 'user_role_is':
                return aimogen_chat_ajax_object.user_roles.includes(trigger.value);
            case 'user_role_is_not':
                return !aimogen_chat_ajax_object.user_roles.includes(trigger.value);
            case 'user_name_is':
                return aimogen_chat_ajax_object.user_name == trigger.value;
            case 'user_name_is_not':
                return aimogen_chat_ajax_object.user_name != trigger.value;
            case 'message_starts_with':
                return message.startsWith(trigger.value);
            case 'message_ends_with':
                return message.endsWith(trigger.value);
            case 'message_length_is':
                return message.length === parseInt(trigger.value, 10);
            case 'day_of_week':
                const currentDay = new Date().toLocaleString('en-US', { weekday: 'long' }).toLowerCase();
                return currentDay === trigger.value.toLowerCase();
            case 'time_of_day':
                const currentHour = new Date().getHours();
                const [start, end] = trigger.value.split('-').map(Number); // e.g., "9-17" for 9 AM to 5 PM
                return currentHour >= start && currentHour <= end;
            case 'specific_date':
                const currentDate = new Date().toISOString().split('T')[0]; // Format: "YYYY-MM-DD"
                return currentDate === trigger.value;
            default:
                return false;
        }
    }
}
function aimogenParseMarkdown(md) {
    if (!md) return '';
    return md
        .replace(/^### (.*$)/gim, '<h3>$1</h3>')
        .replace(/^## (.*$)/gim, '<h2>$1</h2>')
        .replace(/^# (.*$)/gim, '<h1>$1</h1>')
        .replace(/\*\*(.*?)\*\*/gim, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/gim, '<em>$1</em>')
        .replace(/~~(.*?)~~/gim, '<del>$1</del>')
        .replace(/`(.*?)`/gim, '<code>$1</code>')
        .replace(/\[(.*?)\]\((.*?)\)/gim, '<a href="$2" target="_blank">$1</a>')
        .replace(/\n/g, '<br>');
}
async function aimogenExecuteAction(action, userState, instance, aimogen_chat_ajax_object, responded, instant_response, persistent) {
    if(action && action.type)
    {
        switch (action.type) 
        {
            case 'send_message':
                let delayMs = 0;
                if (action.delay) {
                    delayMs = aimogenparseDelay(action.delay);
                }
                if (delayMs > 0) {
                    await aimogenWait(delayMs);
                }
                let messageToSend = action.message || '';
                if (messageToSend.includes('|||')) {
                    const messageOptions = messageToSend.split('|||').map(m => m.trim()).filter(Boolean);
                    messageToSend = messageOptions[Math.floor(Math.random() * messageOptions.length)];
                }
                messageToSend = messageToSend.replace(/%%user_name%%/g, aimogen_chat_ajax_object.user_name);
                messageToSend = messageToSend.replace(/%%is_user_logged_in%%/g, aimogen_chat_ajax_object.is_logged_in);
                messageToSend = aimogen_parseMarkdown(messageToSend);
                aimogenDisplayBotMessage(messageToSend, instance, aimogen_chat_ajax_object, responded, instant_response, persistent, 1000);
                userState.actionPerformed = true;
                break;
            case 'append_to_prompt':
                action.value = action.value.replace(/%%user_name%%/g, aimogen_chat_ajax_object.user_name);
                action.value = action.value.replace(/%%is_user_logged_in%%/g, aimogen_chat_ajax_object.is_logged_in);
                userState.prompt += ' ' + action.value;
                break;
            case 'end_conversation':
                userState.conversationEnded = true;
                userState.actionPerformed = true;
                break;
            case 'jump_to_workflow':
                userState.currentWorkflow = action.workflow_id;
                userState.currentActionIndex = 0;
                userState.workflowJumped = true;
                userState.actionPerformed = true;
                break;
            case 'redirect_user':
                if (action.value) {
                    window.location.href = action.value;
                    userState.actionPerformed = true;
                }
                break;
            case 'call_webhook':
                if (action.value) {
                    try {
                        var sendData = JSON.stringify({
                            user_name: aimogen_chat_ajax_object.user_name,
                            is_logged_in: aimogen_chat_ajax_object.is_logged_in,
                            instance_id: instance?.id || null,
                            prompt: userState.prompt || '',
                        });
                        const response = await fetch(action.value.trim(), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: sendData
                        });
                        if (!response.ok) {
                            console.error('Webhook call failed:', response.status, await response.text());
                        }
                    } catch (error) {
                        console.error('Webhook call error:', error);
                    }
                    let delayMs = 0;
                    if (action.delay) {
                        delayMs = aimogenparseDelay(action.delay);
                    }
                    if (delayMs > 0) {
                        await aimogenWait(delayMs);
                    }
                    action.message = action.message.replace(/%%user_name%%/g, aimogen_chat_ajax_object.user_name);
                    action.message = action.message.replace(/%%is_user_logged_in%%/g, aimogen_chat_ajax_object.is_logged_in);
                    aimogenDisplayBotMessage(action.message, instance, aimogen_chat_ajax_object, responded, instant_response, persistent, 1000);
                    userState.actionPerformed = true;
                }
                break;
            default:
                break;
        }
    }
    if(!userState.workflowJumped && action && action.response_options)
    {
        aimogenaddConversationStarters(action.response_options, instance);
    }
}
function aimogenHideConversationStartersClickHandler(instance) 
{
    return function(e) {
        var xstarter = jQuery('#aimogen-conversation-starters' + instance);
        if (xstarter) {
            xstarter.hide();
        }
    };
}

async function aimogenProcessUserMessage(userId, message, instance, aimogen_chat_ajax_object, responded, instant_response, persistent) 
{
    let userState = aimogenGetUserState(userId);
    userState.messageHistory.push(message);
    if (userState.messageHistory.length > 150) {
        userState.messageHistory.shift(); 
    }
    userState.messageCount += 1;
    userState.actionPerformed = false;
    userState.workflowJumped = false;
    var workflows_str = aimogen_chat_ajax_object.workflows;
    try {
        var workflows = JSON.parse(workflows_str);
        if (!Array.isArray(workflows) || workflows.length === 0) {
            return {
                conversationEnded: userState.conversationEnded,
                actionPerformed: userState.actionPerformed
            };
        }
    } catch (errorBlob) {
        if(workflows_str != '' && workflows_str != '[]')
        {
            console.log('Failed to decode workflows string: ' + workflows_str);
        }
        return {
            conversationEnded: userState.conversationEnded,
            actionPerformed: userState.actionPerformed
        };
    }
    let continueProcessing = true;
    while (continueProcessing) {
        continueProcessing = false;
        if (userState.currentWorkflow !== null) {
            let workflow = workflows.find(wf => wf.id === userState.currentWorkflow);
            if (workflow) {
                let actionIndex = userState.currentActionIndex;
                if (actionIndex < workflow.actions.length && workflow.actions[actionIndex]) {
                    let action = workflow.actions[actionIndex];
                    await aimogenExecuteAction(action, userState, instance, aimogen_chat_ajax_object, responded, instant_response, persistent);

                    if (userState.workflowJumped) {
                        continueProcessing = true;
                        userState.workflowJumped = false;
                        continue;
                    }

                    userState.currentActionIndex += 1;

                    if (userState.currentActionIndex >= workflow.actions.length) {
                        userState.currentWorkflow = null;
                        userState.currentActionIndex = 0;
                    }
                } else {
                    userState.currentWorkflow = null;
                    userState.currentActionIndex = 0;
                }
            } else {
                userState.currentWorkflow = null;
                userState.currentActionIndex = 0;
            }
        } else {
            const sortedWorkflows = workflows
                .filter(workflow => workflow.active)
                .sort((a, b) => (b.priority || 0) - (a.priority || 0));

            for (let workflow of sortedWorkflows) {
                let maxRepeats = workflow.max_repeat_count || Infinity;
                let timesProcessed = userState.processedWorkflows[workflow.id] || 0;

                if (timesProcessed >= maxRepeats) {
                    continue;
                }

                let triggersMet = aimogenEvaluateTrigger(workflow.triggers, message, userState, aimogen_chat_ajax_object);

                if (triggersMet) {
                    userState.processedWorkflows[workflow.id] = timesProcessed + 1;
                    userState.currentWorkflow = workflow.id;
                    userState.currentActionIndex = 0;
                    if (workflow.actions.length > 0 && workflow.actions[userState.currentActionIndex]) {
                        let action = workflow.actions[userState.currentActionIndex];
                        await aimogenExecuteAction(action, userState, instance, aimogen_chat_ajax_object, responded, instant_response, persistent);

                        if (userState.workflowJumped) {
                            continueProcessing = true;
                            userState.workflowJumped = false;
                            continue;
                        }

                        userState.currentActionIndex += 1;

                        if (userState.currentActionIndex >= workflow.actions.length) {
                            userState.currentWorkflow = null;
                            userState.currentActionIndex = 0;
                        }
                    } else {
                        userState.currentWorkflow = null;
                        userState.currentActionIndex = 0;
                    }

                    break;
                }
            }
        }
    }
    return {
        conversationEnded: userState.conversationEnded,
        actionPerformed: userState.actionPerformed
    };
}
function aimogenSetDefaultChatbot(bot, instance)
{
    const hiddenField = document.getElementById('aimogen_default_hidden_' + instance);
    const button = document.getElementById('aimogen_default_' + instance + '_' + bot);
    if (hiddenField.value === bot) 
    {
        button.classList.remove('active');
        hiddenField.value = '';
    } 
    else 
    {
        const allButtons = document.querySelectorAll('[id^="aimogen_default_' + instance + '_"]');
        allButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        hiddenField.value = bot;
    }
}

function aimogenDisplayBotMessage(hardresponse, instance, aimogen_chat_ajax_object, responded, instant_response, persistent, waitdelay = 1000)
{
    var chatbut = jQuery('#aichatsubmitbut' + instance);
    if(instant_response == 'true' || instant_response == 'on')
    {
        aimogenWait(waitdelay).then(() => 
        {
            var appendx = '<div class="ai-wrapper">';
            if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
            {
                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
            }
            appendx += '<div class="ai-bubble ai-other">' + hardresponse + '</div>';
            if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
            {
                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
            }
            appendx += '</div>';
            if (aimogen_chat_ajax_object.markdown_parse == 'on') {
                appendx = aimogen_parseMarkdown(appendx);
            }
            var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
            jQuery('#aimogen_chat_history' + instance).html(x_input_text + appendx);
            var has_speech = false;
            var response_data = hardresponse;
            if(aimogen_chat_ajax_object.receive_message_sound != '')
            {
                var snd = new Audio(aimogen_chat_ajax_object.receive_message_sound);
                snd.play();
            }
            var error_generated = '';
            aimogenRmLoading(chatbut, instance);
            const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
            var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
            if((persistent != 'off' && persistent != '0' && persistent != '') && aimogen_chat_ajax_object.user_id != '0' && error_generated == '')
            {
                var save_persistent = x_input_text;
                if(persistent == 'vector')
                {
                    save_persistent = user_question;
                }
                var saving_index = '';
                var main_index = '';
                if(persistent == 'history')
                {
                    saving_index = jQuery('#chat-log-identifier' + instance).val();
                    main_index = jQuery('#chat-main-identifier' + instance).val();
                }
                jQuery.ajax({
                    type: 'POST',
                    url: aimogen_chat_ajax_object.ajax_url,
                    data: {
                        action: 'aimogen_user_meta_save',
                        nonce: aimogen_chat_ajax_object.persistentnonce,
                        persistent: persistent,
                        thread_id: aimogen_chat_ajax_object.thread_id,
                        x_input_text: save_persistent,
                        user_id: aimogen_chat_ajax_object.user_id,
                        saving_index: saving_index,
                        main_index: main_index
                    },
                    success: function(result) {
                        if(result.name && result.msg)
                        {
                            var logsdrop = jQuery('#chat-logs-dropdown' + instance);
                            if(logsdrop)
                            {
                                var newChatLogItem = jQuery('<div class="chat-log-item" id="chat-log-item' + saving_index + '" data-id="' + saving_index + '" onclick="aimogen_trigger_chat_logs(\'' + saving_index + '\', \'' + instance + '\')">' + result.name + '<span onclick="aimogen_remove_chat_logs(event, \'' + saving_index + '\', \'' + instance + '\');" class="aimogen-remove-item">X</span></div>');
                                var chatLogNew = logsdrop.find('.chat-log-new');
                                if (chatLogNew.length) 
                                {
                                    var nextSibling = chatLogNew.next();
                                    if (nextSibling.length && nextSibling.hasClass('date-group-label')) 
                                    {
                                        newChatLogItem.insertAfter(nextSibling);
                                    } 
                                    else 
                                    {
                                        newChatLogItem.insertAfter(chatLogNew);
                                    }
                                } 
                                else 
                                {
                                    logsdrop.append(newChatLogItem);
                                }
                            }
                        }
                    },
                    error: function(error) {
                        console.log('Error while saving persistent user log: ' + error.responseText);
                    },
                });
            }
        });  
    }
    else
    {
        var i = 0;
        var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
        function typeWriterBotWrapper(x_input_text, responded) 
        {
            return new Promise((resolve, reject) => 
            {
                typeWriterBot(x_input_text, resolve, responded);
            });
        }
        function typeWriterBot(x_input_text, resolve, responded) 
        {
            if (i < hardresponse.length) 
            {
                var appendx = '<div class="ai-wrapper">';
                if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                {
                    appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                }
                appendx += '<div class="ai-bubble ai-other">' + hardresponse.substring(0, i + 1) + '</div>';
                if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                {
                    appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                }
                appendx += '</div>';
                // Append the response to the input field
                if (aimogen_chat_ajax_object.markdown_parse == 'on') {
                    appendx = aimogen_parseMarkdown(appendx);
                }
                jQuery('#aimogen_chat_history' + instance).html(x_input_text + appendx);
                i++;
                setTimeout(function() {
                    typeWriterBot(x_input_text, resolve, responded);
                }, aimogen_chat_ajax_object.typewriter_delay);
            } 
            else 
            {
                x_input_text = jQuery('#aimogen_chat_history' + instance).html();
                var has_speech = false;
                var response_data = hardresponse;
                if(aimogen_chat_ajax_object.receive_message_sound != '')
                {
                    var snd = new Audio(aimogen_chat_ajax_object.receive_message_sound);
                    snd.play();
                }
                // Clear the response container
                const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                // Enable the submit button
                var chatbut = jQuery('#aichatsubmitbut' + instance);
                aimogenRmLoading(chatbut, instance);
                i = 0;
                resolve();
            }
        }
        aimogenWait(1000).then(async () => {
            var error_generated = '';
            var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
            await typeWriterBotWrapper(x_input_text, responded);
            var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
            if((persistent != 'off' && persistent != '0' && persistent != '') && aimogen_chat_ajax_object.user_id != '0' && error_generated == '')
            {
                var save_persistent = x_input_text;
                if(persistent == 'vector')
                {
                    save_persistent = user_question;
                }
                var saving_index = '';
                var main_index = '';
                if(persistent == 'history')
                {
                    saving_index = jQuery('#chat-log-identifier' + instance).val();
                    main_index = jQuery('#chat-main-identifier' + instance).val();
                }
                jQuery.ajax({
                    type: 'POST',
                    url: aimogen_chat_ajax_object.ajax_url,
                    data: {
                        action: 'aimogen_user_meta_save',
                        nonce: aimogen_chat_ajax_object.persistentnonce,
                        persistent: persistent,
                        thread_id: aimogen_chat_ajax_object.thread_id,
                        x_input_text: save_persistent,
                        user_id: aimogen_chat_ajax_object.user_id,
                        saving_index: saving_index,
                        main_index: main_index
                    },
                    success: function(result) {
                        if(result.name && result.msg)
                        {
                            var logsdrop = jQuery('#chat-logs-dropdown' + instance);
                            if(logsdrop)
                            {
                                var newChatLogItem = jQuery('<div class="chat-log-item" id="chat-log-item' + saving_index + '" data-id="' + saving_index + '" onclick="aimogen_trigger_chat_logs(\'' + saving_index + '\', \'' + instance + '\')">' + result.name + '<span onclick="aimogen_remove_chat_logs(event, \'' + saving_index + '\', \'' + instance + '\');" class="aimogen-remove-item">X</span></div>');
                                var chatLogNew = logsdrop.find('.chat-log-new');
                                if (chatLogNew.length) 
                                {
                                    var nextSibling = chatLogNew.next();
                                    if (nextSibling.length && nextSibling.hasClass('date-group-label')) 
                                    {
                                        newChatLogItem.insertAfter(nextSibling);
                                    } 
                                    else 
                                    {
                                        newChatLogItem.insertAfter(chatLogNew);
                                    }
                                } 
                                else 
                                {
                                    logsdrop.append(newChatLogItem);
                                }
                            }
                        }
                    },
                    error: function(error) {
                        console.log('Error while saving persistent user log: ' + error.responseText);
                    },
                });
            }
        });
    }
}


function aimogenRmLoading(btn, instance)
{
    const input = jQuery('#aimogen_chat_input' + instance);
    if (!input.prop('chatended')) {
        btn.removeAttr('disabled');
    }
    btn.find('.aimogen-jumping-dots').remove();
}
function aimogen_hide_chat_logs(dataid) 
{
    const chatLogsDropdown = document.getElementById('chat-logs-dropdown' + dataid);
    chatLogsDropdown.classList.remove('cr_visible');
    chatLogsDropdown.classList.add('cr_none');
}
function aimogen_toggle_chat_logs(dataid) 
{
    const chatLogsDropdown = document.getElementById('chat-logs-dropdown' + dataid);
    if (chatLogsDropdown.classList.contains('cr_visible')) 
    {
        chatLogsDropdown.classList.remove('cr_visible');
        chatLogsDropdown.classList.add('cr_none');
    } 
    else 
    {
        chatLogsDropdown.classList.remove('cr_none');
        chatLogsDropdown.classList.add('cr_visible');
    }
}
function aimogen_uniqid(prefix = "", moreEntropy = false) 
{
    const timestamp = Date.now().toString(16); 
    let uniqueId = prefix + timestamp;
    if (moreEntropy) 
    {
        uniqueId += Math.random().toString(16).substring(2);
    }
    return uniqueId;
}
function aimogen_remove_chat_logs(event, dataid, instance)
{
    event.stopPropagation();
    var chatbut = jQuery('#aichatsubmitbut' + instance);
    aimogenLoading(chatbut);
    var aimogen_chat_ajax_object = window["aimogen_chat_ajax_object" + instance];
    let frmData = new FormData();
    frmData.append('nonce', aimogen_chat_ajax_object.nonce);
    frmData.append('dataid', dataid);
    frmData.append('persistent_guests', aimogen_chat_ajax_object.persistent_guests);
    frmData.append('persistent', aimogen_chat_ajax_object.persistent);
    frmData.append('action', 'aimogen_remove_chat_logs');
    var frmRequest = new XMLHttpRequest();
    frmRequest.open("POST", aimogen_chat_ajax_object.ajax_url);
    frmRequest.ontimeout = () => 
    {
        aimogenRmLoading(chatbut, instance);
        console.error(`The request for ` + aimogen_chat_ajax_object.ajax_url + ` timed out.`);
        return;
    };                     
    frmRequest.onerror = function () 
    {
        aimogenRmLoading(chatbut, instance);
        console.error("Network Error");
        return; 
    };
    frmRequest.onabort = function () 
    {
        aimogenRmLoading(chatbut, instance);
        console.error("The request was aborted.");
        return; 
    };
    frmRequest.onload = function () 
    {
        var result = frmRequest.responseText;
        try 
        {
            var jsonresult = JSON.parse(result);
            if(jsonresult.status === 'success')
            {
                var logi = jQuery('#chat-log-item' + dataid);
                if(logi)
                {
                    logi.remove();
                }
                aimogenRmLoading(chatbut, instance);
                return; 
            }
            else
            {
                console.log('Chat log loading error: ' + jsonresult.msg);
                aimogenRmLoading(chatbut, instance);
                return; 
            }
        }
        catch (errorSpeech)
        {
            console.log('Exception in chat log loading: ' + errorSpeech);
            aimogenRmLoading(chatbut, instance);
            return; 
        }
    }
    frmRequest.send(frmData);
}
function aimogen_trigger_chat_logs(dataid, instance) 
{
    var chatbut = jQuery('#aichatsubmitbut' + instance);
    aimogenLoading(chatbut);
    var aimogen_chat_ajax_object = window["aimogen_chat_ajax_object" + instance];
    let frmData = new FormData();
    var initMessage = '';
    if(dataid == 'new-chat')
    {
        initMessage = aimogen_chat_ajax_object.chat_initial_messages;
    }
    aimogen_hide_chat_logs(instance);
    frmData.append('nonce', aimogen_chat_ajax_object.nonce);
    frmData.append('dataid', dataid);
    frmData.append('init_message', initMessage);
    frmData.append('persistent_guests', aimogen_chat_ajax_object.persistent_guests);
    frmData.append('persistent', aimogen_chat_ajax_object.persistent);
    frmData.append('action', 'aimogen_load_chat_conversation_data');
    var frmRequest = new XMLHttpRequest();
    frmRequest.open("POST", aimogen_chat_ajax_object.ajax_url);
    frmRequest.ontimeout = () => 
    {
        aimogenRmLoading(chatbut, instance);
        console.error(`The request for ` + aimogen_chat_ajax_object.ajax_url + ` timed out.`);
        return;
    };                     
    frmRequest.onerror = function () 
    {
        aimogenRmLoading(chatbut, instance);
        console.error("Network Error");
        return; 
    };
    frmRequest.onabort = function () 
    {
        aimogenRmLoading(chatbut, instance);
        console.error("The request was aborted.");
        return; 
    };
    frmRequest.onload = function () 
    {
        var result = frmRequest.responseText;
        try 
        {
            var jsonresult = JSON.parse(result);
            if(jsonresult.status === 'success')
            {
                if(jsonresult.data.data)
                {
                    if (aimogen_chat_ajax_object.markdown_parse == 'on') {
                        jsonresult.data.data = aimogen_parseMarkdown(jsonresult.data.data);
                    }
                    aimogenRmLoading(chatbut, instance);
                    if(dataid == 'new-chat')
                    {
                        jQuery('#chat-log-identifier' + instance).val(aimogen_uniqid());
                    }
                    else
                    {
                        jQuery('#chat-log-identifier' + instance).val(dataid);
                    }
                    return;
                }
                else
                {
                    jQuery('#aimogen_chat_history' + instance).html(jsonresult.data.data);
                    aimogenRmLoading(chatbut, instance);
                    if(dataid == 'new-chat')
                    {
                        jQuery('#chat-log-identifier' + instance).val(aimogen_uniqid());
                    }
                    else
                    {
                        jQuery('#chat-log-identifier' + instance).val(dataid);
                    }
                    return;
                }
            }
            else
            {
                console.log('Chat log loading error: ' + jsonresult.msg);
                aimogenRmLoading(chatbut, instance);
                return; 
            }
        }
        catch (errorSpeech)
        {
            console.log('Exception in chat log loading: ' + errorSpeech);
            aimogenRmLoading(chatbut, instance);
            return; 
        }
    }
    frmRequest.send(frmData);
}
function aimogen_stripHtmlTags(str) 
{
    var tempDiv = document.createElement("div");
    tempDiv.innerHTML = str;
    return tempDiv.textContent || tempDiv.innerText || "";
}
function aimogen_parse_html_to_gptobj(html)
{
    if(html == '')
    {
        return [];
    }
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');
    let messages = [];
    const allMessages = doc.querySelectorAll('.ai-bubble');
    allMessages.forEach(message => 
    {
        const role = message.classList.contains('ai-other') ? 'assistant' : 'user';
        messages.push({ role: role, content: message.innerHTML.trim() });
    });
    return messages;
}
function aimogenSleep(ms) 
{
    return new Promise(resolve => setTimeout(resolve, ms));
}
function aimogenHtmlEncode(text) {
    const entityMap = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
        '/': '&#x2F;'
    };

    return String(text).replace(/[&<>"'\/]/g, (match) => entityMap[match])
}
var avatarSynthesizer;
var peerConnection;
var previousAnimationFrameTimestamp = 0;

function azureSpeakText(spokenText, ttsVoice, personalVoiceSpeakerProfileID)
{
    if(document.getElementById('audio'))
    {
        document.getElementById('audio').muted = false;
    }
    let spokenSsml = `<speak version='1.0' xmlns='http://www.w3.org/2001/10/synthesis' xmlns:mstts='http://www.w3.org/2001/mstts' xml:lang='en-US'><voice name='${ttsVoice}'><mstts:ttsembedding speakerProfileId='${personalVoiceSpeakerProfileID}'><mstts:leadingsilence-exact value='0'/>${aimogenHtmlEncode(spokenText)}</mstts:ttsembedding></voice></speak>`
    console.log("[" + (new Date()).toISOString() + "] Speak request sent.")
    try
    {
        if(avatarSynthesizer)
        {
            avatarSynthesizer.speakSsmlAsync(spokenSsml).then(
            (result) => {
                if (result.reason === SpeechSDK.ResultReason.SynthesizingAudioCompleted) {
                    console.log("[" + (new Date()).toISOString() + "] Speech synthesized to speaker for text [ " + spokenText + " ]. Result ID: " + result.resultId)
                } else {
                    console.log("[" + (new Date()).toISOString() + "] Unable to speak text. Result ID: " + result.resultId)
                    if (result.reason === SpeechSDK.ResultReason.Canceled) {
                        let cancellationDetails = SpeechSDK.CancellationDetails.fromResult(result)
                        console.log(cancellationDetails.reason)
                        if (cancellationDetails.reason === SpeechSDK.CancellationReason.Error) {
                            console.log(cancellationDetails.errorDetails)
                        }
                    }
                }
            });
        }
    }
    catch(error)
    {
        console.log("Error in processing " + error);
    }
}
var globalinstance = '';
function makeBackgroundTransparent(timestamp) {
    // Throttle the frame rate to 30 FPS to reduce CPU usage
    if (timestamp - previousAnimationFrameTimestamp > 30) {
        var video = document.getElementById('video')
        var tmpCanvas = document.getElementById('tmpCanvas' + globalinstance)
        var tmpCanvasContext = tmpCanvas.getContext('2d', { willReadFrequently: true })
        tmpCanvasContext.drawImage(video, 0, 0, video.videoWidth, video.videoHeight)
        if (video.videoWidth > 0) {
            let frame = tmpCanvasContext.getImageData(0, 0, video.videoWidth, video.videoHeight)
            for (let i = 0; i < frame.data.length / 4; i++) {
                let r = frame.data[i * 4 + 0]
                let g = frame.data[i * 4 + 1]
                let b = frame.data[i * 4 + 2]
                if (g - 150 > r + b) {
                    // Set alpha to 0 for pixels that are close to green
                    frame.data[i * 4 + 3] = 0
                } else if (g + g > r + b) {
                    // Reduce green part of the green pixels to avoid green edge issue
                    var adjustment = (g - (r + b) / 2) / 3
                    r += adjustment
                    g -= adjustment * 2
                    b += adjustment
                    frame.data[i * 4 + 0] = r
                    frame.data[i * 4 + 1] = g
                    frame.data[i * 4 + 2] = b
                    // Reduce alpha part for green pixels to make the edge smoother
                    var a = Math.max(0, 255 - adjustment * 4)
                    frame.data[i * 4 + 3] = a
                }
            }

            var canvas = document.getElementById('canvas' + globalinstance)
            var canvasContext = canvas.getContext('2d')
            canvasContext.putImageData(frame, 0, 0);
        }

        previousAnimationFrameTimestamp = timestamp;
    }

    window.requestAnimationFrame(makeBackgroundTransparent);
}
function setupWebRTCAzure(iceServerUrl, iceServerUsername, iceServerCredential, instance) {
    peerConnection = new RTCPeerConnection({
        iceServers: [{
            urls: [ iceServerUrl ],
            username: iceServerUsername,
            credential: iceServerCredential
        }]
    });
    peerConnection.ontrack = function (event) {
        var remoteVideoDiv = document.getElementById('remoteVideo' + instance)
        for (var i = 0; i < remoteVideoDiv.childNodes.length; i++) {
            if (remoteVideoDiv.childNodes[i].localName === event.track.kind) {
                remoteVideoDiv.removeChild(remoteVideoDiv.childNodes[i])
            }
        }

        const mediaPlayer = document.createElement(event.track.kind)
        mediaPlayer.id = event.track.kind
        mediaPlayer.srcObject = event.streams[0]
        mediaPlayer.autoplay = true
        document.getElementById('remoteVideo' + instance).appendChild(mediaPlayer)
        document.getElementById('overlayArea' + instance).hidden = false
        if (event.track.kind === 'video') {
            mediaPlayer.playsInline = true
            remoteVideoDiv = document.getElementById('remoteVideo' + instance)
            var canvas = document.getElementById('canvas' + instance)
            if (true) {
                remoteVideoDiv.style.width = '0.1px'
                canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height)
                canvas.hidden = false
            } 
            else {
                canvas.hidden = true
            } 

            mediaPlayer.addEventListener('play', () => {
                if (true) {
                    globalinstance = instance;
                    window.requestAnimationFrame(makeBackgroundTransparent)
                } else {
                    remoteVideoDiv.style.width = mediaPlayer.videoWidth / 2 + 'px'
                }
            })
        }
        else
        {
            mediaPlayer.muted = true
        }
    }

    // Listen to data channel, to get the event from the server
    peerConnection.addEventListener("datachannel", event => {
        const dataChannel = event.channel
        dataChannel.onmessage = e => {
            console.log("[" + (new Date()).toISOString() + "] WebRTC event received: " + e.data);
            try 
            {
                var jsd = JSON.parse(e.data);
                if(jsd.event.eventType == 'EVENT_TYPE_SWITCH_TO_IDLE')
                {
                    var chatbut = jQuery('#aichatsubmitbut' + globalinstance);
                    aimogenRmLoading(chatbut, instance);
                    console.log('idle ' + globalinstance);
                }
            }
            catch (errorSpeech){
                console.log('Exception datachannel: ' + errorSpeech);
            }
        }
    })

    // This is a workaround to make sure the data channel listening is working by creating a data channel from the client side
    var c = peerConnection.createDataChannel("eventChannel")

    // Make necessary update to the web page when the connection state changes
    peerConnection.oniceconnectionstatechange = e => {
        console.log("WebRTC status: " + peerConnection.iceConnectionState)
    }

    // Offer to receive 1 audio, and 1 video track
    peerConnection.addTransceiver('video', { direction: 'sendrecv' })
    peerConnection.addTransceiver('audio', { direction: 'sendrecv' })

    // start avatar, establish WebRTC connection
    avatarSynthesizer.startAvatarAsync(peerConnection).then((r) => {
        if (r.reason === SpeechSDK.ResultReason.SynthesizingAudioCompleted) {
            console.log("[" + (new Date()).toISOString() + "] Avatar started. Result ID: " + r.resultId)
        } else {
            console.log("[" + (new Date()).toISOString() + "] Unable to start avatar. Result ID: " + r.resultId)
            if (r.reason === SpeechSDK.ResultReason.Canceled) {
                let cancellationDetails = SpeechSDK.CancellationDetails.fromResult(r)
                if (cancellationDetails.reason === SpeechSDK.CancellationReason.Error) {
                    console.log(cancellationDetails.errorDetails)
                };
                console.log("Unable to start avatar: " + cancellationDetails.errorDetails);
            }
        }
    }).catch(
        (error) => {
            console.log("[" + (new Date()).toISOString() + "] Avatar failed to start. Error: " + error)
        }
    );
}
function aimogen_hasConsented(chatID) 
{
    return localStorage.getItem('chatbotConsent' + chatID) === 'true';
}
function aimogen_toggleOverlay(instance, chatID) 
{
    const chatbotContainer = document.getElementById('openai-ai-chat-form-' + instance);
    const chatbotImageContainer = document.getElementById('openai-ai-image-form-' + instance);
    const chatbotOverlay = document.getElementById('aimogen-chatbot-overlay' + instance);
    if(chatbotContainer && chatbotOverlay)
    {
        if (aimogen_hasConsented(chatID)) {
            chatbotOverlay.style.display = 'none';
            chatbotContainer.classList.remove('blur');
        } else {
            chatbotOverlay.style.display = 'flex';
            chatbotContainer.classList.add('blur');
        }
    }
    if(chatbotImageContainer && chatbotOverlay)
    {
        if (aimogen_hasConsented(chatID)) {
            chatbotOverlay.style.display = 'none';
            chatbotImageContainer.classList.remove('blur');
        } else {
            chatbotOverlay.style.display = 'flex';
            chatbotImageContainer.classList.add('blur');
        }
    }
}

jQuery(document).ready(function($) 
{
    $('.aimogen-chat-holder').each(function( ) 
    {
        var instance = $(this).attr("instance");
        var chatID = $(this).attr("data-id");
        initChatbotAimogen(instance);
        var bot_displayed = false;
        if(window["aimogen_chat_ajax_object" + instance].autoload == '1')
        {
            var aimogen_chat_ajax_object = window["aimogen_chat_ajax_object" + instance];
            const chatOnce = window["aimogen_chat_ajax_object" + instance].page_load_chat_once == '1';
            const storageKey = "aimogen_chat_autoloaded";
            if (!chatOnce || !localStorage.getItem(storageKey))
            {
                const allowedUrlsRaw = window["aimogen_chat_ajax_object" + instance].page_load_chat_urls || '';
                const allowedUrls = allowedUrlsRaw
                    .split('\n')
                    .map(url => url.trim())
                    .filter(url => url.length > 0);

                const currentUrl = window.location.href;
                const shouldAutoload =
                    allowedUrls.length === 0 ||
                    allowedUrls.some(url => currentUrl.includes(url));

                if (shouldAutoload) {
                    var responded = '';
                    if(aimogen_chat_ajax_object.bots_data)
                    {
                        var matchedBots = [];
                        var defaultBot = jQuery('#aimogen_default_hidden_' + instance);
                        if(defaultBot)
                        {
                            defaultBot = defaultBot.val();
                            if(defaultBot && aimogenIsNumeric(defaultBot))
                            {
                                aimogen_chat_ajax_object.bots_data.forEach((relement) => {
                                if(relement.ID == defaultBot)
                                {
                                    matchedBotID = relement.ID;
                                    matchedBotName = relement.name;
                                    matchedBotPrompt = relement.prompt;
                                    matchedBotModel = relement.model;
                                    matchedBotAssistantID = relement.assistentid;
                                    responded = ' aimogen-ainum-' + matchedBotID;
                                }});
                            }
                        }
                        matchedBots = aimogen_chat_ajax_object.bots_data.filter(bot => {
                            const nameWithoutSpaces = bot.name.replace(/\s+/g, ''); 
                            return input_text.includes(`@${bot.name}`) || input_text.includes(`@${nameWithoutSpaces}`);
                        });
                        if (matchedBots.length > 0)
                        {
                            const matchedBot = matchedBots[0];
                            matchedBotID = matchedBot.ID;
                            matchedBotName = matchedBot.name;
                            matchedBotPrompt = matchedBot.prompt;
                            matchedBotModel = matchedBot.model;
                            matchedBotAssistantID = matchedBot.assistentid;
                            responded = ' aimogen-ainum-' + matchedBotID;
                        }
                    }
                    const delay = parseInt(window["aimogen_chat_ajax_object" + instance].autoload_delay);
                    if (!isNaN(delay)) 
                    {
                        setTimeout(function () {
                            bot_displayed = true;
                            $('#aimogen-open-button' + instance).click();
                            if (chatOnce) {
                                localStorage.setItem(storageKey, '1');
                            }
                            if(window["aimogen_chat_ajax_object" + instance].page_load_chat_message != '')
                            {
                                aimogenDisplayBotMessage(window["aimogen_chat_ajax_object" + instance].page_load_chat_message, instance, window["aimogen_chat_ajax_object" + instance], responded, aimogen_chat_ajax_object.instant_response, aimogen_chat_ajax_object.persistent, 1000);
                            }
                        }, delay);
                    } 
                    else 
                    {
                        bot_displayed = true;
                        $('#aimogen-open-button' + instance).click();
                        if (chatOnce) {
                            localStorage.setItem(storageKey, '1');
                        }
                        if(window["aimogen_chat_ajax_object" + instance].page_load_chat_message != '')
                        {
                            aimogenDisplayBotMessage(window["aimogen_chat_ajax_object" + instance].page_load_chat_message, instance, window["aimogen_chat_ajax_object" + instance], responded, aimogen_chat_ajax_object.instant_response, aimogen_chat_ajax_object.persistent, 1000);
                        }
                    }
                }
            }
        }
        if(bot_displayed == false)
        {
            if(window["aimogen_chat_ajax_object" + instance].page_exit_chat == '1')
            {
                var aimogen_chat_ajax_object = window["aimogen_chat_ajax_object" + instance];
                const chatOnce = window["aimogen_chat_ajax_object" + instance].page_exit_chat_once == '1';
                const storageKey_exit = "aimogen_chat_autoloaded_exit";
                if (!chatOnce || !localStorage.getItem(storageKey_exit))
                {
                    const allowedUrlsRaw = window["aimogen_chat_ajax_object" + instance].page_exit_chat_urls || '';
                    const allowedUrls = allowedUrlsRaw
                        .split('\n')
                        .map(url => url.trim())
                        .filter(url => url.length > 0);

                    const currentUrl = window.location.href;
                    const shouldAutoload =
                        allowedUrls.length === 0 ||
                        allowedUrls.some(url => currentUrl.includes(url));

                    if (shouldAutoload) {
                        var responded = '';
                        if(aimogen_chat_ajax_object.bots_data)
                        {
                            var matchedBots = [];
                            var defaultBot = jQuery('#aimogen_default_hidden_' + instance);
                            if(defaultBot)
                            {
                                defaultBot = defaultBot.val();
                                if(defaultBot && aimogenIsNumeric(defaultBot))
                                {
                                    aimogen_chat_ajax_object.bots_data.forEach((relement) => {
                                    if(relement.ID == defaultBot)
                                    {
                                        matchedBotID = relement.ID;
                                        matchedBotName = relement.name;
                                        matchedBotPrompt = relement.prompt;
                                        matchedBotModel = relement.model;
                                        matchedBotAssistantID = relement.assistentid;
                                        responded = ' aimogen-ainum-' + matchedBotID;
                                    }});
                                }
                            }
                            matchedBots = aimogen_chat_ajax_object.bots_data.filter(bot => {
                                const nameWithoutSpaces = bot.name.replace(/\s+/g, ''); 
                                return input_text.includes(`@${bot.name}`) || input_text.includes(`@${nameWithoutSpaces}`);
                            });
                            if (matchedBots.length > 0)
                            {
                                const matchedBot = matchedBots[0];
                                matchedBotID = matchedBot.ID;
                                matchedBotName = matchedBot.name;
                                matchedBotPrompt = matchedBot.prompt;
                                matchedBotModel = matchedBot.model;
                                matchedBotAssistantID = matchedBot.assistentid;
                                responded = ' aimogen-ainum-' + matchedBotID;
                            }
                        }
                        var displayed_exit = false;
                        document.addEventListener('mouseout', function (e) {
                            e = e ? e : window.event;

                            if (e.target.tagName.toLowerCase() == "input")
                                return;

                            var vpWidth = Math.max(document.documentElement.clientWidth, window.innerWidth || 0);

                            if (e.clientX >= (vpWidth - 50))
                                return;

                            if (e.clientY >= 50)
                                return;
                            
                            var from = e.relatedTarget || e.toElement;
                            if (!from)
                            {
                                if(displayed_exit === false)
                                {
                                    const chatbotContainer = document.getElementById('openai-ai-chat-form-' + instance);
                                    const chatstyle = window.getComputedStyle(chatbotContainer);
                                    if (chatstyle.display === 'none' || chatstyle.visibility === 'hidden' || chatstyle.opacity === '0') {
                                        displayed_exit = true;
                                        bot_displayed = true;
                                        $('#aimogen-open-button' + instance).click();
                                        if (chatOnce) {
                                            localStorage.setItem(storageKey_exit, '1');
                                        }
                                        if(window["aimogen_chat_ajax_object" + instance].page_exit_chat_message != '')
                                        {
                                            aimogenDisplayBotMessage(window["aimogen_chat_ajax_object" + instance].page_exit_chat_message, instance, window["aimogen_chat_ajax_object" + instance], responded, aimogen_chat_ajax_object.instant_response, aimogen_chat_ajax_object.persistent, 1000);
                                        }
                                    }
                                }
                            }
                        });
                    }
                }
            }
        }
        if(bot_displayed == false)
        {
            if(window["aimogen_chat_ajax_object" + instance].page_scroll_chat == '1')
            {
                var aimogen_chat_ajax_object = window["aimogen_chat_ajax_object" + instance];
                const chatOnce = window["aimogen_chat_ajax_object" + instance].page_scroll_chat_once == '1';
                const scrollPercent = parseInt(aimogen_chat_ajax_object.page_scroll_chat_percent) || 50;
                const storageKey_scroll = "aimogen_chat_autoloaded_scroll";
                if (!chatOnce || !localStorage.getItem(storageKey_scroll))
                {
                    const allowedUrlsRaw = window["aimogen_chat_ajax_object" + instance].page_scroll_chat_urls || '';
                    const allowedUrls = allowedUrlsRaw
                        .split('\n')
                        .map(url => url.trim())
                        .filter(url => url.length > 0);

                    const currentUrl = window.location.href;
                    const shouldAutoload =
                        allowedUrls.length === 0 ||
                        allowedUrls.some(url => currentUrl.includes(url));

                    if (shouldAutoload) {
                        var responded = '';
                        if(aimogen_chat_ajax_object.bots_data)
                        {
                            var matchedBots = [];
                            var defaultBot = jQuery('#aimogen_default_hidden_' + instance);
                            if(defaultBot)
                            {
                                defaultBot = defaultBot.val();
                                if(defaultBot && aimogenIsNumeric(defaultBot))
                                {
                                    aimogen_chat_ajax_object.bots_data.forEach((relement) => {
                                    if(relement.ID == defaultBot)
                                    {
                                        matchedBotID = relement.ID;
                                        matchedBotName = relement.name;
                                        matchedBotPrompt = relement.prompt;
                                        matchedBotModel = relement.model;
                                        matchedBotAssistantID = relement.assistentid;
                                        responded = ' aimogen-ainum-' + matchedBotID;
                                    }});
                                }
                            }
                            matchedBots = aimogen_chat_ajax_object.bots_data.filter(bot => {
                                const nameWithoutSpaces = bot.name.replace(/\s+/g, ''); 
                                return input_text.includes(`@${bot.name}`) || input_text.includes(`@${nameWithoutSpaces}`);
                            });
                            if (matchedBots.length > 0)
                            {
                                const matchedBot = matchedBots[0];
                                matchedBotID = matchedBot.ID;
                                matchedBotName = matchedBot.name;
                                matchedBotPrompt = matchedBot.prompt;
                                matchedBotModel = matchedBot.model;
                                matchedBotAssistantID = matchedBot.assistentid;
                                responded = ' aimogen-ainum-' + matchedBotID;
                            }
                        }
                        var displayed_scroll = false;
                        window.addEventListener('scroll', function () {
                            if(displayed_scroll === false)
                            {
                                const scrollTop = window.scrollY || window.pageYOffset;
                                const windowHeight = window.innerHeight;
                                const docHeight = Math.max(
                                    document.body.scrollHeight, document.documentElement.scrollHeight,
                                    document.body.offsetHeight, document.documentElement.offsetHeight,
                                    document.body.clientHeight, document.documentElement.clientHeight
                                );

                                const scrolledPercent = (scrollTop + windowHeight) / docHeight * 100;

                                if (scrolledPercent >= scrollPercent) {
                                    const chatbotContainer = document.getElementById('openai-ai-chat-form-' + instance);
                                    const chatstyle = window.getComputedStyle(chatbotContainer);
                                    if (chatstyle.display === 'none' || chatstyle.visibility === 'hidden' || chatstyle.opacity === '0') {
                                        displayed_scroll = true;
                                        bot_displayed = true;
                                        $('#aimogen-open-button' + instance).click();
                                        if (chatOnce) {
                                            localStorage.setItem(storageKey_scroll, '1');
                                        }
                                        if(window["aimogen_chat_ajax_object" + instance].page_scroll_chat_message != '')
                                        {
                                            aimogenDisplayBotMessage(window["aimogen_chat_ajax_object" + instance].page_scroll_chat_message, instance, window["aimogen_chat_ajax_object" + instance], responded, aimogen_chat_ajax_object.instant_response, aimogen_chat_ajax_object.persistent, 1000);
                                        }
                                    }
                                }
                            }
                        });
                    }
                }
            }
        }
        if(bot_displayed == false)
        {
            if(window["aimogen_chat_ajax_object" + instance].page_inactive_chat == '1')
            {
                var aimogen_chat_ajax_object = window["aimogen_chat_ajax_object" + instance];
                const chatOnce = window["aimogen_chat_ajax_object" + instance].page_inactive_chat_once == '1';
                const inactiveTime = parseInt(aimogen_chat_ajax_object.page_inactive_chat_time) || 30000;
                const storageKey_inactive = "aimogen_chat_autoloaded_inactive";
                if (!chatOnce || !localStorage.getItem(storageKey_inactive))
                {
                    const allowedUrlsRaw = window["aimogen_chat_ajax_object" + instance].page_inactive_chat_urls || '';
                    const allowedUrls = allowedUrlsRaw
                        .split('\n')
                        .map(url => url.trim())
                        .filter(url => url.length > 0);

                    const currentUrl = window.location.href;
                    const shouldAutoload =
                        allowedUrls.length === 0 ||
                        allowedUrls.some(url => currentUrl.includes(url));

                    if (shouldAutoload) {
                        var responded = '';
                        if(aimogen_chat_ajax_object.bots_data)
                        {
                            var matchedBots = [];
                            var defaultBot = jQuery('#aimogen_default_hidden_' + instance);
                            if(defaultBot)
                            {
                                defaultBot = defaultBot.val();
                                if(defaultBot && aimogenIsNumeric(defaultBot))
                                {
                                    aimogen_chat_ajax_object.bots_data.forEach((relement) => {
                                    if(relement.ID == defaultBot)
                                    {
                                        matchedBotID = relement.ID;
                                        matchedBotName = relement.name;
                                        matchedBotPrompt = relement.prompt;
                                        matchedBotModel = relement.model;
                                        matchedBotAssistantID = relement.assistentid;
                                        responded = ' aimogen-ainum-' + matchedBotID;
                                    }});
                                }
                            }
                            matchedBots = aimogen_chat_ajax_object.bots_data.filter(bot => {
                                const nameWithoutSpaces = bot.name.replace(/\s+/g, ''); 
                                return input_text.includes(`@${bot.name}`) || input_text.includes(`@${nameWithoutSpaces}`);
                            });
                            if (matchedBots.length > 0)
                            {
                                const matchedBot = matchedBots[0];
                                matchedBotID = matchedBot.ID;
                                matchedBotName = matchedBot.name;
                                matchedBotPrompt = matchedBot.prompt;
                                matchedBotModel = matchedBot.model;
                                matchedBotAssistantID = matchedBot.assistentid;
                                responded = ' aimogen-ainum-' + matchedBotID;
                            }
                        }
                        var displayed_inactive = false;
                        let inactivityTimer;

                        function startInactivityTimer() {
                            clearTimeout(inactivityTimer);
                            inactivityTimer = setTimeout(() => {
                                if (displayed_inactive) return;

                                const chatbotContainer = document.getElementById('openai-ai-chat-form-' + instance);
                                const chatstyle = window.getComputedStyle(chatbotContainer);

                                if (chatstyle.display === 'none' || chatstyle.visibility === 'hidden' || chatstyle.opacity === '0') {
                                    displayed_inactive = true;
                                    bot_displayed = true;

                                    $('#aimogen-open-button' + instance).click();

                                    if (chatOnce) {
                                        localStorage.setItem(storageKey_inactive, '1');
                                    }

                                    if (aimogen_chat_ajax_object.page_inactive_chat_message !== '') {
                                        aimogenDisplayBotMessage(
                                            aimogen_chat_ajax_object.page_inactive_chat_message,
                                            instance,
                                            aimogen_chat_ajax_object,
                                            responded,
                                            aimogen_chat_ajax_object.instant_response,
                                            aimogen_chat_ajax_object.persistent,
                                            1000
                                        );
                                    }
                                }
                            }, inactiveTime); 
                        }

                        startInactivityTimer();

                        ['mousemove', 'keydown', 'scroll', 'touchstart'].forEach(evt => {
                            document.addEventListener(evt, startInactivityTimer, { passive: true });
                        });
                    }
                }
            }
        }
        if(window["aimogen_chat_ajax_object" + instance].chat_editing === 'all' || window["aimogen_chat_ajax_object" + instance].chat_editing === 'user')
        {
            $(document).on("click", ".aimogen_chat_history .ai-bubble.ai-mine", function () {
                const $bubble = $(this);
                $bubble.attr("contenteditable", "true").focus();
            });
            $(document).on("blur", ".aimogen_chat_history .ai-bubble.ai-mine", function () {
                const $bubble = $(this);
                $bubble.attr("contenteditable", "false");
            });
            $(document).on("keydown", ".aimogen_chat_history .ai-bubble.ai-mine", function (e) {
                if (e.key === "Enter") {
                    e.preventDefault();
                    $(this).blur();
                }
            });
            $(document).on("mouseenter", ".aimogen_chat_history .ai-bubble.ai-mine", function () {
                $(this).css("cursor", "pointer");
            });
        }
        if(window["aimogen_chat_ajax_object" + instance].chat_editing === 'all' || window["aimogen_chat_ajax_object" + instance].chat_editing === 'chatbot')
        {
            $(document).on("click", ".aimogen_chat_history .ai-bubble.ai-other", function () {
                const $bubble = $(this);
                $bubble.attr("contenteditable", "true").focus();
            });
            $(document).on("blur", ".aimogen_chat_history .ai-bubble.ai-other", function () {
                const $bubble = $(this);
                $bubble.attr("contenteditable", "false");
            });
            $(document).on("keydown", ".aimogen_chat_history .ai-bubble.ai-other", function (e) {
                if (e.key === "Enter") {
                    e.preventDefault();
                    $(this).blur();
                }
            });
            $(document).on("mouseenter", ".aimogen_chat_history .ai-bubble.ai-other", function () {
                $(this).css("cursor", "pointer");
            });
        }
        if(window["aimogen_chat_ajax_object" + instance].show_gdpr === '1')
        {
            document.getElementById('aimogen-start-chatting-button' + instance).addEventListener('click', function() {
                const consentCheckbox = document.getElementById('aimogen-consent-checkbox' + instance);
                if (consentCheckbox.checked) 
                {
                    localStorage.setItem('chatbotConsent' + chatID, 'true');
                    aimogen_toggleOverlay(instance, chatID);
                } else {
                    alert('Please agree to the terms to continue.');
                }
            });
            document.getElementById('aimogen-consent-checkbox' + instance).addEventListener('change', function() {
                const startButton = document.getElementById('aimogen-start-chatting-button' + instance);
                startButton.disabled = !this.checked;
            });
            window.onload = function() {
                aimogen_toggleOverlay(instance, chatID);
            };
        }
        jQuery('body').on('click', '#aivisionbut' + instance, function(e) 
        {
            $('#aimogen_vision_input' + instance).click();
        });
        jQuery('body').on('change', '#aimogen_vision_input' + instance, function(e) 
        {
            var vision_input = jQuery('#aimogen_vision_input' + instance);
            if (vision_input[0] !== undefined && vision_input[0].files !== undefined && vision_input[0].files[0] !== undefined && vision_input[0].files && vision_input[0].files[0])
            {
                $('#aivisionbut' + instance).css("background-color", window["aimogen_chat_ajax_object" + instance].bg_color);
            }
            else
            {
                $('#aivisionbut' + instance).css("background-color", "");
            }
        });
    });
});
function aimogen_esc_html(unsafe) 
{
    return unsafe
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
}
function aimogen_parseMarkdown(text) 
{
    text = text.replace(/(<br\s*\/?>\s*){2,}/gi, '<br>');
    // Headers
    text = text.replace(/^###### (.+?)$/gm, '<h6>$1</h6>');
    text = text.replace(/^##### (.+?)$/gm, '<h5>$1</h5>');
    text = text.replace(/^#### (.+?)$/gm, '<h4>$1</h4>');
    text = text.replace(/^### (.+?)$/gm, '<h3>$1</h3>');
    text = text.replace(/^## (.+?)$/gm, '<h2>$1</h2>');
    text = text.replace(/^# (.+?)$/gm, '<h1>$1</h1>');

    // Bold
    text = text.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
    text = text.replace(/__(.+?)__/g, '<strong>$1</strong>');

    // Italic
    text = text.replace(/([^\*])\*([^\*]+?)\*/gs, '$1<em>$2</em>');
    text = text.replace(/([^_])_([^_]+?)_/gs, '$1<em>$2</em>');

    // Strikethrough
    text = text.replace(/~~(.+?)~~/g, '<del>$1</del>');

    // Inline Code
    text = text.replace(/([^`])`([^`]+?)`/g, '$1<code>$2</code>');

    // Code Block
    text = text.replace(/```([\s\S]+?)```/g, '<code>$1</code>');

    // Link
    text = text.replace(/\[(.+?)\]\((.+?)\)/g, '<a href="$2">$1</a>');

    // Images
    text = text.replace(/!\[(.+?)\]\((.+?)\)/g, '<img src="$2" alt="$1">');

    // Horizontal Rule
    text = text.replace(/^-{3,}$/gm, '<hr>');

    // Blockquote
    text = text.replace(/^> (.+?)$/gm, '<blockquote>$1</blockquote>');

    return text;
}
function aimogen_nl2br (str, is_xhtml) {
    if (typeof str === 'undefined' || str === null) {
        return '';
    }
    var breakTag = (is_xhtml || typeof is_xhtml === 'undefined') ? '<br />' : '<br>';
    return (str + '').replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1' + breakTag + '$2');
}
function aimogen_mergeDeep(target, source) 
{
    Object.keys(source).forEach(key => 
    {
        if (source[key] && typeof source[key] === 'object' && key !== 'arguments') 
        {
            if (!target[key]) 
            {
                target[key] = {};
            }
            aimogen_mergeDeep(target[key], source[key]);
        } 
        else 
        {
            if (key === 'arguments') 
            {
                if (!target[key]) 
                {
                    target[key] = '';
                } 
                target[key] += source[key];
            } 
            else 
            {
                target[key] = source[key];
            }
        }
    });
}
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
function aiChatUploadDataomatic(aimogen_chat_ajax_object, uniqid, input_text, remember_string, user_question, function_result) 
{
    var formData = new FormData();
    formData.append('uniqid', uniqid);
    formData.append('input_text', input_text);
    formData.append('remember_string', remember_string);
    formData.append('user_question', user_question);
    if(function_result !== null)
    {
        formData.append('function_result', function_result);
    }
    formData.append('action', 'aimogen_save_chat_data');
    formData.append('nonce', aimogen_chat_ajax_object.persistentnonce);
    return jQuery.ajax({
        url: aimogen_chat_ajax_object.ajax_url,
        async: false, 
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false
    });
};
function aimogenaddConversationStarters(conversationStarters, instance) 
{
    const starterContainer = document.getElementById("aimogen-conversation-starters" + instance);
    if (!starterContainer) {
        console.error("Conversation starters container not found.");
        return;
    }
    conversationStarters = conversationStarters.split(";");
    starterContainer.innerHTML = "";
    starterContainer.style.display = "flex";
    starterContainer.style.justifyContent = "center";
    starterContainer.style.gap = "10px";
    starterContainer.style.marginTop = "10px";
    starterContainer.style.marginBottom = "10px";
    conversationStarters.forEach((starter) => 
    {
        const starterElement = document.createElement("div");
        starterElement.className = "aimogen-conversation-starter";
        starterElement.textContent = starter;
        starterElement.addEventListener("click", () => {
            aimogenaddUserMessage(starter, instance);
        });
        starterContainer.appendChild(starterElement);
    });
    jQuery('body').on('click', '#aichatsubmitbut' + instance, aimogenHideConversationStartersClickHandler(instance));
}
function aimogenaddUserMessage(message, instance) 
{
    var $chatInput = jQuery('#aimogen_chat_input' + instance);
    if ($chatInput.length > 0) 
    {
        $chatInput.val(message);
        jQuery('#aichatsubmitbut' + instance).click();
    }
}
function aimogenLoading(btn)
{
    btn.attr('disabled','disabled');
    if(!btn.find('aimogen-jumping-dots').length){
        btn.append('<span class="aimogen-jumping-dots">&nbsp;<span class="aimogen-dot-1">.</span><span class="aimogen-dot-2">.</span><span class="aimogen-dot-3">.</span></span>');
    }
    btn.find('.aimogen-jumping-dots').css('visibility','unset');
}
function initChatbotAimogen(instance)
{
    String.prototype.aitrim = function() 
    {
        return this.replace(/^\s+|\s+$/g, "");
    };
    var aimogen_chat_ajax_object = window["aimogen_chat_ajax_object" + instance];

    if(aimogen_chat_ajax_object.persistent == 'history')
    {
        document.body.addEventListener("click", function (evt) 
        {
            var logsdrop = document.querySelector('#chat-logs-dropdown' + instance);
            var toggleButton = document.querySelector('#aihistorybut' + instance);
            if (logsdrop && logsdrop.style.display !== "none") 
            {
                if (!logsdrop.contains(evt.target) && !toggleButton.contains(evt.target)) 
                {
                        aimogen_hide_chat_logs(instance);
                }
            }
        });
    }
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
    jQuery(document).on('click', '.aimogen-gg-mute', function() {
        jQuery(this).removeClass('aimogen-gg-mute').addClass('aimogen-gg-unmute');
    });
    jQuery(document).on('click', '.aimogen-gg-unmute', function() {
        jQuery(this).removeClass('aimogen-gg-unmute').addClass('aimogen-gg-mute');
    });
    jQuery(document).on('click', '.aimogen-gg-globalist', function() 
    {
        var chatid = jQuery('.aimogen-gg-globalist').attr('chatid');
        var jq = jQuery('#aimogen-globe-overlay' + chatid);
        jq.toggleClass('aimogen-globe-bar');
        var title = 'Disable Chatbot Internet Access' ;
        if(jq.hasClass('aimogen-globe-bar'))
        {
            title = 'Enable Chatbot Internet Access';
        }
        jQuery('#aimogen-globe-overlay-mother' + chatid).attr('title', title);
    });
    jQuery(document).on('click', '#aichatsubmitbut' + instance, function (event) 
    {
        event.preventDefault();
        openaichatfunct().catch(console.error);
    });
    jQuery('body').on('click', '#aipdfbut' + instance, function(e) 
    {
        jQuery('#aimogen_pdf_input' + instance).click();
    });
    jQuery('body').on('click', '#aifilebut' + instance, function(e) 
    {
        jQuery('#aimogen_file_input' + instance).click();
    });
    var aimogen_generator_working = false;
    var eventGenerator = false;
    jQuery('body').on('click', '#aistopbut' + instance, function(e) 
    {
        var chatbut = jQuery('#aichatsubmitbut' + instance);
        aimogenRmLoading(chatbut, instance);
        aimogen_generator_working = false;
        eventGenerator.close();
        jQuery('#aistopbut' + instance).hide();
    });
    jQuery('body').on('change', '#aimogen_pdf_input' + instance, async function(e) 
    {
        jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">&nbsp;</div>');
        var pdf_input = jQuery('#aimogen_pdf_input' + instance);
        if(pdf_input !== null && pdf_input !== undefined)
        {
            if (pdf_input[0] !== undefined && pdf_input[0].files !== undefined && pdf_input[0].files[0] !== undefined && pdf_input[0].files && pdf_input[0].files[0]) 
            {
                var pdfIcon = document.getElementById('aipdfbut' + instance);
                var originalIcon = pdfIcon.innerHTML;
                pdfIcon.innerHTML = '<div class="aimogen-pdf-loading"></div>';
                jQuery('body').off('click', '#aipdfbut' + instance);
                var emb_namespace = 'pdf_' + Math.ceil(Math.random() * 100000);
                var formData = new FormData();
                formData.append('image', pdf_input[0].files[0]);
                formData.append('pdf_namespace', emb_namespace);
                formData.append('action', 'aimogen_handle_chat_pdf_upload');
                formData.append('nonce', aimogen_chat_ajax_object.persistentnonce);
                await jQuery.ajax({
                    url: aimogen_chat_ajax_object.ajax_url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) 
                    {
                        if(response.status == 'success') 
                        {
                            pdf_input.val(''); 
                            const chatx = document.getElementById('aichatsubmitbut' + instance);
                            chatx.setAttribute('data-pdf', emb_namespace);
                            pdfIcon.innerHTML = '<div class="aimogen-pdf-remove">&times;</div>';
                            pdfIcon.title = "End PDF session";
                            jQuery('body').on('click', '#aipdfbut' + instance, function(e) 
                            {
                                const chatx = document.getElementById('aichatsubmitbut' + instance);
                                chatx.setAttribute('data-pdf', '');
                                jQuery('body').off('click', '#aipdfbut' + instance);
                                pdfIcon.innerHTML = originalIcon;
                                pdfIcon.title = "Upload a PDF file to the chatbot";
                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.pdf_end + '</div>');
                                jQuery('body').on('click', '#aipdfbut' + instance, function(e) 
                                {
                                    jQuery('#aimogen_pdf_input' + instance).click();
                                });
                            });
                            jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.pdf_ok + '</div>');
                        }
                        else 
                        {
                            pdf_input.val(''); 
                            console.log(JSON.stringify(response));
                            jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.pdf_fail + '</div>');
                            pdfIcon.innerHTML = originalIcon;
                            return;
                        }
                    },
                    error: function(error) {
                        pdf_input.val(''); 
                        console.log('Error while calling pdf upload functions: ' + error.responseText);
                        jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.pdf_fail + '</div>');
                        pdfIcon.innerHTML = originalIcon;
                        return;
                    }
                });
            }
        }
    });
    
    jQuery('body').on('change', '#aimogen_file_input' + instance, async function(e) 
    {
        jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">&nbsp;</div>');
        var file_input = jQuery('#aimogen_file_input' + instance);
        if(file_input !== null && file_input !== undefined)
        {
            if (file_input[0] !== undefined && file_input[0].files !== undefined && file_input[0].files[0] !== undefined && file_input[0].files && file_input[0].files[0]) 
            {
                var fileIcon = document.getElementById('aifilebut' + instance);
                var ai_thread_id = jQuery('#aimogen_thread_id' + instance).val();
                var originalIcon = fileIcon.innerHTML;
                fileIcon.innerHTML = '<div class="aimogen-file-loading"></div>';
                jQuery('body').off('click', '#aifilebut' + instance);
                var formData = new FormData();
                formData.append('image', file_input[0].files[0]);
                formData.append('thread_id', ai_thread_id);
                formData.append('action', 'aimogen_handle_chat_file_upload');
                formData.append('nonce', aimogen_chat_ajax_object.persistentnonce);
                await jQuery.ajax({
                    url: aimogen_chat_ajax_object.ajax_url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) 
                    {
                        if(response.status == 'success') 
                        {
                            file_input.val(''); 
                            const chatx = document.getElementById('aichatsubmitbut' + instance);
                            chatx.setAttribute('data-store', response.msg);
                            chatx.setAttribute('data-file', response.fid);
                            fileIcon.innerHTML = '<div class="aimogen-file-remove">&times;</div>';
                            fileIcon.title = "End file session";
                            jQuery('body').on('click', '#aifilebut' + instance, async function(e) 
                            {
                                const chatx = document.getElementById('aichatsubmitbut' + instance);
                                fileIcon.innerHTML = '<div class="aimogen-file-loading"></div>';
                                var delstore = chatx.getAttribute('data-store');
                                var delfile = chatx.getAttribute('data-file');
                                if(delfile != '')
                                {
                                    var formDelData = new FormData();
                                    formDelData.append('id', delfile);
                                    formDelData.append('storeid', delstore);
                                    formDelData.append('action', 'aimogen_delete_assistant_vector_store');
                                    formDelData.append('nonce', aimogen_chat_ajax_object.nonce);
                                    await jQuery.ajax({
                                        url: aimogen_chat_ajax_object.ajax_url,
                                        type: 'POST',
                                        data: formDelData,
                                        contentType: false,
                                        processData: false,
                                        success: function(response) 
                                        {
                                            console.log('File deleted');
                                        },
                                        error: function(error) {
                                            console.log('Failed to delete file ID: ' + delfile + ', error: ' + error.responseText);
                                        }
                                    });
                                }
                                chatx.setAttribute('data-file', '');
                                chatx.setAttribute('data-store', '');
                                jQuery('body').off('click', '#aifilebut' + instance);
                                fileIcon.innerHTML = originalIcon;
                                fileIcon.title = "Upload a file to the chatbot";
                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.file_end + '</div>');
                                jQuery('body').on('click', '#aifilebut' + instance, function(e) 
                                {
                                    jQuery('#aimogen_file_input' + instance).click();
                                });
                            });
                            jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.file_ok + '</div>');
                        }
                        else 
                        {
                            file_input.val(''); 
                            console.log(JSON.stringify(response));
                            jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.file_fail + '</div>');
                            fileIcon.innerHTML = originalIcon;
                            return;
                        }
                    },
                    error: function(error) {
                        file_input.val(''); 
                        console.log('Error while calling file upload functions: ' + error.responseText);
                        jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.file_fail + '</div>');
                        fileIcon.innerHTML = originalIcon;
                        return;
                    }
                });
            }
        }
    });
    function aiisAlphaNumeric(str) {
        var code, i, len;
        for (i = 0, len = str.length; i < len; i++) {
        code = str.charCodeAt(i);
        if (!(code > 47 && code < 58) && // numeric (0-9)
            !(code > 64 && code < 91) && // upper alpha (A-Z)
            !(code > 96 && code < 123)) { // lower alpha (a-z)
            return false;
        }
        }
        return true;
    }
    var input = document.getElementById("aimogen_chat_input" + instance);
    if(input !== undefined && input !== null)
    {
        input.addEventListener("keydown", function (e) {
            if (e.key === "Enter" && !e.shiftKey) {
                e.preventDefault();
                var chatbut = jQuery('#aichatsubmitbut' + instance);
                if (!chatbut.is(':disabled')) {
                    var xstarter = jQuery('#aimogen-conversation-starters' + instance);
                    if(xstarter)
                    {
                        xstarter.hide();
                    }
                    openaichatfunct().catch(console.error);
                    return false;
                }
            }
        });
    }
    function airemovePrefix(mainString, substring) 
    {
        if (mainString.startsWith(substring)) 
        {
        return mainString.slice(substring.length);
        } else 
        {
        return mainString;
        }
    }
    function airemoveAfter(mainString, substring) {
        var index = mainString.indexOf(substring);
        if (index !== -1) {
        return mainString.slice(0, index);
        } else {
        return mainString;
        }
    }
    function AiHtmlDecode(input) {
        var doc = new DOMParser().parseFromString(input, "text/html");
        return doc.documentElement.textContent;
    }
    function ai_trimHtmlToMaxLength(htmlString, maxLength) 
    {
        const parser = new DOMParser();
        const doc = parser.parseFromString(htmlString, 'text/html');
        const divs = doc.querySelectorAll('div');
        for (let i = divs.length - 1; i >= 0; i--) 
        {
            if (doc.body.innerHTML.length <= maxLength) 
            {
                break;
            }
            divs[i].parentNode.removeChild(divs[i]);
        }
        return doc.body.innerHTML;
    }
    function ai_chat_download() 
    {
        if(aimogen_chat_ajax_object.chat_download_format == 'txt')
        {
            var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
            var text = x_input_text.replace(/<div class="ai-wrapper"><div class="ai-bubble ai-other"[^>]*?>([\s\S]*?)<\/div><\/div>/g, aimogen_chat_ajax_object.ai_message_preppend + "$1\n");
            text = text.replace(/<div class="ai-wrapper"><div class="ai-bubble ai-mine"[^>]*?>([\s\S]*?)<\/div><\/div>/g, aimogen_chat_ajax_object.user_message_preppend + "$1\n");
            text = text.replace(/<div class="ai-avatar ai-mine"[^>]*?><\/div>/g, "");
            text = text.replace(/<div class="ai-avatar ai-other(?: aimogen-ainum-\d+)?"[^>]*?><\/div>/g, "");
            text = text.replace(/<div class="ai-speech"[^>]*?>([\s\S]*?)<\/div>/g, '');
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
    function aimogen_strstr(haystack, needle, bool) 
    {
        var pos = 0;
        haystack += "";
        pos = haystack.indexOf(needle); if (pos == -1) {
            return false;
        } else {
            if (bool) {
                return haystack.substr(0, pos);
            } else {
                return haystack.slice(pos);
            }
        }
    }
    function aimogenIsNumeric(n) 
    {
        return !isNaN(parseFloat(n)) && isFinite(n);
    }
    async function openaichatfunct() 
    {
        var chatbut = jQuery('#aichatsubmitbut' + instance);
        aimogenLoading(chatbut);
        var input_textj = jQuery('#aimogen_chat_input' + instance);
        var ai_thread_id = jQuery('#aimogen_thread_id' + instance).val();
        var ai_assistant_id = jQuery('#aimogen_assistant_id' + instance).val();
        if(ai_assistant_id === null)
        {
            ai_assistant_id = '';
        }
        var pdf_data = chatbut.attr('data-pdf');
        if(pdf_data === undefined || pdf_data === null)
        {
            pdf_data = '';
        }
        var file_data = chatbut.attr('data-store');
        if(file_data === undefined || file_data === null)
        {
            file_data = '';
        }
        var input_text = '';
        if(aimogen_chat_ajax_object.text_speech == 'did' && !jQuery('.aimogen-gg-unmute').length)
        {
            const boxes = document.querySelectorAll('.ai_video');
            boxes.forEach(box => {
                box.remove();
            });
        }
        input_text = input_textj.val();
        if(aimogen_chat_ajax_object.no_empty == '1' && input_text == '')
        {
            aimogenRmLoading(chatbut, instance);
            jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.message_required + '</div>');
            return;
        }
        var responded = '';
        var matchedBotID = '';
        var matchedBotName = '';
        var matchedBotPrompt = '';
        var matchedBotModel = '';
        var matchedBotAssistantID = '';
        var matchedBots = [];
        var model = aimogen_chat_ajax_object.model;
        var temp = aimogen_chat_ajax_object.temp;
        var top_p = aimogen_chat_ajax_object.top_p;
        var presence = aimogen_chat_ajax_object.presence;
        var frequency = aimogen_chat_ajax_object.frequency;
        var store_data = aimogen_chat_ajax_object.store_data;
        var instant_response = aimogen_chat_ajax_object.instant_response;
        var user_token_cap_per_day = aimogen_chat_ajax_object.user_token_cap_per_day;
        var user_id = aimogen_chat_ajax_object.user_id;
        var enable_god_mode = aimogen_chat_ajax_object.enable_god_mode;
        var mcp_servers = aimogen_chat_ajax_object.mcp_servers;
        var persistent = aimogen_chat_ajax_object.persistent;
        if (model.startsWith('gpt-5-pro') && instant_response === 'stream') {
            instant_response = 'on';
        }
        
        input_text = aimogenEscapeHtml(input_text);
        if(aimogen_chat_ajax_object.blocked_words != '')
        {
            let blocked_words = aimogen_chat_ajax_object.blocked_words.split(',');
            if (blocked_words.length > 0) {
                blocked_words.forEach(blockedWord => {
                    let regex = new RegExp(`\\b${blockedWord.trim()}\\b`, 'gi');
                    input_text = input_text.replace(regex, match => '*'.repeat(match.length));
                });
            }
        }
        if(aimogen_chat_ajax_object.bots_data)
        {
            var defaultBot = jQuery('#aimogen_default_hidden_' + instance);
            if(defaultBot)
            {
                defaultBot = defaultBot.val();
                if(defaultBot && aimogenIsNumeric(defaultBot))
                {
                    aimogen_chat_ajax_object.bots_data.forEach((relement) => {
                    if(relement.ID == defaultBot)
                    {
                        matchedBotID = relement.ID;
                        matchedBotName = relement.name;
                        matchedBotPrompt = relement.prompt;
                        matchedBotModel = relement.model;
                        matchedBotAssistantID = relement.assistentid;
                        responded = ' aimogen-ainum-' + matchedBotID;
                    }});
                }
            }
            matchedBots = aimogen_chat_ajax_object.bots_data.filter(bot => {
                const nameWithoutSpaces = bot.name.replace(/\s+/g, ''); 
                return input_text.includes(`@${bot.name}`) || input_text.includes(`@${nameWithoutSpaces}`);
            });
            if (matchedBots.length > 0)
            {
                const matchedBot = matchedBots[0];
                matchedBotID = matchedBot.ID;
                matchedBotName = matchedBot.name;
                matchedBotPrompt = matchedBot.prompt;
                matchedBotModel = matchedBot.model;
                matchedBotAssistantID = matchedBot.assistentid;
                responded = ' aimogen-ainum-' + matchedBotID;
            }
        }
        if(matchedBotID !== '')
        {
            ai_assistant_id = matchedBotAssistantID;
        }
        var user_question = input_text;
        input_textj.val('');
        if(aimogen_chat_ajax_object.enable_moderation == '1')
        {
            var isflagged = false;
            await jQuery.ajax({
                type: 'POST',
                url: aimogen_chat_ajax_object.ajax_url,
                data: {
                    action: 'aimogen_moderate_text',
                    text: input_text,
                    nonce: aimogen_chat_ajax_object.moderation_nonce,
                    model: aimogen_chat_ajax_object.moderation_model
                },
                success: function(response) {
                    if(typeof response === 'string' || response instanceof String)
                    {
                        try 
                        {
                            var responset = JSON.parse(response);
                            response = responset;
                        } 
                        catch (error) 
                        {
                            console.error("An error occurred while parsing the JSON: " + error + ' Json: ' + response);
                        }
                    }
                    if(response.status == 'success')
                    {
                        var resp = null;
                        try 
                        {
                            resp = JSON.parse(response.data);
                        } 
                        catch (error) 
                        {
                            console.error("An error occurred while parsing the JSON: " + error + ' Json: ' + resp);
                        }
                        if(resp.results[0].flagged != undefined)
                        {
                            if(resp.results[0].flagged == true)
                            {
                                aimogenRmLoading(chatbut, instance);
                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.flagged_message + '</div>');
                                isflagged = true;
                            }
                        }
                        else
                        {
                            console.log('Invalid response from moderation ' + response);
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
                return;
            }
        }
        var chat_preppend_text = aimogen_chat_ajax_object.chat_preppend_text;
        if(matchedBotID !== '')
        {
            chat_preppend_text = matchedBotPrompt;
        }
        var user_message_preppend = aimogen_chat_ajax_object.user_message_preppend;
        var ai_message_preppend = aimogen_chat_ajax_object.ai_message_preppend;
        if(matchedBotID !== '')
        {
            if(matchedBotName == '')
            {
                ai_message_preppend = '';
            }
            else
            {
                ai_message_preppend = matchedBotName + ':';
            }
        }
        var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
        var remember_string = x_input_text;
        var is_modern_gpt = aimogen_chat_ajax_object.is_modern_gpt;
        if(aimogen_chat_ajax_object.max_messages != '')
        {
            const regex = /(<div class="ai-bubble ai-other"[^>]*?>[\s\S]*?<\/div>)|(<div class="ai-bubble ai-mine"[^>]*?>[\s\S]*?<\/div>)|(<div class="ai-speech"[^>]*?>[\s\S]*?<\/div>)/g;
            let matches = [];
            let match;
            while ((match = regex.exec(remember_string)) !== null) {
                matches.push(match[0]);
            }
            remember_string = matches.slice(0 - parseInt(aimogen_chat_ajax_object.max_messages)).join('');
        }
        if(aimogen_chat_ajax_object.max_message_context != '')
        {
            if(remember_string.length > parseInt(aimogen_chat_ajax_object.max_message_context))
            {
                remember_string = ai_trimHtmlToMaxLength(remember_string, parseInt(aimogen_chat_ajax_object.max_message_context));
            }
        }
        if(is_modern_gpt == '1')
        {
            remember_string = aimogen_parse_html_to_gptobj(remember_string);
            if(chat_preppend_text != '')
            {
                remember_string.unshift({ role: 'system', content: chat_preppend_text });
            }
            remember_string = JSON.stringify(remember_string);
        }
        else
        {
            remember_string = remember_string.replace(/<div class="ai-avatar ai-mine"[^>]*?><\/div>/g, "");
            remember_string = remember_string.replace(/<div class="ai-avatar ai-other(?:\s+aimogen-ainum-\d+)?"[^>]*?><\/div>/g, "");
            remember_string = remember_string.replace(/<div class="ai-speech"[^>]*?>([\s\S]*?)<\/div>/g, '');
            remember_string = remember_string.replace(/<div class="ai-wrapper"><div class="ai-bubble ai-other"[^>]*?>([\s\S]*?)<\/div><\/div>/g, ai_message_preppend + "$1\n");
            remember_string = remember_string.replace(/<div class="ai-wrapper"><div class="ai-bubble ai-mine"[^>]*?>([\s\S]*?)<\/div><\/div>/g, user_message_preppend + "$1\n");
            remember_string = remember_string.replace(/<div class="ai-bubble ai-other"[^>]*?>([\s\S]*?)<\/div>/g, ai_message_preppend + "$1\n");
            remember_string = remember_string.replace(/<div class="ai-bubble ai-mine"[^>]*?>([\s\S]*?)<\/div>/g, user_message_preppend + "$1\n");
            remember_string = remember_string.aitrim();
            remember_string = remember_string.slice(-12000);
            var nlregex = /<br\s*[\/]?>/gi;
            remember_string = remember_string.replace(nlregex, "\n");
            if(chat_preppend_text != '')
            {
                remember_string = chat_preppend_text + '\n' + remember_string;
            }
        }
        const user_lang = navigator.language || navigator.userLanguage;
        remember_string = remember_string.replace(/%%user_language%%/g, user_lang);
        if(ai_assistant_id != '')
        {
            if(persistent != 'off' && persistent != '0' && persistent != '')
            {
                persistent = 'assistant';
            }
        }
        if(model == 'default' || model == '')
        {
            model = jQuery( "#model-chat-selector" + instance + " option:selected" ).text();
        }
        if(matchedBotID !== '')
        {
            model = matchedBotModel;
        }
        if(temp == 'default' || temp == '')
        {
            temp = jQuery('#temperature-chat-input' + instance).val();
        }
        if(top_p == 'default' || top_p == '')
        {
            top_p = jQuery('#top_p-chat-input' + instance).val();
        }
        if(presence == 'default' || presence == '')
        {
            presence = jQuery('#presence-chat-input' + instance).val();
        }
        if(frequency == 'default' || frequency == '')
        {
            frequency = jQuery('#frequency-chat-input' + instance).val();
        }
        var vision_file = '';
        var vision_input = jQuery('#aimogen_vision_input' + instance);
        if(vision_input !== null && vision_input !== undefined)
        {
            if (vision_input[0] !== undefined && vision_input[0].files !== undefined && vision_input[0].files[0] !== undefined && vision_input[0].files && vision_input[0].files[0]) 
            {
                var formData = new FormData();
                formData.append('image', vision_input[0].files[0]);
                formData.append('action', 'aimogen_handle_vision_image_upload');
                formData.append('nonce', aimogen_chat_ajax_object.persistentnonce);
                await jQuery.ajax({
                    url: aimogen_chat_ajax_object.ajax_url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) 
                    {
                        if(response.status == 'success') 
                        {
                            if(response.image_url !== '')
                            {
                                vision_input.val(''); 
                                jQuery('#aivisionbut' + instance).css("background-color", "");
                                vision_file = response.image_url;
                            }
                            else
                            {
                                vision_input.val(''); 
                                jQuery('#aivisionbut' + instance).css("background-color", "");
                                aimogenRmLoading(chatbut, instance);
                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.file_fail + '</div>');
                                return;
                            }
                        }
                        else 
                        {
                            vision_input.val(''); 
                            jQuery('#aivisionbut' + instance).css("background-color", "");
                            aimogenRmLoading(chatbut, instance);
                            console.log(JSON.stringify(response));
                            jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + response.msg + '</div>');
                            return;
                        }
                    },
                    error: function(error) {
                        vision_input.val(''); 
                        jQuery('#aivisionbut' + instance).css("background-color", "");
                        console.log('Error while calling AI functions: ' + error.responseText);
                        aimogenRmLoading(chatbut, instance);
                        jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.file_fail + '</div>');
                        return;
                    }
                });
            }
        }
        if(input_text.aitrim() != '')
        {
            if(aimogen_chat_ajax_object.send_message_sound != '')
            {
                var snd = new Audio(aimogen_chat_ajax_object.send_message_sound);
                snd.play();
            }
            jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">&nbsp;</div>');
            input_text = input_text.replace(/(?:\r\n|\r|\n)/g, '<br>');
            var appendhtml = '<div class="ai-wrapper">';
            if(aimogen_chat_ajax_object.bubble_user_alignment != 'right' && aimogen_chat_ajax_object.avatar_url_user != '' && aimogen_chat_ajax_object.show_user_avatar == 'show')
            {
                appendhtml += '<div class="ai-avatar ai-mine"></div>';
            }
            appendhtml += '<div class="ai-bubble ai-mine">' + input_text;
            if(vision_file != '')
            {
                appendhtml += '<img src="' + vision_file + '" class="aimogen-vision-image">';
            }
            appendhtml += '</div>';
            if(aimogen_chat_ajax_object.bubble_user_alignment == 'right' && aimogen_chat_ajax_object.avatar_url_user != '' && aimogen_chat_ajax_object.show_user_avatar == 'show')
            {
                appendhtml += '<div class="ai-avatar ai-mine"></div>';
            }
            appendhtml += '</div>';
            if (aimogen_chat_ajax_object.markdown_parse == 'on') {
                appendhtml = aimogen_parseMarkdown(appendhtml);
            }
            jQuery('#aimogen_chat_history' + instance).html(x_input_text + appendhtml);
        }
        if(aimogen_chat_ajax_object.response_delay.trim() != '')
        {
            let xms;
            var sleepval = aimogen_chat_ajax_object.response_delay.trim();
            if (typeof sleepval === 'string' && sleepval.includes('-')) 
            {
                const [min, max] = sleepval.split('-').map(Number);
                xms = Math.floor(Math.random() * (max - min + 1)) + min;
            } 
            else 
            {
                xms = Number(sleepval);
            }
            await aimogenSleep(xms);
        }
        var input_text_raw = input_text;
        var lastch = input_text.charAt(input_text.length - 1);
        if(aiisAlphaNumeric(lastch))
        {
            input_text += '.';
        }
        if(user_message_preppend != '')
        {
            var endSpace = /\s$/;
            if (endSpace.test(user_message_preppend)) 
            {
                input_text = user_message_preppend + input_text;
            }
            else
            {
                input_text = user_message_preppend + ' ' + input_text;
            }
        }
        if(is_modern_gpt != '1')
        {
            if(ai_message_preppend != '')
            {
                input_text = input_text + ' \n' + ai_message_preppend;
            }
        }
        if( jQuery('#aimogen_message_input'+ instance).length )
        {
            var hardcoded_chat = jQuery('#aimogen_message_input' + instance).val();
            if(hardcoded_chat !== '')
            {
                const fm = hardcoded_chat.trim().split(/\\r\\n|\\r|\\n/).filter(xline => xline.length > 0);
                if(fm[0] !== undefined && fm[0] !== null)
                {
                    var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
                    var hardresponse = fm[0];
                    fm.shift();
                    if(fm.length == 0 && aimogen_strstr(x_input_text, hardresponse, false) !== false)
                    {
                        hardresponse = false;
                    }
                    while(aimogen_strstr(x_input_text, hardresponse, false) !== false && fm.length > 0)
                    {
                        fm.shift();
                        if(fm.length > 0) 
                        {
                            hardresponse = fm[0];
                        }
                        else
                        {
                            hardresponse = false;
                            break;
                        }
                    }
                    if(fm.length > 0) 
                    {
                        jQuery('#aimogen_message_input' + instance).val(fm.join('\\r\\n'));
                    }
                    else
                    {
                        jQuery('#aimogen_message_input' + instance).val('');
                    }
                    if(hardresponse !== false)
                    {
                        aimogenDisplayBotMessage(hardresponse, instance, aimogen_chat_ajax_object, responded, instant_response, persistent, 1000);
                        return;
                    }
                }
            }
        }
        const userId = aimogenGetOrCreateUserId();
        const { conversationEnded, actionPerformed } = await aimogenProcessUserMessage(userId, input_text_raw, instance, aimogen_chat_ajax_object, responded, instant_response, persistent);
        if (conversationEnded) {
            aimogenRmLoading(chatbut, instance);
            jQuery('#aimogen_chat_input' + instance).prop('disabled', true);
            jQuery('#aichatsubmitbut' + instance).prop('disabled', true);
            if(jQuery('#openai-chat-speech-button' + instance))
            {
                jQuery('#openai-chat-speech-button' + instance).prop('disabled', true);
            }
            jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.conversation_ended + '</div>');
            return;
        }
        var user_state = aimogenGetUserState(userId);
        if(user_state && user_state.prompt)
        {
            if(is_modern_gpt == '1')
            {
                var new_remember_string = '';
                try 
                {
                    new_remember_string = JSON.parse(remember_string);
                }
                catch (errorSpeech){
                    console.log('Exception rememberstring: ' + errorSpeech);
                }
                if(new_remember_string && new_remember_string[0] && new_remember_string[0].content)
                {
                    new_remember_string[0].content = user_state.prompt + ' ' + new_remember_string[0].content;
                    remember_string = JSON.stringify(new_remember_string);
                }
                else
                {
                    if (typeof remember_string === 'string' || remember_string instanceof String)
                    {
                        remember_string = user_state.prompt + ' ' + remember_string;
                    }
                }
            }
            else
            {
                if (typeof remember_string === 'string' || remember_string instanceof String)
                {
                    remember_string = user_state.prompt + ' ' + remember_string;
                }
            }
        }
        if (!actionPerformed) 
        {
            if(instant_response == 'stream')
            {
                if(aimogen_generator_working === true)
                {
                    console.log('AI Chatbot already working!');
                    aimogenRmLoading(chatbut, instance);
                    jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.processing_issue + '</div>');
                    return;
                }
                if(ai_assistant_id != '' && ai_thread_id == '')
                {
                    await jQuery.ajax({
                        type: 'POST',
                        url: aimogen_chat_ajax_object.ajax_url,
                        data: {
                            action: 'aimogen_create_thread',
                            nonce: aimogen_chat_ajax_object.nonce,
                            assistantid: ai_assistant_id,
                            file_data: file_data
                        },
                        success: function(result) 
                        {
                            if(result.status == 'success' && result.data != undefined)
                            {
                                jQuery('#aimogen_thread_id' + instance).val(result.data);
                                ai_thread_id = result.data;
                            }
                            else
                            {
                                console.log('Thread creation failed: ' + JSON.stringify(result));
                            }
                        },
                        error: function(error) {
                            console.log('Failed to create thread: ' + error.responseText);
                        },
                    });
                }
                if(enable_god_mode == '')
                {
                    enable_god_mode = 'off';
                }
                aimogen_generator_working = true;
                var count_line = 0;
                var response_data = '';
                var internet_permission = aimogen_chat_ajax_object.internet_access;
                if(jQuery('#aimogen-globe-overlay' + instance).hasClass('aimogen-globe-bar') && jQuery('#aimogen-globe-overlay' + instance).is(':visible'))
                {
                    internet_permission = 'disabled';
                }
                var eventURL = aimogen_chat_ajax_object.stream_url;
                if(aimogen_chat_ajax_object.bots_data && aimogen_chat_ajax_object.strip_botname == '1')
                {
                    aimogen_chat_ajax_object.bots_data.forEach((relement) => input_text = input_text.replace('@' + relement.name, ''));
                }
                eventURL += '&input_text=' + encodeURIComponent(input_text);
                if(pdf_data != '')
                {
                    eventURL += '&pdf_data=' + encodeURIComponent(pdf_data);
                }
                if(file_data != '')
                {
                    eventURL += '&file_data=' + encodeURIComponent(file_data);
                }
                if(aimogen_chat_ajax_object.user_token_cap_per_day != '')
                {
                    eventURL += '&user_token_cap_per_day=' + encodeURIComponent(aimogen_chat_ajax_object.user_token_cap_per_day);
                }
                if(aimogen_chat_ajax_object.user_id != '')
                {
                    eventURL += '&user_id=' + encodeURIComponent(aimogen_chat_ajax_object.user_id);
                }
                if(aimogen_chat_ajax_object.frequency != '')
                {
                    eventURL += '&frequency=' + encodeURIComponent(aimogen_chat_ajax_object.frequency);
                }
                if(aimogen_chat_ajax_object.store_data != '')
                {
                    eventURL += '&store_data=' + encodeURIComponent(aimogen_chat_ajax_object.store_data);
                }
                if(aimogen_chat_ajax_object.presence != '')
                {
                    eventURL += '&presence=' + encodeURIComponent(aimogen_chat_ajax_object.presence);
                }
                if(aimogen_chat_ajax_object.top_p != '')
                {
                    eventURL += '&top_p=' + encodeURIComponent(aimogen_chat_ajax_object.top_p);
                }
                if(aimogen_chat_ajax_object.temp != '')
                {
                    eventURL += '&temp=' + encodeURIComponent(aimogen_chat_ajax_object.temp);
                }
                if(aimogen_chat_ajax_object.model != '')
                {
                    eventURL += '&model=' + encodeURIComponent(aimogen_chat_ajax_object.model);
                }
                if(ai_assistant_id != '')
                {
                    eventURL += '&assistant_id=' + encodeURIComponent(ai_assistant_id);
                }
                if(ai_thread_id != '')
                {
                    eventURL += '&thread_id=' + encodeURIComponent(ai_thread_id);
                }
                if(user_lang != '')
                {
                    eventURL += '&user_lang=' + encodeURIComponent(user_lang);
                }
                if(remember_string != '')
                {
                    eventURL += '&remember_string=' + encodeURIComponent(remember_string);
                }
                if(is_modern_gpt != '')
                {
                    eventURL += '&is_modern_gpt=' + encodeURIComponent(is_modern_gpt);
                }
                if(internet_permission != '')
                {
                    eventURL += '&internet_access=' + encodeURIComponent(internet_permission);
                }
                if(aimogen_chat_ajax_object.embeddings != '')
                {
                    eventURL += '&embeddings=' + encodeURIComponent(aimogen_chat_ajax_object.embeddings);
                }
                if(aimogen_chat_ajax_object.embeddings_namespace != '')
                {
                    eventURL += '&embeddings_namespace=' + encodeURIComponent(aimogen_chat_ajax_object.embeddings_namespace);
                }
                if(user_question != '')
                {
                    eventURL += '&user_question=' + encodeURIComponent(user_question);
                }
                if(enable_god_mode != '')
                {
                    eventURL += '&enable_god_mode=' + encodeURIComponent(enable_god_mode);
                }
                if(mcp_servers != '')
                {
                    eventURL += '&mcp_servers=' + encodeURIComponent(mcp_servers);
                }
                if(vision_file != '')
                {
                    eventURL += '&vision_file=' + encodeURIComponent(vision_file);
                }
                if(eventURL.length > 2080)
                {
                    console.log('URL too long, using alternative event method');
                    var unid = "id" + Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
                    aiChatUploadDataomatic(aimogen_chat_ajax_object, unid, input_text, remember_string, user_question, null);
                    eventURL = aimogen_chat_ajax_object.stream_url + '&input_text=0&remember_string=0&user_question=0';
                    if(pdf_data != '')
                    {
                        eventURL += '&pdf_data=' + encodeURIComponent(pdf_data);
                    }
                    if(file_data != '')
                    {
                        eventURL += '&file_data=' + encodeURIComponent(file_data);
                    }
                    if(aimogen_chat_ajax_object.user_token_cap_per_day != '')
                    {
                        eventURL += '&user_token_cap_per_day=' + encodeURIComponent(aimogen_chat_ajax_object.user_token_cap_per_day);
                    }
                    if(aimogen_chat_ajax_object.user_id != '')
                    {
                        eventURL += '&user_id=' + encodeURIComponent(aimogen_chat_ajax_object.user_id);
                    }
                    if(aimogen_chat_ajax_object.frequency != '')
                    {
                        eventURL += '&frequency=' + encodeURIComponent(aimogen_chat_ajax_object.frequency);
                    }
                    if(aimogen_chat_ajax_object.store_data != '')
                    {
                        eventURL += '&store_data=' + encodeURIComponent(aimogen_chat_ajax_object.store_data);
                    }
                    if(aimogen_chat_ajax_object.presence != '')
                    {
                        eventURL += '&presence=' + encodeURIComponent(aimogen_chat_ajax_object.presence);
                    }
                    if(aimogen_chat_ajax_object.top_p != '')
                    {
                        eventURL += '&top_p=' + encodeURIComponent(aimogen_chat_ajax_object.top_p);
                    }
                    if(aimogen_chat_ajax_object.temp != '')
                    {
                        eventURL += '&temp=' + encodeURIComponent(aimogen_chat_ajax_object.temp);
                    }
                    if(aimogen_chat_ajax_object.model != '')
                    {
                        eventURL += '&model=' + encodeURIComponent(aimogen_chat_ajax_object.model);
                    }
                    if(ai_assistant_id != '')
                    {
                        eventURL += '&assistant_id=' + encodeURIComponent(ai_assistant_id);
                    } 
                    if(ai_thread_id != '')
                    {
                        eventURL += '&thread_id=' + encodeURIComponent(ai_thread_id);
                    }
                    if(is_modern_gpt != '')
                    {
                        eventURL += '&is_modern_gpt=' + encodeURIComponent(is_modern_gpt);
                    }
                    if(internet_permission != '')
                    {
                        eventURL += '&internet_access=' + encodeURIComponent(internet_permission);
                    }
                    if(aimogen_chat_ajax_object.embeddings != '')
                    {
                        eventURL += '&embeddings=' + encodeURIComponent(aimogen_chat_ajax_object.embeddings);
                    }
                    if(aimogen_chat_ajax_object.embeddings_namespace != '')
                    {
                        eventURL += '&embeddings_namespace=' + encodeURIComponent(aimogen_chat_ajax_object.embeddings_namespace);
                    }
                    if(enable_god_mode != '')
                    {
                        eventURL += '&enable_god_mode=' + encodeURIComponent(enable_god_mode);
                    }
                    if(mcp_servers != '')
                    {
                        eventURL += '&mcp_servers=' + encodeURIComponent(mcp_servers);
                    }
                    eventURL += '&bufferid=' + encodeURIComponent(unid);
                    if(vision_file != '')
                    {
                        eventURL += '&vision_file=' + encodeURIComponent(vision_file);
                    }
                }
                try
                {
                    eventGenerator = new EventSource(eventURL);
                }
                catch(e)
                {
                    console.log('Error in Event creation: ' + e);
                }
                eventGenerator.onopen = function() {
                    jQuery('#aistopbut' + instance).show();
                };
                var initialContent = jQuery('#aimogen_chat_history' + instance).html();
                var error_generated = '';
                var func_call = {
                    init_data: {
                        pdf_data: pdf_data, 
                        file_data: file_data, 
                        user_token_cap_per_day: aimogen_chat_ajax_object.user_token_cap_per_day, 
                        user_id: aimogen_chat_ajax_object.user_id, 
                        store_data: aimogen_chat_ajax_object.store_data, 
                        frequency: aimogen_chat_ajax_object.frequency, 
                        presence: aimogen_chat_ajax_object.presence, 
                        top_p: aimogen_chat_ajax_object.top_p, 
                        temp: aimogen_chat_ajax_object.temp, 
                        model: aimogen_chat_ajax_object.model, 
                        input_text: input_text, 
                        remember_string: remember_string,
                        is_modern_gpt: is_modern_gpt,
                        user_question: user_question
                    },
                };
                function handleContentBlockDeltaResponses(e) 
                {
                    var aimogen_newline_before = false;
                    var aimogen_response_events = 0;
                    var aimogen_limitLines = 1;
                    var currentContent = jQuery('#aimogen_chat_history' + instance).html();
                    var resultData = null;
                    var content_generated = '';
                    var hasFinishReason = false;
                    var error_generated = '';
                    if (e.type === 'response.output_text.delta' || e.type === 'response.completed' || e.type === 'response.failed' || e.type === 'response.incomplete') {
                        try {
                            resultData = JSON.parse(e.data);
                        } catch (err) {
                            console.warn('Failed to parse OpenAI event data: ' + err);
                            aimogenRmLoading(chatbut, instance);
                            aimogen_generator_working = false;
                            eventGenerator.close();
                            jQuery('#aistopbut' + instance).hide();
                            return;
                        }
                
                        if (e.type === 'response.output_text.delta') {
                            content_generated = resultData.delta || '';
                            aimogen_response_events += 1;
                        } else if (e.type === 'response.completed') {
                            hasFinishReason = true;
                            content_generated = ''; 
                        } else if (e.type === 'response.failed') {
                            error_generated = resultData.response.error?.message || 'Unknown error';
                            console.log('OpenAI Response failed: ' + error_generated);
                            jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + error_generated + '</div>');
                            eventGenerator.close();
                            jQuery('#aistopbut' + instance).hide();
                            aimogenRmLoading(chatbut, instance);
                            aimogen_generator_working = false;
                            return;
                        } else if (e.type === 'response.incomplete') {
                            hasFinishReason = true;
                            error_generated = 'Response incomplete: ' + (resultData.response.incomplete_details?.reason || 'unknown reason');
                            console.warn(error_generated);
                        }
                    }
                
                    if (error_generated === '' && content_generated !== '') {
                        if(aimogen_chat_ajax_object.enable_html != true)
                        {
                            content_generated = aimogen_esc_html(content_generated);
                        }
                        response_data += aimogen_nl2br(content_generated);
                        if(aimogen_chat_ajax_object.strip_js == true)
                        {
                            response_data = response_data.replace(/<script[\s\S]*?<\/script>/gi, '');
                            response_data = response_data.replace(/on\w+="[^"]*"/gi, '');
                        }
                        if (aimogen_chat_ajax_object.markdown_parse == 'on') {
                            response_data = aimogen_parseMarkdown(response_data);
                        }
                
                        var appendx = '<div class="ai-wrapper">';
                        if (aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show') {
                            appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                        }
                        appendx += '<div class="ai-bubble ai-other">' + response_data + '</div>';
                        if (aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show') {
                            appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                        }
                        appendx += '</div>';
                
                        if ((content_generated === '\n' || content_generated === ' \n' || content_generated === '.\n' || content_generated === '\n\n' || content_generated === '.\n\n' || content_generated === '"\n') && aimogen_response_events > 0 && currentContent !== '') {
                            if (!aimogen_newline_before) {
                                aimogen_newline_before = true;
                                jQuery('#aimogen_chat_history' + instance).html(currentContent + '<br /><br />');
                            }
                        } else if (content_generated === '\n' && aimogen_response_events === 0 && currentContent === '') {
                        } else {
                            aimogen_newline_before = false;
                            aimogen_response_events += 1;
                            jQuery('#aimogen_chat_history' + instance).html(initialContent + appendx);
                        }
                    }
                    if (hasFinishReason || count_line >= aimogen_limitLines) {
                        count_line += 1;
                        aimogen_response_events = 0;
                        eventGenerator.close();
                        jQuery('#aistopbut' + instance).hide();
                
                        var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
                        if ((persistent != 'off' && persistent != '0' && persistent != '') && user_id != '0' && error_generated == '') {
                            var save_persistent = x_input_text;
                            if (persistent == 'vector') {
                                save_persistent = user_question;
                            }
                            var saving_index = '';
                            var main_index = '';
                            if (persistent == 'history') {
                                saving_index = jQuery('#chat-log-identifier' + instance).val();
                                main_index = jQuery('#chat-main-identifier' + instance).val();
                            }
                            jQuery.ajax({
                                type: 'POST',
                                url: aimogen_chat_ajax_object.ajax_url,
                                data: {
                                    action: 'aimogen_user_meta_save',
                                    nonce: aimogen_chat_ajax_object.persistentnonce,
                                    persistent: persistent,
                                    thread_id: aimogen_chat_ajax_object.thread_id,
                                    x_input_text: save_persistent,
                                    user_id: user_id,
                                    saving_index: saving_index,
                                    main_index: main_index
                                },
                                success: function(result) {
                                    if (result.name && result.msg) {
                                        var logsdrop = jQuery('#chat-logs-dropdown' + instance);
                                        if (logsdrop) {
                                            var newChatLogItem = jQuery('<div class="chat-log-item" id="chat-log-item' + saving_index + '" data-id="' + saving_index + '" onclick="aimogen_trigger_chat_logs(\'' + saving_index + '\', \'' + instance + '\')">' + result.name + '<span onclick="aimogen_remove_chat_logs(event, \'' + saving_index + '\', \'' + instance + '\');" class="aimogen-remove-item">X</span></div>');
                                            var chatLogNew = logsdrop.find('.chat-log-new');
                                            if (chatLogNew.length) {
                                                var nextSibling = chatLogNew.next();
                                                if (nextSibling.length && nextSibling.hasClass('date-group-label')) {
                                                    newChatLogItem.insertAfter(nextSibling);
                                                } else {
                                                    newChatLogItem.insertAfter(chatLogNew);
                                                }
                                            } else {
                                                logsdrop.append(newChatLogItem);
                                            }
                                        }
                                    }
                                },
                                error: function(error) {
                                    console.log('Error while saving persistent user log: ' + error.responseText);
                                },
                            });
                        }
                
                        if (error_generated == '') {
                            jQuery.ajax({
                                type: 'POST',
                                url: aimogen_chat_ajax_object.ajax_url,
                                data: {
                                    action: 'aimogen_record_user_usage',
                                    nonce: aimogen_chat_ajax_object.persistentnonce,
                                    user_id: user_id,
                                    input_text: input_text,
                                    response_text: response_data,
                                    model: model,
                                    temp: temp,
                                    vision_file: vision_file,
                                    user_token_cap_per_day: aimogen_chat_ajax_object.user_token_cap_per_day,
                                    source: 'chat'
                                },
                                success: function() {},
                                error: function(error) {
                                    console.log('Error while saving user data: ' + error.responseText);
                                },
                            });
                        }
                
                        if (error_generated == '') {
                            jQuery('#openai-chat-response' + instance).html('??');
                        }
                
                        var has_speech = false;
                        if (aimogen_chat_ajax_object.receive_message_sound != '') {
                            var snd = new Audio(aimogen_chat_ajax_object.receive_message_sound);
                            snd.play();
                        }
                        if (has_speech === false) {
                            if (error_generated == '') {
                                jQuery('#openai-chat-response' + instance).html('??');
                            }
                            aimogenRmLoading(chatbut, instance);
                            aimogen_generator_working = false;
                        }
                    }
                }
                function handleContentBlockDelta(e) 
                {
                    if(aimogen_chat_ajax_object.model_type == 'claude')
                    {
                        var aimogen_newline_before = false;
                        var aimogen_response_events = 0;
                        var aimogen_limitLines = 1;
                        var currentContent = jQuery('#aimogen_chat_history' + instance).html();
                        var resultData = null;
                        if(e.data == '[DONE]')
                        {
                            var hasFinishReason = true;
                        }
                        else
                        {
                            try 
                            {
                                resultData = JSON.parse(e.data);
                            } 
                            catch (e) 
                            {
                                console.warn(e);
                                aimogenRmLoading(chatbut, instance);
                                aimogen_generator_working = false;
                                eventGenerator.close();
                                jQuery('#aistopbut' + instance).hide();
                                return;
                            }
                            var hasFinishReason = resultData &&
                            (resultData.finish_reason === "stop" ||
                            resultData.finish_reason === "length");
                            if(resultData.stop_reason == 'stop_sequence' || resultData.stop_reason == 'max_tokens')
                            {
                                hasFinishReason = true;
                            }
                        }
                        var content_generated = '';
                        if(hasFinishReason){
                            count_line += 1;
                            aimogen_response_events = 0;
                        }
                        else
                        {
                            if(resultData !== null)
                            {
                                var result = resultData;
                            }
                            else
                            {
                                var result = null;
                                try {
                                    result = JSON.parse(e.data);
                                } 
                                catch (e) 
                                {
                                    console.warn(e);
                                    aimogenRmLoading(chatbut, instance);
                                    aimogen_generator_working = false;
                                    jQuery('#aistopbut' + instance).hide();
                                    eventGenerator.close();
                                    return;
                                };
                            }
                            if(result.error !== undefined){
                                if(result.error !== undefined){
                                    error_generated = result.error[0].message;
                                }
                                else
                                {
                                    error_generated = JSON.stringify(result.error);
                                }
                                if(error_generated === undefined)
                                {
                                    error_generated = result.error.message;
                                }
                                if(error_generated === undefined)
                                {
                                    error_generated = result.error;
                                }
                                console.log('Error while processing request(1a): ' + error_generated);
                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + error_generated + '</div>');
                            }
                            else
                            {
                                if(result.completion !== undefined)
                                {
                                    content_generated = result.completion;
                                }
                                else if(result.delta.text !== undefined)
                                {
                                    content_generated = result.delta.text;
                                }
                                else
                                {
                                    console.log('Unrecognized format: ' + result);
                                    content_generated = '';
                                }
                            }
                            if(aimogen_chat_ajax_object.enable_html != true)
                            {
                                content_generated = aimogen_esc_html(content_generated);
                            }
                            response_data += aimogen_nl2br(content_generated);
                            if(aimogen_chat_ajax_object.strip_js == true)
                            {
                                response_data = response_data.replace(/<script[\s\S]*?<\/script>/gi, '');
                                response_data = response_data.replace(/on\w+="[^"]*"/gi, '');
                            }
                            if(aimogen_chat_ajax_object.markdown_parse == 'on')
                            {
                                response_data = aimogen_parseMarkdown(response_data);
                            }
                            var appendx = '<div class="ai-wrapper">';
                            if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                            {
                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                            }
                            appendx += '<div class="ai-bubble ai-other">' + response_data + '</div>';
                            if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                            {
                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                            }
                            appendx += '</div>';
                            if((content_generated === '\n' || content_generated === ' \n' || content_generated === '.\n' || content_generated === '\n\n' || content_generated === '.\n\n' || content_generated === '"\n') && aimogen_response_events > 0 && currentContent !== ''){
                                if(!aimogen_newline_before) {
                                    aimogen_newline_before = true;
                                    jQuery('#aimogen_chat_history' + instance).html(currentContent + '<br /><br />');
                                }
                            }
                            else if(content_generated === '\n' && aimogen_response_events === 0  && currentContent === ''){
                            }
                            else
                            {
                                aimogen_newline_before = false;
                                aimogen_response_events += 1;
                                jQuery('#aimogen_chat_history' + instance).html(initialContent + appendx);
                            }
                        }
                        if(count_line >= aimogen_limitLines)
                        {
                            eventGenerator.close();
                            jQuery('#aistopbut' + instance).hide();
                            var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
                            if((persistent != 'off' && persistent != '0' && persistent != '') && user_id != '0' && error_generated == '')
                            {
                                var save_persistent = x_input_text;
                                if(persistent == 'vector')
                                {
                                    save_persistent = user_question;
                                }
                                var saving_index = '';
                                var main_index = '';
                                if(persistent == 'history')
                                {
                                    saving_index = jQuery('#chat-log-identifier' + instance).val();
                                    main_index = jQuery('#chat-main-identifier' + instance).val();
                                }
                                jQuery.ajax({
                                    type: 'POST',
                                    url: aimogen_chat_ajax_object.ajax_url,
                                    data: {
                                        action: 'aimogen_user_meta_save',
                                        nonce: aimogen_chat_ajax_object.persistentnonce,
                                        persistent: persistent,
                                        thread_id: aimogen_chat_ajax_object.thread_id,
                                        x_input_text: save_persistent,
                                        user_id: user_id,
                                        saving_index: saving_index,
                                        main_index: main_index
                                    },
                                    success: function(result) {
                                        if(result.name && result.msg)
                                        {
                                            var logsdrop = jQuery('#chat-logs-dropdown' + instance);
                                            if(logsdrop)
                                            {
                                                var newChatLogItem = jQuery('<div class="chat-log-item" id="chat-log-item' + saving_index + '" data-id="' + saving_index + '" onclick="aimogen_trigger_chat_logs(\'' + saving_index + '\', \'' + instance + '\')">' + result.name + '<span onclick="aimogen_remove_chat_logs(event, \'' + saving_index + '\', \'' + instance + '\');" class="aimogen-remove-item">X</span></div>');
                                                var chatLogNew = logsdrop.find('.chat-log-new');
                                                if (chatLogNew.length) 
                                                {
                                                    var nextSibling = chatLogNew.next();
                                                    if (nextSibling.length && nextSibling.hasClass('date-group-label')) 
                                                    {
                                                        newChatLogItem.insertAfter(nextSibling);
                                                    } 
                                                    else 
                                                    {
                                                        newChatLogItem.insertAfter(chatLogNew);
                                                    }
                                                } 
                                                else 
                                                {
                                                    logsdrop.append(newChatLogItem);
                                                }
                                            }
                                        }
                                    },
                                    error: function(error) {
                                        console.log('Error while saving persistent user log: ' + error.responseText);
                                    },
                                });
                            }
                            if(error_generated == '')
                            {
                                jQuery.ajax({
                                    type: 'POST',
                                    url: aimogen_chat_ajax_object.ajax_url,
                                    data: {
                                        action: 'aimogen_record_user_usage',
                                        nonce: aimogen_chat_ajax_object.persistentnonce,
                                        user_id: user_id,
                                        input_text: input_text,
                                        response_text: response_data,
                                        model: model,
                                        temp: temp,
                                        vision_file: vision_file,
                                        user_token_cap_per_day: aimogen_chat_ajax_object.user_token_cap_per_day,
                                        source: 'chat'
                                    },
                                    success: function() 
                                    {
                                    },
                                    error: function(error) {
                                        console.log('Error while saving user data: ' + error.responseText);
                                    },
                                });
                            }
                            if(error_generated == '')
                            {
                                const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                            }
                            var has_speech = false;
                            if(aimogen_chat_ajax_object.receive_message_sound != '')
                            {
                                var snd = new Audio(aimogen_chat_ajax_object.receive_message_sound);
                                snd.play();
                            }
                            if(has_speech === false)
                            {
                                if(error_generated == '')
                                {
                                    const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                                }
                                aimogenRmLoading(chatbut, instance);
                                aimogen_generator_working = false;
                            }
                        }
                    }
                }
                if(ai_assistant_id != '')
                {
                    var run_id = '';
                    var func_calls = 0;
                    var response_data = '';
                    var hasFinishReason = false;
                    var content_generated = '';
                    var th_id = '';
                    eventGenerator.addEventListener('thread.created', threadCreatedEventHandler);
                    eventGenerator.addEventListener('thread.run.created', threadRunCreatedEventHandler);
                    eventGenerator.addEventListener('thread.run.queued', threadRunQueuedEventHandler);
                    eventGenerator.addEventListener('thread.run.in_progress', threadRunInProgressEventHandler);
                    eventGenerator.addEventListener('thread.run.requires_action', threadRunRequiresActionEventHandler);
                    eventGenerator.addEventListener('thread.run.completed', threadRunCompletedEventHandler);
                    eventGenerator.addEventListener('thread.run.failed', threadRunFailedEventHandler);
                    eventGenerator.addEventListener('thread.run.cancelling', threadRunCancellingEventHandler);
                    eventGenerator.addEventListener('thread.run.cancelled', threadRunCancelledEventHandler);
                    eventGenerator.addEventListener('thread.run.expired', threadRunExpiredEventHandler);
                    eventGenerator.addEventListener('thread.run.step.created', threadRunStepCreatedEventHandler);
                    eventGenerator.addEventListener('thread.run.step.in_progress', threadRunStepInProgressEventHandler);
                    eventGenerator.addEventListener('thread.run.step.delta', threadRunStepDeltaEventHandler);
                    eventGenerator.addEventListener('thread.run.step.completed', threadRunStepCompletedEventHandler);
                    eventGenerator.addEventListener('thread.run.step.failed', threadRunStepFailedEventHandler);
                    eventGenerator.addEventListener('thread.run.step.cancelled', threadRunStepCancelledEventHandler);
                    eventGenerator.addEventListener('thread.run.step.expired', threadRunStepExpiredEventHandler);
                    eventGenerator.addEventListener('thread.message.created', threadMessageCreatedEventHandler);
                    eventGenerator.addEventListener('thread.message.in_progress', threadMessageInProgressEventHandler);
                    eventGenerator.addEventListener('thread.message.delta', threadMessageDeltaEventHandler);
                    eventGenerator.addEventListener('thread.message.incomplete', threadMessageIncompleteEventHandler);
                    eventGenerator.addEventListener('thread.message.completed', threadMessageCompletedEventHandler);
                    eventGenerator.addEventListener('error', function(e) {
                        var data = '';
                        try 
                        {
                            data = JSON.parse(e.data);
                        }
                        catch (errorSpeech){
                            console.log('Exception streamerror: ' + errorSpeech);
                        }
                        console.error('Stream Error:', data);
                        hasFinishReason = true;
                        const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                        aimogenRmLoading(chatbut, instance);
                        aimogen_generator_working = false;if (typeof eventGenerator !== 'undefined') 
                        {
                            eventGenerator.close();
                            jQuery('#aistopbut' + instance).hide();
                        }
                    });
                    
                    eventGenerator.addEventListener('done', function(e) {
                        console.log('Stream ended');
                        hasFinishReason = true;
                        const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                        aimogenRmLoading(chatbut, instance);
                        aimogen_generator_working = false;if (typeof eventGenerator !== 'undefined') 
                        {
                            eventGenerator.close();
                            jQuery('#aistopbut' + instance).hide();
                        }
                    });
                    if(aimogen_chat_ajax_object.is_azure == '1')
                    {
                        eventGenerator.onmessage = handleMessageEvent;
                    }
                }
                else
                {
                    eventGenerator.onmessage = handleMessageEvent;
                    eventGenerator.addEventListener('content_block_delta', handleContentBlockDelta);
                    eventGenerator.addEventListener('message_stop', handleMessageStopEvent);
                    eventGenerator.addEventListener('completion', handleCompletionEvent);

                    eventGenerator.addEventListener('response.output_text.delta', handleContentBlockDeltaResponses);
                    eventGenerator.addEventListener('response.completed', handleResponsesMessageStopEvent);
                    eventGenerator.addEventListener('response.failed', handleResponsesMessageFailedEvent);
                    eventGenerator.addEventListener('response.incomplete', function (event) {
                        console.log('Incomplete message');
                    });
                    eventGenerator.addEventListener('error', handleMessageErrorEvent);

                    //eventGenerator.addEventListener('response.created', e => console.log('Response created'));
                    //eventGenerator.addEventListener('response.in_progress', e => console.log('Response in progress'));

                    eventGenerator.addEventListener('response.output_item.added', handleOutputItemAdded);
                    //eventGenerator.addEventListener('response.output_item.done', e => console.log('Output item done'));

                    //eventGenerator.addEventListener('response.content_part.added', e => console.log('Content part added'));
                    //eventGenerator.addEventListener('response.content_part.done', e => console.log('Content part done'));

                    //eventGenerator.addEventListener('response.output_text.done', e => console.log('Output text done'));

                    //eventGenerator.addEventListener('response.output_text.annotation.added', e => console.log('Annotation added'));

                    //eventGenerator.addEventListener('response.refusal.delta', e => console.log('Refusal delta'));

                    //eventGenerator.addEventListener('response.reasoning_summary_part.added', e => console.log('Reasoning summary part added'));
                    //eventGenerator.addEventListener('response.reasoning_summary_part.done', e => console.log('Reasoning summary part done'));

                    //eventGenerator.addEventListener('response.reasoning_summary_text.delta', e => console.log('Reasoning summary delta'));
                    //eventGenerator.addEventListener('response.reasoning_summary_text.done', e => console.log('Reasoning summary done'));
                    eventGenerator.addEventListener('response.refusal.done', handleRefusalDone);

                    eventGenerator.addEventListener('response.function_call_arguments.delta', handleFunctionCallArgumentsDelta);
                    eventGenerator.addEventListener('response.function_call_arguments.done', handleFunctionCallArgumentsDone);

                    eventGenerator.addEventListener('response.file_search_call.in_progress', e => console.log('File search in progress'));
                    eventGenerator.addEventListener('response.file_search_call.searching', e => console.log('File search searching'));
                    eventGenerator.addEventListener('response.file_search_call.completed', e => console.log('File search completed'));

                    eventGenerator.addEventListener('response.web_search_call.in_progress', e => console.log('Web search in progress'));
                    eventGenerator.addEventListener('response.web_search_call.searching', e => console.log('Web search searching'));
                    eventGenerator.addEventListener('response.web_search_call.completed', e => console.log('Web search completed'));

                }
                function handleFunctionCallArgumentsDelta(e) 
                {
                    try 
                    {
                        const deltaString = e.data;
                        if (deltaString) {
                            const parsed = JSON.parse(deltaString);
                            if(parsed.delta)
                            {
                                func_call_var += parsed.delta;
                            }
                        }
                    } catch (err) {
                        console.warn('Unable to parse responses delta chunk:', e.delta, err);
                    }
                }
                function handleOutputItemAdded(e) {
                    try {
                        const data = JSON.parse(e.data);

                        if (data?.item?.type === 'function_call' && data.item.name) {
                            function_call_name = data.item.name;
                            //console.log('Function name detected:', function_call_name);
                        }
                        if (data?.item?.type === 'function_call' && data.item.id) {
                            function_call_id = data.item.id;
                        }
                    } catch (err) {
                        console.warn('Error parsing output_item.added:', err);
                    }
                }
                function handleFunctionCallArgumentsDone(e) {
                    //console.log('Function call fully received:', JSON.stringify(e.data));
                }
                function handleRefusalDone(e) { 
                    console.error('The AI refused to respond:', JSON.stringify(e.data));          
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    jQuery('#aistopbut' + instance).hide();
                    eventGenerator.close();
                }
                
                function handleResponsesMessageFailedEvent(e) 
                {
                    console.log('Responses API failed: ' + JSON.stringify(e));
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                    return;
                }
                function handleResponsesMessageStopEvent(e) 
                {
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                    var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
                    if((persistent != 'off' && persistent != '0' && persistent != '') && aimogen_chat_ajax_object.user_id != '0' && error_generated == '')
                    {
                        var save_persistent = x_input_text;
                        if(persistent == 'vector')
                        {
                            save_persistent = user_question;
                        }
                        var saving_index = '';
                        var main_index = '';
                        if(persistent == 'history')
                        {
                            saving_index = jQuery('#chat-log-identifier' + instance).val();
                            main_index = jQuery('#chat-main-identifier' + instance).val();
                        }
                        jQuery.ajax({
                            type: 'POST',
                            url: aimogen_chat_ajax_object.ajax_url,
                            data: {
                                action: 'aimogen_user_meta_save',
                                nonce: aimogen_chat_ajax_object.persistentnonce,
                                persistent: persistent,
                                thread_id: aimogen_chat_ajax_object.thread_id,
                                x_input_text: save_persistent,
                                user_id: aimogen_chat_ajax_object.user_id,
                                saving_index: saving_index,
                                main_index: main_index
                            },
                            success: function(result) {
                                if(result.name && result.msg)
                                {
                                    var logsdrop = jQuery('#chat-logs-dropdown' + instance);
                                    if(logsdrop)
                                    {
                                        var newChatLogItem = jQuery('<div class="chat-log-item" id="chat-log-item' + saving_index + '" data-id="' + saving_index + '" onclick="aimogen_trigger_chat_logs(\'' + saving_index + '\', \'' + instance + '\')">' + result.name + '<span onclick="aimogen_remove_chat_logs(event, \'' + saving_index + '\', \'' + instance + '\');" class="aimogen-remove-item">X</span></div>');
                                        var chatLogNew = logsdrop.find('.chat-log-new');
                                        if (chatLogNew.length) 
                                        {
                                            var nextSibling = chatLogNew.next();
                                            if (nextSibling.length && nextSibling.hasClass('date-group-label')) 
                                            {
                                                newChatLogItem.insertAfter(nextSibling);
                                            } 
                                            else 
                                            {
                                                newChatLogItem.insertAfter(chatLogNew);
                                            }
                                        } 
                                        else 
                                        {
                                            logsdrop.append(newChatLogItem);
                                        }
                                    }
                                }
                            },
                            error: function(error) {
                                console.log('Error while saving persistent user log: ' + error.responseText);
                            },
                        });
                    }
                    if(error_generated == '')
                    {
                        jQuery.ajax({
                            type: 'POST',
                            url: aimogen_chat_ajax_object.ajax_url,
                            data: {
                                action: 'aimogen_record_user_usage',
                                nonce: aimogen_chat_ajax_object.persistentnonce,
                                user_id: aimogen_chat_ajax_object.user_id,
                                input_text: input_text,
                                response_text: response_data,
                                model: model,
                                temp: temp,
                                vision_file: vision_file,
                                user_token_cap_per_day: aimogen_chat_ajax_object.user_token_cap_per_day,
                                source: 'chat'
                            },
                            success: function() 
                            {
                            },
                            error: function(error) {
                                console.log('Error while saving user data: ' + error.responseText);
                            },
                        });
                    }
                    if(error_generated == '')
                    {
                        const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                    }
                    var has_speech = false;
                    if(aimogen_chat_ajax_object.receive_message_sound != '')
                    {
                        var snd = new Audio(aimogen_chat_ajax_object.receive_message_sound);
                        snd.play();
                    }
                    if(has_speech === false)
                    {
                        if(error_generated == '')
                        {
                            const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                        }
                        aimogenRmLoading(chatbut, instance);
                        aimogen_generator_working = false;
                    }
                    return;
                }
                function handleMessageStopEvent(e) 
                {
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                    return;
                }
                function handleMessageErrorEvent(e) 
                {
                    console.log('Error in Event running: ' + JSON.stringify(e));
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                    return;
                }
                function threadCreatedEventHandler(e) {
                    try 
                    {
                        var data = JSON.parse(e.data);
                    }
                    catch (errorSpeech){
                    }
                    //console.log('Thread created:', data);
                }
                function threadRunCreatedEventHandler(e) {
                    try 
                    {
                        var data = JSON.parse(e.data);
                        run_id = data.id;
                        th_id = data.thread_id;
                    }
                    catch (errorSpeech){
                    }
                    //console.log('Run created:', data);
                }
                function threadRunQueuedEventHandler(e) {
                    //console.log('Run queued:', data);
                }
                function threadRunInProgressEventHandler(e) {
                    //console.log('Run in_progress:', data);
                }
                function threadRunRequiresActionEventHandler(e) {
                    //console.log('Run requires_action:', data);
                }
                function threadRunCompletedEventHandler(e) {
                    //console.log('Run completed:', data);
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                    var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
                    if((persistent != 'off' && persistent != '0' && persistent != '') && user_id != '0' && error_generated == '')
                    {
                        var save_persistent = x_input_text;
                        if(persistent == 'vector')
                        {
                            save_persistent = user_question;
                        }
                        var saving_index = '';
                        var main_index = '';
                        if(persistent == 'history')
                        {
                            saving_index = jQuery('#chat-log-identifier' + instance).val();
                            main_index = jQuery('#chat-main-identifier' + instance).val();
                        }
                        jQuery.ajax({
                            type: 'POST',
                            url: aimogen_chat_ajax_object.ajax_url,
                            data: {
                                action: 'aimogen_user_meta_save',
                                nonce: aimogen_chat_ajax_object.persistentnonce,
                                persistent: persistent,
                                thread_id: aimogen_chat_ajax_object.thread_id,
                                x_input_text: save_persistent,
                                user_id: user_id,
                                saving_index: saving_index,
                                main_index: main_index
                            },
                            success: function(result) {
                                if(result.name && result.msg)
                                {
                                    var logsdrop = jQuery('#chat-logs-dropdown' + instance);
                                    if(logsdrop)
                                    {
                                        var newChatLogItem = jQuery('<div class="chat-log-item" id="chat-log-item' + saving_index + '" data-id="' + saving_index + '" onclick="aimogen_trigger_chat_logs(\'' + saving_index + '\', \'' + instance + '\')">' + result.name + '<span onclick="aimogen_remove_chat_logs(event, \'' + saving_index + '\', \'' + instance + '\');" class="aimogen-remove-item">X</span></div>');
                                        var chatLogNew = logsdrop.find('.chat-log-new');
                                        if (chatLogNew.length) 
                                        {
                                            var nextSibling = chatLogNew.next();
                                            if (nextSibling.length && nextSibling.hasClass('date-group-label')) 
                                            {
                                                newChatLogItem.insertAfter(nextSibling);
                                            } 
                                            else 
                                            {
                                                newChatLogItem.insertAfter(chatLogNew);
                                            }
                                        } 
                                        else 
                                        {
                                            logsdrop.append(newChatLogItem);
                                        }
                                    }
                                }
                            },
                            error: function(error) {
                                console.log('Error while saving persistent user log: ' + error.responseText);
                            },
                        });
                    }
                    if(error_generated == '')
                    {
                        jQuery.ajax({
                            type: 'POST',
                            url: aimogen_chat_ajax_object.ajax_url,
                            data: {
                                action: 'aimogen_record_user_usage',
                                nonce: aimogen_chat_ajax_object.persistentnonce,
                                user_id: user_id,
                                input_text: input_text,
                                response_text: response_data,
                                model: model,
                                temp: temp,
                                vision_file: vision_file,
                                user_token_cap_per_day: aimogen_chat_ajax_object.user_token_cap_per_day,
                                source: 'chat'
                            },
                            success: function() 
                            {
                            },
                            error: function(error) {
                                console.log('Error while saving user data: ' + error.responseText);
                            },
                        });
                    }
                    if(error_generated == '')
                    {
                        const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                    }
                    var has_speech = false;
                    if(aimogen_chat_ajax_object.receive_message_sound != '')
                    {
                        var snd = new Audio(aimogen_chat_ajax_object.receive_message_sound);
                        snd.play();
                    }
                    if(has_speech === false)
                    {
                        if(error_generated == '')
                        {
                            const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                        }
                        aimogenRmLoading(chatbut, instance);
                        aimogen_generator_working = false;
                    }
                }
                function threadRunCancellingEventHandler(e) {
                    //console.log('Run cancelling:', data);
                }
                function threadRunCancelledEventHandler(e) {
                    //console.log('Run cancelled:', data);
                }
                function threadRunExpiredEventHandler(e) {
                    //console.log('Run expired:', data);
                }
                function threadRunStepCreatedEventHandler(e) {
                    //console.log('Run step created:', data);
                }
                function threadRunStepInProgressEventHandler(e) {
                    //console.log('Run step in progress:', data);
                }
                function threadRunStepDeltaEventHandler(e) {
                    try 
                    {
                        var data = JSON.parse(e.data);
                        //console.log('Run step delta:', data);
                        var xarr = {'tool_calls': []};
                        xarr.tool_calls.push(data.delta.step_details.tool_calls[0]);
                        aimogen_mergeDeep(func_call, xarr);
                        func_calls++;
                    } 
                    catch (error) {
                        console.error('Func call Error:', error);
                    }
                }
                function threadRunStepCompletedEventHandler(e) {
                    //console.log('Run step completed:', data);
                }
                function threadRunStepCancelledEventHandler(e) {
                    //console.log('Run step cancelled:', data);
                }
                function threadRunStepExpiredEventHandler(e) {
                    //console.log('Run step expired:', data);
                }
                function threadMessageCreatedEventHandler(e) {
                    //console.log('Run message created:', data);
                }
                function threadMessageInProgressEventHandler(e) {
                    //console.log('Run message in progress:', data);
                }
                function threadMessageDeltaEventHandler(e) {
                    try 
                    {
                        var data = JSON.parse(e.data);
                        if(typeof data.delta.content[0].text.value !== 'undefined')
                        {
                            content_generated = data.delta.content[0].text.value;
                            if(aimogen_chat_ajax_object.enable_html != true)
                            {
                                content_generated = aimogen_esc_html(content_generated);
                            }
                            response_data += aimogen_nl2br(content_generated);
                            if(aimogen_chat_ajax_object.strip_js == true)
                            {
                                response_data = response_data.replace(/<script[\s\S]*?<\/script>/gi, '');
                                response_data = response_data.replace(/on\w+="[^"]*"/gi, '');
                            }
                            if(aimogen_chat_ajax_object.markdown_parse == 'on')
                            {
                                response_data = aimogen_parseMarkdown(response_data);
                            }
                            var appendx = '<div class="ai-wrapper">';
                            if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                            {
                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                            }
                            appendx += '<div class="ai-bubble ai-other">' + response_data + '</div>';
                            if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                            {
                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                            }
                            appendx += '</div>';
                            jQuery('#aimogen_chat_history' + instance).html(initialContent + appendx);
                        }
                        else
                        {
                            console.log('Generated content not found: ' + data);
                        }
                    } 
                    catch (error) {
                        console.error('Delta handler Error:', error);
                    }
                }
                function threadMessageIncompleteEventHandler(e) {
                    //console.log('Run message incomplete:', data);
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                }
                function threadRunFailedEventHandler(e) {
                    //console.log('Run failed:', data);
                    console.warn(e);
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                    return;
                }
                function threadRunStepFailedEventHandler(e) {
                    //console.log('Run step failed:', data);
                    console.warn(e);
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                    return;
                }
                function threadMessageCompletedEventHandler(e) {
                    //console.log('Run message completed:', data);
                }
                function handleCompletionEvent(e) 
                {
                    if(aimogen_chat_ajax_object.model_type == 'claude')
                    {
                        var aimogen_newline_before = false;
                        var aimogen_response_events = 0;
                        var aimogen_limitLines = 1;
                        var currentContent = jQuery('#aimogen_chat_history' + instance).html();
                        var resultData = null;
                        if(e.data == '[DONE]')
                        {
                            var hasFinishReason = true;
                        }
                        else
                        {
                            try 
                            {
                                resultData = JSON.parse(e.data);
                            } 
                            catch (e) 
                            {
                                console.warn(e);
                                aimogenRmLoading(chatbut, instance);
                                aimogen_generator_working = false;
                                eventGenerator.close();
                                jQuery('#aistopbut' + instance).hide();
                                return;
                            }
                            var hasFinishReason = resultData &&
                            (resultData.finish_reason === "stop" ||
                            resultData.finish_reason === "length");
                            if(resultData.stop_reason == 'stop_sequence' || resultData.stop_reason == 'max_tokens')
                            {
                                hasFinishReason = true;
                            }
                        }
                        var content_generated = '';
                        if(hasFinishReason){
                            count_line += 1;
                            aimogen_response_events = 0;
                        }
                        else
                        {
                            if(resultData !== null)
                            {
                                var result = resultData;
                            }
                            else
                            {
                                var result = null;
                                try {
                                    result = JSON.parse(e.data);
                                } 
                                catch (e) 
                                {
                                    console.warn(e);
                                    aimogenRmLoading(chatbut, instance);
                                    aimogen_generator_working = false;
                                    eventGenerator.close();
                                    jQuery('#aistopbut' + instance).hide();
                                    return;
                                };
                            }
                            if(result.error !== undefined){
                                if(result.error !== undefined){
                                    error_generated = result.error[0].message;
                                }
                                else
                                {
                                    error_generated = JSON.stringify(result.error);
                                }
                                if(error_generated === undefined)
                                {
                                    error_generated = result.error.message;
                                }
                                if(error_generated === undefined)
                                {
                                    error_generated = result.error;
                                }
                                console.log('Error while processing request(1b): ' + error_generated);
                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + error_generated + '</div>');
                            }
                            else
                            {
                                if(result.completion !== undefined)
                                {
                                    content_generated = result.completion;
                                }
                                else if(result.content[0].text !== undefined)
                                {
                                    content_generated = result.content[0].text;
                                }
                                else
                                {
                                    content_generated = '';
                                }
                            }
                            if(aimogen_chat_ajax_object.enable_html != true)
                            {
                                content_generated = aimogen_esc_html(content_generated);
                            }
                            response_data += aimogen_nl2br(content_generated);
                            if(aimogen_chat_ajax_object.strip_js == true)
                            {
                                response_data = response_data.replace(/<script[\s\S]*?<\/script>/gi, '');
                                response_data = response_data.replace(/on\w+="[^"]*"/gi, '');
                            }
                            if(aimogen_chat_ajax_object.markdown_parse == 'on')
                            {
                                response_data = aimogen_parseMarkdown(response_data);
                            }
                            var appendx = '<div class="ai-wrapper">';
                            if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                            {
                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                            }
                            appendx += '<div class="ai-bubble ai-other">' + response_data + '</div>';
                            if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                            {
                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                            }
                            appendx += '</div>';
                            if (aimogen_chat_ajax_object.markdown_parse == 'on') {
                                appendx = aimogen_parseMarkdown(appendx);
                            }
                            if((content_generated === '\n' || content_generated === ' \n' || content_generated === '.\n' || content_generated === '\n\n' || content_generated === '.\n\n' || content_generated === '"\n') && aimogen_response_events > 0 && currentContent !== ''){
                                if(!aimogen_newline_before) {
                                    aimogen_newline_before = true;
                                    jQuery('#aimogen_chat_history' + instance).html(currentContent + '<br /><br />');
                                }
                            }
                            else if(content_generated === '\n' && aimogen_response_events === 0  && currentContent === ''){

                            }
                            else{
                                aimogen_newline_before = false;
                                aimogen_response_events += 1;
                                jQuery('#aimogen_chat_history' + instance).html(initialContent + appendx);
                            }
                        }
                        if(count_line >= aimogen_limitLines)
                        {
                            eventGenerator.close();
                            jQuery('#aistopbut' + instance).hide();
                            var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
                            if((persistent != 'off' && persistent != '0' && persistent != '') && user_id != '0' && error_generated == '')
                            {
                                var save_persistent = x_input_text;
                                if(persistent == 'vector')
                                {
                                    save_persistent = user_question;
                                }
                                var saving_index = '';
                                var main_index = '';
                                if(persistent == 'history')
                                {
                                    saving_index = jQuery('#chat-log-identifier' + instance).val();
                                    main_index = jQuery('#chat-main-identifier' + instance).val();
                                }
                                jQuery.ajax({
                                    type: 'POST',
                                    url: aimogen_chat_ajax_object.ajax_url,
                                    data: {
                                        action: 'aimogen_user_meta_save',
                                        nonce: aimogen_chat_ajax_object.persistentnonce,
                                        persistent: persistent,
                                        thread_id: aimogen_chat_ajax_object.thread_id,
                                        x_input_text: save_persistent,
                                        user_id: user_id,
                                        saving_index: saving_index,
                                        main_index: main_index
                                    },
                                    success: function(result) {
                                        if(result.name && result.msg)
                                        {
                                            var logsdrop = jQuery('#chat-logs-dropdown' + instance);
                                            if(logsdrop)
                                            {
                                                var newChatLogItem = jQuery('<div class="chat-log-item" id="chat-log-item' + saving_index + '" data-id="' + saving_index + '" onclick="aimogen_trigger_chat_logs(\'' + saving_index + '\', \'' + instance + '\')">' + result.name + '<span onclick="aimogen_remove_chat_logs(event, \'' + saving_index + '\', \'' + instance + '\');" class="aimogen-remove-item">X</span></div>');
                                                var chatLogNew = logsdrop.find('.chat-log-new');
                                                if (chatLogNew.length) 
                                                {
                                                    var nextSibling = chatLogNew.next();
                                                    if (nextSibling.length && nextSibling.hasClass('date-group-label')) 
                                                    {
                                                        newChatLogItem.insertAfter(nextSibling);
                                                    } 
                                                    else 
                                                    {
                                                        newChatLogItem.insertAfter(chatLogNew);
                                                    }
                                                } 
                                                else 
                                                {
                                                    logsdrop.append(newChatLogItem);
                                                }
                                            }
                                        }
                                    },
                                    error: function(error) {
                                        console.log('Error while saving persistent user log: ' + error.responseText);
                                    },
                                });
                            }
                            if(error_generated == '')
                            {
                                jQuery.ajax({
                                    type: 'POST',
                                    url: aimogen_chat_ajax_object.ajax_url,
                                    data: {
                                        action: 'aimogen_record_user_usage',
                                        nonce: aimogen_chat_ajax_object.persistentnonce,
                                        user_id: user_id,
                                        input_text: input_text,
                                        response_text: response_data,
                                        model: model,
                                        temp: temp,
                                        vision_file: vision_file,
                                        user_token_cap_per_day: aimogen_chat_ajax_object.user_token_cap_per_day,
                                        source: 'chat'
                                    },
                                    success: function() 
                                    {
                                    },
                                    error: function(error) {
                                        console.log('Error while saving user data: ' + error.responseText);
                                    },
                                });
                            }
                            if(error_generated == '')
                            {
                                const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                            }
                            var has_speech = false;
                            if(aimogen_chat_ajax_object.receive_message_sound != '')
                            {
                                var snd = new Audio(aimogen_chat_ajax_object.receive_message_sound);
                                snd.play();
                            }
                            if(has_speech === false)
                            {
                                if(error_generated == '')
                                {
                                    const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                                }
                                aimogenRmLoading(chatbut, instance);
                                aimogen_generator_working = false;
                            }
                        }
                    }
                }
                function handleMessageEvent(e)
                {
                    if(aimogen_chat_ajax_object.model_type != 'claude')
                    {
                        var aimogen_newline_before = false;
                        var aimogen_response_events = 0;
                        var aimogen_limitLines = 1;
                        var currentContent = jQuery('#aimogen_chat_history' + instance).html();
                        var resultData = null;
                        if(e.data == '[DONE]')
                        {
                            var hasFinishReason = true;
                        }
                        else
                        {
                            if(aimogen_chat_ajax_object.model_type != 'google')
                            {
                                try 
                                {
                                    resultData = JSON.parse(e.data);
                                } 
                                catch (e) 
                                {
                                    console.warn(e);
                                    aimogenRmLoading(chatbut, instance);
                                    aimogen_generator_working = false;
                                    eventGenerator.close();
                                    jQuery('#aistopbut' + instance).hide();
                                    return;
                                }
                                var hasFinishReason = resultData.choices &&
                                resultData.choices[0] &&
                                (resultData.choices[0].finish_reason === "stop" ||
                                resultData.choices[0].finish_reason === "length");
                            }
                        }
                        if(aimogen_chat_ajax_object.model_type != 'google')
                        {
                            if(aimogen_chat_ajax_object.model_type != 'ollama')
                            {
                                var content_generated = '';
                                if(hasFinishReason){
                                    count_line += 1;
                                    aimogen_response_events = 0;
                                }
                                else
                                {
                                    var result = null;
                                    try 
                                    {
                                        result = JSON.parse(e.data);
                                    } 
                                    catch (e) 
                                    {
                                        console.warn(e);
                                        aimogenRmLoading(chatbut, instance);
                                        aimogen_generator_working = false;
                                        eventGenerator.close();
                                        jQuery('#aistopbut' + instance).hide();
                                        return;
                                    };
                                    if(result.error !== undefined){
                                        if(result.error !== undefined){
                                            error_generated = result.error[0].message;
                                        }
                                        else
                                        {
                                            error_generated = JSON.stringify(result.error);
                                        }
                                        if(error_generated === undefined)
                                        {
                                            error_generated = result.error.message;
                                        }
                                        if(error_generated === undefined)
                                        {
                                            error_generated = result.error;
                                        }

                                        console.log('Error while processing request(2): ' + error_generated);
                                        jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + error_generated + '</div>');
                                        aimogenRmLoading(chatbut, instance);
                                        aimogen_generator_working = false;
                                        eventGenerator.close();
                                        jQuery('#aistopbut' + instance).hide();
                                        return;
                                    }
                                    else
                                    {
                                        if(aimogen_chat_ajax_object.model_type == 'huggingface')
                                        {
                                            if (result.generated_text)
                                            {
                                                var hasFinishReason = true;
                                                count_line += 1;
                                                aimogen_response_events = 0;
                                            }
                                            else
                                            {
                                                content_generated = result.token.text;
                                            }
                                        }
                                        else
                                        {
                                            if(result.choices && result.choices[0] && result.choices[0])
                                            {
                                                content_generated = result.choices[0].delta !== undefined ? (result.choices[0].delta.content !== undefined ? result.choices[0].delta.content : '') : result.choices[0].text;
                                            }
                                            else
                                            {
                                                content_generated = '';
                                            }
                                        }
                                    }
                                    if(aimogen_chat_ajax_object.enable_html != true)
                                    {
                                        content_generated = aimogen_esc_html(content_generated);
                                    }
                                    response_data += aimogen_nl2br(content_generated);
                                    if(aimogen_chat_ajax_object.strip_js == true)
                                    {
                                        response_data = response_data.replace(/<script[\s\S]*?<\/script>/gi, '');
                                        response_data = response_data.replace(/on\w+="[^"]*"/gi, '');
                                    }
                                    if(aimogen_chat_ajax_object.markdown_parse == 'on')
                                    {
                                        response_data = aimogen_parseMarkdown(response_data);
                                    }
                                    var appendx = '<div class="ai-wrapper">';
                                    if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                    {
                                        appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                    }
                                    appendx += '<div class="ai-bubble ai-other">' + response_data + '</div>';
                                    if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                    {
                                        appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                    }
                                    appendx += '</div>';
                                    if((content_generated === '\n' || content_generated === ' \n' || content_generated === '.\n' || content_generated === '\n\n' || content_generated === '.\n\n' || content_generated === '"\n') && aimogen_response_events > 0 && currentContent !== ''){
                                        if(!aimogen_newline_before) {
                                            aimogen_newline_before = true;
                                            jQuery('#aimogen_chat_history' + instance).html(currentContent + '<br /><br />');
                                        }
                                    }
                                    else if(content_generated === '\n' && aimogen_response_events === 0  && currentContent === ''){
                                        
                                    }
                                    else if(response_data == '')
                                    {
                                        aimogen_newline_before = false;
                                        aimogen_response_events += 1;
                                    }
                                    else{
                                        aimogen_newline_before = false;
                                        aimogen_response_events += 1;
                                        jQuery('#aimogen_chat_history' + instance).html(initialContent + appendx);
                                    }
                                    if(result.choices !== undefined && result.choices[0] !== undefined && result.choices[0].delta !== undefined)
                                    {
                                        aimogen_mergeDeep(func_call, result.choices[0].delta);
                                    }
                                }
                            }
                            else
                            {
                                if(Object.hasOwn(resultData, 'done_reason'))
                                {
                                    hasFinishReason = true;
                                }
                                if(hasFinishReason){
                                    count_line += 1;
                                    aimogen_response_events = 0;
                                }
                                if(e.data == '[ERROR]')
                                {
                                    error_generated = 'Failed to get chat response (error)!';
                                    console.log('Error while processing request: ' + error_generated);
                                    jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + error_generated + '</div>');
                                    count_line += 1;
                                }
                                else
                                {
                                    if(e.data !== '[DONE]')
                                    {
                                        if (resultData && resultData.message && typeof resultData.message.content !== 'undefined')
                                        {
                                            if(aimogen_chat_ajax_object.enable_html != true)
                                            {
                                                var sanitizedCont = aimogen_esc_html(resultData.message.content);
                                            }
                                            else
                                            {
                                                var sanitizedCont = resultData.message.content;
                                            }
                                            response_data += aimogen_nl2br(sanitizedCont);
                                            if(aimogen_chat_ajax_object.strip_js == true)
                                            {
                                                response_data = response_data.replace(/<script[\s\S]*?<\/script>/gi, '');
                                                response_data = response_data.replace(/on\w+="[^"]*"/gi, '');
                                            }
                                            if(aimogen_chat_ajax_object.markdown_parse == 'on')
                                            {
                                                response_data = aimogen_parseMarkdown(response_data);
                                            }
                                            var appendx = '<div class="ai-wrapper">';
                                            if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                            {
                                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                            }
                                            appendx += '<div class="ai-bubble ai-other">' + response_data + '</div>';
                                            if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                            {
                                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                            }
                                            appendx += '</div>';
                                            if (aimogen_chat_ajax_object.markdown_parse == 'on') {
                                                appendx = aimogen_parseMarkdown(appendx);
                                            }
                                            aimogen_response_events += 1;
                                            jQuery('#aimogen_chat_history' + instance).html(initialContent + appendx);
                                        }
                                        else
                                        {
                                            error_generated = 'Failed to get chat response (invalida data)!';
                                            console.log('Streaming error: ' + JSON.stringify(resultData));
                                            if(resultData && resultData.error && resultData.error[0] && typeof resultData.error[0].message !== 'undefined')
                                            {
                                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + resultData.error[0].message + '</div>');
                                            }
                                            else
                                            {
                                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + JSON.stringify(resultData) + '</div>');
                                            }
                                            count_line += 1;
                                        }
                                    }
                                }
                            }
                        }
                        else
                        {
                            if(hasFinishReason){
                                count_line += 1;
                                aimogen_response_events = 0;
                            }
                            if(e.data == '[ERROR]')
                            {
                                error_generated = 'Failed to get chat response!';
                                console.log('Error while processing request: ' + error_generated);
                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + error_generated + '</div>');
                                count_line += 1;
                            }
                            else
                            {
                                {
                                    if(e.data !== '[DONE]')
                                    {
                                        if(aimogen_chat_ajax_object.enable_html != true)
                                        {
                                            var sanitizedData = aimogen_esc_html(e.data);
                                        }
                                        else
                                        {
                                            var sanitizedData = e.data;
                                        }
                                        response_data += aimogen_nl2br(sanitizedData);
                                        if(aimogen_chat_ajax_object.strip_js == true)
                                        {
                                            response_data = response_data.replace(/<script[\s\S]*?<\/script>/gi, '');
                                            response_data = response_data.replace(/on\w+="[^"]*"/gi, '');
                                        }
                                        if(aimogen_chat_ajax_object.markdown_parse == 'on')
                                        {
                                            response_data = aimogen_parseMarkdown(response_data);
                                        }
                                        var appendx = '<div class="ai-wrapper">';
                                        if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                        {
                                            appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                        }
                                        appendx += '<div class="ai-bubble ai-other">' + response_data + '</div>';
                                        if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                        {
                                            appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                        }
                                        appendx += '</div>';
                                        aimogen_response_events += 1;
                                        jQuery('#aimogen_chat_history' + instance).html(initialContent + appendx);
                                    }
                                }
                            }
                        }
                        if(count_line >= aimogen_limitLines)
                        {
                            eventGenerator.close();
                            jQuery('#aistopbut' + instance).hide();
                            var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
                            if((persistent != 'off' && persistent != '0' && persistent != '') && user_id != '0' && error_generated == '')
                            {
                                var save_persistent = x_input_text;
                                if(persistent == 'vector')
                                {
                                    save_persistent = user_question;
                                }
                                var saving_index = '';
                                var main_index = '';
                                if(persistent == 'history')
                                {
                                    saving_index = jQuery('#chat-log-identifier' + instance).val();
                                    main_index = jQuery('#chat-main-identifier' + instance).val();
                                }
                                jQuery.ajax({
                                    type: 'POST',
                                    url: aimogen_chat_ajax_object.ajax_url,
                                    data: {
                                        action: 'aimogen_user_meta_save',
                                        nonce: aimogen_chat_ajax_object.persistentnonce,
                                        persistent: persistent,
                                        thread_id: aimogen_chat_ajax_object.thread_id,
                                        x_input_text: save_persistent,
                                        user_id: user_id,
                                        saving_index: saving_index,
                                        main_index: main_index
                                    },
                                    success: function(result) {
                                        if(result.name && result.msg)
                                        {
                                            var logsdrop = jQuery('#chat-logs-dropdown' + instance);
                                            if(logsdrop)
                                            {
                                                var newChatLogItem = jQuery('<div class="chat-log-item" id="chat-log-item' + saving_index + '" data-id="' + saving_index + '" onclick="aimogen_trigger_chat_logs(\'' + saving_index + '\', \'' + instance + '\')">' + result.name + '<span onclick="aimogen_remove_chat_logs(event, \'' + saving_index + '\', \'' + instance + '\');" class="aimogen-remove-item">X</span></div>');
                                                var chatLogNew = logsdrop.find('.chat-log-new');
                                                if (chatLogNew.length) 
                                                {
                                                    var nextSibling = chatLogNew.next();
                                                    if (nextSibling.length && nextSibling.hasClass('date-group-label')) 
                                                    {
                                                        newChatLogItem.insertAfter(nextSibling);
                                                    } 
                                                    else 
                                                    {
                                                        newChatLogItem.insertAfter(chatLogNew);
                                                    }
                                                } 
                                                else 
                                                {
                                                    logsdrop.append(newChatLogItem);
                                                }
                                            }
                                        }
                                    },
                                    error: function(error) {
                                        console.log('Error while saving persistent user log: ' + error.responseText);
                                    },
                                });
                            }
                            if(error_generated == '')
                            {
                                jQuery.ajax({
                                    type: 'POST',
                                    url: aimogen_chat_ajax_object.ajax_url,
                                    data: {
                                        action: 'aimogen_record_user_usage',
                                        nonce: aimogen_chat_ajax_object.persistentnonce,
                                        user_id: user_id,
                                        input_text: input_text,
                                        response_text: response_data,
                                        model: model,
                                        temp: temp,
                                        vision_file: vision_file,
                                        user_token_cap_per_day: aimogen_chat_ajax_object.user_token_cap_per_day,
                                        source: 'chat'
                                    },
                                    success: function() 
                                    {
                                    },
                                    error: function(error) {
                                        console.log('Error while saving user data: ' + error.responseText);
                                    },
                                });
                            }
                            if(error_generated == '')
                            {
                                const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                            }
                            var has_speech = false;
                            if(aimogen_chat_ajax_object.receive_message_sound != '')
                            {
                                var snd = new Audio(aimogen_chat_ajax_object.receive_message_sound);
                                snd.play();
                            }
                            if(has_speech === false)
                            {
                                if(error_generated == '')
                                {
                                    const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                                }
                                aimogenRmLoading(chatbut, instance);
                                aimogen_generator_working = false;
                            }
                        }
                    }
                    else
                    {
                        var aimogen_newline_before = false;
                        var aimogen_response_events = 0;
                        var aimogen_limitLines = 1;
                        var currentContent = jQuery('#aimogen_chat_history' + instance).html();
                        var resultData = null;
                        if(e.data == '[DONE]')
                        {
                            var hasFinishReason = true;
                        }
                        else
                        {
                            try 
                            {
                                resultData = JSON.parse(e.data);
                            } 
                            catch (e) 
                            {
                                console.warn(e);
                                aimogenRmLoading(chatbut, instance);
                                aimogen_generator_working = false;
                                eventGenerator.close();
                                jQuery('#aistopbut' + instance).hide();
                                return;
                            }
                            var hasFinishReason = resultData &&
                            (resultData.finish_reason === "stop" ||
                            resultData.finish_reason === "length");
                            if(resultData.stop_reason == 'stop_sequence' || resultData.stop_reason == 'max_tokens')
                            {
                                hasFinishReason = true;
                            }
                        }
                        var content_generated = '';
                        if(hasFinishReason){
                            count_line += 1;
                            aimogen_response_events = 0;
                        }
                        else
                        {
                            if(resultData !== null)
                            {
                                var result = resultData;
                            }
                            else
                            {
                                var result = null;
                                try {
                                    result = JSON.parse(e.data);
                                } 
                                catch (e) 
                                {
                                    console.warn(e);
                                    aimogenRmLoading(chatbut, instance);
                                    aimogen_generator_working = false;
                                    jQuery('#aistopbut' + instance).hide();
                                    eventGenerator.close();
                                    return;
                                };
                            }
                            if(result.error !== undefined){
                                if(result.error !== undefined){
                                    error_generated = result.error[0].message;
                                }
                                else
                                {
                                    error_generated = JSON.stringify(result.error);
                                }
                                if(error_generated === undefined)
                                {
                                    error_generated = result.error.message;
                                }
                                if(error_generated === undefined)
                                {
                                    error_generated = result.error;
                                }
                                console.log('Error while processing request(1): ' + error_generated);
                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + error_generated + '</div>');
                            }
                            else
                            {
                                if(result && result.completion && result.completion !== undefined)
                                {
                                    content_generated = result.completion;
                                }
                                else if(result && result.delta && result.delta.text && result.delta.text !== undefined)
                                {
                                    content_generated = result.delta.text;
                                }
                                else if(result && result.choices && result.choices[0] && result.choices[0].finish_reason && result.choices[0].finish_reason === 'stop')
                                {
                                    hasFinishReason = true;
                                    count_line += 1;
                                    aimogen_response_events = 0;
                                }
                                else
                                {
                                    console.log('Unrecognized format: ' + JSON.stringify(result));
                                    content_generated = '';
                                }
                            }
                            if(aimogen_chat_ajax_object.enable_html != true)
                            {
                                content_generated = aimogen_esc_html(content_generated);
                            }
                            response_data += aimogen_nl2br(content_generated);
                            if(aimogen_chat_ajax_object.strip_js == true)
                            {
                                response_data = response_data.replace(/<script[\s\S]*?<\/script>/gi, '');
                                response_data = response_data.replace(/on\w+="[^"]*"/gi, '');
                            }
                            if(aimogen_chat_ajax_object.markdown_parse == 'on')
                            {
                                response_data = aimogen_parseMarkdown(response_data);
                            }
                            var appendx = '<div class="ai-wrapper">';
                            if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                            {
                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                            }
                            appendx += '<div class="ai-bubble ai-other">' + response_data + '</div>';
                            if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                            {
                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                            }
                            appendx += '</div>';
                            if((content_generated === '\n' || content_generated === ' \n' || content_generated === '.\n' || content_generated === '\n\n' || content_generated === '.\n\n' || content_generated === '"\n') && aimogen_response_events > 0 && currentContent !== ''){
                                if(!aimogen_newline_before) {
                                    aimogen_newline_before = true;
                                    jQuery('#aimogen_chat_history' + instance).html(currentContent + '<br /><br />');
                                }
                            }
                            else if(content_generated === '\n' && aimogen_response_events === 0  && currentContent === ''){
                            }
                            else
                            {
                                aimogen_newline_before = false;
                                aimogen_response_events += 1;
                                jQuery('#aimogen_chat_history' + instance).html(initialContent + appendx);
                            }
                        }
                        if(count_line >= aimogen_limitLines)
                        {
                            eventGenerator.close();
                            jQuery('#aistopbut' + instance).hide();
                            var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
                            if((persistent != 'off' && persistent != '0' && persistent != '') && user_id != '0' && error_generated == '')
                            {
                                var save_persistent = x_input_text;
                                if(persistent == 'vector')
                                {
                                    save_persistent = user_question;
                                }
                                var saving_index = '';
                                var main_index = '';
                                if(persistent == 'history')
                                {
                                    saving_index = jQuery('#chat-log-identifier' + instance).val();
                                    main_index = jQuery('#chat-main-identifier' + instance).val();
                                }
                                jQuery.ajax({
                                    type: 'POST',
                                    url: aimogen_chat_ajax_object.ajax_url,
                                    data: {
                                        action: 'aimogen_user_meta_save',
                                        nonce: aimogen_chat_ajax_object.persistentnonce,
                                        persistent: persistent,
                                        thread_id: aimogen_chat_ajax_object.thread_id,
                                        x_input_text: save_persistent,
                                        user_id: user_id,
                                        saving_index: saving_index,
                                        main_index: main_index
                                    },
                                    success: function(result) {
                                        if(result.name && result.msg)
                                        {
                                            var logsdrop = jQuery('#chat-logs-dropdown' + instance);
                                            if(logsdrop)
                                            {
                                                var newChatLogItem = jQuery('<div class="chat-log-item" id="chat-log-item' + saving_index + '" data-id="' + saving_index + '" onclick="aimogen_trigger_chat_logs(\'' + saving_index + '\', \'' + instance + '\')">' + result.name + '<span onclick="aimogen_remove_chat_logs(event, \'' + saving_index + '\', \'' + instance + '\');" class="aimogen-remove-item">X</span></div>');
                                                var chatLogNew = logsdrop.find('.chat-log-new');
                                                if (chatLogNew.length) 
                                                {
                                                    var nextSibling = chatLogNew.next();
                                                    if (nextSibling.length && nextSibling.hasClass('date-group-label')) 
                                                    {
                                                        newChatLogItem.insertAfter(nextSibling);
                                                    } 
                                                    else 
                                                    {
                                                        newChatLogItem.insertAfter(chatLogNew);
                                                    }
                                                } 
                                                else 
                                                {
                                                    logsdrop.append(newChatLogItem);
                                                }
                                            }
                                        }
                                    },
                                    error: function(error) {
                                        console.log('Error while saving persistent user log: ' + error.responseText);
                                    },
                                });
                            }
                            if(error_generated == '')
                            {
                                jQuery.ajax({
                                    type: 'POST',
                                    url: aimogen_chat_ajax_object.ajax_url,
                                    data: {
                                        action: 'aimogen_record_user_usage',
                                        nonce: aimogen_chat_ajax_object.persistentnonce,
                                        user_id: user_id,
                                        input_text: input_text,
                                        response_text: response_data,
                                        model: model,
                                        temp: temp,
                                        vision_file: vision_file,
                                        user_token_cap_per_day: aimogen_chat_ajax_object.user_token_cap_per_day,
                                        source: 'chat'
                                    },
                                    success: function() 
                                    {
                                    },
                                    error: function(error) {
                                        console.log('Error while saving user data: ' + error.responseText);
                                    },
                                });
                            }
                            if(error_generated == '')
                            {
                                const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                            }
                            var has_speech = false;
                            if(aimogen_chat_ajax_object.receive_message_sound != '')
                            {
                                var snd = new Audio(aimogen_chat_ajax_object.receive_message_sound);
                                snd.play();
                            }
                            if(has_speech === false)
                            {
                                if(error_generated == '')
                                {
                                    const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                                }
                                aimogenRmLoading(chatbut, instance);
                                aimogen_generator_working = false;
                            }
                        }
                    }
                };
                eventGenerator.onerror = handleErrorEvent;
                function handleErrorEvent(e) 
                {
                    console.log('Halting execution, EventGenerator error: ' + JSON.stringify(e));
                    jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.processing_issue + '</div>');
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                };
                function handleErrorEvent1(e) 
                {
                    console.log('Halting execution, EventGenerator1 error: ' + JSON.stringify(e));

                    if (eventGenerator.readyState === EventSource.CLOSED) {
                        console.error('EventSource connection was closed.');
                    } else if (eventGenerator.readyState === EventSource.CONNECTING) {
                        console.warn('EventSource is trying to reconnect...');
                    }
                    
                    jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.processing_issue + '</div>');
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                };
                function handleErrorEvent2(e) 
                {
                    console.log('Halting execution, EventGenerator2 error: ' + JSON.stringify(e));
                    jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.processing_issue + '</div>');
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                };
                function handleErrorEvent3(e) 
                {
                    console.log('Halting execution, EventGenerator3 error: ' + JSON.stringify(e));
                    jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.processing_issue + '</div>');
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                };
                function handleErrorEvent4(e) 
                {
                    console.log('Halting execution, EventGenerator4 error: ' + JSON.stringify(e));
                    jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.processing_issue + '</div>');
                    aimogenRmLoading(chatbut, instance);
                    aimogen_generator_working = false;
                    eventGenerator.close();
                    jQuery('#aistopbut' + instance).hide();
                };
            }
            else
            {
                var internet_permission = aimogen_chat_ajax_object.internet_access;
                if(jQuery('#aimogen-globe-overlay' + instance).hasClass('aimogen-globe-bar') && jQuery('#aimogen-globe-overlay' + instance).is(':visible'))
                {
                    internet_permission = 'disabled';
                }
                if(aimogen_chat_ajax_object.bots_data && aimogen_chat_ajax_object.strip_botname == '1')
                {
                    aimogen_chat_ajax_object.bots_data.forEach((relement) => input_text = input_text.replace('@' + relement.name, ''));
                }
                jQuery.ajax({
                    type: 'POST',
                    url: aimogen_chat_ajax_object.ajax_url,
                    data: {
                        action: 'aimogen_chat_submit',
                        input_text: input_text,
                        nonce: aimogen_chat_ajax_object.nonce,
                        model: model,
                        temp: temp,
                        top_p: top_p,
                        presence: presence,
                        frequency: frequency,
                        store_data: store_data,
                        user_token_cap_per_day: user_token_cap_per_day,
                        remember_string: remember_string,
                        is_modern_gpt: is_modern_gpt,
                        user_id: user_id,
                        vision_file: vision_file,
                        user_question: user_question,
                        ai_assistant_id: ai_assistant_id,
                        ai_thread_id: ai_thread_id,
                        pdf_data: pdf_data,
                        file_data: file_data,
                        internet_access: internet_permission,
                        embeddings: aimogen_chat_ajax_object.embeddings,
                        embeddings_namespace: aimogen_chat_ajax_object.embeddings_namespace,
                        enable_god_mode: enable_god_mode,
                        user_lang: user_lang,
                        mcp_servers: aimogen_chat_ajax_object.mcp_servers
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
                            if(response.thread_id !== undefined)
                            {
                                jQuery('#aimogen_thread_id' + instance).val(response.thread_id);
                            }
                            if(response.data == '')
                            {
                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.conversation_end + '</div>');
                            }
                            else
                            {
                                if(response.data == 'AimogenConversationEnded~!@#$%^&*()')
                                {
                                    const inputField = document.getElementById('aimogen_chat_input' + instance);
                                    inputField.disabled = true;
                                    inputField.chatended = true;
                                    const speechButton = document.getElementById('openai-chat-speech-button' + instance);
                                    if (speechButton) {
                                        speechButton.disabled = true;
                                    }
                                    jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.conversation_ended + '</div>');
                                    aimogenRmLoading(chatbut, instance);
                                    return;
                                }
                                if(ai_message_preppend != '')
                                {
                                    response.data = airemovePrefix(response.data.aitrim(), ai_message_preppend);
                                    response.data = response.data.aitrim();
                                }
                                if(user_message_preppend != '')
                                {
                                    response.data = airemoveAfter(response.data.aitrim(), user_message_preppend);
                                    response.data = response.data.aitrim();
                                }
                                response.data = response.data.replace(/\n/g, '<br>');
                                var x_input_text = jQuery('#aimogen_chat_history' + instance).html();
                                if((persistent != 'off' && persistent != '0' && persistent != '') && user_id != '0')
                                {
                                    if(response.thread_id !== undefined)
                                    {
                                        var threadid = response.thread_id;
                                    }
                                    else
                                    {
                                        var threadid = aimogen_chat_ajax_object.thread_id;
                                    }
                                    var save_persistent = x_input_text;
                                    if(persistent == 'vector')
                                    {
                                        save_persistent = user_question;
                                    }
                                    var appendx = '<div class="ai-wrapper">';
                                    if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                    {
                                        appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                    }
                                    appendx += '<div class="ai-bubble ai-other">' + response.data + '</div>';
                                    
                                    if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                    {
                                        appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                    }
                                    var saving_index = '';
                                    var main_index = '';
                                    if(persistent == 'history')
                                    {
                                        saving_index = jQuery('#chat-log-identifier' + instance).val();
                                        main_index = jQuery('#chat-main-identifier' + instance).val();
                                    }
                                    appendx += '</div>';
                                    jQuery.ajax({
                                        type: 'POST',
                                        url: aimogen_chat_ajax_object.ajax_url,
                                        data: {
                                            action: 'aimogen_user_meta_save',
                                            nonce: aimogen_chat_ajax_object.persistentnonce,
                                            persistent: persistent,
                                            thread_id: threadid,
                                            x_input_text: save_persistent + appendx,
                                            user_id: user_id,
                                            saving_index: saving_index,
                                            main_index: main_index
                                        },
                                        success: function(result) 
                                        {
                                            if(result.name && result.msg)
                                            {
                                                var logsdrop = jQuery('#chat-logs-dropdown' + instance);
                                                if(logsdrop)
                                                {
                                                    var newChatLogItem = jQuery('<div class="chat-log-item" id="chat-log-item' + saving_index + '" data-id="' + saving_index + '" onclick="aimogen_trigger_chat_logs(\'' + saving_index + '\', \'' + instance + '\')">' + result.name + '<span onclick="aimogen_remove_chat_logs(event, \'' + saving_index + '\', \'' + instance + '\');" class="aimogen-remove-item">X</span></div>');
                                                    var chatLogNew = logsdrop.find('.chat-log-new');
                                                    if (chatLogNew.length) 
                                                    {
                                                        var nextSibling = chatLogNew.next();
                                                        if (nextSibling.length && nextSibling.hasClass('date-group-label')) 
                                                        {
                                                            newChatLogItem.insertAfter(nextSibling);
                                                        } 
                                                        else 
                                                        {
                                                            newChatLogItem.insertAfter(chatLogNew);
                                                        }
                                                    } 
                                                    else 
                                                    {
                                                        logsdrop.append(newChatLogItem);
                                                    }
                                                }
                                            }
                                        },
                                        error: function(error) {
                                            console.log('Error while saving persistent user log: ' + error.responseText);
                                        },
                                    });
                                }
                                var speech_response_data = response.data.replace(/([\u2700-\u27BF]|[\uE000-\uF8FF]|\uD83C[\uDC00-\uDFFF]|\uD83D[\uDC00-\uDFFF]|[\u2011-\u26FF]|\uD83E[\uDD10-\uDDFF])/g, '');
                                speech_response_data = aimogen_stripHtmlTags(speech_response_data);
                                if(instant_response == 'true' || instant_response == 'on')
                                {
                                    var has_speech = false;
                                    if(aimogen_chat_ajax_object.receive_message_sound != '')
                                    {
                                        var snd = new Audio(aimogen_chat_ajax_object.receive_message_sound);
                                        snd.play();
                                    }
                                    {
                                        var appendx = '<div class="ai-wrapper">';
                                        if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                        {
                                            appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                        }
                                        appendx += '<div class="ai-bubble ai-other">' + response.data + '</div>';
                                        if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                        {
                                            appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                        }
                                        appendx += '</div>';
                                        if (aimogen_chat_ajax_object.markdown_parse == 'on') {
                                            appendx = aimogen_parseMarkdown(appendx);
                                        }
                                        jQuery('#aimogen_chat_history' + instance).html(x_input_text + appendx);
                                        // Clear the response container
                                        const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                                        // Enable the submit button
                                        aimogenRmLoading(chatbut, instance);
                                    }
                                }
                                else
                                {
                                    var speak_now = false;
                                    var has_speech = false;
                                    if(aimogen_chat_ajax_object.receive_message_sound != '')
                                    {
                                        var snd = new Audio(aimogen_chat_ajax_object.receive_message_sound);
                                        snd.play();
                                    }
                                    var i = 0;
                                    function typeWriter() {
                                        if (i < response.data.length) {
                                            // Append the response to the input field
                                            var appendx = '<div class="ai-wrapper">';
                                            if(aimogen_chat_ajax_object.bubble_alignment != 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                            {
                                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                            }
                                            appendx += '<div class="ai-bubble ai-other">' + response.data.substring(0, i + 1) + '</div>';
                                            if(aimogen_chat_ajax_object.bubble_alignment == 'right' && aimogen_chat_ajax_object.avatar_url != '' && aimogen_chat_ajax_object.show_ai_avatar == 'show')
                                            {
                                                appendx += '<div class="ai-avatar ai-other' + responded + '"></div>';
                                            }
                                            appendx += '</div>';
                                            if (aimogen_chat_ajax_object.markdown_parse == 'on') {
                                                appendx = aimogen_parseMarkdown(appendx);
                                            }
                                            jQuery('#aimogen_chat_history' + instance).html(x_input_text + appendx);
                                            i++;
                                            setTimeout(typeWriter, aimogen_chat_ajax_object.typewriter_delay);
                                        } else {
                                            // Clear the response container
                                            const input = jQuery('#aimogen_chat_input' + instance);if (!input.prop('chatended')) {jQuery('#openai-chat-response' + instance).html('&nbsp;');}
                                            // Enable the submit button
                                            aimogenRmLoading(chatbut, instance);
                                            i = 0;
                                        }
                                    }
                                    jQuery('#openai-chat-response' + instance).html('');
                                    if(speak_now === false)
                                    {
                                        typeWriter();
                                    }
                                }
                            }
                        }
                        else
                        {
                            if(typeof response.msg !== 'undefined')
                            {
                                console.log('Error: ' + JSON.stringify(response));
                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + response.msg + '</div>');
                                aimogenRmLoading(chatbut, instance);
                            }
                            else
                            {
                                console.log('Error: ' + response);
                                jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.processing_issue + '</div>');
                                aimogenRmLoading(chatbut, instance);
                            }
                        }
                        if(has_speech === false)
                        {
                            aimogenRmLoading(chatbut, instance);
                        }
                    },
                    error: function(error) 
                    {
                        console.log('Error: ' + error.responseText);
                        // Clear the response container
                        jQuery('#openai-chat-response' + instance).html('<div class="text-primary highlight-text" role="status">' + aimogen_chat_ajax_object.processing_issue + '</div>');
                        // Enable the submit button
                        aimogenRmLoading(chatbut, instance);
                    },
                });
            }
        }
    }
    var recognition;
    var recognizing = false;
    if(aimogen_chat_ajax_object.enable_copy == 'on')
    {
        jQuery(document).on('click', '.ai-bubble', function (event) {
            var finder = jQuery(event.target);
            if(finder !== null)
            {
                var jsf = finder.html();
                var nlregex = /<br\s*[\/]?>/gi;
                jsf = jsf.replace(nlregex, "\n");
                var multiNlRegex = /\n+\s*/g;
                jsf = jsf.replace(multiNlRegex, "\n");
                if(navigator.clipboard !== undefined)
                {
                    navigator.clipboard.writeText(jsf);
                }
            }
            var popup = jQuery("<div class='popup'>" + aimogen_chat_ajax_object.text_copied + "</div>");
            popup.appendTo("body");
            popup.css({
                "position": "absolute",
                "top": event.pageY + 10,
                "left": event.pageX + 10
            });
            jQuery(document).mousemove(function(event) {
                popup.css({
                    "position": "absolute",
                    "top": event.pageY + 10,
                    "left": event.pageX + 10
                });
            });
            setTimeout(function() {
                popup.remove();
            }, 3000);
        });
    }
    if(aimogen_chat_ajax_object.scroll_bot == 'on')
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
    if(jQuery('#aimogen_chat_templates' + instance).length)
    {
        jQuery('#aimogen_chat_templates' + instance).on('change', function()
        {
            jQuery('#aimogen_chat_input' + instance).val(jQuery( "#aimogen_chat_templates" + instance ).val());
        });
    }
    // Check if the browser supports the Web Speech API
    if ('webkitSpeechRecognition' in window) {
        recognition = new webkitSpeechRecognition();
        recognition.onerror = function(event) 
        { 
            console.log('Failed to start speech recognition: ' + JSON.stringify(event));
            recognizing = false;
            if(aimogen_chat_ajax_object.voice_color !== undefined && aimogen_chat_ajax_object.voice_color != '' && aimogen_chat_ajax_object.voice_color != null && aimogen_chat_ajax_object.voice_color_activated !== undefined && aimogen_chat_ajax_object.voice_color_activated != '' && aimogen_chat_ajax_object.voice_color_activated != null)
            {
                document.querySelector( '#openai-chat-speech-button' + instance ).style.setProperty( 'background-color', aimogen_chat_ajax_object.voice_color, 'important' );
            }
         }

        recognition.onend = function() 
        {
            recognizing = false;
            if(aimogen_chat_ajax_object.voice_color !== undefined && aimogen_chat_ajax_object.voice_color != '' && aimogen_chat_ajax_object.voice_color != null && aimogen_chat_ajax_object.voice_color_activated !== undefined && aimogen_chat_ajax_object.voice_color_activated != '' && aimogen_chat_ajax_object.voice_color_activated != null)
            {
                document.querySelector( '#openai-chat-speech-button' + instance ).style.setProperty( 'background-color', aimogen_chat_ajax_object.voice_color, 'important' );
            }
        }
        recognition.continuous = true;
        recognition.interimResults = true;

        // Start the speech recognition when the button is clicked
        jQuery('#openai-chat-speech-button' + instance).on('click', function() 
        {
            if (recognizing) 
            {
                try{
                    recognition.stop();
                }
                catch(e)
                {
                    console.log('Speech recognition stop error: ' + e);
                }
                recognizing = false;
                if(aimogen_chat_ajax_object.voice_color !== undefined && aimogen_chat_ajax_object.voice_color != '' && aimogen_chat_ajax_object.voice_color != null && aimogen_chat_ajax_object.voice_color_activated !== undefined && aimogen_chat_ajax_object.voice_color_activated != '' && aimogen_chat_ajax_object.voice_color_activated != null)
                {
                    this.style.setProperty( 'background-color', aimogen_chat_ajax_object.voice_color, 'important' );
                }
            } 
            else 
            {
                try{
                    recognition.start();
                }
                catch(e)
                {
                    console.log('Speech recognition start error: ' + e);
                }
                recognizing = true;
                if(aimogen_chat_ajax_object.voice_color !== undefined && aimogen_chat_ajax_object.voice_color != '' && aimogen_chat_ajax_object.voice_color != null && aimogen_chat_ajax_object.voice_color_activated !== undefined && aimogen_chat_ajax_object.voice_color_activated != '' && aimogen_chat_ajax_object.voice_color_activated != null)
                {
                    this.style.setProperty( 'background-color', aimogen_chat_ajax_object.voice_color_activated, 'important' );
                }
            }
        });

        // Handle the speech recognition results
        recognition.onresult = function(event) {
            for (var i = event.resultIndex; i < event.results.length; ++i) {
                if (event.results[i].isFinal) {
                    jQuery('#aimogen_chat_input' + instance).val(jQuery('#aimogen_chat_input' + instance).val() + " " + event.results[i][0].transcript);
                    if(aimogen_chat_ajax_object.auto_submit_voice == 'on')
                    {
                        jQuery('#aichatsubmitbut' + instance).click();
                    }
                }
            }
            
        };
    }
    else
    {
        console.log('Web speech API is not supported by your browser!');
        jQuery('#openai-chat-speech-button' + instance).on('click', function() {
            alert('Speech recognition is not supported by your browser. Please type your input manually.');
        });
    }
}