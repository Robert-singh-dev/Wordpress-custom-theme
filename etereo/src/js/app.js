// header 
document.addEventListener("DOMContentLoaded", () => {
    const nav = document.getElementById("site-navigation");

    window.addEventListener("scroll", () => {
        if (window.scrollY > 50) {
            nav.classList.add("nav-scroll");
        } else {
            nav.classList.remove("nav-scroll");
        }
    });
    
});

// body 
document.addEventListener("DOMContentLoaded", () => {
    // tabs 
    const tabs = document.querySelectorAll(".tab");
    const contents = document.querySelectorAll(".tab-content");

    tabs.forEach(tab => {
        tab.addEventListener("click", () => {
        const index = tab.dataset.tab;

        tabs.forEach(t => t.classList.remove("active"));
        tab.classList.add("active");

        contents.forEach(content => {
            content.classList.toggle(
            "active",
            content.dataset.content === index
            );
        });
        });
    });

    // slider 
    document.querySelectorAll(".slider").forEach(initSlider);

    function initSlider(slider) {
        const slides = slider.querySelectorAll(".slide");
        const prevBtn = slider.querySelector(".prev");
        const nextBtn = slider.querySelector(".next");
        const pagination = slider.querySelector(".pagination");

        let currentIndex = 0;

        pagination.innerHTML = "";

        slides.forEach((_, index) => {
        const dot = document.createElement("span");
        if (index === 0) dot.classList.add("active");

        dot.addEventListener("click", () => {
            currentIndex = index;
            updateSlider();
        });

        pagination.appendChild(dot);
        });

        const dots = pagination.querySelectorAll("span");

        function updateSlider() {
        slides.forEach(slide => slide.classList.remove("active"));
        dots.forEach(dot => dot.classList.remove("active"));

        slides[currentIndex].classList.add("active");
        dots[currentIndex].classList.add("active");
        }

        nextBtn.addEventListener("click", () => {
        currentIndex = (currentIndex + 1) % slides.length;
        updateSlider();
        });

        prevBtn.addEventListener("click", () => {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        updateSlider();
        });
    }

});