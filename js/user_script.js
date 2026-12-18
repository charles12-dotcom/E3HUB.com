// E3HUB - User Frontend Script
document.addEventListener('DOMContentLoaded', function () {
    // User Profile Dropdown
    const userBtn = document.querySelector('#user-btn');
    const profileDropdown = document.querySelector('.header .flex .profile-detail, #user-profile-dropdown');
    const searchForm = document.querySelector('.header .flex .search-form, #main-search');

    if (userBtn && profileDropdown) {
        userBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('active');
            if (searchForm) {
                searchForm.classList.remove('active');
            }
        });
    }

    // Mobile Bottom Nav "More" Tab
    const moreTab = document.getElementById('more-tab');
    const moreMenu = document.getElementById('bottom-more-menu');

    if (moreTab && moreMenu) {
        moreTab.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            moreMenu.classList.toggle('active');
        });
    }

    // Dismiss popups on click outside or Escape key
    document.addEventListener('click', function (e) {
        if (profileDropdown && !e.target.closest('.profile-detail') && !e.target.closest('#user-btn')) {
            profileDropdown.classList.remove('active');
        }
        if (moreMenu && !e.target.closest('#more-tab') && !e.target.closest('#bottom-more-menu')) {
            moreMenu.classList.remove('active');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            if (profileDropdown) profileDropdown.classList.remove('active');
            if (moreMenu) moreMenu.classList.remove('active');
        }
    });

    // Home Slider (if present on page)
    const slides = document.querySelectorAll('.slideBox');
    const nextBtn = document.querySelector('.controls .next');
    const prevBtn = document.querySelector('.controls .previous');
    const sliderContainer = document.querySelector('.slider-container');

    if (slides && slides.length > 0) {
        let currentSlide = 0;
        let slideInterval = null;

        function showSlide(index) {
            slides.forEach(function (slide) {
                slide.classList.remove('active');
            });
            slides[index].classList.add('active');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function (e) {
                e.preventDefault();
                nextSlide();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function (e) {
                e.preventDefault();
                prevSlide();
            });
        }

        function startAutoplay() {
            if (!slideInterval) {
                slideInterval = setInterval(nextSlide, 6000);
            }
        }

        function stopAutoplay() {
            if (slideInterval) {
                clearInterval(slideInterval);
                slideInterval = null;
            }
        }

        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoplay);
            sliderContainer.addEventListener('mouseleave', startAutoplay);
            sliderContainer.addEventListener('touchstart', stopAutoplay, { passive: true });
        }

        startAutoplay();
    }

    // Timeline Intersection Observer for animations
    const timelineSteps = document.querySelectorAll('.timeline .step');
    if (timelineSteps.length > 0 && 'IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });

        timelineSteps.forEach(function (step) {
            revealObserver.observe(step);
        });
    }
});