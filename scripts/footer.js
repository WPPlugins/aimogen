"use strict";
jQuery(document).ready(function(){
    jQuery('span.wpaimogen-delete').on('click', function(){
        var confirm_delete = confirm('Delete This Rule?');
        if (confirm_delete) {
            jQuery(this).parent().parent().remove();
            jQuery('#myForm').submit();						
        }
    });
});
var unsaved = false;
jQuery(document).ready(function () {
    jQuery(":input").on('change', function(){
        if(this !== undefined)
        {
            var classes = this.className;
            var classes = this.className.split(' ');
            var found = jQuery.inArray('actions', classes) > -1;
            if(this.id != 'select-shortcode' && this.id != 'PreventChromeAutocomplete' && this.id != 'editor_select_template' && this.className != 'sc_chat_form_field_prompt_text' && this.id != 'actions' && this.className != 'codemainfzr' && !found)
            {
                unsaved = true;
            }
        }
    });
    function unloadPage(){ 
        if(unsaved){
            return "You have unsaved changes on this page. Do you want to leave this page and discard your changes or stay on this page?";
        }
    }
    window.onbeforeunload = unloadPage;
});

function myAIGetDateTime() {
    var now     = new Date(); 
    var year    = now.getFullYear();
    var month   = now.getMonth()+1; 
    var day     = now.getDate();
    var hour    = now.getHours();
    var minute  = now.getMinutes();
    var second  = now.getSeconds(); 
    if(month.toString().length == 1) {
         month = '0'+month;
    }
    if(day.toString().length == 1) {
         day = '0'+day;
    }   
    if(hour.toString().length == 1) {
         hour = '0'+hour;
    }
    if(minute.toString().length == 1) {
         minute = '0'+minute;
    }
    if(second.toString().length == 1) {
         second = '0'+second;
    }   
    var dateTime = year+'-'+month+'-'+day+' '+hour+':'+minute+':'+second;   
     return dateTime;
}

function go_change_cats(sel, which)
{
    var postType = sel && sel.value ? sel.value : 'post';
    var $select  = jQuery('#default_category' + which);
    $select.prop('disabled', true);
    var prevSelected = $select.val() || [];
    jQuery.post(
        aimogen_mycustomsettings.ajaxurl,
        {
            action: 'aimogen_get_terms',
            nonce: aimogen_mycustomsettings.nonce,
            post_type: postType
        }
    ).done(function(resp) {
        $select.empty();
        $select.append(
            jQuery('<option/>', {
                value: 'aimogen_no_category_12345678',
                text: 'Do Not Add a Category',
                selected: prevSelected.length === 0 || prevSelected.includes('aimogen_no_category_12345678')
            })
        );
        if (resp && resp.success && Array.isArray(resp.data)) {
            resp.data.forEach(function(t) {
                $select.append(
                    jQuery('<option/>', {
                        value: String(t.id),
                        text: t.name + ' - ID ' + t.id,
                        selected: prevSelected.includes(String(t.id))
                    })
                );
            });
        }
    }).always(function() {
        $select.prop('disabled', false);
        $select.trigger('change');
    });
}
function assistantSelected(ruleid)
{
    var selected = jQuery('#assistant_id' + ruleid).val();
    if(selected == '' || selected == null)
    {
        jQuery('.hideAssistant' + ruleid).find('option').removeAttr('disabled');
    }
    else
    {
        var selectElement = jQuery('.hideAssistant' + ruleid);
        var selectedValue = selectElement.val();
        jQuery('.hideAssistant' + ruleid).find('option').attr('disabled', 'disabled');
        selectElement.find('option[value="' + selectedValue + '"]').removeAttr('disabled');
    }
}
jQuery(document).ready(function() {
    
    jQuery('.aimogen_image_button').on('click', function(){
        tb_show('',"media-upload.php?type=image&TB_iframe=true");
        window.send_to_editor = function(html) {
            var url = jQuery(html).attr('src');
            jQuery('#cr_input_box').val(url);
            tb_remove();
        };
    });
});
function thisonChangeHandler(cb) {
if(cb.checked == true)
{
    jQuery("input.activateDeactivateClass:checkbox").each( function () {
        jQuery(this).prop('checked', true);
    });
}
else
{
    jQuery("input.activateDeactivateClass:checkbox").each( function () {
        jQuery(this).prop('checked', false);
    });
}
}
var codemodalfzr = document.getElementById('mymodalfzr');
var btn = document.getElementById("mybtnfzr");
var span = document.getElementById("aimogen_close");
var ok = document.getElementById("aimogen_ok");
if(btn != null)
{
    btn.onclick = function() {
        codemodalfzr.style.display = "block";
    }
}
if(span != null)
{
    span.onclick = function() {
        codemodalfzr.style.display = "none";
    }
}
if(ok != null)
{
    ok.onclick = function() {
        codemodalfzr.style.display = "none";
    }
}
var codemodalauto = document.getElementById('mymodalauto');
var btn = document.getElementById("mybtnauto");
var span = document.getElementById("aimogen_auto_close");
var ok = document.getElementById("aimogen_auto_ok");
if(btn != null)
{
    btn.onclick = function() {
        codemodalauto.style.display = "block";
    }
}
if(span != null)
{
    span.onclick = function() {
        codemodalauto.style.display = "none";
    }
}
if(ok != null)
{
    ok.onclick = function() {
        codemodalauto.style.display = "none";
    }
}
window.onclick = function(event) {
    if (codemodalauto != null && event.target == codemodalauto) {
        codemodalauto.style.display = "none";
    }
    else if (event.target == codemodalfzr) {
        codemodalfzr.style.display = "none";
    }
}
function createAdmin(i) {
    var modals = [];
    var btns = [];
    var spans = [];
    var oks = [];
    var btns = [];
    modals = document.getElementById("mymodalfzr" + i);
    btns = document.getElementById("mybtnfzr" + i);
    spans = document.getElementById("aimogen_close" + i);
    oks = document.getElementById("aimogen_ok" + i);
    btns.onclick = function(e) {
        modals.style.display = "block";
    }
    spans.onclick = function(e) {
        modals.style.display = "none";
    }
    oks.onclick = function(e) {
        modals.style.display = "none";
    }
    modals.addEventListener("click", function(e) {
        if (e.target !== this)
            return;
        modals.style.display = "none";
    }, false);
}