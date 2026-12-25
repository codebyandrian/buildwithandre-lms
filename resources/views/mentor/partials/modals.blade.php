<!-- MODAL: BUAT KELAS BARU -->
<div id="modal-create-course" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-[32px] max-w-lg w-full p-7 sm:p-8 shadow-2xl border border-slate-200/80">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-bold text-[#1D1D1F]">Buat Kelas Baru</h3>
            <button onclick="closeModal('modal-create-course')" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
        </div>
        <form onsubmit="submitCreateCourse(event)" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Judul Kelas</label>
                <input type="text" id="course-title" required placeholder="Contoh: Mastering Laravel 12 REST API"
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm focus:outline-none focus:border-[#0071E3]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Kategori</label>
                    <select id="course-category" required class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm focus:outline-none focus:border-[#0071E3]">
                        <option value="1">Web Development</option>
                        <option value="2">UI/UX Design</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Tingkat Kesulitan</label>
                    <select id="course-level" required class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm focus:outline-none focus:border-[#0071E3]">
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Deskripsi Singkat Kelas</label>
                <textarea id="course-description" rows="3" required placeholder="Jelaskan apa yang akan dipelajari dan dibangun student..."
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm focus:outline-none focus:border-[#0071E3]"></textarea>
            </div>
            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModal('modal-create-course')" class="px-5 py-2.5 rounded-full bg-[#F5F7FA] text-[#6E6E73] text-xs font-semibold">Batal</button>
                <button type="submit" class="px-6 py-2.5 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold shadow-sm cursor-pointer">Simpan Kelas</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: TAMBAH / EDIT BAB (SECTION) -->
<div id="modal-section" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-[32px] max-w-md w-full p-7 sm:p-8 shadow-2xl border border-slate-200/80">
        <div class="flex items-center justify-between mb-5">
            <h3 id="modal-section-title" class="text-lg font-bold text-[#1D1D1F]">Tambah Bab / Modul Baru</h3>
            <button onclick="closeModal('modal-section')" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
        </div>
        <form onsubmit="submitSectionForm(event)" class="space-y-4">
            <input type="hidden" id="edit-section-id">
            <div>
                <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Judul Bab</label>
                <input type="text" id="section-title" required placeholder="Contoh: Bab 2: Autentikasi Sanctum & Middleware"
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm focus:outline-none focus:border-[#0071E3]">
            </div>
            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModal('modal-section')" class="px-5 py-2.5 rounded-full bg-[#F5F7FA] text-[#6E6E73] text-xs font-semibold">Batal</button>
                <button type="submit" id="btn-submit-section" class="px-6 py-2.5 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold shadow-sm cursor-pointer">Simpan Bab</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: TAMBAH / EDIT MATERI (LESSON TEKS / VIDEO) -->
<div id="modal-lesson" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 backdrop-blur-xs p-4">
    <div class="bg-white rounded-[32px] max-w-lg w-full p-7 sm:p-8 shadow-2xl border border-slate-200/80 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-5">
            <h3 id="modal-lesson-title" class="text-lg font-bold text-[#1D1D1F]">Tambah Materi Pembelajaran</h3>
            <button onclick="closeModal('modal-lesson')" class="text-slate-400 hover:text-slate-700 text-xl font-bold">×</button>
        </div>
        <form onsubmit="submitLessonForm(event)" class="space-y-4">
            <input type="hidden" id="lesson-section-id">
            <input type="hidden" id="edit-lesson-id">
            <div>
                <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Judul Materi</label>
                <input type="text" id="lesson-title" required placeholder="Contoh: Implementasi Token Bearer pada Header"
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm focus:outline-none focus:border-[#0071E3]">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">URL Video / YouTube</label>
                    <input type="url" id="lesson-video-url" placeholder="Kosongkan jika khusus artikel teks"
                        class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm focus:outline-none focus:border-[#0071E3]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Durasi (Menit)</label>
                    <input type="number" id="lesson-duration" value="10" min="1" required
                        class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm focus:outline-none focus:border-[#0071E3]">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Isi Materi / Artikel Pembahasan</label>
                <textarea id="lesson-content" rows="6" required placeholder="Tulis penjelasan materi teknis secara lengkap di sini..."
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3 text-sm focus:outline-none focus:border-[#0071E3]"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Lampiran File / Gambar (Opsional)</label>
                <input type="file" id="lesson-attachment" accept=".pdf,.ppt,.pptx,.doc,.docx,.jpg,.jpeg,.png,.webp,.mp4"
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-2.5 text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#0071E3] file:text-white hover:file:bg-[#005BB5]">
                <p class="text-[11px] text-[#6E6E73] mt-1">PDF, PPT, DOCX, JPG, PNG, atau WEBP, MP4 (maks. 50 MB).</p>
            </div>
            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModal('modal-lesson')" class="px-5 py-2.5 rounded-full bg-[#F5F7FA] text-[#6E6E73] text-xs font-semibold">Batal</button>
                <button type="submit" id="btn-submit-lesson" class="px-6 py-2.5 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold shadow-sm cursor-pointer">Simpan Materi</button>
            </div>
        </form>
    </div>
</div>