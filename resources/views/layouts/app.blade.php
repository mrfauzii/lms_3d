<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} | LMS 3D Teknik Mesin</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo/lms-teknik-mesin-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo/lms-teknik-mesin-icon.png') }}">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.4.0/model-viewer.min.js"></script>

    <!-- Quill.js Rich Text Editor -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <style>
        .dark .ql-toolbar.ql-snow {
            background-color: #1f2937;
            border-color: #374151;
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }
        .ql-toolbar.ql-snow {
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
            border-color: #e5e7eb;
            background-color: #f9fafb;
        }
        .dark .ql-container.ql-snow {
            background-color: #111827;
            border-color: #374151;
            border-bottom-left-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
            color: #f3f4f6;
        }
        .ql-container.ql-snow {
            border-bottom-left-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
            border-color: #e5e7eb;
            font-size: 0.875rem;
        }
        .dark .ql-stroke { stroke: #9ca3af !important; }
        .dark .ql-fill { fill: #9ca3af !important; }
        .dark .ql-picker { color: #d1d5db !important; }
        .dark .ql-picker-options {
            background-color: #1f2937 !important;
            border-color: #374151 !important;
            color: #f3f4f6 !important;
        }
        .dark .ql-editor.ql-blank::before { color: #6b7280 !important; }
        .ql-editor { min-height: 120px; }

        /* Material Description & Rich Text Typography Styling */
        .material-description-content,
        .ql-editor {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            color: #111827 !important;
            font-size: 0.95rem !important;
            line-height: 1.7 !important;
        }

        .material-description-content h1,
        .material-description-content h2,
        .material-description-content h3,
        .material-description-content h4,
        .material-description-content h5,
        .material-description-content h6,
        .ql-editor h1,
        .ql-editor h2,
        .ql-editor h3,
        .ql-editor h4,
        .ql-editor h5,
        .ql-editor h6 {
            font-family: Georgia, Cambria, 'Times New Roman', Times, serif !important;
            color: #991b1b !important; /* Maroon red */
            font-weight: 800 !important;
            margin-top: 1rem !important;
            margin-bottom: 0.5rem !important;
            line-height: 1.3 !important;
            display: block !important;
        }

        .material-description-content h1, .ql-editor h1 { font-size: 1.6rem !important; }
        .material-description-content h2, .ql-editor h2 { font-size: 1.35rem !important; }
        .material-description-content h3, .ql-editor h3 { font-size: 1.18rem !important; }
        .material-description-content h4, .ql-editor h4 { font-size: 1.05rem !important; }

        .material-description-content p,
        .material-description-content li,
        .material-description-content span,
        .ql-editor p,
        .ql-editor li,
        .ql-editor span {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            color: #111827 !important; /* Hitam pekat */
            font-size: 0.95rem !important;
            line-height: 1.7 !important;
        }

        .material-description-content strong,
        .material-description-content b,
        .ql-editor strong,
        .ql-editor b {
            font-weight: 700 !important;
            color: #000000 !important;
        }

        /* Dark Mode Overrides */
        .dark .material-description-content h1,
        .dark .material-description-content h2,
        .dark .material-description-content h3,
        .dark .material-description-content h4,
        .dark .ql-editor h1,
        .dark .ql-editor h2,
        .dark .ql-editor h3 {
            color: #f87171 !important; /* Crimson Red 400 */
        }

        .dark .material-description-content,
        .dark .material-description-content p,
        .dark .material-description-content li,
        .dark .material-description-content span,
        .dark .ql-editor p,
        .dark .ql-editor li,
        .dark .ql-editor span {
            color: #f3f4f6 !important;
        }

        .dark .material-description-content strong,
        .dark .material-description-content b,
        .dark .ql-editor strong,
        .dark .ql-editor b {
            color: #ffffff !important;
        }
    </style>

    <!-- Alpine.js -->
    {{-- <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script> --}}

    <!-- Theme Store -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                init() {
                    const savedTheme = localStorage.getItem('theme');
                    const systemMedia = window.matchMedia('(prefers-color-scheme: dark)');
                    const systemTheme = systemMedia.matches ? 'dark' : 'light';
                    
                    this.theme = savedTheme || systemTheme;
                    this.updateTheme();

                    try {
                        systemMedia.addEventListener('change', (e) => {
                            if (!localStorage.getItem('theme')) {
                                this.theme = e.matches ? 'dark' : 'light';
                                this.updateTheme();
                            }
                        });
                    } catch (err) {
                        console.error('Theme media query listener error:', err);
                    }
                },
                theme: 'light',
                toggle() {
                    this.theme = this.theme === 'light' ? 'dark' : 'light';
                    localStorage.setItem('theme', this.theme);
                    this.updateTheme();
                },
                resetToSystem() {
                    localStorage.removeItem('theme');
                    const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                    this.theme = systemTheme;
                    this.updateTheme();
                },
                updateTheme() {
                    const html = document.documentElement;
                    const body = document.body;
                    if (this.theme === 'dark') {
                        html.classList.add('dark');
                        body.classList.add('dark', 'bg-gray-900');
                    } else {
                        html.classList.remove('dark');
                        body.classList.remove('dark', 'bg-gray-900');
                    }
                }
            });

            Alpine.store('sidebar', {
                // Initialize based on screen size
                isExpanded: window.innerWidth >= 1280, // true for desktop, false for mobile
                isMobileOpen: false,
                isHovered: false,

                toggleExpanded() {
                    this.isExpanded = !this.isExpanded;
                    // When toggling desktop sidebar, ensure mobile menu is closed
                    this.isMobileOpen = false;
                },

                toggleMobileOpen() {
                    this.isMobileOpen = !this.isMobileOpen;
                    // Don't modify isExpanded when toggling mobile menu
                },

                setMobileOpen(val) {
                    this.isMobileOpen = val;
                },

                setHovered(val) {
                    // Only allow hover effects on desktop when sidebar is collapsed
                    if (window.innerWidth >= 1280 && !this.isExpanded) {
                        this.isHovered = val;
                    }
                }
            });
        });
    </script>

    <!-- Apply dark mode immediately to prevent flash -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme');
            const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            const theme = savedTheme || systemTheme;
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
    
