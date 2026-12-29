<section id="tab-overview" class="admin-tab space-y-6">
    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#020617] via-[#0B1936] to-[#003E7E] p-7 sm:p-9 text-white shadow-lg">
        <div class="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-[#0071E3]/25 blur-3xl pointer-events-none"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 backdrop-blur-sm text-[11px] font-semibold text-sky-200 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-300"></span>
                    Admin Command Center
                </span>
                <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Selamat Datang di Admin Panel</h3>
                <p class="text-xs sm:text-sm text-slate-300 mt-2 leading-relaxed">
                    Pantau pertumbuhan pengguna, kelola master kategori kelas, serta awasi seluruh kursus lintas mentor dari satu dashboard terpusat.
                </p>
            </div>
            <button onclick="switchAdminTab('courses')" class="shrink-0 px-5 py-2.5 rounded-full bg-white text-[#1D1D1F] hover:bg-slate-100 text-xs font-bold shadow-sm transition cursor-pointer">
                Lihat Semua Kelas ›
            </button>
        </div>
    </div>

    <!-- 4 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-[24px] p-6 border border-slate-200/70 shadow-sm">
            <p class="text-[11px] font-semibold text-[#6E6E73]">Total Pengguna</p>
            <p id="stat-users" class="text-3xl font-extrabold mt-2 tracking-tight">0</p>
            <p id="stat-users-detail" class="text-[11px] font-semibold text-[#0071E3] mt-1.5">0 Student • 0 Mentor</p>
        </div>
        <div class="bg-white rounded-[24px] p-6 border border-slate-200/70 shadow-sm">
            <p class="text-[11px] font-semibold text-[#6E6E73]">Total Kelas</p>
            <p id="stat-courses" class="text-3xl font-extrabold mt-2 tracking-tight">0</p>
            <p id="stat-categories" class="text-[11px] font-semibold text-[#0071E3] mt-1.5">0 Kategori Terdaftar</p>
        </div>
        <div class="bg-white rounded-[24px] p-6 border border-slate-200/70 shadow-sm">
            <p class="text-[11px] font-semibold text-[#6E6E73]">Total Pendaftaran</p>
            <p id="stat-enrollments" class="text-3xl font-extrabold mt-2 tracking-tight">0</p>
            <p class="text-[11px] font-semibold text-emerald-600 mt-1.5">Enrollment Aktif</p>
        </div>
        <div class="bg-white rounded-[24px] p-6 border border-slate-200/70 shadow-sm">
            <p class="text-[11px] font-semibold text-[#6E6E73]">Sertifikat Terbit</p>
            <p id="stat-certificates" class="text-3xl font-extrabold mt-2 tracking-tight">0</p>
            <p class="text-[11px] font-semibold text-indigo-600 mt-1.5">Terverifikasi Sistem</p>
        </div>
    </div>

    <!-- Kelas Terbaru -->
    <div class="bg-white rounded-[24px] p-6 border border-slate-200/70 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-[#1D1D1F]">Kelas Terbaru di Platform</h3>
            <button onclick="switchAdminTab('courses')" class="text-xs font-semibold text-[#0071E3] hover:underline cursor-pointer">
                Lihat Semua ›
            </button>
        </div>
        <div id="overview-recent-courses" class="divide-y divide-slate-100 text-sm">
            <p class="py-6 text-center text-xs text-[#86868B]">Memuat data kelas terbaru...</p>
        </div>
        <div id="overview-recent-pagination" class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between"></div>
    </div>
</section>