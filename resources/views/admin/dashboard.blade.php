<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — BuildWithAndre</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F5F7FA] text-[#1D1D1F] min-h-screen font-sans antialiased">

<div class="flex min-h-screen relative">
    <!-- Mobile Backdrop Overlay -->
    <div id="sidebar-overlay" onclick="toggleAdminSidebar()"
        class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-30 hidden lg:hidden"></div>

    <!-- Sidebar (Slide-over di Mobile, Sticky di Desktop) -->
    <aside id="admin-sidebar"
        class="fixed lg:sticky top-0 left-0 z-40 w-64 bg-white border-r border-slate-200/80 p-5 flex flex-col justify-between shrink-0 h-screen -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">
        <div>
            <!-- Brand + Tombol Close (Mobile) -->
            <div class="flex items-center justify-between px-2 mb-8">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full overflow-hidden bg-slate-950 ring-2 ring-[#0071E3]/25 shrink-0">
                        <img src="{{ asset('images/logo.png') }}" alt="BuildWithAndre" class="w-full h-full object-cover scale-110">
                    </div>
                    <div>
                        <h1 class="text-base font-extrabold tracking-tight leading-none">
                            BuildWith<span class="text-[#0071E3]">Andre</span>
                        </h1>
                        <span class="inline-block mt-1 px-2 py-0.5 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-[9px] font-extrabold uppercase tracking-wider">
                            Admin Panel
                        </span>
                    </div>
                </div>
                <button onclick="toggleAdminSidebar()" class="lg:hidden p-1.5 rounded-lg text-[#6E6E73] hover:bg-[#F5F7FA]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Workspace Menu -->
            <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-[#86868B]">Workspace Admin</p>
            <nav class="space-y-1.5">
                <button data-tab="overview" onclick="switchAdminTab('overview'); closeAdminSidebarOnMobile()"
                    class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold transition bg-[#0071E3] text-white shadow-sm shadow-[#0071E3]/25 cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    Ringkasan Platform
                </button>
                <button data-tab="categories" onclick="switchAdminTab('categories'); closeAdminSidebarOnMobile()"
                    class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold transition text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F] cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    Kategori Kelas
                </button>
                <button data-tab="courses" onclick="switchAdminTab('courses'); closeAdminSidebarOnMobile()"
                    class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold transition text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F] cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Semua Kelas
                </button>
                <button data-tab="students" onclick="switchAdminTab('students'); closeAdminSidebarOnMobile()"
                    class="admin-nav-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-sm font-semibold transition text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F] cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Daftar Student
                </button>
            </nav>

            <!-- Quick Links -->
            <p class="px-3 mt-7 mb-2 text-[10px] font-bold uppercase tracking-widest text-[#86868B]">Akses Cepat</p>
            <div class="space-y-1">
                <a href="/courses" class="flex items-center justify-between px-3.5 py-2 rounded-xl text-xs font-semibold text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F] transition">
                    <span>Lihat Katalog Publik</span>
                    <svg class="w-3.5 h-3.5 text-[#86868B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9" />
                    </svg>
                </a>
                <a href="/verify" class="flex items-center justify-between px-3.5 py-2 rounded-xl text-xs font-semibold text-[#6E6E73] hover:bg-[#F5F7FA] hover:text-[#1D1D1F] transition">
                    <span>Portal Cek Sertifikat</span>
                    <svg class="w-3.5 h-3.5 text-[#86868B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Profile & Logout -->
        <div class="pt-4 border-t border-slate-100">
            <div class="px-3 py-2.5 rounded-2xl bg-[#F5F7FA] mb-2">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <p id="admin-name" class="text-xs font-bold text-[#1D1D1F] truncate">Admin BuildWithAndre</p>
                </div>
                <p id="admin-email" class="text-[11px] text-[#86868B] truncate pl-4 mt-0.5">admin@buildwithandre.test</p>
            </div>
            <button onclick="adminLogout()" class="w-full text-center py-2 text-xs font-semibold text-red-500 hover:text-red-600 hover:bg-red-50 rounded-xl transition cursor-pointer">
                Keluar dari Panel
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-9 max-w-6xl mx-auto w-full">
        <!-- Topbar -->
        <header class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <!-- Tombol Hamburger (Mobile Only) -->
                <button onclick="toggleAdminSidebar()" class="lg:hidden p-2 rounded-xl bg-white border border-slate-200/80 text-[#1D1D1F] shadow-2xs shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <h2 id="topbar-title" class="text-lg sm:text-xl font-bold tracking-tight text-[#1D1D1F]">Ringkasan Platform</h2>
                    <p class="text-xs text-[#86868B] mt-0.5">Kelola data master kategori dan seluruh kelas BuildWithAndre</p>
                </div>
            </div>
            <button onclick="focusCategoryForm()" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold shadow-sm shadow-[#0071E3]/25 transition cursor-pointer">
                + Kelola Kategori
            </button>
        </header>

        <!-- Sliced Tabs -->
        @include('admin.partials.overview')
        @include('admin.partials.categories')
        @include('admin.partials.courses')
        @include('admin.partials.students')
    </main>
</div>

@include('admin.partials.scripts')
</body>
</html>