</head>

<body
    x-data="{ 'loaded': true}"
    x-init="$store.sidebar.isExpanded = window.innerWidth >= 1280;
    const checkMobile = () => {
        if (window.innerWidth < 1280) {
            $store.sidebar.setMobileOpen(false);
            $store.sidebar.isExpanded = false;
        } else {
            $store.sidebar.isMobileOpen = false;
            $store.sidebar.isExpanded = true;
        }
    };
    window.addEventListener('resize', checkMobile);">

    {{-- preloader --}}
    <x-common.preloader/>
    {{-- preloader end --}}

    <div class="min-h-screen xl:flex">
        @include('layouts.backdrop')
        @include('layouts.sidebar')

        <div class="flex-1 transition-[margin] duration-300 ease-in-out"
            :class="{
                'xl:ml-[290px]': $store.sidebar.isExpanded || $store.sidebar.isHovered,
                'xl:ml-[90px]': !$store.sidebar.isExpanded && !$store.sidebar.isHovered,
                'ml-0': $store.sidebar.isMobileOpen
            }">
            <!-- app header start -->
            @include('layouts.app-header')
            <!-- app header end -->
            <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
                <main id="main-content" class="transition-opacity duration-200">
                    @yield('content')
                </main>
            </div>
        </div>

    <!-- Top SPA Progress Bar -->
    <div id="spa-progress-bar" class="fixed top-0 left-0 right-0 h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 z-[100001] transition-all duration-300 pointer-events-none opacity-0 w-0"></div>

    <!-- Global Confirmation Modal Component -->
    <x-ui.confirm-modal />

    <!-- Global Floating Toast Notification Component -->
    <x-ui.toast />

</body>

