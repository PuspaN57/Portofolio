document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('[data-lightbox]');
    if (links.length === 0) return;

    // Create overlay
    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 z-[100] bg-space/95 backdrop-blur-sm hidden items-center justify-center p-6';
    overlay.innerHTML = `
        <button class="absolute top-6 right-6 text-cream text-3xl hover:text-pink transition" data-lightbox-close>✕</button>
        <img src="" alt="" class="max-h-[90vh] max-w-[90vw] object-contain rounded-2xl border-2 border-dashed border-lavender/50" data-lightbox-img>
    `;
    document.body.appendChild(overlay);

    const img = overlay.querySelector('[data-lightbox-img]');
    const closeBtn = overlay.querySelector('[data-lightbox-close]');

    const open = (src, alt) => {
        img.src = src;
        img.alt = alt || '';
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    const close = () => {
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.body.style.overflow = '';
    };

    links.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const href = link.getAttribute('href');
            const alt = link.querySelector('img')?.alt || '';
            open(href, alt);
        });
    });

    closeBtn.addEventListener('click', close);
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) close();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });
});