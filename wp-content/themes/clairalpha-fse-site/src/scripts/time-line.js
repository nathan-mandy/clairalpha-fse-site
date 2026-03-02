let $ = window.jQuery;

function onDocumentReady() {
    var items = $(".block-pattern--service-scrolling-timeline .timeline-columns");
    var timelineGroup = $(".block-pattern--service-scrolling-timeline .timeline-group");
    var timelineHeight = timelineGroup.height();
    var lastTimelineColumnHeight = $(".block-pattern--service-scrolling-timeline .timeline-columns").last().outerHeight();
    var greyLine = $(".default-line");
    var lineToDraw = $(".draw-line");

    var lastTimeRemov = timelineHeight - lastTimelineColumnHeight;
    console.log(lastTimeRemov);

    greyLine.height(lastTimeRemov);
    $(window).on("resize", function () {
        greyLine.height(lastTimeRemov);
    });

    // run this function only if draw line exists on the page
    if (lineToDraw.length) {
        $(window).on("scroll", function () {
            var redLineHeight = lineToDraw.height(),
                greyLineHeight = greyLine.height(),
                windowDistance = $(window).scrollTop(),
                windowHeight = $(window).height() / 2,
                timelineDistance = $(".block-pattern--service-scrolling-timeline").offset().top;

            if (windowDistance >= timelineDistance - windowHeight) {
                line = windowDistance - timelineDistance + windowHeight;

                if (line <= greyLineHeight) {
                    lineToDraw.css({
                        height: line + 30 + "px"
                    });
                }
            }

            // This takes care of adding the class in-view to the timeline-columns:before items
            var bottom = lineToDraw.offset().top + lineToDraw.outerHeight(true);
            items.each(function (index) {
                var circlePosition = $(this).offset();

                if (bottom > circlePosition.top) {
                    $(this).addClass("in-view");
                } else {
                    $(this).removeClass("in-view");
                }
            });
        });
    }

}

$(onDocumentReady);