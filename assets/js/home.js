// home.js - home page (index.php)
//
//   1. Package gallery: arrow buttons and click-and-drag scrolling
//   2. Package pop-up: click a package to see its flyer bigger
//   3. Testimonials slider: arrows, dots, auto-play and swipe on phones
//   4. Fade-in animation when sections scroll into view

document.addEventListener('DOMContentLoaded', function () {

    // Phones and small tablets
    function isMobile() {
        return window.innerWidth <= 768;
    }

    // ========== 1. PACKAGE GALLERY ==========

    const galleryTrack = document.getElementById('galleryTrack');
    const galleryLeftButton = document.getElementById('galleryLeft');
    const galleryRightButton = document.getElementById('galleryRight');

    let isDragging = false;
    let dragStartX = 0;
    let scrollStart = 0;
    let wasDragged = false; // true when the mouse moved enough to count as a drag, not a click

    // The arrows scroll 80% of the visible width
    galleryLeftButton.addEventListener('click', function () {
        galleryTrack.scrollBy({ left: -galleryTrack.offsetWidth * 0.8, behavior: 'smooth' });
    });

    galleryRightButton.addEventListener('click', function () {
        galleryTrack.scrollBy({ left: galleryTrack.offsetWidth * 0.8, behavior: 'smooth' });
    });

    // Click and drag with the mouse to scroll
    galleryTrack.addEventListener('mousedown', function (event) {
        isDragging = true;
        wasDragged = false;
        dragStartX = event.pageX - galleryTrack.offsetLeft;
        scrollStart = galleryTrack.scrollLeft;
        galleryTrack.style.cursor = 'grabbing';
    });

    function stopDragging() {
        isDragging = false;
        galleryTrack.style.cursor = 'grab';
    }

    galleryTrack.addEventListener('mouseleave', stopDragging);
    galleryTrack.addEventListener('mouseup', stopDragging);

    galleryTrack.addEventListener('mousemove', function (event) {
        if (!isDragging) {
            return;
        }
        event.preventDefault();

        const mouseX = event.pageX - galleryTrack.offsetLeft;
        const distance = (mouseX - dragStartX) * 1.5; // 1.5 = scroll a bit faster than the mouse

        if (Math.abs(distance) > 8) {
            wasDragged = true;
        }
        galleryTrack.scrollLeft = scrollStart - distance;
    });

    // After a drag, the mouse release must not open the package pop-up
    galleryTrack.addEventListener('click', function (event) {
        if (wasDragged) {
            event.stopPropagation();
            event.preventDefault();
            wasDragged = false;
        }
    }, true); // true = runs before the click reaches the package card

    // On phones the gallery is scrolled with a finger
    if (isMobile()) {
        galleryTrack.style.overflowX = 'auto';
        galleryTrack.style.cursor = 'grab';
    }

    // ========== 2. PACKAGE POP-UP ==========

    const packageModal = document.getElementById('pkgModal');
    const modalImage = document.getElementById('modalImg');
    const modalCaption = document.getElementById('modalCaption');

    function openPackageModal(card) {
        const title = card.getAttribute('data-title');
        modalImage.src = card.getAttribute('data-img');
        modalImage.alt = title;
        modalCaption.textContent = title;

        packageModal.classList.add('active');
        document.body.style.overflow = 'hidden'; // stop the page behind from scrolling
    }

    function closePackageModal() {
        packageModal.classList.remove('active');
        document.body.style.overflow = '';

        // Clear the picture after the closing animation (0.3 seconds)
        setTimeout(function () {
            modalImage.src = '';
        }, 300);
    }

    const packageCards = document.querySelectorAll('.pkg-card');
    for (let i = 0; i < packageCards.length; i++) {
        packageCards[i].addEventListener('click', function () {
            openPackageModal(this);
        });
    }

    document.getElementById('modalClose').addEventListener('click', closePackageModal);
    document.getElementById('modalBackdrop').addEventListener('click', closePackageModal);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closePackageModal();
        }
    });

    // ========== 3. TESTIMONIALS SLIDER ==========

    const sliderTrack = document.getElementById('sliderTrack');
    const dotsBox = document.getElementById('sliderDots');
    const slides = document.querySelectorAll('.testimonial-slide');
    let currentSlide = 0;
    let autoPlayTimer = null;

    function goToSlide(index) {
        currentSlide = index;
        sliderTrack.style.transform = 'translateX(-' + (currentSlide * 100) + '%)';

        const dots = dotsBox.querySelectorAll('.slider-dot');
        for (let i = 0; i < dots.length; i++) {
            dots[i].classList.toggle('active', i === currentSlide);
        }
    }

    // After the last slide, go back to the first one (and the other way around)
    function nextSlide() {
        goToSlide((currentSlide + 1) % slides.length);
    }

    function previousSlide() {
        goToSlide((currentSlide - 1 + slides.length) % slides.length);
    }

    // Auto-play every 4.5 seconds, on computers only
    function startAutoPlay() {
        if (!isMobile()) {
            autoPlayTimer = setInterval(nextSlide, 4500);
        }
    }

    // Restart the timer after the visitor changes the slide themselves
    function restartAutoPlay() {
        clearInterval(autoPlayTimer);
        startAutoPlay();
    }

    // One dot per slide
    for (let i = 0; i < slides.length; i++) {
        const dot = document.createElement('button');
        dot.className = 'slider-dot';
        dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
        dot.addEventListener('click', function () {
            goToSlide(i);
        });
        dotsBox.appendChild(dot);
    }

    document.getElementById('sliderNext').addEventListener('click', function () {
        nextSlide();
        restartAutoPlay();
    });

    document.getElementById('sliderPrev').addEventListener('click', function () {
        previousSlide();
        restartAutoPlay();
    });

    // Swipe left or right with a finger
    const sliderArea = document.querySelector('.slider-track-wrap');
    let touchStartX = 0;
    let touchCurrentX = 0;
    let touchStartTime = 0;

    sliderArea.addEventListener('touchstart', function (event) {
        touchStartX = event.touches[0].clientX;
        touchCurrentX = touchStartX;
        touchStartTime = Date.now();
        restartAutoPlay();
    });

    sliderArea.addEventListener('touchmove', function (event) {
        touchCurrentX = event.touches[0].clientX;
    });

    sliderArea.addEventListener('touchend', function () {
        const distance = touchStartX - touchCurrentX;
        const speed = Math.abs(distance) / (Date.now() - touchStartTime);

        // A long swipe (more than 50px) or a quick flick changes the slide
        if (Math.abs(distance) > 50 || speed > 0.3) {
            if (distance > 0) {
                nextSlide();
            } else {
                previousSlide();
            }
        }
    });

    goToSlide(0);
    startAutoPlay();

    // ========== 4. FADE IN ON SCROLL ==========
    // IntersectionObserver tells us when an element appears on screen (15% visible)

    const fadeObserver = new IntersectionObserver(function (entries) {
        for (let i = 0; i < entries.length; i++) {
            if (entries[i].isIntersecting) {
                entries[i].target.classList.add('visible');
                fadeObserver.unobserve(entries[i].target); // animate only once
            }
        }
    }, { threshold: 0.15 });

    const fadeItems = document.querySelectorAll('.fade-in-up');
    for (let i = 0; i < fadeItems.length; i++) {
        fadeObserver.observe(fadeItems[i]);
    }
});
