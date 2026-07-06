import './bootstrap';

// =============================================
// UnissVerse — Main JS
// =============================================

// Re-init Lucide icons after dynamic content
window.initIcons = () => {
    if (window.lucide) lucide.createIcons();
};

// =============================================
// INFINITE SCROLL (optional enhancement)
// =============================================
class InfiniteScroll {
    constructor(containerSelector, nextPageUrl) {
        this.container = document.querySelector(containerSelector);
        this.nextPageUrl = nextPageUrl;
        this.loading = false;

        if (this.container && this.nextPageUrl) {
            this.observe();
        }
    }

    observe() {
        const sentinel = document.createElement('div');
        sentinel.id = 'scroll-sentinel';
        this.container.appendChild(sentinel);

        const observer = new IntersectionObserver(entries => {
            if (entries[0].isIntersecting && !this.loading) {
                this.loadMore();
            }
        }, { threshold: 0.1 });

        observer.observe(sentinel);
    }

    async loadMore() {
        this.loading = true;
        try {
            const res = await fetch(this.nextPageUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            // Partial response handling would go here
        } catch (e) {
            console.error('Load more error:', e);
        } finally {
            this.loading = false;
        }
    }
}

// =============================================
// TOAST NOTIFICATIONS
// =============================================
window.toast = (message, type = 'success') => {
    const el = document.createElement('div');
    el.style.cssText = `
        position: fixed; bottom: 80px; left: 50%; transform: translateX(-50%) translateY(20px);
        background: ${type === 'success' ? '#1a2e1a' : '#2e1a1a'};
        border: 1px solid ${type === 'success' ? '#34d399' : '#f87171'};
        color: ${type === 'success' ? '#34d399' : '#f87171'};
        padding: 10px 20px; border-radius: 20px; font-size: 14px;
        font-family: 'Sora', sans-serif; font-weight: 500;
        z-index: 9999; opacity: 0; transition: all 0.3s;
        white-space: nowrap; pointer-events: none;
    `;
    el.textContent = message;
    document.body.appendChild(el);

    requestAnimationFrame(() => {
        el.style.opacity = '1';
        el.style.transform = 'translateX(-50%) translateY(0)';
    });

    setTimeout(() => {
        el.style.opacity = '0';
        el.style.transform = 'translateX(-50%) translateY(20px)';
        setTimeout(() => el.remove(), 300);
    }, 2500);
};

// =============================================
// NOTIFICATION BADGE (poll every 30s)
// =============================================
const updateNotifBadge = async () => {
    try {
        const res = await fetch('/notifications/count', {
            headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) return;
        const data = await res.json();
        const badge = document.querySelector('.notif-badge');
        if (badge) {
            badge.textContent = data.count > 0 ? data.count : '';
            badge.style.display = data.count > 0 ? 'inline-flex' : 'none';
        }
    } catch (_) {}
};

// Only poll when logged in
if (document.querySelector('.sidebar-user')) {
    updateNotifBadge();
    setInterval(updateNotifBadge, 30000);
}

// =============================================
// IMAGE LIGHTBOX
// =============================================
document.addEventListener('click', e => {
    const img = e.target.closest('.post-media img');
    if (!img) return;
    e.stopPropagation();

    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position:fixed;inset:0;background:rgba(0,0,0,0.92);z-index:9999;
        display:flex;align-items:center;justify-content:center;cursor:zoom-out;
        animation: fadeIn 0.2s ease;
    `;

    const image = document.createElement('img');
    image.src = img.src;
    image.style.cssText = 'max-width:90vw;max-height:90vh;object-fit:contain;border-radius:8px';

    overlay.appendChild(image);
    overlay.addEventListener('click', () => overlay.remove());
    document.body.appendChild(overlay);
});
