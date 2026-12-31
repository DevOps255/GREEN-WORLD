(function ($) {
    'use strict';

    var DESKTOP_MIN = 992;

    function initCarousels() {
        $('.owl-carousel:not([data-gw-carousel])').each(function () {
            var $carousel = $(this);
            var enoughItems = $carousel.children().length > 3;

            $carousel.owlCarousel({
                loop: enoughItems,
                dots: true,
                nav: true,
                margin: 30,
                items: 3,
                responsive: {
                    0: { items: 1 },
                    600: { items: 2 },
                    1000: { items: 3 }
                }
            });
        });
    }

    function initStickyHeader() {
        var $header = $('header.header-area');

        function refresh() {
            var banner = $('#top').outerHeight() || 0;
            var threshold = Math.max(banner - $header.outerHeight(), 60);
            $header.toggleClass('background-header', $(window).scrollTop() >= threshold);
        }

        $(window).on('scroll', refresh);
        refresh();
    }

    function initMobileMenu() {
        $('.menu-trigger').on('click', function () {
            $(this).toggleClass('active');
            $('.header-area .nav').slideToggle(200);
        });

        $('.header-area .submenu > a').on('click', function (event) {
            if ($(window).width() < DESKTOP_MIN) {
                event.preventDefault();
                $(this).siblings('ul').toggleClass('active');
            }
        });
    }

    function initAnchorLinks() {
        function closeMobileMenu() {
            if ($(window).width() < DESKTOP_MIN) {
                $('.menu-trigger').removeClass('active');
                $('.header-area .nav').slideUp(200);
            }
        }

        $('.scroll-to-section a[href^="#"]').on('click', function (event) {
            var hash = this.hash;
            var $target = hash.length > 1 ? $(hash) : $();

            if (!$target.length) {
                return;
            }

            event.preventDefault();
            closeMobileMenu();

            $('html, body').stop().animate({ scrollTop: $target.offset().top - 79 }, 500, 'swing', function () {
                if (window.history && window.history.replaceState) {
                    window.history.replaceState(null, '', hash);
                }
            });
        });
    }

    function initActiveLink() {
        var $links = $('.header-area .nav a[href^="#"]').filter(function () {
            return this.hash.length > 1 && $(this.hash).length > 0;
        });

        if (!$links.length) {
            return;
        }

        $(window).on('scroll', function () {
            var position = $(window).scrollTop() + 100;

            $links.each(function () {
                var $section = $(this.hash);
                var top = $section.offset().top;
                var isCurrent = top <= position && top + $section.outerHeight() > position;

                $(this).toggleClass('active', isCurrent);
            });
        });
    }

    function hidePreloader() {
        var $preloader = $('#preloader');

        if (!$preloader.length || $preloader.data('hidden')) {
            return;
        }

        $preloader.data('hidden', true).animate({ opacity: 0 }, 400, function () {
            $preloader.css('visibility', 'hidden').hide();
        });
    }

    $(function () {
        initCarousels();
        initStickyHeader();
        initMobileMenu();
        initAnchorLinks();
        initActiveLink();

        if (window.scrollReveal) {
            window.sr = new window.scrollReveal();
        }

        hidePreloader();
    });

    window.setTimeout(hidePreloader, 3000);
})(window.jQuery);
