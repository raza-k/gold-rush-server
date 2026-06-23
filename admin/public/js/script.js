
$(function() {

    /**
     * Clickable class allows to make any object into a link like object
     * use data-url attribute to set the destination url
     */
    $('.clickable').click(function(e) {
        var url = $(this).data('url')
        if(url) {
            window.location.href = url
        }
    })
    
})