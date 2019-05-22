jQuery(function ($) {

    jQuery('body').find('.sp-easy-accordion').each(function () {
        var accordion_id = $(this).attr('id');
        var _this = $(this);
        var ea_active = _this.data('ea-active');
        var ea_mode = _this.data('ea-mode');
        var preloader = _this.data('preloader'); 
        if (ea_mode === 'vertical') {
            if (ea_active === 'ea-click') {
                $("#" + accordion_id).each(function () {
                    $("#" + accordion_id + " > .card > .ea-header").on("click", function () {
                        $("#" + accordion_id + " > .card > .sp-collapse").on("hide.bs.spcollapse", function (e) {
                            $(this).parent(".card").removeClass("ea-expand");
                            $(this).siblings(".ea-header").find(".ea-expand-icon").addClass('fa-plus').removeClass('fa-minus');
                            e.stopPropagation();
                        })
                        $("#" + accordion_id + " > .card > .sp-collapse").on("show.bs.spcollapse", function (e) {
                            $(this).parent(".card").addClass("ea-expand");
                            $(this).siblings(".ea-header").find(".ea-expand-icon").addClass('fa-minus').removeClass('fa-plus');
                            e.stopPropagation();
                        })
                    });
                });
                $("#" + accordion_id + " > .card .ea-header a ").click(function (event) {
                    event.preventDefault();
                });
            }
            if (ea_active === 'ea-hover') {
                $("#" + accordion_id + " > .card").hover(
                    function (e) {
                        $(this).children(".sp-collapse").spcollapse("show");
                        e.stopPropagation();
                    }, function (e) {
                        $(this).children(".sp-collapse").spcollapse("hide");
                        e.stopPropagation();
                    }
                );
                $("#" + accordion_id + " > .card > .sp-collapse").on("hide.bs.spcollapse", function (e) {
                    $(this).parent(".card").removeClass("ea-expand");
                    $(this).siblings(".ea-header").find(".ea-expand-icon").addClass('fa-plus').removeClass('fa-minus');
                    e.stopPropagation();
                })
                $("#" + accordion_id + " > .card > .sp-collapse").on("show.bs.spcollapse", function (e) {
                    $(this).parent(".card").addClass("ea-expand");
                    $(this).siblings(".ea-header").find(".ea-expand-icon").addClass('fa-minus').removeClass('fa-plus');
                    e.stopPropagation();
                })
            };
        }
        if ( preloader === 1 ) {
            var preloader_id = $('.accordion-preloader').attr('id');
            jQuery(window).load(function () {
                jQuery('#' + preloader_id).animate({ opacity: 0, }, 500).remove();
                jQuery('#' + accordion_id).find('.card').animate({ opacity: 1 }, 500);
            });
        }
    });
});