

window.initSwiper = function initSliders(slidesDatas) {
console.log(slidesDatas);
   Object.entries(slidesDatas).forEach(([threadId, medias]) => {
        console.log("Thread:", threadId, "Medias:", medias);

        const swiper = document.getElementById(`swiper-${threadId}-container`);
        const slider = document.getElementById(`image-${threadId}-slider`);
        const dotsContainer = document.getElementById(`dots-${threadId}-container`);
        const prevBtn = document.getElementById(`prev-${threadId}-btn`);
        const nextBtn = document.getElementById(`next-${threadId}-btn`);

        if (!swiper || !slider || medias.length === 0) return;

        let currentIndex = 0;
        const totalSlides = medias.length;

        // --- Initialize slides
        medias.forEach(item => {
            const slideElement = document.createElement('div');
            slideElement.classList.add('slide');

            let mediaElement;
            if (item.type === 'video') {
                mediaElement = `<video src="${item.src}" loop muted playsinline></video>`;
            } else {
                mediaElement = `<img src="${item.src}" alt="${item.title}">`;
            }

            slideElement.innerHTML = `
                ${mediaElement}

            `;
            slider.appendChild(slideElement);
        });

        // --- Update slider
        function updateSlider(newIndex) {
            if (newIndex !== undefined) {
                currentIndex = newIndex;
            }

            if (currentIndex < 0) currentIndex = totalSlides - 1;
            if (currentIndex >= totalSlides) currentIndex = 0;

            const offset = -currentIndex * 100;
            slider.style.transform = `translateX(${offset}%)`;

            handleMediaPlayback();
            updateDots();
        }

        // --- Handle video playback
        function handleMediaPlayback() {
            const slides = slider.querySelectorAll('.slide');
            slides.forEach((slide, index) => {
                const video = slide.querySelector('video');
                if (video) {
                    video.pause();
                    if (index === currentIndex) {
                        video.muted = true;
                        let playPromise = video.play();
                        if (playPromise !== undefined) {
                            playPromise.catch(error => {
                                console.warn("Autoplay blocked:", error);
                            });
                        }
                    }
                }
            });
        }

        // --- Dots
        function updateDots() {
            dotsContainer.innerHTML = '';
            for (let i = 0; i < totalSlides; i++) {
                const dot = document.createElement('div');
                dot.classList.add('dot');
                if (i === currentIndex) dot.classList.add('active');
                dot.addEventListener('click', () => updateSlider(i));
                dotsContainer.appendChild(dot);
            }
        }

        // --- Event listeners
        prevBtn.addEventListener('click', () => updateSlider(currentIndex - 1));
        nextBtn.addEventListener('click', () => updateSlider(currentIndex + 1));

        swiper.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        swiper.addEventListener('touchend', (e) => {
            const touchEndX = e.changedTouches[0].screenX;
            if (touchEndX < touchStartX - 50) updateSlider(currentIndex + 1);
            if (touchEndX > touchStartX + 50) updateSlider(currentIndex - 1);
        });

        // Init
        updateSlider(0);
        });
        }
        window.initSwiper(window.slidesData || {});
        