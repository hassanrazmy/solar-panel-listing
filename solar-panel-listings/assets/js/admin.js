/**
 * Solar Panel Listings - Admin Scripts
 * 
 * @package Solar_Panel_Listings
 * @version 1.0.0
 */

jQuery(document).ready(function($) {
    'use strict';

    var mediaUploader;

    // Gallery Image Management
    $('#sp-add-gallery-image').on('click', function(e) {
        e.preventDefault();

        if (mediaUploader) {
            mediaUploader.open();
            return;
        }

        mediaUploader = wp.media({
            title: splAdminParams.chooseImages || 'Choose Images',
            button: {
                text: splAdminParams.addToGallery || 'Add to Gallery'
            },
            multiple: true,
            library: {
                type: 'image'
            }
        });

        mediaUploader.on('select', function() {
            var attachments = mediaUploader.state().get('selection').toJSON();
            var currentImages = $('#sp_gallery_images').val().split(',').filter(Boolean);

            attachments.forEach(function(attachment) {
                if (currentImages.indexOf(String(attachment.id)) === -1) {
                    currentImages.push(String(attachment.id));

                    var imgHtml = '<div class="sp-gallery-item" style="position: relative;">';
                    imgHtml += '<img src="' + (attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url) + '" alt="" style="width: 80px; height: 80px; object-fit: cover; border: 1px solid #ddd; border-radius: 4px;">';
                    imgHtml += '<button type="button" class="sp-remove-image dashicons dashicons-no-alt" data-id="' + attachment.id + '" style="position: absolute; top: -5px; right: -5px; background: #fff; border: 1px solid #ccc; cursor: pointer; padding: 2px; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;"></button>';
                    imgHtml += '</div>';

                    $('#sp-gallery-images').append(imgHtml);
                }
            });

            $('#sp_gallery_images').val(currentImages.join(','));
        });

        mediaUploader.open();
    });

    // Remove Gallery Image
    $(document).on('click', '.sp-remove-image', function() {
        var id = $(this).data('id');
        $(this).closest('.sp-gallery-item').remove();

        var currentImages = $('#sp_gallery_images').val().split(',').filter(function(img) {
            return img !== String(id);
        });

        $('#sp_gallery_images').val(currentImages.join(','));
    });

    // Optional: Add validation for technical fields
    $('#sp_voc, #sp_vmp, #sp_imp, #sp_isc, #sp_ff').on('blur', function() {
        var value = $(this).val().trim();
        if (value && !/^[0-9.]+\s*[A-Z]*$/.test(value)) {
            // Could add visual feedback here
            console.log('Value format may need review:', value);
        }
    });
});
