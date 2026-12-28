// ===============================
// Loader
// ===============================

window.addEventListener("load", function () {
    const loader = document.getElementById("loader");

    if (loader) {
        loader.style.transition = "opacity 0.5s ease";
        loader.style.opacity = "0";

        setTimeout(function () {
            loader.style.display = "none";
        }, 500);
    }
});

// ===============================
// SCROLL TO TOP BUTTON
// ===============================

let scrollToTop = document.getElementById('scrollToTop');

window.onscroll = function() {
    scrollFunction();
}

function scrollFunction() {
    if(document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
        scrollToTop.style.display = 'block';
    } else {
        scrollToTop.style.display = 'none';
    }
}

scrollToTop.addEventListener('click', function backToTop() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
})

/*--------------------------------------------------------------
# Travel Gallery Lightbox
--------------------------------------------------------------*/

document.addEventListener("DOMContentLoaded", function () {

    const galleryItems = document.querySelectorAll(".gallery-item");
    const lightbox = document.getElementById("galleryLightbox");
    const lightboxImage = document.getElementById("lightboxImage");
    const lightboxCaption = document.getElementById("lightboxCaption");
    const lightboxCounter = document.getElementById("lightboxCounter");

    const closeBtn = document.getElementById("lightboxClose");
    const prevBtn = document.getElementById("lightboxPrev");
    const nextBtn = document.getElementById("lightboxNext");

    if (!lightbox || galleryItems.length === 0) return;

    const images = Array.from(galleryItems).map(item => {
        const img = item.querySelector("img");

        return {
            src: img.src,
            alt: img.alt,
            caption: img.dataset.caption || img.alt
        };
    });

    let currentIndex = 0;

    // Display Image
    function showImage(index) {

        currentIndex = (index + images.length) % images.length;

        const image = images[currentIndex];

        lightboxImage.src = image.src;
        lightboxImage.alt = image.alt;

        lightboxCaption.textContent = image.caption;

        lightboxCounter.textContent =
            `${currentIndex + 1} / ${images.length}`;
    }

    // Open Lightbox
    function openLightbox(index) {

        showImage(index);

        lightbox.classList.add("active");
        lightbox.setAttribute("aria-hidden", "false");

        document.body.classList.add("lightbox-open");

        closeBtn.focus();
    }

    // Close Lightbox
    function closeLightbox() {

        lightbox.classList.remove("active");
        lightbox.setAttribute("aria-hidden", "true");

        document.body.classList.remove("lightbox-open");

        lightboxImage.src = "";
    }

    // Previous Image
    function previousImage() {
        showImage(currentIndex - 1);
    }

    // Next Image
    function nextImage() {
        showImage(currentIndex + 1);
    }

    // Gallery Click
    galleryItems.forEach((item, index) => {

        item.addEventListener("click", function () {
            openLightbox(index);
        });

    });

    // Button Events
    closeBtn.addEventListener("click", closeLightbox);
    prevBtn.addEventListener("click", previousImage);
    nextBtn.addEventListener("click", nextImage);

    // Outside Click
    lightbox.addEventListener("click", function (e) {

        if (e.target === lightbox) {
            closeLightbox();
        }

    });

    // Keyboard Navigation
    document.addEventListener("keydown", function (e) {

        if (!lightbox.classList.contains("active")) return;

        if (e.key === "Escape") {
            closeLightbox();
        }

        if (e.key === "ArrowLeft") {
            previousImage();
        }

        if (e.key === "ArrowRight") {
            nextImage();
        }

    });

});

/*--------------------------------------------------------------
# Active Navbar on Scroll
--------------------------------------------------------------*/

document.addEventListener("DOMContentLoaded", function () {

    const sections = document.querySelectorAll(
        "#home, #destinations, #why-choose-us, #packages, #gallery, #testimonials, #contact"
    );

    const navLinks = document.querySelectorAll(".navbar-nav .nav-link");

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {

                navLinks.forEach(link => {
                    link.classList.remove("active");
                });

                const activeLink = document.querySelector(
                    '.navbar-nav .nav-link[href="#' + entry.target.id + '"]'
                );

                if (activeLink) {
                    activeLink.classList.add("active");
                }

            }

        });

    }, {
        rootMargin: "-25% 0px -65% 0px"
    });

    sections.forEach(section => {
        observer.observe(section);
    });

});

/*--------------------------------------------------------------
# sign in and sign up swipper
--------------------------------------------------------------*/

function showForm(type) {

    document.querySelectorAll('.auth-form').forEach(form => {
        form.classList.remove('active');
    });

    if (type === 'register') {
        document.getElementById('registerForm').classList.add('active');
    } else {
        document.getElementById('loginForm').classList.add('active');
    }

}


/*--------------------------------------------------------------
# Infinite Testimonials Carousel
--------------------------------------------------------------*/

