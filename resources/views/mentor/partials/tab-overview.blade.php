<section id="tab-overview" class="mentor-tab space-y-8">
    <!-- Dark Cyber-Gradient Welcome Banner -->
    <div class="relative rounded-[32px] bg-gradient-to-br from-slate-950 via-blue-950/90 to-slate-950 border border-blue-500/25 text-white p-7 sm:p-9 shadow-xl overflow-hidden">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b_1px,transparent_1px),linear-gradient(to_bottom,#1e293b_1px,transparent_1px)] [background-size:32px_32px] opacity-25 pointer-events-none"></div>
        <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-cyan-300 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                    <span>Instructor Command Center</span>
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Selamat Datang di Mentor Studio</h1>
                <p class="text-slate-300 text-sm mt-1.5 max-w-xl leading-relaxed">
                    Susun kurikulum terstruktur, publikasikan materi video maupun artikel teknis, dan kelola seluruh kelas aktifmu dari satu tempat.
                </p>
            </div>
            <button onclick="switchMentorTab('curriculum')" class="shrink-0 px-6 py-3 rounded-full bg-white text-[#1D1D1F] hover:bg-blue-50 text-xs font-bold shadow-lg transition cursor-pointer">
                Kelola Kurikulum &rsaquo;
            </button>
        </div>
    </div>

    <!-- Bento Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-[28px] p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-semibold text-[#86868B]">Total Kelas Diampu</p>
            <p id="stat-total-courses" class="text-3xl font-bold text-[#1D1D1F] mt-2 tracking-tight">0</p>
            <p class="text-xs text-[#0071E3] font-medium mt-2">Aktif di Katalog Publik</p>
        </div>
        <div class="bg-white rounded-[28px] p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-semibold text-[#86868B]">Total Bab / Modul</p>
            <p id="stat-total-sections" class="text-3xl font-bold text-[#1D1D1F] mt-2 tracking-tight">0</p>
            <p class="text-xs text-[#6E6E73] font-medium mt-2">Struktur Silabus Terdaftar</p>
        </div>
        <div class="bg-white rounded-[28px] p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-semibold text-[#86868B]">Total Materi (Video &amp; Teks)</p>
            <p id="stat-total-lessons" class="text-3xl font-bold text-[#1D1D1F] mt-2 tracking-tight">0</p>
            <p class="text-xs text-[#248A3D] font-medium mt-2">Siap Dipelajari Student</p>
        </div>
    </div>

    <!-- Recent Courses Quick Preview -->
    <div class="bg-white rounded-[28px] p-6 sm:p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-bold text-[#1D1D1F]">Kelas Terbaru yang Kamu Kelola</h3>
            <button onclick="switchMentorTab('courses')" class="text-xs font-semibold text-[#0071E3] hover:underline cursor-pointer">Lihat Semua ›</button>
        </div>
        <div id="overview-courses-list" class="divide-y divide-slate-100 text-sm text-[#6E6E73]">
            Memuat data kelas...
        </div>

        <!-- Pagination Kapsul (5 Kelas per Halaman) -->
        <div id="overview-pagination-wrapper" class="hidden mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p id="overview-pagination-info" class="text-xs font-medium text-[#6E6E73]"></p>
            <div id="overview-pagination-buttons" class="flex items-center gap-1.5"></div>
        </div>
    </div>
</section>