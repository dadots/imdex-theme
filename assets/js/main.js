jQuery(document).ready(function ($) {
    $("#openModal").click(function () {
        $("#modal").fadeIn();
    });

    $("#modal").click(function (e) {
        if (e.target.id === "modal") {
            $(this).fadeOut();
        }
    });

    $(".client-slider").slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        arrows: true,
        autoplay: true,
        autoplaySpeed: 2000,
        speed: 600,
        cssEase: "ease-in-out",
        infinite: true,

        responsive: [
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                },
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2,
                    arrows: false,
                },
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    arrows: false,
                },
            },
        ],
    });
});

document.addEventListener("DOMContentLoaded", () => {
    // SCROLL PROGRESS
    const progressBar = document.getElementById("scrollProgress");

    window.addEventListener("scroll", () => {
        const scrollTop = window.scrollY;
        const docHeight =
            document.documentElement.scrollHeight - window.innerHeight;
        const scrollPercent = (scrollTop / docHeight) * 100;

        if (progressBar) {
            progressBar.style.width = scrollPercent + "%";
        }
    });


    const header = document.querySelector(".site-header");

    window.addEventListener("scroll", () => {
        if (header) {
            header.classList.toggle("scrolled", window.scrollY > 50);
        }
    });

    const btn = document.getElementById("scrollTopBtn");

    if (btn) {
        window.addEventListener("scroll", () => {
            btn.classList.toggle("show", window.scrollY > 300);
        });

        btn.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }
});