document.addEventListener("DOMContentLoaded", function () {

    const carousel = document.querySelector(".testimonial-carousel");

    if (!carousel) return;

    const track = carousel.querySelector(".testimonial-track");
    const prevBtn = carousel.querySelector(".testimonial-prev");
    const nextBtn = carousel.querySelector(".testimonial-next");
    const dotsContainer = document.querySelector(".testimonial-dots");

    let originalSlides = Array.from(track.children);

    const totalSlides = originalSlides.length;

    let visibleSlides = 3;
    let currentIndex = 0;
    let autoPlay = null;
    let isTransitioning = false;

    const autoplaySpeed = 3000;
    const transitionSpeed = 650;

    // Get responsive slide count
    function getVisibleSlides() {

        if (window.innerWidth <= 767) return 1;
        if (window.innerWidth <= 991) return 2;

        return 3;
    }

    // Create navigation dots
    dotsContainer.innerHTML = "";

    originalSlides.forEach((slide, index) => {

        const dot = document.createElement("button");

        dot.type = "button";
        dot.className = "testimonial-dot";
        dot.setAttribute("aria-label", "Go to testimonial " + (index + 1));

        dot.addEventListener("click", function () {

            if (isTransitioning) return;

            currentIndex = index + visibleSlides;

            updateCarousel();
            restartAutoplay();

        });

        dotsContainer.appendChild(dot);

    });

    const dots = dotsContainer.querySelectorAll(".testimonial-dot");

    // Update active dot
    function updateDots() {

        let realIndex = (currentIndex - visibleSlides) % totalSlides;

        if (realIndex < 0) {
            realIndex += totalSlides;
        }

        dots.forEach((dot, index) => {
            dot.classList.toggle("active", index === realIndex);
        });

    }

    // Build infinite carousel
    function buildCarousel() {

        track.innerHTML = "";

        originalSlides = Array.from(originalSlides);

        // Clone last slides and place before first
        const beforeClones = originalSlides
            .slice(-visibleSlides)
            .map(slide => {
                const clone = slide.cloneNode(true);
                clone.classList.add("testimonial-clone");
                return clone;
            });

        // Clone first slides and place after last
        const afterClones = originalSlides
            .slice(0, visibleSlides)
            .map(slide => {
                const clone = slide.cloneNode(true);
                clone.classList.add("testimonial-clone");
                return clone;
            });

        beforeClones.forEach(clone => track.appendChild(clone));

        originalSlides.forEach(slide => {
            track.appendChild(slide);
        });

        afterClones.forEach(clone => track.appendChild(clone));

        currentIndex = visibleSlides;

        track.style.transition = "none";

        updatePosition();

        updateDots();

    }

    // Calculate slide position
    function updatePosition() {

        const slide = track.querySelector(".testimonial-slide");

        const slideWidth = slide.getBoundingClientRect().width;

        const gap = parseFloat(getComputedStyle(track).gap) || 0;

        const position = currentIndex * (slideWidth + gap);

        track.style.transform = `translateX(-${position}px)`;

    }

    // Move carousel
    function updateCarousel() {

        if (isTransitioning) return;

        isTransitioning = true;

        track.style.transition =
            `transform ${transitionSpeed}ms ease-in-out`;

        updatePosition();

        updateDots();

    }

    // Infinite loop adjustment
    track.addEventListener("transitionend", function () {

        isTransitioning = false;

        if (currentIndex >= totalSlides + visibleSlides) {

            currentIndex = visibleSlides;

            track.style.transition = "none";

            updatePosition();

        }

        if (currentIndex < visibleSlides) {

            currentIndex = totalSlides + visibleSlides - 1;

            track.style.transition = "none";

            updatePosition();

        }

        updateDots();

    });

    // Next
    function nextSlide() {

        if (isTransitioning) return;

        currentIndex++;

        updateCarousel();

    }

    // Previous
    function prevSlide() {

        if (isTransitioning) return;

        currentIndex--;

        updateCarousel();

    }

    // Autoplay
    function startAutoplay() {

        stopAutoplay();

        autoPlay = setInterval(function () {

            if (!isTransitioning) {
                nextSlide();
            }

        }, autoplaySpeed);

    }

    function stopAutoplay() {

        clearInterval(autoPlay);

    }

    function restartAutoplay() {

        stopAutoplay();

        if (!carousel.matches(":hover")) {
            startAutoplay();
        }

    }

    // Arrow buttons
    nextBtn.addEventListener("click", function () {
        nextSlide();
        restartAutoplay();
    });

    prevBtn.addEventListener("click", function () {
        prevSlide();
        restartAutoplay();
    });

    // Stop while hovering
    carousel.addEventListener("mouseenter", stopAutoplay);

    carousel.addEventListener("mouseleave", startAutoplay);

    // Responsive rebuild
    let resizeTimer;

    window.addEventListener("resize", function () {

        clearTimeout(resizeTimer);

        resizeTimer = setTimeout(function () {

            const newVisibleSlides = getVisibleSlides();

            if (newVisibleSlides !== visibleSlides) {

                visibleSlides = newVisibleSlides;

                buildCarousel();

            } else {

                updatePosition();

            }

        }, 150);

    });

    // Initialize
    visibleSlides = getVisibleSlides();

    buildCarousel();

    startAutoplay();

});