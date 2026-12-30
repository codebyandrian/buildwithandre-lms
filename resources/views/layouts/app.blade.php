<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BuildWithAndre — Belajar Coding & Bangun Portofolio Nyata')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Quill Rich Text Editor (Gratis, Tanpa API Key) -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Styling Code Block ala Terminal / SS1 untuk Quill Editor & Halaman Belajar */
        .ql-editor .ql-code-block-container,
        .ql-editor pre.ql-syntax,
        .ql-editor pre {
            background-color: #18202c !important;
            /* Warna dark slate persis SS1 */
            color: #f8fafc !important;
            padding: 1rem 1.25rem !important;
            border-radius: 0.75rem !important;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;
            font-size: 0.85rem !important;
            line-height: 1.6 !important;
            margin: 0.75rem 0 !important;
            overflow-x: auto !important;
            border: 1px solid #2d3748 !important;
        }

        /* Styling inline code (misal: `composer -V` di tengah kalimat) */
        .ql-editor code {
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 0.15rem 0.4rem;
            border-radius: 0.375rem;
            font-size: 0.85em;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
</head>

<body
    class="bg-[#F8FAFC] text-slate-800 min-h-screen flex flex-col antialiased selection:bg-blue-600 selection:text-white">

    <!-- Toast Notification -->
    <div id="toast"
        class="fixed bottom-6 right-6 z-50 hidden transform transition-all duration-300 translate-y-4 opacity-0">
        <div id="toast-box"
            class="px-5 py-3.5 rounded-2xl shadow-lg border text-sm font-medium flex items-center gap-3 bg-white border-slate-200 text-slate-800">
            <span id="toast-icon"></span>
            <span id="toast-msg"></span>
        </div>
    </div>

    @unless(View::hasSection('hide_chrome'))
        <!-- Full-Width Modern Glassmorphism Navbar -->
        <nav
            class="sticky top-0 z-40 w-full bg-white/80 backdrop-blur-lg border-b border-slate-200/70 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">

                <!-- Brand Logo -->
                <a href="/" class="flex items-center gap-3 group">
                    <div
                        class="w-10 h-10 rounded-full overflow-hidden bg-slate-950 ring-2 ring-blue-500/30 shadow-sm group-hover:ring-blue-500/60 transition">
                        <img src="{{ asset('images/logo.png') }}" alt="BuildWithAndre Logo"
                            class="w-full h-full object-cover scale-110 group-hover:scale-125 transition duration-300">
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-slate-900">
                        BuildWith<span class="text-blue-600">Andre</span>
                    </span>
                </a>

                <!-- Navigation Links (Clean Underline Style) -->
                <div class="hidden md:flex items-center gap-8 text-sm font-semibold">
                    <a href="/" data-nav="/" class="nav-link relative py-7 text-slate-600 hover:text-blue-600 transition">
                        Beranda
                        <span
                            class="nav-indicator hidden absolute bottom-0 left-0 right-0 h-0.5 bg-blue-600 rounded-full"></span>
                    </a>
                    <a href="/courses" data-nav="/courses"
                        class="nav-link relative py-7 text-slate-600 hover:text-blue-600 transition">
                        Katalog Kelas
                        <span
                            class="nav-indicator hidden absolute bottom-0 left-0 right-0 h-0.5 bg-blue-600 rounded-full"></span>
                    </a>
                    <a href="/verify" data-nav="/verify"
                        class="nav-link relative py-7 text-slate-600 hover:text-blue-600 transition">
                        Cek Sertifikat
                        <span
                            class="nav-indicator hidden absolute bottom-0 left-0 right-0 h-0.5 bg-blue-600 rounded-full"></span>
                    </a>
                    <a href="/docs/api" target="_blank"
                        class="py-7 text-slate-400 hover:text-slate-800 transition flex items-center gap-1">
                        <span>API Docs</span>
                        <span class="text-xs">↗</span>
                    </a>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-3 text-sm font-semibold">
                    <div id="nav-guest" class="flex items-center gap-3">
                        <a href="/login" class="px-4 py-2.5 text-slate-700 hover:text-blue-600 transition">
                            Masuk
                        </a>
                        <a href="/register"
                            class="px-5 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 shadow-sm shadow-blue-600/20 transition">
                            Mulai Belajar
                        </a>
                    </div>

                    <div id="nav-auth" class="hidden flex items-center gap-3">
                        <a id="nav-mentor" href="/mentor"
                            class="hidden px-4 py-2.5 bg-slate-900 text-white rounded-xl hover:bg-slate-800 transition">
                            Mentor Studio
                        </a>
                        <a href="/dashboard"
                            class="px-4 py-2.5 bg-blue-50 text-blue-700 rounded-xl hover:bg-blue-100 transition flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            <span id="nav-username">Dashboard</span>
                        </a>
                        <button onclick="logout()"
                            class="px-3.5 py-2.5 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-xl transition">
                            Keluar
                        </button>
                    </div>
                </div>
            </div>
        </nav>
    @endunless

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    @unless(View::hasSection('hide_chrome'))
        <!-- Modern Dark Tech Footer -->
        <footer class="relative bg-slate-950 text-slate-300 border-t border-slate-800/90 mt-0 overflow-hidden">
            <!-- Top Neon Gradient Line & Subtle Glow -->
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-blue-500/60 to-transparent">
            </div>
            <div
                class="absolute -bottom-24 left-1/2 -translate-x-1/2 w-[500px] h-48 bg-blue-600/10 rounded-full blur-3xl pointer-events-none">
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-slate-800/80">

                    <!-- Brand & Description -->
                    <div class="md:col-span-5">
                        <a href="/" class="inline-flex items-center gap-3 group mb-4">
                            <div
                                class="w-10 h-10 rounded-full overflow-hidden bg-slate-900 ring-2 ring-blue-500/40 shadow-md group-hover:ring-blue-400 transition">
                                <img src="{{ asset('images/logo.png') }}" alt="BuildWithAndre Logo"
                                    class="w-full h-full object-cover scale-110 group-hover:scale-125 transition duration-300">
                            </div>
                            <span class="text-xl font-extrabold tracking-tight text-white">
                                BuildWith<span class="text-blue-400">Andre</span>
                            </span>
                        </a>
                        <p class="text-sm text-slate-400 max-w-sm leading-relaxed">
                            Platform pembelajaran pemrograman berbasis studi kasus nyata. Bangun aplikasi dari nol, pantau
                            progres belajar secara real-time, dan raih sertifikat kelulusan resmi.
                        </p>

                        <!-- System Status Pill -->
                        <div
                            class="mt-6 inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-slate-900 border border-slate-800 text-xs font-medium text-slate-300">
                            <span class="relative flex h-2 w-2">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            <span>REST API v1 & Auto-Certificate Active</span>
                        </div>
                    </div>

                    <!-- Column 1: Navigasi -->
                    <div class="md:col-span-2">
                        <h4 class="font-bold text-white text-xs uppercase tracking-wider mb-4">Platform</h4>
                        <ul class="space-y-2.5 text-sm text-slate-400">
                            <li><a href="/" class="hover:text-blue-400 transition">Beranda</a></li>
                            <li><a href="/courses" class="hover:text-blue-400 transition">Katalog Kelas</a></li>
                            <li><a href="/verify" class="hover:text-blue-400 transition">Cek Sertifikat</a></li>
                        </ul>
                    </div>

                    <!-- Column 2: Workspace -->
                    <div class="md:col-span-2">
                        <h4 class="font-bold text-white text-xs uppercase tracking-wider mb-4">Workspace</h4>
                        <ul class="space-y-2.5 text-sm text-slate-400">
                            <li><a href="/dashboard" class="hover:text-blue-400 transition">Dashboard Siswa</a></li>
                            <li><a href="/mentor" class="hover:text-blue-400 transition">Mentor Studio</a></li>
                            <li><a href="/login" class="hover:text-blue-400 transition">Masuk Akun</a></li>
                        </ul>
                    </div>

                    <!-- Column 3: Developer & API -->
                    <div class="md:col-span-3">
                        <h4 class="font-bold text-white text-xs uppercase tracking-wider mb-4">Developer & API</h4>
                        <ul class="space-y-3 text-sm text-slate-400">
                            <li>
                                <a href="/docs/api" target="_blank"
                                    class="inline-flex items-center gap-1.5 text-blue-400 hover:text-blue-300 font-semibold transition">
                                    <span>OpenAPI / Scramble Docs</span>
                                    <span class="text-xs">↗</span>
                                </a>
                            </li>
                            <li class="pt-1 flex flex-wrap gap-2">
                                <span
                                    class="text-[11px] bg-slate-900 border border-slate-800 text-slate-300 px-2.5 py-1 rounded-lg font-mono">Laravel
                                    13</span>
                                <span
                                    class="text-[11px] bg-slate-900 border border-slate-800 text-slate-300 px-2.5 py-1 rounded-lg font-mono">Sanctum</span>
                                <span
                                    class="text-[11px] bg-slate-900 border border-slate-800 text-slate-300 px-2.5 py-1 rounded-lg font-mono">DomPDF</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Copyright -->
                <div class="pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-3">
                    <p>© {{ date('Y') }} <span class="text-slate-300 font-semibold">BuildWithAndre Academy</span>. All
                        rights reserved.</p>
                    <p>Designed & Engineered by <span class="text-slate-300 font-semibold">Ahmad Andrian Fitzal
                            Rahman</span></p>
                </div>
            </div>
        </footer>
    @endunless

    <script>
        const API_BASE = '/api';

        function getToken() { return localStorage.getItem('bwa_token'); }
        function getUser() {
            try { return JSON.parse(localStorage.getItem('bwa_user')); } catch { return null; }
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const box = document.getElementById('toast-box');
            const icon = document.getElementById('toast-icon');
            const msg = document.getElementById('toast-msg');

            msg.textContent = message;
            if (type === 'error') {
                box.className = 'px-5 py-3.5 rounded-2xl shadow-lg border text-sm font-medium flex items-center gap-3 bg-red-50 border-red-200 text-red-700';
                icon.textContent = '✕';
            } else {
                box.className = 'px-5 py-3.5 rounded-2xl shadow-lg border text-sm font-medium flex items-center gap-3 bg-emerald-50 border-emerald-200 text-emerald-800';
                icon.textContent = '✓';
            }

            toast.classList.remove('hidden');
            setTimeout(() => {
                toast.classList.remove('translate-y-4', 'opacity-0');
            }, 10);

            setTimeout(() => {
                toast.classList.add('translate-y-4', 'opacity-0');
                setTimeout(() => toast.classList.add('hidden'), 300);
            }, 3500);
        }

        async function apiFetch(endpoint, options = {}) {
            const isFormData = options.body instanceof FormData;
            const headers = {
                'Accept': 'application/json',
                ...(isFormData ? {} : { 'Content-Type': 'application/json' }),
                ...(options.headers || {})
            };
            const token = getToken();
            if (token) headers['Authorization'] = `Bearer ${token}`;
            return await fetch(`${API_BASE}${endpoint}`, { ...options, headers });
        }

        async function logout() {
            await apiFetch('/auth/logout', { method: 'POST' });
            localStorage.removeItem('bwa_token');
            localStorage.removeItem('bwa_user');
            window.location.replace('/login');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const user = getUser();
            if (getToken() && user) {
                document.getElementById('nav-guest')?.classList.add('hidden');
                document.getElementById('nav-auth')?.classList.remove('hidden');

                const usernameEl = document.getElementById('nav-username');
                if (usernameEl) usernameEl.textContent = user.name.split(' ')[0];

                if (user.role === 'mentor' || user.role === 'admin') {
                    document.getElementById('nav-mentor')?.classList.remove('hidden');
                }
            }

            const currentPath = window.location.pathname;
            document.querySelectorAll('.nav-link').forEach(link => {
                const target = link.getAttribute('data-nav');
                if (currentPath === target || (target !== '/' && currentPath.startsWith(target))) {
                    link.classList.remove('text-slate-600');
                    link.classList.add('text-blue-600');
                    link.querySelector('.nav-indicator')?.classList.remove('hidden');
                }
            });
        });

        // Paksa cek ulang status login jika halaman dibuka lewat tombol Back/Forward browser
        window.addEventListener('pageshow', function (event) {
            const path = window.location.pathname;
            const token = getToken();

            // Jika halaman privat (/mentor, /dashboard, /learn) dibuka tapi token sudah hilang -> lempar ke /login
            if (!token && (path.startsWith('/mentor') || path.startsWith('/dashboard') || path.startsWith('/learn'))) {
                window.location.replace('/login');
                return;
            }

            // Jika dibuka dari cache browser (event.persisted) pada halaman privat, muat ulang agar data selalu fresh
            if (event.persisted && (path.startsWith('/mentor') || path.startsWith('/dashboard') || path.startsWith('/learn'))) {
                window.location.reload();
            }
        });
    </script>
    @stack('scripts')
</body>

</html>