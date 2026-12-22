<section id="tab-courses" class="mentor-tab hidden space-y-6">
    <!-- Header & Search/Filter Bar ala iOS -->
    <div class="bg-white rounded-[28px] p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-xl font-bold text-[#1D1D1F] tracking-tight">Daftar Kelas Saya</h2>
                <p class="text-xs text-[#6E6E73] mt-0.5">Cari, filter, buka editor kurikulum, atau kelola seluruh kelas yang kamu ampu.</p>
            </div>
            <span id="mentor-courses-count-badge" class="self-start sm:self-auto px-3.5 py-1.5 rounded-full bg-[#F5F7FA] text-xs font-semibold text-[#6E6E73]">
                0 Kelas
            </span>
        </div>

        <!-- Search & Filter Controls -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 pt-1">
            <div class="md:col-span-6 relative">
                <svg class="w-4 h-4 text-[#86868B] absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                </svg>
                <input type="text" id="mentor-search-input" oninput="handleMentorFilterChange()"
                    placeholder="Cari judul kelas atau kata kunci..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-[#F5F7FA] border border-slate-200/70 focus:bg-white focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 text-xs sm:text-sm font-medium text-[#1D1D1F] placeholder-[#86868B] outline-none transition">
            </div>

            <div class="md:col-span-3">
                <select id="mentor-filter-category" onchange="handleMentorFilterChange()"
                    class="w-full px-4 py-2.5 rounded-2xl bg-[#F5F7FA] border border-slate-200/70 focus:bg-white focus:border-[#0071E3] text-xs sm:text-sm font-semibold text-[#1D1D1F] outline-none transition">
                    <option value="">Semua Kategori</option>
                    <option value="Web Development">Web Development</option>
                    <option value="UI/UX Design">UI/UX Design</option>
                </select>
            </div>

            <div class="md:col-span-3">
                <select id="mentor-filter-level" onchange="handleMentorFilterChange()"
                    class="w-full px-4 py-2.5 rounded-2xl bg-[#F5F7FA] border border-slate-200/70 focus:bg-white focus:border-[#0071E3] text-xs sm:text-sm font-semibold text-[#1D1D1F] outline-none transition">
                    <option value="">Semua Level</option>
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Courses Grid -->
    <div id="mentor-courses-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-[28px] p-8 border border-slate-200/70 text-center text-xs text-[#86868B] col-span-full">
            Memuat daftar kelas...
        </div>
    </div>

    <!-- Pagination Bar -->
    <div id="mentor-courses-pagination" class="hidden bg-white rounded-[24px] px-6 py-4 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col sm:flex-row items-center justify-between gap-4">
        <p id="mentor-pagination-info" class="text-xs font-medium text-[#6E6E73]">
            Menampilkan 1–6 dari 17 kelas
        </p>
        <div id="mentor-pagination-buttons" class="flex items-center gap-1.5"></div>
    </div>
</section>