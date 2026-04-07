jQuery(document).ready(function($){

    $('#openModal').click(function(){
        $('#modal').fadeIn();
    });

    $('#modal').click(function(e){
        if(e.target.id === 'modal'){
            $(this).fadeOut();
        }
    });

    $('.client-slider').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        arrows: true,
        autoplay: true,
        autoplaySpeed: 2000,
        speed: 600,
        cssEase: 'ease-in-out',
        infinite: true
    });
});