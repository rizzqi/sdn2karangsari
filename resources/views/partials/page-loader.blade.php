{{-- Subtle Top Navigation Progress Bar --}}
<style>
    #page-loader-bar {
        position: fixed;
        top: 0;
        left: 0;
        height: 2.5px;
        width: 0%;
        z-index: 9999999;
        background: #1E56B8;
        opacity: 0;
        pointer-events: none;
        transition: width 0.25s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
    }
    #page-loader-bar.is-active {
        opacity: 1;
    }
</style>

<div id="page-loader-bar" aria-hidden="true"></div>

<script>
(function () {
    if (window.__pageLoaderInitialized) return;
    window.__pageLoaderInitialized = true;

    const bar = document.getElementById('page-loader-bar');
    let progressTimer = null;
    let safetyTimer = null;
    let currentWidth = 0;

    const DOWNLOAD_EXT_REGEX = /\.(pdf|xlsx|xls|csv|zip|rar|7z|doc|docx|ppt|pptx)$/i;

    function showLoader() {
        if (!bar) return;
        clearInterval(progressTimer);
        clearTimeout(safetyTimer);

        currentWidth = 22;
        bar.style.width = currentWidth + '%';
        bar.classList.add('is-active');

        progressTimer = setInterval(() => {
            if (currentWidth < 88) {
                const increment = currentWidth < 50 ? 10 : (currentWidth < 75 ? 4 : 1.5);
                currentWidth = Math.min(88, currentWidth + increment);
                bar.style.width = currentWidth + '%';
            }
        }, 180);

        safetyTimer = setTimeout(() => {
            hideLoader();
        }, 10000);
    }

    function hideLoader() {
        clearInterval(progressTimer);
        clearTimeout(safetyTimer);

        if (bar) {
            if (bar.classList.contains('is-active')) {
                bar.style.width = '100%';
                setTimeout(() => {
                    bar.classList.remove('is-active');
                    setTimeout(() => {
                        bar.style.width = '0%';
                    }, 200);
                }, 150);
            } else {
                bar.style.width = '0%';
            }
        }
    }

    window.PageLoader = { show: showLoader, hide: hideLoader };

    document.addEventListener('click', function (e) {
        if (e.defaultPrevented) return;
        if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;

        const link = e.target.closest('a[href]');
        if (!link) return;
        if (link.hasAttribute('download') || link.hasAttribute('data-no-loading')) return;

        const target = link.getAttribute('target');
        if (target && target !== '_self') return;

        const rawHref = (link.getAttribute('href') || '').trim();
        if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:') || rawHref.startsWith('sms:')) {
            return;
        }

        let parsedUrl;
        try {
            parsedUrl = new URL(link.href, window.location.href);
        } catch (_) {
            return;
        }

        if (parsedUrl.origin !== window.location.origin) return;
        if (parsedUrl.pathname === window.location.pathname && parsedUrl.search === window.location.search && parsedUrl.hash) return;
        if (DOWNLOAD_EXT_REGEX.test(parsedUrl.pathname) || parsedUrl.pathname.endsWith('/template')) return;

        showLoader();
    });

    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented) return;
        const form = e.target;
        if (!form || form.hasAttribute('data-no-loading')) return;

        const target = form.getAttribute('target');
        if (target && target !== '_self') return;

        const action = (form.getAttribute('action') || '').toLowerCase();
        if (action.includes('/export')) return;

        showLoader();
    });

    window.addEventListener('pageshow', function (e) {
        if (e.persisted) hideLoader();
    });
})();
</script>
