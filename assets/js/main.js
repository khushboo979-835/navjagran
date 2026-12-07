// public/assets/js/main.js
document.addEventListener('DOMContentLoaded', function() {
    // -----------------------------------
    // 1. Mobile Hamburger Menu Toggle
    // -----------------------------------
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('open');
            const icon = navToggle.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-times');
            }
        });
    }
    // 1b. Mobile Dropdown Accordion Toggles
    const dropdownLinks = document.querySelectorAll('.nav-menu ul li.has-dropdown > a');
    dropdownLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (window.innerWidth <= 991) {
                e.preventDefault();
                const parentLi = this.parentElement;
                if (parentLi) {
                    parentLi.classList.toggle('open');
                }
            }
        });
    });
    // -----------------------------------
    // 2. Sticky Header scroll effect
    // -----------------------------------
    const mainHeader = document.querySelector('.main-header');
    if (mainHeader) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 100) {
                mainHeader.classList.add('sticky');
            } else {
                mainHeader.classList.remove('sticky');
            }
        });
    }
    // -----------------------------------
    // 3. Hero Slider Carousel
    // -----------------------------------
    const slides = document.querySelectorAll('.slide');
    const prevBtn = document.querySelector('.slider-controls .prev');
    const nextBtn = document.querySelector('.slider-controls .next');
    let current = 0;
    const total = slides.length;
    let interval = null;
    function goTo(index) {
        const container = document.querySelector('.slider-container');
        if (container) {
            container.style.transform = `translateX(-${index * 100}%)`;
        }
        slides.forEach((s, i) => {
            if (i === index) {
                s.classList.add('active');
            } else {
                s.classList.remove('active');
            }
        });
        current = index;
    }
    if (total > 0) {
        goTo(0);
    }
    function next() {
        if (total > 0) {
            current = (current + 1) % total;
            goTo(current);
        }
    }
    function prev() {
        if (total > 0) {
            current = (current - 1 + total) % total;
            goTo(current);
        }
    }
    function startAutoPlay() {
        stopAutoPlay();
        if (total > 0) {
            interval = setInterval(next, 5000);
        }
    }
    function stopAutoPlay() {
        if (interval) {
            clearInterval(interval);
            interval = null;
        }
    }
    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', function() {
            prev();
            startAutoPlay();
        });
        nextBtn.addEventListener('click', function() {
            next();
            startAutoPlay();
        });
    }
    // Auto play hero slider
    const heroSlider = document.querySelector('.hero-slider');
    if (heroSlider && total > 0) {
        startAutoPlay();
        heroSlider.addEventListener('mouseenter', stopAutoPlay);
        heroSlider.addEventListener('mouseleave', startAutoPlay);
    }
    // -----------------------------------
    // 4. Animated Statistics Counters
    // -----------------------------------
    const counters = document.querySelectorAll('.stat-number');
    const speed = 200;
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-count');
            const count = +counter.innerText;
            const increment = target / speed;
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 15);
            } else {
                counter.innerText = target;
            }
        };
        // Trigger when counters are visible on screen
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    updateCount();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        observer.observe(counter);
    });
    // -----------------------------------
    // 5. Simple AOS (Animate On Scroll)
    // -----------------------------------
    const fadeElements = document.querySelectorAll('[data-aos]');
    const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('aos-animate');
                fadeObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    fadeElements.forEach(el => fadeObserver.observe(el));
    // -----------------------------------
    // 6. Simple Image Lightbox Viewer
    // -----------------------------------
    const lightbox = document.getElementById('simple-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const closeBtn = document.querySelector('.lightbox-close');
    const galleryItems = document.querySelectorAll('.gallery-grid a[data-lightbox]');
    if (lightbox && closeBtn && galleryItems.length > 0) {
        let currentIndex = 0;
        const imagesArray = Array.from(galleryItems).map(item => ({
            src: item.getAttribute('href'),
            title: item.querySelector('img') ? item.querySelector('img').getAttribute('alt') : ''
        }));
        galleryItems.forEach((item, index) => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                currentIndex = index;
                openLightbox(currentIndex);
            });
        });
        function openLightbox(index) {
            lightboxImg.src = imagesArray[index].src;
            lightboxCaption.innerText = imagesArray[index].title;
            lightbox.style.display = 'flex';
        }
        closeBtn.addEventListener('click', function() {
            lightbox.style.display = 'none';
        });
        const prevLightBtn = document.querySelector('.lightbox-prev');
        const nextLightBtn = document.querySelector('.lightbox-next');
        if (prevLightBtn && nextLightBtn) {
            prevLightBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                currentIndex = (currentIndex - 1 + imagesArray.length) % imagesArray.length;
                openLightbox(currentIndex);
            });
            nextLightBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                currentIndex = (currentIndex + 1) % imagesArray.length;
                openLightbox(currentIndex);
            });
        }
        // Close on backdrop click
        lightbox.addEventListener('click', function(e) {
            if (e.target === lightbox) {
                lightbox.style.display = 'none';
            }
        });
    }
});