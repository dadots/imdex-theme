document.addEventListener("DOMContentLoaded", () => {

    const elements = document.querySelectorAll(
        ".hero, .features, .showcase-title, .showcase-row, .value, .news"
    );

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("loaded");
            }
        });
    }, { threshold: 0.3 });

    elements.forEach(el => observer.observe(el));

});