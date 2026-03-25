
(function() {
    'use strict';

    let currentSlide = 0;
    let slides = [];
    let sliderControls = [];
    let autoSlideTimeout;

    function initSlider() {
        const sliderContainer = document.querySelector('.slider-container');
        
        if (!sliderContainer) {
            return;
        }

        slides = document.querySelectorAll('.slide');
        const controlsContainer = document.getElementById('slider-controls');

        if (controlsContainer) {
            slides.forEach((slide, index) => {
                const dot = document.createElement('button');
                dot.classList.add('slider-btn');
                if (index === 0) {
                    dot.classList.add('active');
                }
                dot.dataset.index = index;
                dot.addEventListener('click', () => goToSlide(index));
                controlsContainer.appendChild(dot);
                sliderControls.push(dot);
            });
        }


        const prevBtn = document.getElementById('slider-prev');
        const nextBtn = document.getElementById('slider-next');

        if (prevBtn) {
            prevBtn.addEventListener('click', previousSlide);
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', nextSlide);
        }

        startAutoSlide();
    }

    function showSlide(index) {

        slides.forEach(slide => {
            slide.classList.remove('active');
        });


        sliderControls.forEach(control => {
            control.classList.remove('active');
        });

        if (slides[index]) {
            slides[index].classList.add('active');
        }


        if (sliderControls[index]) {
            sliderControls[index].classList.add('active');
        }

        currentSlide = index;
    }

    function nextSlide(e) {
        if (e) {
            e.preventDefault();
        }
        clearTimeout(autoSlideTimeout);
        let nextIndex = currentSlide + 1;
        if (nextIndex >= slides.length) {
            nextIndex = 0;
        }
        goToSlide(nextIndex);
        startAutoSlide();
    }

    function previousSlide(e) {
        if (e) {
            e.preventDefault();
        }
        clearTimeout(autoSlideTimeout);
        let prevIndex = currentSlide - 1;
        if (prevIndex < 0) {
            prevIndex = slides.length - 1;
        }
        goToSlide(prevIndex);
        startAutoSlide();
    }

    function goToSlide(index) {
        if (index >= slides.length) {
            index = 0;
        } else if (index < 0) {
            index = slides.length - 1;
        }
        showSlide(index);
    }

    function startAutoSlide() {
        autoSlideTimeout = setTimeout(() => {
            nextSlide();
        }, 5000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSlider);
    } else {
        initSlider();
    }
})();
