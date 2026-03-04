jQuery(function($) {
    function isTouchDevice() {
        return window.Modernizr && typeof Modernizr.touch !== "undefined" ? Modernizr.touch : false;
    }

    $(".nav .dropdown").hover(
        function() {
            $(this).find("ul:first").css({ visibility: "visible", display: "none" }).fadeIn(300);
        },
        function() {
            $(this).find("ul:first").css({ display: "none" });
        }
    );

    if (!isTouchDevice()) {
        $(document).ready(function() {
            var transparentHeaderHeight = $(".header-wrapper.header-transparent").height();
            var headerStyle02Height = $(".header-style02").height();
            var topBarHeight = $("#top-bar-wrapper").height();
            var headerHeight = $(".header-wrapper").height();

            $(".header-wrapper").next(":not(#mobile-header)").css("margin-top", headerHeight);

            $(window).on("scroll", function() {
                var scrollTop = $(this).scrollTop();

                if (scrollTop > transparentHeaderHeight) {
                    $(".header-wrapper.header-transparent")
                        .addClass("solid-color")
                        .find(".header-style01 .main-nav")
                        .css("margin-top", "35px");
                    $(".sticky-logo-wrapper .logo-border").addClass("logo-border-1");
                } else {
                    $(".header-wrapper.header-transparent")
                        .removeClass("solid-color")
                        .find(".header-style01 .main-nav")
                        .css("margin-top", "35px");
                    $(".sticky-logo-wrapper .logo-border").removeClass("logo-border-1");
                }

                if (scrollTop > headerStyle02Height) {
                    $(".header-wrapper").css("top", -topBarHeight - 20);
                } else {
                    $(".header-wrapper").css("top", 0);
                }
            });

            if ($(document).scrollTop() > 0) {
                $(window).trigger("scroll");
            }
        });
    }

    $(".tabs").each(function() {
        var tabs = $(this).find("li");
        var contentPanels = $(this).next(".tab-content-wrap").find(".tab-content");
        contentPanels.hide();
        tabs.first().addClass("active").show();
        contentPanels.first().show();
    });

    $(".tabs").on("click", "li", function(event) {
        var tab = $(this);
        var tabList = tab.parent();
        var contentWrap = tabList.next(".tab-content-wrap");
        tabList.children().removeClass("active");
        tab.addClass("active");
        contentWrap.find(".tab-content").hide();
        var target = $(tab.find("a").attr("href"));
        contentWrap.find(target).fadeIn();
        event.preventDefault();
    });

    (function() {
        "use strict";
        $(".accordion").on("click", ".title", function(event) {
            event.preventDefault();
            $(this).siblings(".accordion .active").next().slideUp("normal");
            $(this).siblings(".accordion .title").removeClass("active");
            if ($(this).next().is(":hidden") === true) {
                $(this).next().slideDown("normal");
                $(this).addClass("active");
            }
        });
        $(".accordion .content").hide();
        $(".accordion .active").next().slideDown("normal");
    })();

    $(window).scroll(function() {
        if ($(this).scrollTop() > 100) {
            $(".scroll-up").fadeIn();
        } else {
            $(".scroll-up").fadeOut();
        }
    });

    $(".scroll-up").click(function() {
        $("html, body").animate({ scrollTop: 0 }, 600);
        return false;
    });

    if (!isTouchDevice()) {
        if (typeof $.fn.stellar === "function") {
            $.stellar({ horizontalOffset: 0, horizontalScrolling: false });
        }

        if ($(".animated")[0] && typeof $.fn.waypoint === "function") {
            jQuery(".animated").css("opacity", "0");
            var rowIndex = -1;
            $(".triggerAnimation").waypoint(function() {
                var currentRow = $(".row").index($(this).closest(".row"));
                if (currentRow !== rowIndex) {
                    rowIndex = currentRow;
                    $(".row")
                        .eq(currentRow)
                        .find(".triggerAnimation")
                        .each(function(index) {
                            var item = $(this);
                            setTimeout(function() {
                                var anim = item.attr("data-animate");
                                item.css("opacity", "1");
                                item.addClass("animated " + anim);
                            }, 250 * index);
                        });
                }
            }, { offset: "70%", triggerOnce: true });
        } else if ($(".animated")[0]) {
            $(".animated").css("opacity", "1");
        }
    }

    var hoverWidth = $(".hover-details").width() / 2;
    $(".hover-details").css("margin-left", -hoverWidth);

    jQuery("img.svg-white").each(function() {
        var $img = jQuery(this);
        var imgID = $img.attr("id");
        var imgClass = $img.attr("class");
        var imgURL = $img.attr("src");
        jQuery.get(imgURL, function(data) {
            var $svg = jQuery(data).find("svg");
            if (typeof imgID !== "undefined") {
                $svg = $svg.attr("id", imgID);
            }
            if (typeof imgClass !== "undefined") {
                $svg = $svg.attr("class", imgClass + " replaced-svg");
            }
            $svg = $svg.removeAttr("xmlns:a");
            $img.replaceWith($svg);
        }, "xml");
    });

    jQuery(".icon-container img").each(function() {
        var $img = jQuery(this);
        var imgID = $img.attr("id");
        var imgClass = $img.attr("class");
        var imgURL = $img.attr("src");
        jQuery.get(imgURL, function(data) {
            var $svg = jQuery(data).find("svg");
            if (typeof imgID !== "undefined") {
                $svg = $svg.attr("id", imgID);
            }
            if (typeof imgClass !== "undefined") {
                $svg = $svg.attr("class", imgClass + " replaced-svg");
            }
            $svg = $svg.removeAttr("xmlns:a");
            $img.replaceWith($svg);
        }, "xml");
    });
});
