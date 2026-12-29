document.addEventListener('DOMContentLoaded', () => {
    // Highlight the section being read
    const navLinks = document.querySelectorAll('.nav-link');
    const observer = new IntersectionObserver((entries) => {
        entries.filter(entry => entry.isIntersecting).forEach(entry => {
            navLinks.forEach(link => {
                if (link.getAttribute('href') === '#' + entry.target.id) {
                    link.setAttribute('aria-current', 'true');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        });
    }, { rootMargin: '-40% 0px -55% 0px' });
    document.querySelectorAll('section[id], #top').forEach(section => observer.observe(section));

    // Mobile menu
    const menuButton = document.getElementById('menu-button');
    const nav = document.getElementById('site-nav');
    const setMenu = (open) => {
        nav.classList.toggle('open', open);
        menuButton.setAttribute('aria-expanded', String(open));
    };
    menuButton.addEventListener('click', () => setMenu(!nav.classList.contains('open')));
    nav.addEventListener('click', () => setMenu(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && nav.classList.contains('open')) {
            setMenu(false);
            menuButton.focus();
        }
    });

    // Close project details from the bottom and return to the project
    document.querySelectorAll('[data-collapse]').forEach(button => {
        button.addEventListener('click', () => {
            const details = button.closest('details');
            details.open = false;
            details.closest('article').scrollIntoView({ block: 'start' });
            details.querySelector('summary').focus({ preventScroll: true });
        });
    });

    // Project gallery lightbox
    const galleries = document.querySelectorAll('.gallery');
    if (galleries.length) {
        let lightbox = null;
        let currentImages = [];
        let currentIndex = 0;
        let opener = null;

        function closeLightbox() {
            lightbox.classList.remove('open');
            document.body.style.overflow = '';
            opener?.focus();
        }

        function render() {
            const imgEl = lightbox.querySelector('.lightbox-image');
            imgEl.src = currentImages[currentIndex];
            const captionEl = lightbox.querySelector('.lightbox-caption');
            captionEl.textContent = (currentIndex + 1) + ' / ' + currentImages.length;
            lightbox.querySelectorAll('.lightbox-nav').forEach(button => { button.hidden = currentImages.length < 2; });
        }

        function openAt(btn) {
            if (!lightbox) {
                lightbox = document.createElement('div');
                lightbox.className = 'lightbox';
                lightbox.setAttribute('role', 'dialog');
                lightbox.setAttribute('aria-modal', 'true');
                lightbox.setAttribute('aria-label', 'Project screenshots');

                const figure = document.createElement('div');
                figure.className = 'lightbox-figure';

                const image = document.createElement('img');
                image.className = 'lightbox-image';
                image.alt = 'Project screenshot';

                const caption = document.createElement('span');
                caption.className = 'lightbox-caption';

                figure.appendChild(image);
                figure.appendChild(caption);

                const prev = document.createElement('button');
                prev.className = 'lightbox-nav lightbox-prev';
                prev.type = 'button';
                prev.setAttribute('aria-label', 'Previous image');
                prev.textContent = '‹';
                prev.addEventListener('click', () => {
                    currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
                    render();
                });

                const next = document.createElement('button');
                next.className = 'lightbox-nav lightbox-next';
                next.type = 'button';
                next.setAttribute('aria-label', 'Next image');
                next.textContent = '›';
                next.addEventListener('click', () => {
                    currentIndex = (currentIndex + 1) % currentImages.length;
                    render();
                });

                const close = document.createElement('button');
                close.className = 'lightbox-close';
                close.type = 'button';
                close.setAttribute('aria-label', 'Close viewer');
                close.textContent = '×';
                close.addEventListener('click', closeLightbox);

                lightbox.appendChild(figure);
                lightbox.appendChild(prev);
                lightbox.appendChild(next);
                lightbox.appendChild(close);

                lightbox.addEventListener('click', (e) => {
                    if (e.target === lightbox) closeLightbox();
                });

                document.body.appendChild(lightbox);
            }

            currentImages = [...btn.closest('.gallery').querySelectorAll('[data-full]')].map(img => img.getAttribute('data-full'));

            const explicitIndex = btn.hasAttribute('data-index') ? parseInt(btn.getAttribute('data-index'), 10) : 0;
            currentIndex = currentImages.length ? Math.min(explicitIndex, currentImages.length - 1) : 0;

            render();
            opener = btn;
            lightbox.classList.add('open');
            lightbox.querySelector('.lightbox-close').focus();
            document.body.style.overflow = 'hidden';
        }

        document.querySelectorAll('[data-gallery-open]').forEach(btn => {
            btn.addEventListener('click', () => openAt(btn));
        });

        document.addEventListener('keydown', (e) => {
            if (!lightbox || !lightbox.classList.contains('open')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') {
                currentIndex = (currentIndex - 1 + currentImages.length) % currentImages.length;
                render();
            }
            if (e.key === 'ArrowRight') {
                currentIndex = (currentIndex + 1) % currentImages.length;
                render();
            }
        });
    }
});
