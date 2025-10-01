// script.js
jQuery(document).ready(function($) {
    $("#accordion").accordion({
        collapsible: true,
        heightStyle: "content",
        active: false,
        activate: function(event, ui) {
            if(ui.newPanel.length) {
                // when opening a panel
                //var top = ui.newPanel.offset().top - 100; // adjust offset for fixed headers, etc.
                //$('html, body').animate({ scrollTop: top }, 500);

                jQuery('body.single-post').addClass("rm-documentation")
            }
        }
    });

    // Open the panel containing the active post
    var activePost = $("#accordion .active").closest("ul").closest("div");
    if (activePost.length) {
        var activeIndex = $("#accordion > div").index(activePost);
        $("#accordion").accordion("option", "active", activeIndex);
    }
    

    
});

