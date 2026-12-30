<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<style>
    /* Batasi tinggi area ketik Quill dan aktifkan scrollbar di dalam */
    #lesson-content-editor .ql-editor {
        min-height: 220px;
        max-height: 400px;
        overflow-y: auto;
    }
</style>

@push('scripts')
    <script>
        let lessonQuill = null;

        function initLessonQuill() {
            const editorEl = document.getElementById('lesson-content-editor');
            if (!editorEl) return null;
            if (lessonQuill) return lessonQuill;
            if (typeof Quill === 'undefined') {
                console.error('Quill JS belum termuat dari CDN!');
                return null;
            }

            lessonQuill = new Quill('#lesson-content-editor', {
                theme: 'snow',
                placeholder: 'Tulis penjelasan materi teknis secara lengkap di sini...',
                modules: {
                    toolbar: [
                        [{ header: [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ align: [] }],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['blockquote', 'code-block', 'link'],
                        ['clean']
                    ]
                }
            });

            return lessonQuill;
        }

        function populateCurriculumDropdown() {
            const selectEl = document.getElementById('curriculum-course-select');
            const prevSelected = selectEl.value;
            selectEl.innerHTML = mentoredCourses.map(c => `<option value="${c.id}">${c.title}</option>`).join('');
            if (prevSelected && mentoredCourses.some(c => String(c.id) === String(prevSelected))) {
                selectEl.value = prevSelected;
            }
            renderSelectedCourseCurriculum();
        }

        function openCurriculumForCourse(courseId) {
            switchMentorTab('curriculum');
            document.getElementById('curriculum-course-select').value = courseId;
            renderSelectedCourseCurriculum();
        }

        function openAddSectionModal() {
            if (!document.getElementById('curriculum-course-select').value) {
                showToast('Pilih kelas terlebih dahulu!', 'error');
                return;
            }
            document.getElementById('edit-section-id').value = '';
            document.getElementById('section-title').value = '';
            document.getElementById('section-form-heading').textContent = 'Tambah Bab / Modul Baru';
            document.getElementById('section-form-badge').textContent = 'Mode: Tambah Bab Baru';
            document.getElementById('btn-submit-section').textContent = 'Tambah Bab';

            switchMentorTab('section-form');
            document.getElementById('topbar-title').textContent = 'Tambah Bab Baru';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function openEditSectionModal(sectionId, currentTitle) {
            document.getElementById('edit-section-id').value = sectionId;
            document.getElementById('section-title').value = currentTitle;
            document.getElementById('section-form-heading').textContent = 'Edit Judul Bab';
            document.getElementById('section-form-badge').textContent = 'Mode: Edit Bab';
            document.getElementById('btn-submit-section').textContent = 'Simpan Perubahan';

            switchMentorTab('section-form');
            document.getElementById('topbar-title').textContent = 'Edit Bab';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function openAddLessonModal(sectionId) {
            document.getElementById('lesson-section-id').value = sectionId;
            document.getElementById('edit-lesson-id').value = '';
            document.getElementById('lesson-title').value = '';
            document.getElementById('lesson-type').value = 'video';
            document.getElementById('lesson-video-url').value = '';
            document.getElementById('lesson-content').value = '';
            if (lessonQuill) lessonQuill.setContents([]);
            document.getElementById('lesson-attachment').value = '';

            const currentBox = document.getElementById('lesson-current-attachment');
            if (currentBox) {
                currentBox.classList.add('hidden');
            }

            document.getElementById('lesson-form-heading').textContent = 'Tambah Materi Pembelajaran';
            document.getElementById('lesson-form-badge').textContent = 'Mode: Tambah Materi Baru';
            document.getElementById('btn-submit-lesson').textContent = 'Simpan Materi';

            switchMentorTab('lesson-form');
            const q = initLessonQuill();
            if (q) q.setContents([]);
            document.getElementById('topbar-title').textContent = 'Tambah Materi';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        async function openEditLessonModal(sectionId, lessonId) {
            const courseId = document.getElementById('curriculum-course-select').value;
            const course = mentoredCourses.find(c => String(c.id) === String(courseId));
            const section = course?.sections?.find(s => String(s.id) === String(sectionId));
            const lesson = section?.lessons?.find(l => String(l.id) === String(lessonId));

            if (!lesson) return;

            document.getElementById('lesson-section-id').value = sectionId;
            document.getElementById('edit-lesson-id').value = lesson.id;
            document.getElementById('lesson-title').value = lesson.title || '';
            document.getElementById('lesson-type').value = lesson.type || (lesson.video_url ? 'video' : 'text');
            document.getElementById('lesson-video-url').value = lesson.video_url || '';

            const initialContent = lesson.content || '';
            document.getElementById('lesson-content').value = initialContent;
            if (lessonQuill) lessonQuill.root.innerHTML = initialContent;

            document.getElementById('lesson-attachment').value = '';
            const currentBox = document.getElementById('lesson-current-attachment');
            const currentName = document.getElementById('lesson-current-attachment-name');
            const currentLink = document.getElementById('lesson-current-attachment-link');

            if (currentBox && currentName && currentLink) {
                if (lesson.attachment_path) {
                    currentName.textContent = lesson.attachment_name || lesson.attachment_path.split('/').pop();
                    currentLink.href = `/storage/${lesson.attachment_path}`;
                    currentBox.classList.remove('hidden');
                } else {
                    currentBox.classList.add('hidden');
                }
            }

            if (!lesson.content) {
                const res = await apiFetch(`/lessons/${lesson.id}`);
                if (res.ok) {
                    const json = await res.json();
                    const detail = json.data?.lesson || json.data || {};
                    const detailContent = detail.content || '';
                    document.getElementById('lesson-content').value = detailContent;
                    if (lessonQuill) lessonQuill.root.innerHTML = detailContent;
                    if (detail.video_url) document.getElementById('lesson-video-url').value = detail.video_url;
                }
            }

            document.getElementById('lesson-form-heading').textContent = 'Edit Materi Pembelajaran';
            document.getElementById('lesson-form-badge').textContent = 'Mode: Edit Materi';
            document.getElementById('btn-submit-lesson').textContent = 'Perbarui Materi';

            switchMentorTab('lesson-form');
            const q = initLessonQuill();
            if (q) q.root.innerHTML = document.getElementById('lesson-content').value || '';
            document.getElementById('topbar-title').textContent = 'Edit Materi';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function renderSelectedCourseCurriculum() {
            const courseId = document.getElementById('curriculum-course-select').value;
            const container = document.getElementById('curriculum-sections-container');
            const course = mentoredCourses.find(c => String(c.id) === String(courseId));

            if (!course) {
                container.innerHTML = '<div class="bg-white rounded-[28px] p-10 border border-slate-200/70 text-center text-xs text-[#86868B]">Pilih kelas terlebih dahulu.</div>';
                return;
            }

            const sections = course.sections || [];
            if (!sections.length) {
                container.innerHTML = '<div class="bg-white rounded-[28px] p-10 border border-slate-200/70 text-center text-xs text-[#86868B]">Kelas ini belum memiliki bab. Klik "+ Tambah Bab Baru" di atas.</div>';
                return;
            }

            container.innerHTML = sections.map(sec => {
                const safeTitle = (sec.title || '').replace(/'/g, "\\'");
                return `
                        <div class="bg-white rounded-[28px] p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                                <div>
                                    <h4 class="font-bold text-base text-[#1D1D1F]">${sec.title}</h4>
                                    <p class="text-xs text-[#86868B]">${(sec.lessons || []).length} Materi Terdaftar</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <button onclick="openEditSectionModal(${sec.id}, '${safeTitle}')" class="px-3.5 py-2 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] text-xs font-semibold transition cursor-pointer">
                                        Edit Bab
                                    </button>
                                    <button onclick="deleteSection(${sec.id})" class="px-3.5 py-2 rounded-full bg-[#FF3B30]/10 hover:bg-[#FF3B30] text-[#FF3B30] hover:text-white text-xs font-semibold transition cursor-pointer">
                                        Hapus Bab
                                    </button>
                                    <button onclick="openAddLessonModal(${sec.id})" class="px-4 py-2 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold transition cursor-pointer">
                                        + Tambah Materi
                                    </button>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-[#F5F7FA] divide-y divide-slate-200/70 overflow-hidden border border-slate-200/50">
                                ${(sec.lessons || []).length ? (sec.lessons || []).map(l => `
                                    <div class="px-4 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                                        <div class="flex items-center gap-3 min-w-0">
                                            ${(() => {
                                                const t = l.type || (l.video_url ? 'video' : 'text');
                                                if (t === 'assignment') return `<span class="px-2.5 py-1 rounded-lg bg-[#FF9500]/15 border border-[#FF9500]/30 font-bold text-[#B26B00] shrink-0">TUGAS</span>`;
                                                if (t === 'quiz') return `<span class="px-2.5 py-1 rounded-lg bg-[#34C759]/15 border border-[#34C759]/30 font-bold text-[#248A3D] shrink-0">UJIAN</span>`;
                                                if (t === 'video') return `<span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200/80 font-bold text-[#0071E3] shrink-0">VIDEO</span>`;
                                                return `<span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200/80 font-bold text-[#6E6E73] shrink-0">TEKS</span>`;
                                            })()}
                                            <span class="font-semibold text-[#1D1D1F] truncate">${l.title}</span>
                                        </div>
                                        <div class="flex items-center gap-2 shrink-0 self-end sm:self-auto">
                                            <button onclick="openEditLessonModal(${sec.id}, ${l.id})" class="px-3 py-1.5 rounded-full bg-white hover:bg-[#0071E3] text-[#1D1D1F] hover:text-white border border-slate-200/80 font-semibold transition cursor-pointer">
                                                Edit
                                            </button>
                                            <button onclick="deleteLesson(${l.id})" class="px-3 py-1.5 rounded-full bg-[#FF3B30]/10 hover:bg-[#FF3B30] text-[#FF3B30] hover:text-white font-semibold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                `).join('') : '<div class="p-4 text-center text-xs text-[#86868B]">Belum ada materi di bab ini.</div>'}
                            </div>
                        </div>
                    `}).join('');
        }

        async function submitFullSectionForm(e) {
            e.preventDefault();
            const editId = document.getElementById('edit-section-id').value;
            const courseId = document.getElementById('curriculum-course-select').value;
            const btn = document.getElementById('btn-submit-section');
            const originalText = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';

            const res = await apiFetch(editId ? `/sections/${editId}` : `/courses/${courseId}/sections`, {
                method: editId ? 'PUT' : 'POST',
                body: JSON.stringify({ title: document.getElementById('section-title').value })
            });
            const json = await res.json();

            btn.disabled = false;
            btn.textContent = originalText;

            if (res.ok) {
                showToast(editId ? 'Judul bab berhasil diperbarui!' : 'Bab baru berhasil ditambahkan!');
                await loadMentorData();
                switchMentorTab('curriculum');
            } else {
                showToast(json.message || 'Gagal menyimpan bab.', 'error');
            }
        }

        async function deleteSection(sectionId) {
            if (!confirm('Hapus bab ini beserta seluruh materi di dalamnya?')) return;
            const res = await apiFetch(`/sections/${sectionId}`, { method: 'DELETE' });
            if (res.ok) {
                showToast('Bab berhasil dihapus.');
                loadMentorData();
            } else {
                showToast('Gagal menghapus bab.', 'error');
            }
        }

        async function submitFullLessonForm(e) {
            e.preventDefault();
            const editId = document.getElementById('edit-lesson-id').value;
            const sectionId = document.getElementById('lesson-section-id').value;
            const videoVal = document.getElementById('lesson-video-url').value.trim();
            const attachmentInput = document.getElementById('lesson-attachment');
            const btn = document.getElementById('btn-submit-lesson');
            const originalText = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';

            try {
                const htmlContent = lessonQuill
                    ? lessonQuill.root.innerHTML.trim()
                    : document.getElementById('lesson-content').value;

                const formData = new FormData();
                formData.append('title', document.getElementById('lesson-title').value);
                formData.append('type', document.getElementById('lesson-type').value);
                if (videoVal) {
                    formData.append('video_url', videoVal);
                }
                formData.append('content', htmlContent);

                if (attachmentInput && attachmentInput.files.length > 0) {
                    formData.append('attachment', attachmentInput.files[0]);
                }

                const url = editId
                    ? `/api/lessons/${editId}`
                    : `/api/sections/${sectionId}/lessons`;

                const token = localStorage.getItem('bwa_token');

                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        ...(token ? { 'Authorization': `Bearer ${token}` } : {})
                    },
                    body: formData
                });

                const json = await res.json();

                if (res.ok) {
                    showToast(editId ? 'Materi berhasil diperbarui!' : 'Materi baru berhasil ditambahkan!');
                    await loadMentorData();
                    switchMentorTab('curriculum');
                } else {
                    showToast(json.message || 'Gagal menyimpan materi.', 'error');
                }
            } catch (err) {
                console.error('SUBMIT LESSON ERROR:', err);
                showToast('Error JS: ' + err.message, 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = originalText;
            }
        }

        async function deleteLesson(lessonId) {
            if (!confirm('Yakin ingin menghapus materi ini?')) return;
            const res = await apiFetch(`/lessons/${lessonId}`, { method: 'DELETE' });
            if (res.ok) {
                showToast('Materi berhasil dihapus.');
                loadMentorData();
            } else {
                showToast('Gagal menghapus materi.', 'error');
            }
        }
    </script>
@endpush