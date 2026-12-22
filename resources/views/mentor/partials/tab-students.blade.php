<section id="tab-students" class="mentor-tab hidden space-y-6">
    <!-- Filter Bar Pilih Kelas -->
    <div class="bg-white rounded-[28px] p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex-1">
            <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Pilih Kelas untuk Melihat Daftar Peserta</label>
            <select id="students-course-select" onchange="loadCourseStudents()"
                class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm font-semibold text-[#1D1D1F] focus:bg-white focus:outline-none focus:border-[#0071E3] transition cursor-pointer">
                <option value="">Memuat daftar kelas...</option>
            </select>
        </div>
    </div>

    <!-- 3 Mini Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-[24px] p-5 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-semibold text-[#6E6E73]">Total Peserta</p>
            <p id="stat-students-total" class="text-3xl font-bold text-[#1D1D1F] mt-1 tracking-tight">0</p>
        </div>
        <div class="bg-white rounded-[24px] p-5 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-semibold text-[#6E6E73]">Sedang Belajar</p>
            <p id="stat-students-progress" class="text-3xl font-bold text-[#0071E3] mt-1 tracking-tight">0</p>
        </div>
        <div class="bg-white rounded-[24px] p-5 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-semibold text-[#6E6E73]">Sudah Lulus (100%)</p>
            <p id="stat-students-completed" class="text-3xl font-bold text-[#248A3D] mt-1 tracking-tight">0</p>
        </div>
    </div>

    <!-- List Peserta -->
    <div class="bg-white rounded-[28px] p-6 sm:p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-bold text-[#1D1D1F]">Daftar Student Terdaftar</h3>
            <span id="students-count-badge" class="px-3 py-1 rounded-full bg-[#F5F7FA] text-xs font-semibold text-[#6E6E73]">0 Student</span>
        </div>

        <div id="students-list-container" class="divide-y divide-slate-100">
            <div class="py-8 text-center text-xs text-[#86868B]">Pilih kelas di atas untuk melihat daftar peserta.</div>
        </div>
    </div>
</section>