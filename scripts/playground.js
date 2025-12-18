"use strict";
jQuery(document).ready(function(){
    (function($) {
        function aiGetStringAfterHash() {
            var hash = window.location.hash;
            if (hash.length > 0) {
              return hash.substring(1);
            }
            return '';
        }
        var syncdone1 = sessionStorage.getItem("syncdone1");
        var syncdone2 = sessionStorage.getItem("syncdone2");
        var syncdone3 = sessionStorage.getItem("syncdone3");
        var tabs = $('.nav-tab-wrapper a');
        var tab1 = '';
        var aiGetStringAfterHash = aiGetStringAfterHash();
        if(aiGetStringAfterHash != '')
        {
            var pattern = /^tab-\d+$/;
            if(pattern.test(aiGetStringAfterHash) === true)
            {
                tab1 = aiGetStringAfterHash;
            }
        }
        if(tab1 == '')
        {
            tab1 = 'tab-1';
            var activeTab = localStorage.getItem('active-tab') || tab1;
            if( $('#'+activeTab).length === 0 ) {
                activeTab = 'tab-1';
                localStorage.setItem('active-tab', activeTab);
            }
        }
        else
        {
            var activeTab = tab1;
        }
        $('.tab-content').hide();
        $('#' + activeTab).show();
        if( $('#' + activeTab).length ) 
        {
            $('#' + activeTab).show();
        }
        else
        {
            activeTab = 'tab-1';
            $('#' + activeTab).show();
        }
        if(window.location.search !== undefined && window.location.search.includes('page=aimogen_admin_settings'))
        {
            if(activeTab == 'tab-15')
            {
                jQuery('#btnSubmit').hide();
            }
            else
            {
                jQuery('#btnSubmit').show();
            }
        }
        if(window.location.search !== undefined && window.location.search.includes('page=aimogen_realtime_chatbot_panel'))
        {
            if(activeTab == 'tab-t' || activeTab == 'tab-0')
            {
                jQuery('#btnSubmit').hide();
            }
            else
            {
                jQuery('#btnSubmit').show();
            }
        }
        if(window.location.search !== undefined && window.location.search.includes('page=aimogen_chatbot_panel'))
        {
            if(activeTab == 'tab-16' || activeTab == 'tab-7')
            {
                jQuery('#btnSubmit').hide();
            }
            else
            {
                jQuery('#btnSubmit').show();
            }
        }
        $('.nav-tab[href="#' + activeTab + '"]').addClass('aimogen-nav-tab-active');
        $('.aimogen-nav-tab[href="#' + activeTab + '"]').addClass('aimogen-nav-tab-active');
        tabs.on('click', function(e) {
            e.preventDefault();
            var link = $(this).attr('datahref');
            if(link !== undefined && link !== null && link !== '')
            {
                window.location.href = link;
                return;
            }
            var tab = $(this).attr('href').substr(1);
            localStorage.setItem('active-tab', tab);
            $('.tab-content').hide();
            if(window.location.search !== undefined && window.location.search.includes('page=aimogen_admin_settings'))
            {
                if(tab == 'tab-15')
                {
                    jQuery('#btnSubmit').hide();
                }
                else
                {
                    jQuery('#btnSubmit').show();
                }
            }
            if(window.location.search !== undefined && window.location.search.includes('page=aimogen_chatbot_panel'))
            {
                if(tab == 'tab-16' || tab == 'tab-7')
                {
                    jQuery('#btnSubmit').hide();
                }
                else
                {
                    jQuery('#btnSubmit').show();
                }
            }
            if(window.location.search !== undefined && window.location.search.includes('page=aimogen_realtime_chatbot_panel'))
            {
                if(tab == 'tab-t' || tab == 'tab-0')
                {
                    jQuery('#btnSubmit').hide();
                }
                else
                {
                    jQuery('#btnSubmit').show();
                }
            }
            $('#' + tab).show();
            tabs.removeClass('aimogen-nav-tab-active');
            $(this).addClass('aimogen-nav-tab-active');
            if($("#aimogen_sync_files").is(":visible"))
            {
                if(syncdone1 === false || syncdone1 === null)
                {
                    sessionStorage.setItem("syncdone1", true);
                    $('.aimogen_sync_files').click();
                }
            }
            if($("#aimogen_sync_batches").is(":visible"))
            {
                if(syncdone3 === false || syncdone3 === null)
                {
                    sessionStorage.setItem("syncdone3", true);
                    $('.aimogen_sync_batches').click();
                }
            }
            if($("#aimogen_sync_finetunes").is(":visible"))
            {
                if(syncdone2 === false || syncdone2 === null)
                {
                    sessionStorage.setItem("syncdone2", true);
                    $('.aimogen_sync_finetunes').click();
                }
            }
        });
        var hashFragment = window.location.hash;
        if(hashFragment !== '')
        {
            var xlink = jQuery('a[href="' + hashFragment + '"]');
            if (xlink.length) 
            {
                xlink.addClass('aimogen-nav-tab-active');
            }
        }
    })(jQuery);
});