import './bootstrap';
import { initThreeViewer } from './three-viewer';
import './lightbox';
document.querySelectorAll('[data-three-viewer]').forEach((container) => {
    const modelUrl = container.dataset.modelUrl;
    const thumbnailUrl = container.dataset.thumbnailUrl || null;
    const environment = container.dataset.environment || 'studio';

    if (!modelUrl) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            observer.disconnect();

            const progressEl = container.querySelector('[data-progress]');
            const statusEl = container.querySelector('[data-status]');
            const overlayEl = container.querySelector('[data-loading-overlay]');

            const viewer = initThreeViewer(container, modelUrl, {
                thumbnailUrl,
                environment,
                onProgress: (percent) => {
                    if (progressEl) progressEl.style.width = percent + '%';
                    if (statusEl) statusEl.textContent = `Loading ${percent}%`;
                    if (percent >= 100 && overlayEl) {
                        setTimeout(() => {
                            overlayEl.style.opacity = '0';
                            overlayEl.style.pointerEvents = 'none';
                        }, 300);
                    }
                },
                onError: () => {
                    if (statusEl) statusEl.textContent = 'Gagal memuat model.';
                },
            });

            const bind = (selector, fn) => {
                const btn = container.querySelector(selector);
                if (btn) btn.addEventListener('click', fn);
            };

            bind('[data-action="reset"]', () => viewer?.resetCamera());
            bind('[data-action="wireframe"]', () => {
                const active = viewer?.toggleWireframe();
                container.querySelector('[data-action="wireframe"]')?.classList.toggle('border-accent', active);
                container.querySelector('[data-action="wireframe"]')?.classList.toggle('text-accent', active);
            });
            bind('[data-action="fullscreen"]', () => viewer?.fullscreen());
            bind('[data-action="lighting-studio"]', () => viewer?.setLighting('studio'));
            bind('[data-action="lighting-dramatic"]', () => viewer?.setLighting('dramatic'));
            bind('[data-action="lighting-neutral"]', () => viewer?.setLighting('neutral'));
            bind('[data-action="clay"]', () => viewer?.setMaterialPreview('clay'));
            bind('[data-action="original"]', () => viewer?.setMaterialPreview('original'));
        });
    }, { rootMargin: '200px' });

    observer.observe(container);
});