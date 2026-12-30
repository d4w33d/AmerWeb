
(function($) {

    const _ = {

        default: {

            langSwitchExpanded: false,

            init() {
                $(".lang-switch button").click((e) => {
                    e.preventDefault();
                    const $el = $(e.currentTarget).closest(".lang-switch");
                    const $doc = $(document);
                    const dismiss = (e = null) => {
                        if (e) {
                            if ($(e.target).closest(".lang-switch").length > 0) return;
                            e.preventDefault();
                            e.stopPropagation();
                        }
                        $doc.unbind("click", dismiss);
                        $el.removeClass("active");
                        this.langSwitchExpanded = false;
                    };

                    dismiss();
                    $doc.click(dismiss);
                    $el.addClass("active");
                    this.langSwitchExpanded = true;
                });

                $("[data-scroll]").click((e) => {
                    if (this.langSwitchExpanded) return;
                    if ($(e.target).closest("a").length > 0) return;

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
