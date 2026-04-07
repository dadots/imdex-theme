document.addEventListener("DOMContentLoaded", () => {

    const bg = document.querySelector(".hero-bg");
    const image = document.querySelector(".hero-image img");

    window.addEventListener("scroll", () => {
        if (bg) {
            bg.style.transform = `scale(1.05) translateY(${window.scrollY * 0.2}px)`;
        }
    });

    document.addEventListener("mousemove", (e) => {
        if (!image) return;

        const x = (window.innerWidth / 2 - e.clientX) / 40;
        const y = (window.innerHeight / 2 - e.clientY) / 40;

        image.style.transform = `translate(${x}px, ${y}px)`;
    });

});