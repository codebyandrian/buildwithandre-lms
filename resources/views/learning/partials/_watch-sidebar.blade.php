<!-- Mobile Top Bar (Hanya tampil di HP / Tablet < lg) -->
<header class="lg:hidden sticky top-0 z-30 bg-white border-b border-slate-200/80 px-4 h-14 flex items-center justify-between gap-3">
    <button type="button" onclick="toggleMobileSidebar(true)"
        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] text-xs font-bold transition cursor-pointer shrink-0">
        <span class="text-sm leading-none">☰</span>
        <span>Kurikulum</span>
    </button>

    <p id="mobile-header-title" class="text-xs font-bold text-[#1D1D1F] truncate flex-1 text-center">
        Ruang Belajar
    </p>

    <a id="mobile-back-link" href="/dashboard" title="Kembali ke Silabus"
        class="w-8 h-8 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#6E6E73] flex items-center justify-center text-base leading-none shrink-0">
        ×
    </a>
</header>

<!-- Overlay Gelap Mobile -->
<div id="sidebar-overlay" onclick="toggleMobileSidebar(false)"
    class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden backdrop-blur-[1px]"></div>

<!-- Sidebar Kiri: Drawer di Mobile, Sticky Split-Layout di Desktop -->
<aside id="curriculum-sidebar"
    class="fixed lg:sticky top-0 left-0 z-50 lg:z-10 h-screen w-[85vw] max-w-[320px] lg:w-80 xl:w-[340px] bg-white border-r border-slate-200/80 overflow-y-auto shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-xl lg:shadow-none">
    <div class="p-5 border-b border-slate-100">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#0071E3]">Kurikulum Kelas</p>
                <h2 id="sidebar-course-title" class="text-sm font-bold text-[#1D1D1F] leading-snug mt-0.5 line-clamp-2">
                    Memuat kelas...
                </h2>
            </div>
            <!-- Tombol tutup drawer di mobile -->
            <button type="button" onclick="toggleMobileSidebar(false)"
                class="lg:hidden w-7 h-7 rounded-full bg-[#F5F7FA] text-[#6E6E73] flex items-center justify-center text-base leading-none shrink-0">
                ×
            </button>
            <!-- Tombol kembali ke silabus di desktop -->
            <a id="sidebar-back-link" href="/dashboard" title="Kembali ke Silabus"
                class="hidden lg:flex w-7 h-7 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#6E6E73] hover:text-[#1D1D1F] items-center justify-center text-base leading-none shrink-0 transition">
                ×
            </a>
        </div>

        <!-- Progress Bar Sidebar -->
        <div id="sidebar-progress-box" class="mt-4 hidden">
            <div class="flex items-center justify-between text-[11px] font-semibold mb-1.5">
                <span class="text-[#6E6E73]" id="sidebar-progress-label">0/0 selesai</span>
                <span class="text-[#0071E3]" id="sidebar-progress-percent">0%</span>
            </div>
            <div class="w-full h-1.5 bg-[#F5F7FA] rounded-full overflow-hidden">
                <div id="sidebar-progress-bar" class="h-1.5 bg-[#0071E3] rounded-full transition-all duration-500" style="width: 0%"></div>
            </div>
        </div>
    </div>

    <div id="sidebar-curriculum" class="p-4 space-y-3">
        <div class="text-xs text-[#86868B] text-center py-6">Memuat daftar materi...</div>
    </div>
</aside>