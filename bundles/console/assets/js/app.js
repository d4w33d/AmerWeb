
(function() { $(() => {

    $(".box.floating .box-head").click((e) => {
        const $box = $(e.currentTarget).closest(".box.floating");
        $box.toggleClass("on");
        if ($box.hasClass("on")) {
            $box.find("input:first").focus().select();
        }
    });

}); })();
