"use strict";
function assistantSelected(checkID, disableClass)
{
    if(jQuery('#' + checkID).val() == '')
    {
        jQuery('.' + disableClass).find('option').removeAttr('disabled');
    }
    else
    {
        jQuery('.' + disableClass).find('option').attr('disabled', 'disabled');
    }
}
function visionSelectedAI()
{
    var selected = jQuery('#edit_model').val();
    var found = false;
    aimogen_object.modelsvision.forEach((model) => {
        let selectedParts = selected.split(':');
        selected = selectedParts[0];
        if(model == selected)
        {
            found = true;
        }
    });
    if(found == true)
    {
        jQuery(".hideVision").show();
    }
    else
    {
        jQuery(".hideVision").hide();
    }
}
function taxSeoChanged()
{
    if(jQuery('#tax_seo_auto').val() == 'write')
    {            
        jQuery(".TaxSEO").show();
    }
    else
    {
        jQuery(".TaxSEO").hide();
    }
}
function visionTitleSelectedAI()
{
    var selected = jQuery('#title_model').val();
    var found = false;
    aimogen_object.modelsvision.forEach((model) => {
        let selectedParts = selected.split(':');
        selected = selectedParts[0];
        if(model == selected)
        {
            found = true;
        }
    });
    if(found == true)
    {
        jQuery(".hideTitleVision").show();
    }
    else
    {
        jQuery(".hideTitleVision").hide();
    }
}
jQuery(document).ready(function()
{
    visionSelectedAI();
    visionTitleSelectedAI();
    taxSeoChanged();
});
jQuery(document).ready(function ($) {
    $('#myForm').find('input, select, textarea').on('invalid', function (event) {
        event.preventDefault();
        let $field = $(this);
        let fieldName = $('label[for="' + this.id + '"]').text() || this.name || 'Unnamed field';
        let errorMessage = '';
        if (this.validity.valueMissing) {
            errorMessage = `${fieldName} is required.`;
        } else if (this.validity.typeMismatch) {
            errorMessage = `${fieldName} has an incorrect format.`;
        } else if (this.validity.rangeOverflow) {
            errorMessage = `${fieldName} exceeds the max value (${this.max}).`;
        } else if (this.validity.rangeUnderflow) {
            errorMessage = `${fieldName} is below the min value (${this.min}).`;
        } else if (this.validity.patternMismatch) {
            errorMessage = `${fieldName} does not match the required pattern.`;
        } else if (this.validity.stepMismatch) {
            errorMessage = `${fieldName} has an invalid step value.`;
        } else {
            errorMessage = `${fieldName} has an invalid value.`;
        }
        let $hiddenParent = $field.closest('.hidden, [style*="display: none"], [style*="visibility: hidden"]');
        if ($hiddenParent.length) {
            $hiddenParent.show();
            $field.show().addClass('aimogen-highlight-error');
        }
        alert(errorMessage); 
        $field.focus();
    });
    $('#myForm').on('submit', function (event) {
        let invalidFields = $(this).find(':invalid');
        if (invalidFields.length > 0) {
            event.preventDefault();
        }
    });
});
