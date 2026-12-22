<section id="tab-curriculum" class="mentor-tab hidden space-y-6">
    <div class="bg-white rounded-[28px] p-6 sm:p-7 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="flex-1">
                <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Pilih Kelas untuk Dikelola Kurikulumnya</label>
                <select id="curriculum-course-select" onchange="renderSelectedCourseCurriculum()"
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm font-semibold text-[#1D1D1F] focus:outline-none focus:border-[#0071E3]">
                    <option value="">Memuat daftar kelas...</option>
                </select>
            </div>
            <button onclick="openAddSectionModal()" class="px-5 py-3 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold shadow-sm transition cursor-pointer shrink-0">
                + Tambah Bab Baru
            </button>
        </div>
    </div>

    <div id="curriculum-sections-container" class="space-y-5">
        <div class="bg-white rounded-[28px] p-10 border border-slate-200/70 text-center text-xs text-[#86868B]">
            Pilih kelas di atas untuk melihat dan menambahkan bab serta materi.
        </div>
    </div>
</section>