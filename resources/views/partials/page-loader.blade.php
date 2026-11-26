{{-- Global Page Navigation Loading Indicator --}}
@php
    $loaderProfile = $siteProfile ?? \App\Models\SchoolProfile::instance();
    $loaderLogoUrl = !empty($loaderProfile?->logo) ? asset('storage/' . $loaderProfile->logo) : null;
    $loaderSchoolName = $loaderProfile?->name ?? 'SDN 2 Karangsari';
@endphp
<style>
    #page-loader-bar {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        width: 0%;
        z-index: 9999999;
        background: linear-gradient(90deg, #38bdf8 0%, #2563eb 50%, #4f46e5 100%);
        box-shadow: 0 0 12px rgba(37, 99, 235, 0.55);
        opacity: 0;
        pointer-events: none;
        transition: width 0.25s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
    }

    #page-loader-bar.is-active {
        opacity: 1;
    }

    #page-loader-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999998;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: rgba(15, 23, 42, 0.25);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.18s ease, visibility 0.18s ease;
    }

    #page-loader-overlay.is-active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    #page-loader-overlay.is-initial {
        background: rgba(248, 250, 253, 0.94);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        transition: opacity 0.32s ease, visibility 0.32s ease;
    }

    #page-loader-overlay.is-initial.is-active {
        transition: none;
    }

    .page-loader-card {
        background: rgba(255, 255, 255, 0.97);
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 1.35rem;
        padding: 1.15rem 1.5rem;
        box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.22), 0 4px 16px -4px rgba(37, 99, 235, 0.14);
        display: flex;
        align-items: center;
        gap: 1rem;
        min-width: 260px;
        max-width: 90vw;
        transform: scale(0.95) translateY(6px);
        transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    #page-loader-overlay.is-active .page-loader-card {
        transform: scale(1) translateY(0);
    }

    .page-loader-spinner {
        position: relative;
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .page-loader-ring {
        position: absolute;
        inset: 0;
        border-radius: 9999px;
        border: 3px solid rgba(37, 99, 235, 0.14);
        border-top-color: #2563eb;
        border-right-color: #0ea5e9;
        animation: pageLoaderSpin 0.8s linear infinite;
    }

    .page-loader-icon {
        width: 42px;
        height: 42px;
        border-radius: 9999px;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        color: #1d4ed8;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .page-loader-logo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .page-loader-fallback {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        color: #1d4ed8;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .page-loader-title {
        font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
        font-size: 0.9375rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
        margin: 0;
    }

    .page-loader-subtitle {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.75rem;
        font-weight: 500;
        color: #64748b;
        line-height: 1.3;
        margin: 0.2rem 0 0 0;
    }

    @keyframes pageLoaderSpin {
        to { transform: rotate(360deg); }
    }
</style>

<div id="page-loader-bar" aria-hidden="true"></div>

<div id="page-loader-overlay" role="status" aria-live="polite" aria-hidden="true">
    <div class="page-loader-card">
        <div class="page-loader-spinner">
            <div class="page-loader-ring"></div>
            <div class="page-loader-icon">
                @if($loaderLogoUrl)
                    <img src="{{ $loaderLogoUrl }}"
                         alt="Logo {{ $loaderSchoolName }}"
                         class="page-loader-logo"
                         onerror="this.style.display='none'; if (this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                    <span class="page-loader-fallback" style="display: none;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </span>
                @else
                    <span class="page-loader-fallback">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </span>
                @endif
            </div>
        </div>
        <div>
            <p id="page-loader-title" class="page-loader-title">Memuat halaman...</p>
            <p class="page-loader-subtitle">{{ $loaderSchoolName }} • Mohon tunggu</p>
        </div>
    </div>
</div>

<script>
(function () {
    if (window.__pageLoaderInitialized) return;
    window.__pageLoaderInitialized = true;

    const bar = document.getElementById('page-loader-bar');
    const overlay = document.getElementById('page-loader-overlay');
    const titleEl = document.getElementById('page-loader-title');

    let progressTimer = null;
    let safetyTimer = null;
    let initialHideTimer = null;
    let currentWidth = 0;
    let initialDone = false;

    const DOWNLOAD_EXT_REGEX = /\.(pdf|xlsx|xls|csv|zip|rar|7z|doc|docx|ppt|pptx)$/i;

    function showLoader(message, isInitial = false) {
        if (!bar || !overlay) return;

        if (titleEl && message) {
            titleEl.textContent = message;
        } else if (titleEl) {
            titleEl.textContent = 'Memuat halaman...';
        }

        clearInterval(progressTimer);
        clearTimeout(safetyTimer);
        clearTimeout(initialHideTimer);

        if (isInitial) {
            overlay.classList.add('is-initial');
        } else {
            initialDone = true;
            overlay.classList.remove('is-initial');
        }

        currentWidth = isInitial ? 28 : 18;
        bar.style.width = currentWidth + '%';
        bar.classList.add('is-active');
        overlay.classList.add('is-active');
        overlay.setAttribute('aria-hidden', 'false');

        progressTimer = setInterval(() => {
            if (currentWidth < 88) {
                const increment = currentWidth < 50 ? 9 : (currentWidth < 75 ? 4 : 1.5);
                currentWidth = Math.min(88, currentWidth + increment);
                bar.style.width = currentWidth + '%';
            }
        }, 180);

        // Fallback agar layar tidak pernah terkunci jika navigasi dibatalkan atau respons berupa file download
        safetyTimer = setTimeout(() => {
            hideLoader();
        }, isInitial ? 4000 : 12000);
    }

    function hideLoader() {
        clearInterval(progressTimer);
        clearTimeout(safetyTimer);
        clearTimeout(initialHideTimer);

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

        if (overlay) {
            overlay.classList.remove('is-active');
            overlay.setAttribute('aria-hidden', 'true');
            setTimeout(() => {
                if (!overlay.classList.contains('is-active')) {
                    overlay.classList.remove('is-initial');
                }
            }, 350);
        }
    }

    window.PageLoader = {
        show: showLoader,
        hide: hideLoader,
    };

    // Tampilkan loading saat pertama kali membuka website (atau saat refresh halaman)
    (function handleInitialVisit() {
        let navType = '';
        try {
            const entries = performance.getEntriesByType && performance.getEntriesByType('navigation');
            if (entries && entries.length > 0) {
                navType = entries[0].type || '';
            }
        } catch (_) {}

        if (navType === 'back_forward') return;

        let isFirstVisit = false;
        try {
            isFirstVisit = !sessionStorage.getItem('sdn2_site_loaded');
            sessionStorage.setItem('sdn2_site_loaded', '1');
        } catch (_) {
            isFirstVisit = true;
        }

        if (!isFirstVisit && navType !== 'reload') return;

        const startedAt = Date.now();
        const minDisplayMs = 450;

        showLoader('Memuat website...', true);

        function finishInitialLoader() {
            if (initialDone) return;
            initialDone = true;

            const elapsed = Date.now() - startedAt;
            const remaining = Math.max(0, minDisplayMs - elapsed);

            initialHideTimer = setTimeout(() => {
                if (overlay && overlay.classList.contains('is-initial')) {
                    hideLoader();
                }
            }, remaining);
        }

        if (document.readyState === 'complete') {
            finishInitialLoader();
        } else {
            window.addEventListener('load', finishInitialLoader, { once: true });
            document.addEventListener('DOMContentLoaded', () => {
                setTimeout(finishInitialLoader, 1600);
            }, { once: true });
        }
    })();

    // Tangani klik tautan navigasi internal
    document.addEventListener('click', function (e) {
        if (e.defaultPrevented) return;
        if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;

        const link = e.target.closest('a[href]');
        if (!link) return;

        if (link.hasAttribute('download') || link.hasAttribute('data-no-loading')) return;

        const target = link.getAttribute('target');
        if (target && target !== '_self') return;

        const rawHref = (link.getAttribute('href') || '').trim();
        if (
            !rawHref ||
            rawHref.startsWith('#') ||
            rawHref.startsWith('javascript:') ||
            rawHref.startsWith('mailto:') ||
            rawHref.startsWith('tel:') ||
            rawHref.startsWith('sms:')
        ) {
            return;
        }

        let parsedUrl;
        try {
            parsedUrl = new URL(link.href, window.location.href);
        } catch (_) {
            return;
        }

        if (parsedUrl.origin !== window.location.origin) return;

        // Abaikan lompatan hash pada halaman yang sama
        if (
            parsedUrl.pathname === window.location.pathname &&
            parsedUrl.search === window.location.search &&
            parsedUrl.hash
        ) {
            return;
        }

        // Abaikan tautan unduhan berkas langsung
        if (
            DOWNLOAD_EXT_REGEX.test(parsedUrl.pathname) ||
            parsedUrl.pathname.endsWith('/template')
        ) {
            return;
        }

        const customText = link.getAttribute('data-loading-text') || 'Membuka halaman...';
        showLoader(customText);
    });

    // Tangani pengiriman formulir (simpan, cari, filter, login, dll.)
    document.addEventListener('submit', function (e) {
        if (e.defaultPrevented) return;

        const form = e.target;
        if (!form || form.hasAttribute('data-no-loading')) return;

        const target = form.getAttribute('target');
        if (target && target !== '_self') return;

        const action = (form.getAttribute('action') || '').toLowerCase();
        if (action.includes('/export')) return;

        const customText = form.getAttribute('data-loading-text') || 'Memproses data...';
        showLoader(customText);
    });

    // Pastikan loader tertutup saat kembali via tombol Back/Forward browser (bfcache)
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
            hideLoader();
        }
    });

    // Tutup loader jika pengguna menekan tombol Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && overlay && overlay.classList.contains('is-active')) {
            hideLoader();
        }
    });
})();
</script>
