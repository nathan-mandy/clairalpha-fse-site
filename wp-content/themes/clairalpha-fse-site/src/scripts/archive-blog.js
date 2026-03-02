let $ = window.jQuery;

function onDocumentReady() {
    $('.filter-heading').on('click', function() {
        $(this).toggleClass('active');
        $(this).next('.filter-category-lists').toggleClass('open');
    });
}

$(onDocumentReady);
