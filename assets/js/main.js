// Souini Hosting - Main JavaScript file

document.addEventListener('DOMContentLoaded', function() {

    // --- Banner Slider ---
    const bannerSlider = document.querySelector('.banner-slider');
    if (bannerSlider) {
        const banners = bannerSlider.querySelectorAll('.banner-item');
        let currentBanner = 0;

        if (banners.length > 1) {
            setInterval(() => {
                // Remove active class from current banner
                banners[currentBanner].classList.remove('active');

                // Increment banner index
                currentBanner = (currentBanner + 1) % banners.length;

                // Add active class to new banner
                banners[currentBanner].classList.add('active');
            }, 5000); // Change slide every 5 seconds
        }
    }

    // --- Fade-in on Scroll Animation ---
    const fadeInElements = document.querySelectorAll('.fade-in-element');
    if (fadeInElements.length > 0) {
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target); // Stop observing once visible
                }
            });
        }, {
            threshold: 0.1 // Trigger when 10% of the element is visible
        });

        fadeInElements.forEach(element => {
            observer.observe(element);
        });
    }

});
