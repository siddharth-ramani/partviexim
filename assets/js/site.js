'use strict';
document.querySelectorAll('.navbar a.nav-link.active').forEach(link => link.setAttribute('aria-current', 'page'));
const inquiryForm = document.getElementById('inquiry-form');
if (inquiryForm) {
    const inquiryButton = inquiryForm.querySelector('button[type="submit"]');
    const originalButtonText = inquiryButton.textContent;
    inquiryForm.addEventListener('submit', () => {
        const button = inquiryForm.querySelector('button[type="submit"]');
        button.disabled = true;
        button.textContent = inquiryForm.dataset.sendingLabel;
    });
    window.addEventListener('pageshow', () => {
        const button = inquiryForm.querySelector('button[type="submit"]');
        button.disabled = false;
        button.textContent = originalButtonText;
    });
}

const catalogue = document.querySelector('[data-catalogue]');
if (catalogue) {
    const cards = [...catalogue.querySelectorAll('[data-category]')];
    const chips = [...catalogue.querySelectorAll('[data-filter]')];
    const search = catalogue.querySelector('[data-product-search]');
    let group = catalogue.dataset.group || '';
    let selected = catalogue.querySelector('[data-filter].active')?.dataset.filter || '';
    function filterProducts(updateUrl = false) {
        const term = search.value.trim().toLowerCase();
        let visible = 0;
        cards.forEach(card => {
            const show = (!selected || card.dataset.category === selected) && (!group || card.dataset.group === group) && card.dataset.search.includes(term);
            card.hidden = !show;
            if (show) visible++;
        });
        chips.forEach(chip => {
            const active = !group && chip.dataset.filter === selected;
            chip.classList.toggle('active', active);
            chip.setAttribute('aria-pressed', String(active));
        });
        const countTemplate = (selected || group) ? (visible === 1 ? catalogue.dataset.countCategoryOne : catalogue.dataset.countCategory) : (visible === 1 ? catalogue.dataset.countAllOne : catalogue.dataset.countAll);
        catalogue.querySelector('[data-result-count]').textContent = countTemplate.replaceAll('{count}', String(visible)).replaceAll('{category}', selected || catalogue.dataset.groupLabel);
        catalogue.querySelector('[data-empty-results]').hidden = visible !== 0;
        if (updateUrl) {
            const url = new URL(window.location.href);
            if (!group) url.searchParams.delete('group');
            if (selected) url.searchParams.set('category', selected); else url.searchParams.delete('category');
            history.replaceState(null, '', url);
        }
    }
    chips.forEach(chip => chip.addEventListener('click', () => { selected = chip.dataset.filter; group = ''; filterProducts(true); }));
    search.addEventListener('input', () => filterProducts());
    catalogue.querySelector('[data-reset-filters]').addEventListener('click', () => { selected = ''; group = ''; search.value = ''; filterProducts(true); search.focus(); });
    filterProducts();
}

// Manual, keyboard-accessible banners: no unexpected movement or autoplay.
document.querySelectorAll('[data-banner-carousel]').forEach(carousel => {
    const slides = [...carousel.querySelectorAll('[data-banner-slide]')];
    const dots = [...carousel.querySelectorAll('[data-banner-dot]')];
    let current = 0;
    function show(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => { slide.hidden = i !== current; });
        dots.forEach((dot, i) => dot.setAttribute('aria-pressed', String(i === current)));
        carousel.querySelector('[data-banner-status]').textContent = `Banner ${current + 1} of ${slides.length}`;
    }
    carousel.querySelector('[data-banner-prev]').addEventListener('click', () => show(current - 1));
    carousel.querySelector('[data-banner-next]').addEventListener('click', () => show(current + 1));
    dots.forEach((dot, i) => dot.addEventListener('click', () => show(i)));
    carousel.addEventListener('keydown', event => {
        if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
            event.preventDefault(); show(current + (event.key === 'ArrowRight' ? 1 : -1));
        }
    });
    let startX = 0, startY = 0;
    carousel.addEventListener('touchstart', event => { startX = event.changedTouches[0].clientX; startY = event.changedTouches[0].clientY; }, {passive:true});
    carousel.addEventListener('touchend', event => {
        const dx = event.changedTouches[0].clientX - startX, dy = event.changedTouches[0].clientY - startY;
        if (Math.abs(dx) > 55 && Math.abs(dx) > Math.abs(dy) * 1.5) show(current + (dx < 0 ? 1 : -1));
    }, {passive:true});
});
document.querySelectorAll('[data-gallery-src]').forEach(button => {
    button.addEventListener('click', () => {
        const gallery = button.closest('.product-gallery');
        gallery.querySelector('[data-gallery-main]').src = button.dataset.gallerySrc;
        gallery.querySelectorAll('[data-gallery-src]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
    });
});
document.querySelectorAll('[data-copy-email]').forEach(button => {
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.copyEmail);
            button.textContent = button.dataset.copiedLabel;
            button.closest('.email-actions').querySelector('[data-email-copy-status]').textContent = button.dataset.copiedLabel;
        } catch (_) {
            window.prompt(button.textContent, button.dataset.copyEmail);
        }
    });
});
