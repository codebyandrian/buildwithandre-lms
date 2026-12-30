<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mentor Studio — BuildWithAndre')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background-color: #F5F7FA; color: #1D1D1F; }
    </style>
</head>
<body class="bg-[#F5F7FA] text-[#1D1D1F] antialiased">

    <!-- Mobile Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleMentorSidebar()" class="fixed inset-0 bg-slate-950/40 backdrop-blur-xs z-30 hidden lg:hidden"></div>

    <div class="min-h-screen flex">
        <!-- Dedicated iPadOS / macOS Mentor Sidebar -->
        <aside id="mentor-sidebar" class="fixed inset-y-0 left-0 z-40 w-72 bg-white/95 backdrop-blur-xl border-r border-slate-200/80 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200">
            <div>
                <!-- Brand Header -->
                <div class="px-6 py-6 border-b border-slate-100 flex items-center justify-between">
                    <a href="/mentor" class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-slate-950 ring-2 ring-[#0071E3] shadow-md shadow-[#0071E3]/25 overflow-hidden flex items-center justify-center shrink-0">
                            <img src="/images/logo.png" alt="Logo" class="w-full h-full object-cover" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <span class="hidden text-white font-bold text-base">B</span>
                        </div>
                        <div>
                            <div class="font-bold text-base tracking-tight text-[#1D1D1F]">
                                BuildWith<span class="text-[#0071E3]">Andre</span>
                            </div>
                            <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-[#0071E3] bg-[#0071E3]/10 px-2 py-0.5 rounded-full mt-0.5">
                                Mentor Studio
                            </span>
                        </div>
                    </a>
                    <button onclick="toggleMentorSidebar()" class="lg:hidden text-slate-400 hover:text-slate-700 text-lg font-bold px-2">×</button>
                </div>

                <!-- Sidebar Navigation Menu -->
                <div class="px-4 py-6">
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-[#86868B] mb-3">Workspace Mentor</p>
                    <nav class="space-y-1.5" id="mentor-nav">
                        <button type="button" onclick="switchMentorTab('overview')" data-tab="overview"
                            class="mentor-nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition {{ request()->is('mentor/projects*') ? 'text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F]' : 'bg-[#0071E3] text-white shadow-sm shadow-[#0071E3]/25' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            <span>Ringkasan Studio</span>
                        </button>

                        <button type="button" onclick="switchMentorTab('courses')" data-tab="courses"
                            class="mentor-nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F]">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <span>Kelola Kelas Saya</span>
                        </button>

                        <button type="button" onclick="switchMentorTab('curriculum')" data-tab="curriculum"
                            class="mentor-nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F]">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            <span>Kurikulum & Materi</span>
                        </button>

                        <button onclick="switchMentorTab('students')" data-tab="students"
    class="mentor-nav-btn w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F]">
    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
    </svg>
    <span>Peserta Kelas</span>
</button>
<a href="/mentor/projects"
    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition {{ request()->is('mentor/projects*') ? 'bg-[#0071E3] text-white shadow-sm shadow-[#0071E3]/25' : 'text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F]' }}">
    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    <span>Review Project</span>
</a>

        
                    </nav>

                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-[#86868B] mt-7 mb-3">Akses Cepat</p>
                    <div class="space-y-1">
                        <a href="/courses" target="_blank" class="flex items-center justify-between px-4 py-2.5 rounded-2xl text-xs font-semibold text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#0071E3] transition">
                            <span>Lihat Katalog Publik</span>
                            <span>↗</span>
                        </a>
                        <a href="/verify" target="_blank" class="flex items-center justify-between px-4 py-2.5 rounded-2xl text-xs font-semibold text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#0071E3] transition">
                            <span>Portal Cek Sertifikat</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mentor Profile & Logout Footer -->
            <div class="p-4 border-t border-slate-100">
                <div class="p-3.5 rounded-2xl bg-[#F5F7FA] mb-2.5">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#34C759] shrink-0"></span>
                        <p id="sidebar-mentor-name" class="text-xs font-bold text-[#1D1D1F] truncate">Memuat Mentor...</p>
                    </div>
                    <p id="sidebar-mentor-email" class="text-[11px] text-[#86868B] truncate mt-0.5 pl-5">-</p>
                </div>
                <button onclick="mentorLogout()" class="w-full py-2.5 px-4 rounded-2xl text-xs font-semibold text-[#FF3B30] hover:bg-[#FF3B30]/10 transition text-center cursor-pointer">
                    Keluar dari Studio
                </button>
            </div>
        </aside>

        <!-- Main Workspace Content -->
        <div class="flex-1 lg:pl-72 flex flex-col min-w-0">
            <!-- Top Mobile / Context Header -->
            <header class="sticky top-0 z-20 bg-white/80 backdrop-blur-xl border-b border-slate-200/70 px-4 sm:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button onclick="toggleMentorSidebar()" class="lg:hidden p-2 rounded-xl bg-[#F5F7FA] text-[#1D1D1F] font-bold text-sm">
                        ☰
                    </button>
                    <div>
                        <h2 id="topbar-title" class="text-base sm:text-lg font-bold text-[#1D1D1F] tracking-tight">Ringkasan Studio</h2>
                        <p class="text-xs text-[#86868B] hidden sm:block">Kelola kelas, struktur bab, dan materi pembelajaran BuildWithAndre</p>
                    </div>
                </div>

                <button onclick="openCreateCourseModal()" class="px-4 sm:px-5 py-2.5 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold shadow-sm shadow-[#0071E3]/25 transition cursor-pointer">
                    + Buat Kelas Baru
                </button>
            </header>

            <main class="flex-1 p-4 sm:p-8 max-w-6xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- iOS Toast Notification -->
    <div id="toast-box" class="fixed bottom-6 right-6 z-50 hidden">
        <div id="toast-msg" class="px-5 py-3.5 rounded-2xl bg-slate-900/95 backdrop-blur-md text-white text-xs font-semibold shadow-xl border border-white/10"></div>
    </div>

    <script>
        function getToken() {
            return localStorage.getItem('bwa_token') || localStorage.getItem('token');
        }

        async function apiFetch(endpoint, options = {}) {
            const token = getToken();
            const isFormData = options.body instanceof FormData;
            const headers = {
                'Accept': 'application/json',
                ...(isFormData ? {} : { 'Content-Type': 'application/json' }),
                ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
                ...(options.headers || {})
            };
            return fetch(`/api${endpoint}`, { ...options, headers });
        }

        function showToast(message, type = 'success') {
            const box = document.getElementById('toast-box');
            const msg = document.getElementById('toast-msg');
            msg.textContent = message;
            msg.className = `px-5 py-3.5 rounded-2xl text-xs font-semibold shadow-xl backdrop-blur-md border ${
                type === 'error'
                    ? 'bg-[#FF3B30] text-white border-red-400/30'
                    : 'bg-slate-900/95 text-white border-white/10'
            }`;
            box.classList.remove('hidden');
            setTimeout(() => box.classList.add('hidden'), 3000);
        }

        function toggleMentorSidebar() {
            document.getElementById('mentor-sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebar-backdrop').classList.toggle('hidden');
        }

        async function mentorLogout() {
            try { await apiFetch('/auth/logout', { method: 'POST' }); } catch (e) {}
            localStorage.removeItem('bwa_token');
            localStorage.removeItem('bwa_user');
            localStorage.removeItem('token');
            window.location.replace('/login');
        }
        
        // Guard Role Mentor
        document.addEventListener('DOMContentLoaded', async () => {
            if (!getToken()) {
                window.location.href = '/login';
                return;
            }
            const res = await apiFetch('/auth/me');
            if (!res.ok) {
                window.location.href = '/login';
                return;
            }
            const json = await res.json();
            const user = json.data || json;
            if (user.role !== 'mentor' && user.role !== 'admin') {
                window.location.href = '/dashboard';
                return;
            }
            document.getElementById('sidebar-mentor-name').textContent = user.name;
            document.getElementById('sidebar-mentor-email').textContent = user.email;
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