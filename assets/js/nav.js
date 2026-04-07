document.addEventListener("DOMContentLoaded", () => {

    const toggle = document.querySelector(".nav-toggle");
    const nav = document.querySelector(".nav");
    const overlay = document.querySelector(".nav-overlay");

    toggle.addEventListener("click", () => {
        nav.classList.toggle("active");
        overlay.classList.toggle("active");
        toggle.classList.toggle("active");
        document.body.classList.toggle("no-scroll");
    });

    // CLOSE ON OVERLAY CLICK
    overlay.addEventListener("click", () => {
        nav.classList.remove("active");
        overlay.classList.remove("active");
        toggle.classList.remove("active");
        document.body.classList.remove("no-scroll");
    });

    document.querySelectorAll(".nav-menu li").forEach(item => {
        item.addEventListener("click", (e) => {

            if (window.innerWidth <= 768) {
                const submenu = item.querySelector(".sub-menu");

                if (submenu) {
                    e.preventDefault();

                    item.classList.toggle("active");
                }
            }
        });
    });

});