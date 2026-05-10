$(document).ready(function() {

    /*========== Toggle ==========*/
    $(document).on('click', '.toggle', function() {
        $(".toggle").toggleClass("active");
        $("html").toggleClass("flow");
        $("[nav]").toggleClass("active");
    });
    // $(document).on('click', '[nav] > ul > li > a', function() {
    //     $(".toggle").removeClass("active");
    //     $("html").removeClass("flow");
    //     $("[nav]").removeClass("active");
    // });
    $(document).ready(function() {
            // upload file
            var imgFile;
            $(document).on("click", ".uploadImg", function() {
                $(this).parents("form").find(".uploadFile").trigger("click");
            });
        })
        // =================owl===========
    $(".testi-carousel").owlCarousel({
        autoplay: true,
        nav: false,
        navText: [
            '<i class="fa-solid fa-circle-chevron-left"></i>',
            '<i class="fa-solid fa-circle-chevron-right"></i>',
        ],
        // navText: [ 'prev', 'next' ],
        dots: true,
        loop: true,
        autoWidth: false,
        autoHeight: true,
        smartSpeed: 1000,
        autoplayTimeout: 10000,
        margin: 20,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1,
                autoplay: true,
                autoHeight: true,
                dots: true,
                nav: false,
            },
            600: {
                items: 1,
            },
            991: {
                items: 2,
            },
            1000: {
                items: 3,
            },
        },
    });
    // papular
    $(".papular-move").owlCarousel({
        autoplay: true,
        nav: true,
        navText: [
            '<i class="fa fa-chevron-left"></i>',
            '<i class="fa fa-chevron-right"></i>',
        ],
        // navText: [ 'prev', 'next' ],
        dots: true,
        loop: true,
        autoWidth: false,
        autoHeight: true,
        smartSpeed: 1000,
        autoplayTimeout: 10000,
        margin: 20,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1,
                autoplay: true,
                autoHeight: true,
                dots: true,
            },
            600: {
                items: 1,
            },
            991: {
                items: 2,
            },
            1000: {
                items: 3,
            },
        },
    });
    $(".removal-carousel").owlCarousel({
        autoplay: true,
        nav: true,
        navText: [
            '<i class="fa-solid fa-circle-chevron-left"></i>',
            '<i class="fa-solid fa-circle-chevron-right"></i>',
        ],
        // navText: [ 'prev', 'next' ],
        dots: true,
        loop: true,
        autoWidth: false,
        autoHeight: true,
        smartSpeed: 1000,
        autoplayTimeout: 10000,
        margin: 20,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1,
                autoplay: true,
                autoHeight: true,
                dots: true,
            },
            600: {
                items: 2,
            },
            991: {
                items: 3,
            },
            1000: {
                items: 4,
            },
        },
    });
    // faq
    /*____ FAQ's ____*/
    $(document).on("click", ".faqBlk > h5", function() {
        $(".faqBlk")
            .not($(this).parent().toggleClass("active"))
            .removeClass("active");
        $(".faqBlk > .txt")
            .not($(this).parent().children(".txt").slideToggle())
            .slideUp();
    });
    // =======================counter===========
    var counted = 0;
    var oTop = $('#counter').offset().top - window.innerHeight;
    if (counted == 0 && $(window).scrollTop() > oTop) {
        $('.count').each(function() {
            var $this = $(this),
                countTo = $this.attr('data-count');
            $({
                countNum: $this.text()
            }).animate({
                    countNum: countTo
                },

                {

                    duration: 2000,
                    easing: 'swing',
                    step: function() {
                        $this.text(Math.floor(this.countNum));
                    },
                    complete: function() {
                        $this.text(this.countNum);
                        //alert('finished');
                    }

                });
        });
        counted = 1;
    }
    $(document).on('click', '.paypalSecBar .lblBtn', function() {
        var checkbox = $(this).parents('.lblBtn').find('input[type=radio]');
        checkbox.prop("checked", !checkbox.prop("checked"));
        $('.paypalSec').slideDown('3000');
        $('.cardSec').slideUp('3000');
    });

});
/*========== Dropdown ==========*/

w = $(window).width();
if (w <= 1024) {
    $(document).on("click", "nav ul > li.nav-item > a", function(e) {

        e.preventDefault();
        $(".dropdown-menu")
            .not(
                $(this)
                .parent()
                .children(".dropdown-menu")
                .slideToggle()
            )
            .slideUp();

    });
}