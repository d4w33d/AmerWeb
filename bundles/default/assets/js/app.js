
(function($) {

    const _ = {

        default: {

            init() {

                $("[data-scroll]").click((e) => {
                    e.preventDefault();
                    const $el = $(e.currentTarget);
                    const $scrollable = $el.closest(".scrollable");
                    const $parent = $scrollable.length ? $scrollable : $("body");
                    let scroll = $el.data("scroll");
                    if (scroll === "bottom") scroll = $parent.prop("scrollHeight") + 100;
                    else if (scroll === "top") scroll = 0;
                    else if (scroll === "self-top") scroll = $el.position().top;
                    else if (scroll === "self-bottom") scroll = $el.position().top + $el.outerHeight();
                    scroll = parseInt(scroll + "", 10);
                    if (isNaN(scroll)) return;
                    $parent.animate({ scrollTop: scroll }, { duration: 500 });
                });

            },

        }

    };

    for (let f in _) if ((_[f] instanceof Object) && _[f].hasOwnProperty("init")) _[f].init();

})(jQuery);
