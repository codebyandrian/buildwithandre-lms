<section id="tab-lesson-form" class="mentor-tab hidden space-y-6">
    <!-- Top Breadcrumb / Back Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <button type="button" onclick="switchMentorTab('curriculum')"
            class="inline-flex items-center gap-2 text-xs font-semibold text-[#0071E3] hover:text-[#005BB5] transition cursor-pointer w-fit">
            <span class="text-base leading-none">‹</span>
            <span>Kembali ke Kurikulum & Materi</span>
        </button>
        <span id="lesson-form-badge" class="px-3.5 py-1 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-xs font-bold w-fit">
            Mode: Tambah Materi Baru
        </span>
    </div>

    <!-- Full-Width iOS Form Card -->
    <div class="bg-white rounded-[32px] p-7 sm:p-10 border border-slate-200/70 shadow-[0_8px_30px_rgba(0,113,227,0.04)]">
        <div class="border-b border-slate-100 pb-6 mb-7">
            <h2 id="lesson-form-heading" class="text-2xl font-bold text-[#1D1D1F] tracking-tight">Tambah Materi Pembelajaran</h2>
            <p class="text-xs sm:text-sm text-[#6E6E73] mt-1">
                Isi judul, tautan video YouTube jika ada, serta teks pembahasan materi secara lengkap.
            </p>
        </div>

        <form id="full-lesson-form" onsubmit="submitFullLessonForm(event)" class="space-y-6">
            <input type="hidden" id="lesson-section-id">
            <input type="hidden" id="edit-lesson-id">

            <div>
                <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Judul Materi</label>
                <input type="text" id="lesson-title" required
                    placeholder="Contoh: Implementasi Token Bearer pada Header"
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3.5 text-sm font-medium text-[#1D1D1F] focus:bg-white focus:outline-none focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 transition">
            </div>

            <!-- Tambahkan dropdown Tipe Item di sini -->
            <div>
                <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Tipe Item</label>
                <select id="lesson-type" required
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3.5 text-sm font-medium text-[#1D1D1F] focus:bg-white focus:outline-none focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 transition cursor-pointer">
                    <option value="video">Video</option>
                    <option value="text">Bacaan / Teks</option>
                    <option value="assignment">Tugas / Project</option>
                    <option value="quiz">Ujian / Quiz</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1D1D1F] mb-2">URL Video YouTube (Opsional)</label>
                <input type="url" id="lesson-video-url"
                    placeholder="Kosongkan jika khusus artikel teks, tugas, atau ujian"
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3.5 text-sm text-[#1D1D1F] focus:bg-white focus:outline-none focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Lampiran File / Gambar (Opsional)</label>
                <input type="file" id="lesson-attachment"
                    accept=".pdf,.ppt,.pptx,.doc,.docx,.jpg,.jpeg,.png,.webp,.mp4"
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm text-[#1D1D1F] file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#0071E3] file:text-white hover:file:bg-[#005BB5] transition cursor-pointer">
                <p class="text-[11px] text-[#6E6E73] mt-1.5">Format: PDF, PPT, PPTX, DOC, DOCX, JPG, PNG, atau WEBP, MP4 (maks. 50 MB).</p>

                <div id="lesson-current-attachment" class="hidden mt-2 text-xs text-[#1D1D1F] bg-[#F5F7FA] border border-slate-200/70 rounded-xl px-3.5 py-2 flex items-center justify-between gap-2 mb-4">
                    <span>Lampiran saat ini: <strong id="lesson-current-attachment-name"></strong></span>
                    <a id="lesson-current-attachment-link" href="#" target="_blank" class="text-[#0071E3] font-semibold hover:underline shrink-0">Lihat File ↗</a>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Isi Materi / Artikel Pembahasan</label>
                <div id="lesson-content-editor" class="bg-white min-h-[220px] max-h-[420px] overflow-y-auto text-sm"></div>
                <input type="hidden" id="lesson-content">
            </div>

            <div class="pt-5 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3">
                <button type="button" onclick="switchMentorTab('curriculum')"
                    class="px-6 py-3 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#6E6E73] text-xs font-semibold transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btn-submit-lesson"
                    class="px-8 py-3 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs sm:text-sm font-semibold shadow-md shadow-[#0071E3]/25 transition cursor-pointer">
                    Simpan Materi
                </button>
            </div>
        </form>
    </div>

    <!-- Kartu Import Materi Massal via CSV -->
    <div id="lesson-csv-import-card" class="bg-white rounded-[32px] p-7 sm:p-10 border border-slate-200/70 shadow-[0_8px_30px_rgba(0,113,227,0.04)]">
        <div class="border-b border-slate-100 pb-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-lg font-bold text-[#1D1D1F] tracking-tight">Import Materi via CSV</h3>
                <p class="text-xs text-[#6E6E73] mt-1">
                    Unggah file <code>.csv</code> dengan kolom header:
                    <code>title,video_url,content,duration_minutes,order_index</code>
                </p>
            </div>
            <button type="button" onclick="downloadSampleLessonCsv()"
                class="px-4 py-2 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#0071E3] text-xs font-semibold transition cursor-pointer w-fit shrink-0">
                Unduh Template CSV
            </button>
        </div>

        <form id="csv-lesson-import-form" onsubmit="submitLessonCsvImport(event)" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
            <input type="file" id="lesson-csv-file" accept=".csv,text/csv" required
                class="flex-1 rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm text-[#1D1D1F] file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#0071E3] file:text-white hover:file:bg-[#005BB5] transition cursor-pointer">
            <button type="submit" id="btn-submit-csv-lesson"
                class="px-7 py-3 rounded-full bg-[#1D1D1F] hover:bg-black text-white text-xs sm:text-sm font-semibold shadow-sm transition cursor-pointer shrink-0">
                Import CSV
            </button>
        </form>
    </div>

    <!-- Kartu Import Soal Ujian Massal via CSV -->
    <div id="quiz-csv-import-card" class="bg-white rounded-[32px] p-7 sm:p-10 border border-slate-200/70 shadow-[0_8px_30px_rgba(0,113,227,0.04)]">
        <div class="border-b border-slate-100 pb-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-lg font-bold text-[#1D1D1F] tracking-tight">Import Soal Ujian via CSV</h3>
                <p class="text-xs text-[#6E6E73] mt-1">
                    Unggah file <code>.csv</code> dengan kolom header:
                    <code>question,option_a,option_b,option_c,option_d,correct_answer</code>
                </p>
            </div>
            <button type="button" onclick="downloadSampleQuizCsv()"
                class="px-4 py-2 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#0071E3] text-xs font-semibold transition cursor-pointer w-fit shrink-0">
                Unduh Template CSV
            </button>
        </div>

        <form id="csv-quiz-import-form" onsubmit="submitQuizCsvImport(event)" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Pilih Kelas</label>
                    <select id="quiz-csv-course-id" required
                        class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm font-medium text-[#1D1D1F] focus:bg-white focus:outline-none focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 transition cursor-pointer">
                        <option value="">Memuat daftar kelas...</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Nilai Minimum Kelulusan</label>
                    <input type="number" id="quiz-csv-passing-score" value="70" min="1" max="100" required
                        class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm font-medium text-[#1D1D1F] focus:bg-white focus:outline-none focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 transition">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                <input type="file" id="quiz-csv-file" accept=".csv,text/csv" required
                    class="flex-1 rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm text-[#1D1D1F] file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#0071E3] file:text-white hover:file:bg-[#005BB5] transition cursor-pointer">
                <button type="submit" id="btn-submit-csv-quiz"
                    class="px-7 py-3 rounded-full bg-[#1D1D1F] hover:bg-black text-white text-xs sm:text-sm font-semibold shadow-sm transition cursor-pointer shrink-0">
                    Import Soal CSV
                </button>
            </div>
        </form>
    </div>
</section>