@stack('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const progressBar = document.getElementById('spa-progress-bar');
        const mainContent = document.getElementById('main-content');

        function startProgress() {
            if (!progressBar) return;
            progressBar.style.opacity = '1';
            progressBar.style.width = '30%';
            setTimeout(() => {
                if (progressBar.style.opacity === '1') progressBar.style.width = '70%';
            }, 150);
        }

        function finishProgress() {
            if (!progressBar) return;
            progressBar.style.width = '100%';
            setTimeout(() => {
                progressBar.style.opacity = '0';
                setTimeout(() => {
                    progressBar.style.width = '0%';
                }, 300);
            }, 200);
        }

        window.loadSpaPage = async function(url, pushState = true) {
            startProgress();
            if (mainContent) mainContent.style.opacity = '0.4';

            try {
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-SPA-Request': 'true'
                    }
                });

                if (response.redirected) {
                    url = response.url;
                }

                const htmlText = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(htmlText, 'text/html');

                const newMain = doc.getElementById('main-content');
                if (newMain && mainContent) {
                    mainContent.innerHTML = newMain.innerHTML;
                    document.title = doc.title || document.title;

                    if (pushState && window.location.href !== url) {
                        history.pushState({ url: url }, '', url);
                    }

                    // Re-initialize Alpine JS on newly injected main content
                    if (window.Alpine) {
                        window.Alpine.initTree(mainContent);
                    }

                    window.dispatchEvent(new CustomEvent('spa-navigated'));
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    // Fallback if no #main-content found
                    window.location.href = url;
                }
            } catch (err) {
                console.error('SPA Navigation Error:', err);
                window.location.href = url;
            } finally {
                if (mainContent) mainContent.style.opacity = '1';
                finishProgress();
            }
        };

        // Intercept link clicks for SPA Navigation
        let lastLocationPath = window.location.pathname + window.location.search;

        document.body.addEventListener('click', function(e) {
            const link = e.target.closest('a[href]');
            if (!link) return;

            const href = link.getAttribute('href');
            if (!href || href.startsWith('javascript:') || link.hasAttribute('download') || link.getAttribute('target') === '_blank' || link.hasAttribute('data-no-spa')) {
                return;
            }

            // Handle Anchor / Hash links (e.g. href="#test-section") directly with Smooth Scroll
            if (href.startsWith('#')) {
                e.preventDefault();
                const targetId = href.substring(1);
                if (!targetId) return;
                const targetEl = document.getElementById(targetId);
                if (targetEl) {
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    history.pushState(null, '', href);
                }
                return;
            }

            // Check if same origin
            if (link.origin === window.location.origin) {
                const linkUrl = new URL(link.href, window.location.origin);
                // If link points to current page with a hash (e.g. /student/dashboard#test-section)
                if (linkUrl.pathname === window.location.pathname && linkUrl.hash) {
                    e.preventDefault();
                    const targetId = linkUrl.hash.substring(1);
                    const targetEl = document.getElementById(targetId);
                    if (targetEl) {
                        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        history.pushState(null, '', linkUrl.hash);
                    }
                    return;
                }

                e.preventDefault();
                window.loadSpaPage(link.href);
            }
        });

        // Intercept browser back/forward buttons
        window.addEventListener('popstate', function(e) {
            const currentPath = window.location.pathname + window.location.search;
            if (currentPath === lastLocationPath) {
                // Hash change on same page - smooth scroll to hash target if present
                if (window.location.hash) {
                    const targetId = window.location.hash.substring(1);
                    const targetEl = document.getElementById(targetId);
                    if (targetEl) {
                        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
                return;
            }
            lastLocationPath = currentPath;
            window.loadSpaPage(window.location.href, false);
        });

        // Global AJAX Form Submitter & Confirmation Interceptor
        document.body.addEventListener('submit', async function(e) {
            const form = e.target;
            if (!form) return;

            // Intercept forms with native confirm in onsubmit attribute or data-confirm
            const onsubmitAttr = form.getAttribute('onsubmit') || '';
            const dataConfirm = form.getAttribute('data-confirm');
            
            if (!form.dataset.confirmed && (onsubmitAttr.includes('confirm(') || dataConfirm)) {
                e.preventDefault();
                e.stopImmediatePropagation();

                let confirmMsg = dataConfirm;
                if (!confirmMsg && onsubmitAttr.includes('confirm(')) {
                    const match = onsubmitAttr.match(/confirm\s*\(\s*['"]([^'"]+)['"]\s*\)/);
                    if (match && match[1]) {
                        confirmMsg = match[1];
                    }
                }
                confirmMsg = confirmMsg || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';

                const isDelete = confirmMsg.toLowerCase().includes('hapus') || confirmMsg.toLowerCase().includes('delete') || confirmMsg.toLowerCase().includes('lepas');
                const title = form.getAttribute('data-confirm-title') || (isDelete ? 'Konfirmasi Hapus' : 'Konfirmasi Tindakan');
                const type = form.getAttribute('data-confirm-type') || (isDelete ? 'danger' : 'primary');

                window.dispatchEvent(new CustomEvent('open-confirm-modal', {
                    detail: {
                        title: title,
                        message: confirmMsg,
                        type: type,
                        confirmText: isDelete ? 'Ya, Hapus' : 'Ya, Lanjutkan',
                        cancelText: 'Batal',
                        form: form
                    }
                }));
                return;
            }

            // Clear dataset confirmed flag
            delete form.dataset.confirmed;

            if (form.hasAttribute('data-no-ajax')) return;

            // Only intercept forms with data-ajax-form attribute or POST/PUT/DELETE forms
            if (!form.hasAttribute('data-ajax-form') && form.method.toUpperCase() === 'GET') {
                return;
            }

            e.preventDefault();
            startProgress();

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<svg class="animate-spin h-4 w-4 text-current inline mr-1" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...';
            }

            const formData = new FormData(form);
            const action = form.action || window.location.href;
            const method = (form.method || 'POST').toUpperCase();

            try {
                const response = await fetch(action, {
                    method: method,
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json, text/html'
                    }
                });

                const contentType = response.headers.get('content-type') || '';

                if (contentType.includes('application/json')) {
                    const resData = await response.json();
                    
                    // Trigger notification toast
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: {
                            type: response.ok ? (resData.type || 'success') : 'danger',
                            title: response.ok ? 'Berhasil' : 'Gagal',
                            message: resData.message || resData.error || (response.ok ? 'Data berhasil diperbarui!' : 'Terjadi kesalahan.')
                        }
                    }));

                    if (response.ok) {
                        // Close any open Alpine modals
                        document.querySelectorAll('[x-data]').forEach(el => {
                            if (el.__x && el.__x.$data) {
                                if ('open' in el.__x.$data) el.__x.$data.open = false;
                                if ('showCreateModal' in el.__x.$data) el.__x.$data.showCreateModal = false;
                                if ('showEditModal' in el.__x.$data) el.__x.$data.showEditModal = false;
                                if ('showResetPasswordModal' in el.__x.$data) el.__x.$data.showResetPasswordModal = false;
                                if ('showInviteModal' in el.__x.$data) el.__x.$data.showInviteModal = false;
                            }
                        });

                        // Reload partial page content seamlessly
                        if (resData.redirect) {
                            window.loadSpaPage(resData.redirect);
                        } else {
                            window.loadSpaPage(window.location.href, false);
                        }
                    }
                } else {
                    // HTML response or redirect
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: {
                            type: 'success',
                            title: 'Berhasil',
                            message: 'Tindakan berhasil dilaksanakan!'
                        }
                    }));
                    const targetUrl = response.redirected ? response.url : window.location.href;
                    window.loadSpaPage(targetUrl, response.redirected ? true : false);
                }
            } catch (err) {
                console.error('AJAX Form Submission Error:', err);
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: {
                        type: 'danger',
                        title: 'Gagal',
                        message: 'Koneksi bermasalah atau terjadi kesalahan server.'
                    }
                }));
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHtml;
                }
                finishProgress();
            }
        });
    });
</script>

</html>
