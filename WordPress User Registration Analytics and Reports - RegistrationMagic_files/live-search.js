jQuery(document).ready(function($) {
    function debounce(func, wait) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }

    function performSearch() {
        var query = $('#atw-search-input').val();
		var post_type = $('#atw-live-search').data('post-type');
        $.ajax({
            url: atw_live_search.ajax_url,
            type: 'POST',
            data: {
                action: 'atw_live_search',
                query: query,
				post_type: post_type
            },
            success: function(response) {
                $('#atw-search-results').html(response);
            }
        });
    }

    $('#atw-search-input').on('keyup', debounce(performSearch, 300));
});
