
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

        },

        images: {

            init() {
                $("p:has(> img:nth-child(2)):not(:has(:not(img)))").each((idx, el) => {
                    const $p = $(el);
                    const $slider = $("<div/>").addClass("slider");
                    const $container = $("<div/>").appendTo($("<div/>").appendTo($slider));
                    $p.find("img").each((idx, el) => $("<div/>").append($(el)).appendTo($container));
                    const nb = $container.find("> div").length;
                    $container.css({ width: (nb * 100) + "%" });

                    let current = 0;

                    const go = (idx) => {
                        if ($container.is(":animated")) return;

                             if (idx === "first") idx = 0;
                        else if (idx === "last")  idx = nb - 1;
                        else if (idx === "prev")  idx = current - 1;
                        else if (idx === "next")  idx = current + 1;

                        if (idx < 0 || idx > nb - 1) return;

                        current = idx;

                        $container.animate({ left: (idx * -100) + "%" }, { duration: 500 });

                        $prev.toggleClass("disabled", idx <= 0);
                        $next.toggleClass("disabled", idx >= nb - 1);
                    };

                    const $prev = $("<button/>")
                        .attr({ type: "button" })
                        .addClass("slider-nav slider-nav-prev disabled")
                        .append($("<span/>").addClass("material-symbols-outlined").text("arrow_back"))
                        .appendTo($slider)
                        .click((e) => go("prev"));
                    const $next = $("<button/>")
                        .attr({ type: "button" })
                        .addClass("slider-nav slider-nav-next")
                        .append($("<span/>").addClass("material-symbols-outlined").text("arrow_forward"))
                        .appendTo($slider)
                        .click((e) => go("next"));

                    $p.replaceWith($slider);
                });
            },

        },

    };

    for (let f in _) if ((_[f] instanceof Object) && _[f].hasOwnProperty("init")) _[f].init();

})(jQuery);
