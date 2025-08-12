$(document).on('click', '.blog-tags-button', function () { 
    let tagsContent = $('.top-content-row__tags-content');
    if (tagsContent.length) {
        tagsContent.slideToggle();
    }
});