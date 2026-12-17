(function (Drupal, once) {
  Drupal.behaviors.latestArticlesSlider = {
    attach: function (context) {
      once('latest-articles-slider', '.latest-articles-section', context).forEach(function (section) {
        const slider = section.querySelector('.latest-articles-slider');
        const cards = section.querySelectorAll('.article-slide-card');
        const prevBtn = section.querySelector('.slider-prev');
        const nextBtn = section.querySelector('.slider-next');
        const dotsContainer = section.querySelector('.latest-articles-dots');

        if (!slider || !cards.length) return;

        let currentIndex = 0;

        cards.forEach((_, idx) => {
          const dot = document.createElement('button');
          dot.className = 'slider-dot' + (idx === 0 ? ' active' : '');
          dot.setAttribute('aria-label', 'Go to slide ' + (idx + 1));
          dot.addEventListener('click', () => goToSlide(idx));
          dotsContainer.appendChild(dot);
        });

        const dots = dotsContainer.querySelectorAll('.slider-dot');

        function updateControls() {
          dots.forEach((d, i) => d.classList.toggle('active', i === currentIndex));
          if (prevBtn) prevBtn.classList.toggle('disabled', currentIndex === 0);
        }

        function goToSlide(index) {
          currentIndex = Math.max(0, Math.min(index, cards.length - 1));
          const gap = parseFloat(getComputedStyle(slider).gap) || 24;
          const cardWidth = cards[0].offsetWidth + gap;
          slider.scrollTo({ left: currentIndex * cardWidth, behavior: 'smooth' });
          updateControls();
        }

        if (nextBtn) {
          nextBtn.addEventListener('click', () => {
            goToSlide(currentIndex < cards.length - 1 ? currentIndex + 1 : 0);
          });
        }

        if (prevBtn) {
          prevBtn.addEventListener('click', () => {
            goToSlide(currentIndex > 0 ? currentIndex - 1 : 0);
          });
        }

        updateControls();
      });
    }
  };
})(Drupal, once);

(function (Drupal, once) {
  Drupal.behaviors.photoGallerySlider = {
    attach: function (context) {
      once('pg-slider', '#PhotoGallery', context).forEach(function (section) {
        const cards = Array.from(section.querySelectorAll('.cards-box .card'));
        const prevBtn = section.querySelector('#card-nav-prev');
        const nextBtn = section.querySelector('#card-nav-next');
        const dots = Array.from(section.querySelectorAll('#pagination li'));

        if (!cards.length) return;

        let currentIndex = 0;

        function updateSlider(index) {
          currentIndex = (index + cards.length) % cards.length;

          cards.forEach(function (card, i) {
            const slidePos = (i - currentIndex + cards.length) % cards.length;
            card.setAttribute('data-slide', slidePos);
          });

          dots.forEach(function (dot, i) {
            dot.classList.toggle('active', i === currentIndex);
          });
        }

        if (prevBtn) {
          prevBtn.addEventListener('click', function (e) {
            e.preventDefault();
            updateSlider(currentIndex - 1);
          });
        }

        if (nextBtn) {
          nextBtn.addEventListener('click', function (e) {
            e.preventDefault();
            updateSlider(currentIndex + 1);
          });
        }

        dots.forEach(function (dot, idx) {
          dot.addEventListener('click', function () {
            updateSlider(idx);
          });
        });

        updateSlider(0);
      });
    }
  };
})(Drupal, once);

(function (Drupal, once) {
  Drupal.behaviors.stickyHeaderScroll = {
    attach: function (context) {
      once('sticky-header', '#Header.site-header', context).forEach(function (header) {
        function onScroll() {
          if (window.scrollY > 20) {
            header.classList.add('is-scrolled');
          } else {
            header.classList.remove('is-scrolled');
          }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
      });
    }
  };
})(Drupal, once);
