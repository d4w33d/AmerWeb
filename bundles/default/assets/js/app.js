
(function($) {

    const _ = {

        default: {

            init() {

                $("[data-scroll]").click((e) => {
                    e.preventDefault();
                    const $el = $(e.currentTarget);
                    const $parent = $(_.utils.getScrollParent($el.get(0)));
                    console.log($el);
                    console.log($parent);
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

        },

        utils: {
            getScrollParent(element, includeHidden = false) {
                var style = getComputedStyle(element);
                var excludeStaticParent = style.position === "absolute";
                var overflowRegex = includeHidden ? /(auto|scroll|hidden)/ : /(auto|scroll)/;

                if (style.position === "fixed") return document.body;
                for (var parent = element; (parent = parent.parentElement);) {
                    style = getComputedStyle(parent);
                    if (excludeStaticParent && style.position === "static") {
                        continue;
                    }
                    if (overflowRegex.test(style.overflow + style.overflowY + style.overflowX)) return parent;
                }

                return document.body;
            },
        },

    };

    for (let f in _) if ((_[f] instanceof Object) && _[f].hasOwnProperty("init")) _[f].init();

})(jQuery);
