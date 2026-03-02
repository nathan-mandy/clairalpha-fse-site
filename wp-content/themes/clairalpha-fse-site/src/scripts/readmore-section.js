jQuery(document).ready(function () {
    jQuery('.is-style-readmore-button').nextAll('p').toggle();

    jQuery('.is-style-readmore-button').on('click', function () {
        jQuery(this).nextAll('p').toggle();
        jQuery(this).hide();
        if (jQuery(this).siblings('.is-style-readless-button').length === 0) {
            jQuery(this).nextAll('p:last-child').after('<p class="is-style-readless-button">Read Less</p>');
        } else {
            jQuery(this).siblings('.is-style-readless-button').remove();
            jQuery(this).hide();
        }
    });

    jQuery(document).on('click', '.is-style-readless-button', function () {
        jQuery(this).siblings('.is-style-readmore-button').nextAll('p').hide();
        jQuery(this).remove();
        jQuery('.is-style-readmore-button').show();
    });

});