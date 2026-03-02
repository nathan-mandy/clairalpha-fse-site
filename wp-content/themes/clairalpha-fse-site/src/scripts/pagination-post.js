jQuery(function ($) {

    let currentPage = 1;
    let currentCategory = '';
    let currentSearch = '';
    let maxPages = 1;

    $('.filter-category-lists').hide();

    $(document).on('click', '.filter-heading', function () {
        const $heading = $(this);
        const $list = $heading.next('.filter-category-lists');

        if ($list.is(':visible')) {
            $heading.removeClass('active');
            $list.slideUp(200);
        } else {
            $heading.addClass('active');
            $list.slideDown(200);
        }
    });

    $(document).on('click', '.category-filter-btn', function () {

        $('.category-filter-btn').removeClass('active');
        $(this).addClass('active');

        currentPage = 1;

        const term = $(this).data('term');
        const name = $(this).data('name');
        const $category = $(this).closest('.filter-category');
        
        if (!term) {
            currentCategory = '';
            $category.find('.filter-heading')
                .text($category.find('.filter-heading').data('default'))
                .removeClass('active');
        } 
        else {
            currentCategory = term;
            $category.find('.filter-heading')
                .text(name)
                .removeClass('active');
        }

        $category.find('.filter-category-lists').slideUp(200);

        loadPosts();
    });

    $(document).on('submit', '#ajax-search-form', function (e) {
        e.preventDefault();
        currentSearch = $(this).find('input[name="search"]').val() || '';
        currentPage = 1;
        loadPosts();
    });

    function loadPosts(page = 1, append = false) {

        return $.ajax({
            url: pagination_post_param.ajax_url,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'pagination_posts',
                nonce: pagination_post_param.nonce,
                post_type: pagination_post_param.post_type,
                page: page,
                categories: currentCategory ? [currentCategory] : [],
                search: currentSearch
            },
            beforeSend() {
                if (!append) {
                    $('.archive-posts').addClass('loading');
                }
            },
            success(res) {

                if (!res.success) return;

                if (append) {
                    $('.archive-posts').append(res.data.posts);
                } else {
                    $('.archive-posts').html(res.data.posts);
                }

                maxPages = res.data.max_pages;

                if ($('.archive-pagination').length) {
                    $('.archive-pagination').replaceWith(res.data.pagination);
                } else {
                    $('.archive-posts').after(res.data.pagination);
                }

                currentPage = page;
            },
            complete() {
                $('.archive-posts').removeClass('loading');
            }
        });
    }

    $(document).on('click', '.load-more-posts', function () {
        const nextPage = parseInt($(this).data('next-page')) || 1;

        loadPosts(nextPage, true).then(() => {
            if (currentPage >= maxPages) {
                $(this).remove();
            }
        });
    });
    
    loadPosts();
});
