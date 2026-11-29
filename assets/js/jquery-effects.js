// JobConnect - small jQuery effects layer
// Kept deliberately separate from app.js (AngularJS) since these are
// plain DOM/visual touches, not app state - a good place to demo jQuery
// selectors, events and effects per the syllabus.

$(document).ready(function () {

    // Smoothly reveal the filter panel on the job listing page
    $('#toggleFilters').on('click', function () {
        $('#filterPanel').slideToggle(200);
    });

    // Fade in job cards as they're rendered by Angular (re-runs on digest
    // via the small delay below, since Angular re-renders the ng-repeat)
    setInterval(function () {
        $('.job-card:not(.jc-revealed)').addClass('jc-revealed').hide().fadeIn(300);
    }, 400);

    // Simple "back to top" affordance once the user scrolls the listing
    $(window).on('scroll', function () {
        if ($(window).scrollTop() > 400) {
            $('#backToTop').fadeIn(150);
        } else {
            $('#backToTop').fadeOut(150);
        }
    });

    $('#backToTop').on('click', function () {
        $('html, body').animate({ scrollTop: 0 }, 300);
    });

    // Traverse up from a clicked "copy company name" icon to its card,
    // then find the company name within that same card - a clean example
    // of jQuery traversing rather than relying on a global id.
    $(document).on('click', '.copy-company', function () {
        var company = $(this).closest('.job-card').find('.company').text().trim();
        navigator.clipboard.writeText(company);
        $(this).text('Copied!').delay(1000).queue(function (next) {
            $(this).text('Copy company name');
            next();
        });
    });
});
