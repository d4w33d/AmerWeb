
(function() { $(() => {

    $(".box.floating .box-head").click((e) => {
        const $box = $(e.currentTarget).closest(".box.floating");
        $box.toggleClass("on");
        if ($box.hasClass("on")) {
            $box.find("input:first").focus().select();
        }
    });

    $("[data-confirm]").click((e) => {
        e.preventDefault();
        const $el = $(e.currentTarget);
        if (confirm($el.data("confirm") || "Sure?") === true) {
            window.location = $el.data("href") || $el.attr("href");
        }
    });

}); })();
