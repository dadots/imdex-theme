<?php wp_footer(); ?>
<button id="scrollTopBtn" aria-label="Scroll to top">↑</button>
</body>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const progressBar = document.getElementById("scrollProgress");

        window.addEventListener("scroll", () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;

            const scrollPercent = (scrollTop / docHeight) * 100;

            progressBar.style.width = scrollPercent + "%";
        });
    });

    const hero = document.querySelector(".hero");

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                hero.classList.add("loaded");
            }
        });
    }, { threshold: 0.4 });

    observer.observe(hero);

    const features = document.querySelector(".features");

    const observer2 = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                features.classList.add("loaded");
            }
        });
    }, { threshold: 0.3 });

    observer2.observe(features);

    window.addEventListener("scroll", () => {
        const scrolled = window.scrollY;
        const bg = document.querySelector(".hero-bg");

        if (bg) {
            bg.style.transform = `scale(1.05) translateY(${scrolled * 0.2}px)`;
        }
    });

    window.addEventListener("scroll", function() {
        const header = document.querySelector(".site-header");
        header.classList.toggle("scrolled", window.scrollY > 50);
    });

    const toggle = document.querySelector(".nav-toggle");
    const nav = document.querySelector(".nav");

    toggle.addEventListener("click", () => {
        nav.classList.toggle("active");
    });

    const image = document.querySelector(".hero-image img");

    document.addEventListener("mousemove", (e) => {
        if (!image) return;

        const x = (window.innerWidth / 2 - e.clientX) / 40;
        const y = (window.innerHeight / 2 - e.clientY) / 40;

        image.style.transform = `translate(${x}px, ${y}px)`;
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const items = document.querySelectorAll('.showcase-title, .showcase-row');

        const showcaseObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('loaded');
                }
            });
        }, { threshold: 0.3 });

        items.forEach(el => showcaseObserver.observe(el));

    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const section = document.querySelector('.value');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('loaded');
                }
            });
        }, { threshold: 0.2 });

        if (section) observer.observe(section);

    });

    document.addEventListener("DOMContentLoaded", () => {

        const newsSection = document.querySelector(".news");

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    newsSection.classList.add("loaded");
                }
            });
        }, {
            threshold: 0.2
        });

        observer.observe(newsSection);

    });

    document.addEventListener("DOMContentLoaded", function () {
        const btn = document.getElementById("scrollTopBtn");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 300) {
                btn.classList.add("show");
            } else {
                btn.classList.remove("show");
            }
        });

        btn.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    });
</script>
</html>