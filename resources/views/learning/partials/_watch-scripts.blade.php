<script>
    const lessonId = Number(window.location.pathname.split('/').pop());
    let nextLessonIdGlobal = null;
    let currentCourseSlug = null;
    let currentCourseId = null;
    let currentHasQuiz = false;

    function toggleMobileSidebar(show) {
        const sidebar = document.getElementById('curriculum-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (!sidebar || !overlay) return;

        if (show) {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }
    }

    async function loadSidebarCurriculum(courseSlug) {
        if (!courseSlug) return;
        const res = await apiFetch(`/courses/${courseSlug}`);
        if (!res.ok) return;
        const json = await res.json();
        const c = json.data;

        currentCourseId = c.id;
        currentHasQuiz = Boolean(c.has_quiz);
        const completedIds = c.completed_lesson_ids || [];

        const allLessons = c.sections.flatMap(s => s.lessons || []);
        const totalItems = allLessons.length;
        const completedItems = completedIds.length;
        const percentage = totalItems > 0 ? Math.round((completedItems / totalItems) * 100) : 0;
        const isAllDone = totalItems > 0 && completedItems === totalItems;

        document.getElementById('sidebar-course-title').textContent = c.title;
        document.getElementById('sidebar-back-link').href = `/courses/${courseSlug}`;

        // Sinkronkan judul & tombol tutup di Mobile Top Bar
        const mobileTitle = document.getElementById('mobile-header-title');
        const mobileBack = document.getElementById('mobile-back-link');
        if (mobileTitle) mobileTitle.textContent = c.title;
        if (mobileBack) mobileBack.href = `/courses/${courseSlug}`;

        const progressBox = document.getElementById('sidebar-progress-box');
        progressBox.classList.remove('hidden');
        document.getElementById('sidebar-progress-label').textContent = `${completedItems}/${totalItems} selesai`;
        const pctEl = document.getElementById('sidebar-progress-percent');
        pctEl.textContent = `${percentage}%`;
        pctEl.className = isAllDone ? 'text-[#248A3D]' : 'text-[#0071E3]';
        const barEl = document.getElementById('sidebar-progress-bar');
        barEl.style.width = `${percentage}%`;
        barEl.className = `h-1.5 rounded-full transition-all duration-500 ${isAllDone ? 'bg-[#34C759]' : 'bg-[#0071E3]'}`;

        const sectionsHtml = c.sections.map((sec) => `
        <div class="rounded-2xl border border-slate-100 bg-[#F5F7FA]/60 overflow-hidden">
            <div class="px-3.5 py-2.5 bg-white border-b border-slate-100 flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold text-[#1D1D1F] leading-snug">${sec.title}</span>
                <span class="text-[10px] font-semibold text-[#86868B] shrink-0">${sec.lessons.length}</span>
            </div>
            <div class="p-1.5 space-y-1">
                ${sec.lessons.map(l => {
            const isDone = completedIds.includes(l.id);
            const isActive = l.id === lessonId;
            const type = l.type || (l.video_url ? 'video' : 'text');
            const href = type === 'quiz' ? `/courses/${c.id}/quiz` : `/learn/${l.id}`;
            const typeLabel = type === 'assignment'
                ? 'Tugas / Project'
                : type === 'quiz'
                    ? 'Ujian / Quiz'
                    : type === 'video'
                        ? 'Video'
                        : 'Bacaan';

            const iconHtml = isDone
                ? `<span class="w-4 h-4 mt-0.5 rounded-full bg-[#34C759] text-white text-[10px] font-bold flex items-center justify-center shrink-0">✓</span>`
                : isActive
                    ? `<span class="w-4 h-4 mt-0.5 rounded-full border-2 border-[#0071E3] bg-white shrink-0"></span>`
                    : type === 'assignment'
                        ? `<span class="w-4 h-4 mt-0.5 rounded-md bg-[#FF9500]/15 border border-[#FF9500]/30 text-[9px] font-bold flex items-center justify-center text-[#B26B00] shrink-0">T</span>`
                        : type === 'quiz'
                            ? `<span class="w-4 h-4 mt-0.5 rounded-md bg-[#0071E3]/15 border border-[#0071E3]/30 text-[9px] font-bold flex items-center justify-center text-[#0071E3] shrink-0">?</span>`
                            : `<span class="w-4 h-4 mt-0.5 rounded-full border border-slate-300 bg-white shrink-0"></span>`;

            return `
                        <a href="${href}"
                            class="flex items-start gap-2.5 px-3 py-2.5 rounded-xl text-xs transition ${isActive
                    ? 'bg-[#0071E3]/10 text-[#0071E3] font-bold'
                    : isDone
                        ? 'text-[#1D1D1F] hover:bg-white/90 font-medium'
                        : 'text-[#3A3A3C] hover:bg-white/90 font-medium'
                }">
                            ${iconHtml}
                            <div class="min-w-0 flex-1">
                                <p class="leading-snug">${l.title}</p>
                                <p class="text-[10px] ${isActive ? 'text-[#0071E3]/80' : 'text-[#86868B]'} mt-0.5">${typeLabel}</p>
                            </div>
                        </a>
                    `;
        }).join('')}
            </div>
        </div>
    `).join('');

        document.getElementById('sidebar-curriculum').innerHTML = sectionsHtml;
    }

    async function loadLesson() {
        if (!getToken()) return window.location.href = '/login';

        const res = await apiFetch(`/lessons/${lessonId}`);
        const json = await res.json();

        if (!res.ok) {
            document.getElementById('lesson-container').innerHTML = `
            <div class="bg-white p-10 rounded-[32px] border border-slate-200/70 text-center shadow-[0_4px_24px_rgba(0,0,0,0.03)]">
                <div class="w-12 h-12 rounded-2xl bg-[#FF3B30]/10 text-[#FF3B30] flex items-center justify-center mx-auto mb-3 font-bold text-lg">!</div>
                <p class="text-[#1D1D1F] font-bold text-base mb-1">Akses Materi Terkunci</p>
                <p class="text-sm text-[#6E6E73] mb-6">${json.message}</p>
                <a href="/courses" class="inline-flex items-center px-6 py-2.5 bg-[#0071E3] hover:bg-[#005BB5] text-white font-semibold rounded-full text-xs transition">
                    Kembali ke Katalog ›
                </a>
            </div>`;
            return;
        }

        const l = json.data.lesson;
        currentCourseSlug = json.data.course_slug;
        const prevId = json.data.prev_lesson_id;
        const nextId = json.data.next_lesson_id;
        nextLessonIdGlobal = nextId;

        await loadSidebarCurriculum(currentCourseSlug);

        const embedUrl = getYoutubeEmbedUrl(l.video_url);
        const metaLabel = l.type === 'assignment'
            ? 'Tugas / Project'
            : (l.type === 'quiz'
                ? 'Ujian / Quiz'
                : (embedUrl ? 'Video Tutorial' : 'Modul Bacaan'));

        const nextButtonHtml = nextId
            ? `<a href="/learn/${nextId}" class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold shadow-sm transition text-center">Materi Selanjutnya ›</a>`
            : (currentHasQuiz && currentCourseId
                ? `<a href="/courses/${currentCourseId}/quiz" class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs font-semibold shadow-sm transition text-center">Lanjut ke Ujian Akhir →</a>`
                : `<a href="/dashboard" class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-[#34C759] hover:bg-[#2db34f] text-white text-xs font-semibold shadow-sm transition text-center">Selesai & Lihat Dashboard ›</a>`
            );

        const assignmentFormHtml = l.type === 'assignment' ? `
            <div class="mt-8 p-6 rounded-[24px] bg-[#F5F7FA] border border-slate-200/80 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-[#1D1D1F]">Pengumpulan Tugas (Link GitHub)</h3>
                        <p class="text-xs text-[#6E6E73] mt-0.5">Masukkan URL repositori GitHub kamu yang bersifat <strong>Public</strong>.</p>
                    </div>
                    ${json.data.submission_url ? `
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase shrink-0">Sudah Dikumpulkan</span>
                    ` : ''}
                </div>

                <form onsubmit="submitAssignment(event)" class="flex flex-col sm:flex-row gap-3">
                    <input type="url" id="assignment-url" required
                        value="${json.data.submission_url || ''}"
                        placeholder="https://github.com/username/belajar-laravel"
                        class="flex-1 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-[#1D1D1F] focus:outline-none focus:ring-2 focus:ring-[#0071E3]/30 focus:border-[#0071E3] transition">
                    <button type="submit" id="btn-submit-assignment"
                        class="shrink-0 px-6 py-2.5 rounded-xl bg-[#0071E3] hover:bg-[#005BB5] text-white text-xs sm:text-sm font-semibold shadow-sm transition cursor-pointer">
                        ${json.data.submission_url ? 'Perbarui Link' : 'Kumpulkan Tugas'}
                    </button>
                </form>

                ${json.data.submission_url ? `
                    <p class="text-xs text-[#6E6E73]">
                        Link terkirim: <a href="${json.data.submission_url}" target="_blank" class="text-[#0071E3] font-semibold hover:underline">${json.data.submission_url}</a>
                    </p>
                ` : ''}
            </div>
        ` : '';

        document.getElementById('lesson-container').innerHTML = `
        <div class="flex items-center justify-between mb-5">
            <a href="${currentCourseSlug ? `/courses/${currentCourseSlug}` : '/dashboard'}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#0071E3] hover:text-[#005BB5] transition">
                <span>‹</span>
                <span>Kembali ke Silabus Kelas</span>
            </a>
            <span class="px-3 py-1 rounded-full bg-white border border-slate-200/70 text-[11px] font-semibold text-[#6E6E73]">
                ${metaLabel}
            </span>
        </div>

        <div class="bg-white rounded-[32px] border border-slate-200/70 shadow-[0_8px_32px_rgba(0,113,227,0.05)] overflow-hidden">
            ${embedUrl ? `
                <div class="p-3 sm:p-4 pb-0">
                    <div class="relative w-full h-0 pb-[56.25%] rounded-[22px] overflow-hidden bg-slate-950 shadow-md border border-slate-200/60">
                        <iframe
                            src="${embedUrl}"
                            title="${l.title}"
                            class="absolute top-0 left-0 w-full h-full border-0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            ` : ''}

            <div class="p-7 sm:p-10">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5 pb-7 border-b border-slate-100">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#0071E3]/10 text-[#0071E3] text-xs font-semibold">
                            ${metaLabel}
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-bold text-[#1D1D1F] tracking-tight mt-2.5 leading-snug">
                            ${l.title}
                        </h1>
                    </div>

                    <button onclick="markComplete()" id="btn-complete"
                        class="shrink-0 px-6 py-3 ${json.data.is_completed ? 'bg-[#34C759]/15 text-[#248A3D] border border-[#34C759]/30' : 'bg-[#0071E3] hover:bg-[#005BB5] text-white shadow-md shadow-[#0071E3]/25'} text-xs sm:text-sm font-semibold rounded-full transition cursor-pointer">
                        ${json.data.is_completed ? 'Materi Sudah Selesai ✓' : 'Tandai Selesai'}
                    </button>
                </div>

                <div class="mt-7 text-[#3A3A3C] text-sm sm:text-[15px] leading-relaxed ql-editor !p-0">
                    ${l.content || 'Silakan simak materi pembelajaran di atas hingga selesai.'}
                </div>

                ${renderAttachmentHtml(l)}
                ${assignmentFormHtml}

                <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                    ${prevId
                ? `<a href="/learn/${prevId}" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#1D1D1F] text-xs font-semibold transition text-center">‹ Materi Sebelumnya</a>`
                : `<a href="/dashboard" class="w-full sm:w-auto px-5 py-2.5 rounded-full bg-[#F5F7FA] hover:bg-slate-200/80 text-[#6E6E73] text-xs font-semibold transition text-center">‹ Dashboard Belajar</a>`
            }

                    ${nextButtonHtml}
                </div>
            </div>
        </div>
    `;
    }

    async function markComplete() {
        const btn = document.getElementById('btn-complete');
        btn.disabled = true;
        btn.textContent = 'Menyimpan Progres...';

        const res = await apiFetch(`/lessons/${lessonId}/complete`, { method: 'POST' });
        const json = await res.json();
        showToast(json.message);

        if (json.data.progress.percentage === 100 && !json.data.needs_quiz) {
            setTimeout(() => window.location.href = '/dashboard', 1200);
        } else if (json.data.needs_quiz && currentCourseId) {
            setTimeout(() => window.location.href = `/courses/${currentCourseId}/quiz`, 1200);
        } else {
            loadLesson();
        }
    }

    async function submitAssignment(e) {
        e.preventDefault();
        const input = document.getElementById('assignment-url');
        const btn = document.getElementById('btn-submit-assignment');
        const submissionUrl = input.value.trim();

        if (!submissionUrl) return;

        btn.disabled = true;
        btn.textContent = 'Mengirim...';

        try {
            const res = await apiFetch(`/lessons/${lessonId}/complete`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ submission_url: submissionUrl })
            });
            const json = await res.json();
            showToast(json.message || 'Tugas berhasil dikumpulkan!');
            loadLesson();
        } catch (err) {
            showToast('Gagal mengumpulkan tugas.');
        } finally {
            btn.disabled = false;
        }
    }

    document.addEventListener('DOMContentLoaded', loadLesson);
</script>