$(document).ready(function () {
        $(window).scroll(function () {

            if ($(this).scrollTop() > 100) {
                $('.navbar-element').addClass('nav-small');
                // $('.navbar-element').addClass('nav-small-active');
            } else {
                $('.navbar-element').removeClass('nav-small');
                $('.navbar-element').removeClass('nav-small-active');
            }
        });

        $('.icono-app').on('click', function () {
            if ($('.navbar-element').hasClass('nav-small')) {
                $('.navbar-element').toggleClass('nav-small-active');
            }
        });
    });
