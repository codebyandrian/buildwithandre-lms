<section id="tab-course-form" class="mentor-tab hidden space-y-6">
    <!-- Top Breadcrumb / Back Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <button type="button" onclick="switchMentorTab('courses')"
            class="inline-flex items-center gap-2 text-xs font-semibold text-[#0071E3] hover:text-[#005BB5] transition cursor-pointer w-fit">
            <span class="text-base leading-none">‹</span>
            <span>Kembali ke Daftar Kelas</span>
        </button>
        <span id="course-form-badge" class="px-3.5 py-1 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-xs font-bold w-fit">
            Mode: Buat Kelas Baru
        </span>
    </div>

    <!-- Full-Width iOS Form Card -->
    <div class="bg-white rounded-[32px] p-7 sm:p-10 border border-slate-200/70 shadow-[0_8px_30px_rgba(0,113,227,0.04)]">
        <div class="border-b border-slate-100 pb-6 mb-7">
            <h2 id="course-form-heading" class="text-2xl font-bold text-[#1D1D1F] tracking-tight">Buat Kelas Baru</h2>
            <p class="text-xs sm:text-sm text-[#6E6E73] mt-1">
                Lengkapi informasi utama kelas dengan jelas. Setelah disimpan, kamu bisa langsung menyusun bab dan materi di menu Kurikulum.
            </p>
        </div>

        <form id="full-course-form" onsubmit="submitFullCourseForm(event)" class="space-y-6">
            <input type="hidden" id="form-course-id">

            <div>
                <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Judul Kelas</label>
                <input type="text" id="form-course-title" required
                    placeholder="Contoh: Mastering Laravel 12 REST API dari Nol hingga Deploy"
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3.5 text-sm font-medium text-[#1D1D1F] focus:bg-white focus:outline-none focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 transition">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Kategori Kelas</label>
                    <select id="form-course-category" required
                        class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3.5 text-sm font-semibold text-[#1D1D1F] focus:bg-white focus:outline-none focus:border-[#0071E3] transition cursor-pointer">
                        <option value="1">Web Development</option>
                        <option value="2">UI/UX Design</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Tingkat Kesulitan</label>
                    <select id="form-course-level" required
                        class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3.5 text-sm font-semibold text-[#1D1D1F] focus:bg-white focus:outline-none focus:border-[#0071E3] transition cursor-pointer">
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Deskripsi Lengkap Kelas</label>
                <textarea id="form-course-description" rows="8" required
                    placeholder="Jelaskan secara detail materi yang akan dipelajari, teknologi yang digunakan, dan proyek akhir yang akan dibangun oleh student..."
                    class="w-full rounded-2xl bg-[#F5F7FA] border border-slate-200/80 px-4 py-3.5 text-sm leading-relaxed text-[#1D1D1F] focus:bg-white focus:outline-none focus:border-[#0071E3] focus:ring-4 focus:ring-[#0071E3]/10 transition"></textarea>
            </div>

            <!-- Upload Foto Katalog / Thumbnail Kelas -->
            <div>
                <label class="block text-xs font-bold text-[#1D1D1F] mb-2">Foto Katalog / Thumbnail Kelas</label>
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    <div class="md:col-span-5">
                        <div class="relative aspect-video rounded-2xl overflow-hidden bg-[#F5F7FA] border border-dashed border-slate-300 flex items-center justify-center">
                            <img id="form-course-thumbnail-preview" src="" alt="Preview Thumbnail" class="hidden w-full h-full object-cover">
                            <div id="form-course-thumbnail-placeholder" class="text-center px-4">
                                <p class="text-xs font-semibold text-[#6E6E73]">Preview 16:9</p>
                                <p class="text-[11px] text-[#86868B] mt-0.5">Belum ada foto dipilih</p>
                            </div>
                        </div>
                    </div>
                    <div class="md:col-span-7 space-y-2">
                        <input type="file" id="form-course-thumbnail" accept="image/jpeg,image/png,image/webp"
                            onchange="previewCourseThumbnail(event)"
                            class="block w-full text-xs text-[#6E6E73] file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#0071E3]/10 file:text-[#0071E3] hover:file:bg-[#0071E3]/20 cursor-pointer">
                        <p class="text-[11px] text-[#86868B]">
                            Format JPG, PNG, atau WebP. Maksimal 2 MB. Disarankan rasio <strong>16:9</strong> agar pas di kartu katalog.
                        </p>
                    </div>
                </div>
            </div>

            <div class="pt-5 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3">
                <button type="button" onclick="switchMentorTab('courses')"
                    class="px-6 py-3 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#6E6E73] text-xs font-semibold transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btn-submit-full-course"
                    class="px-8 py-3 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs sm:text-sm font-semibold shadow-md shadow-[#0071E3]/25 transition cursor-pointer">
                    Simpan Kelas
                </button>
            </div>
        </form>
    </div>
</section>