<section id="tab-section-form" class="mentor-tab hidden space-y-6">
    <!-- Top Breadcrumb / Back Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <button type="button" onclick="switchMentorTab('curriculum')"
            class="inline-flex items-center gap-2 text-xs font-semibold text-[#0071E3] hover:text-[#005BB5] transition cursor-pointer w-fit">
            <span class="text-base leading-none">‹</span>
            <span>Kembali ke Kurikulum & Materi</span>
        </button>
        <span id="section-form-badge" class="px-3.5 py-1 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-xs font-bold w-fit">
            Mode: Tambah Bab Baru
        </span>
    </div>

    <!-- Full-Width iOS Form Card -->
    <div class="bg-white rounded-[32px] p-7 sm:p-10 border border-slate-200/70 shadow-[0_8px_30px_rgba(0,113,227,0.04)]">
        <div class="border-b border-slate-100 pb-6 mb-7">
            <h2 id="section-form-heading" class="text-2xl font-bold text-[#1D1D1F] tracking-tight">Tambah Bab / Modul Baru</h2>
            <p class="text-xs sm:text-sm text-[#6E6E73] mt-1">
                Buat struktur bab yang jelas agar student mudah mengikuti urutan materi pembelajaran.
            </p>
        </div>

        <form id="full-section-form" onsubmit="submitFullSectionForm(event)" class="space-y-6">
            <input type="hidden" id="edit-section-id">

            <div>
                <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Judul Bab / Modul</label>
                <input type="text" id="section-title" required
                    placeholder="Contoh: Bab 2: Autentikasi Sanctum & Middleware"
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3.5 text-sm font-medium text-[#1D1D1F] focus:bg-white focus:outline-none focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 transition">
            </div>

            <div class="pt-5 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3">
                <button type="button" onclick="switchMentorTab('curriculum')"
                    class="px-6 py-3 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#6E6E73] text-xs font-semibold transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btn-submit-section"
                    class="px-8 py-3 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs sm:text-sm font-semibold shadow-md shadow-[#0071E3]/25 transition cursor-pointer">
                    Tambah Bab
                </button>
            </div>
        </form>
    </div>
</section>